<?php
require_once 'config.php';
require_once 'auth.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

class PromptGenerator {
    private $config;
    private $api_key;
    
    public function __construct() {
        $this->config = getConfig();
        $this->api_key = $this->config->get('openrouter_api_key');
        
        if (empty($this->api_key)) {
            throw new Exception('OpenRouter API key not configured');
        }
    }
    
    public function generatePrompts($data) {
        // Validate input data
        $this->validateInput($data);
        
        // Build user prompt
        $user_prompt = $this->buildUserPrompt($data);
        
        // Call OpenRouter API
        $response = $this->callOpenRouter($user_prompt, $data['scenes']);
        
        // Parse and structure response
        return $this->parseResponse($response, $data);
    }
    
    private function validateInput($data) {
        $required = ['topic', 'scenes', 'visual_style', 'fact_intensity', 'audio_tone'];
        
        foreach ($required as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                throw new Exception("Missing required field: $field");
            }
        }
        
        $scenes = intval($data['scenes']);
        if ($scenes < 1 || $scenes > 10) {
            throw new Exception('Number of scenes must be between 1 and 10');
        }
    }
    
    private function buildUserPrompt($data) {
        $continuity = isset($data['continuity_lock']) && $data['continuity_lock'] ? 'Enabled' : 'Disabled';
        $subtitles = isset($data['subtitle_suggestions']) && $data['subtitle_suggestions'] ? 'Enabled' : 'Disabled';
        
        $visual_styles = $this->config->getVisualStyles();
        $fact_intensities = $this->config->getFactIntensities();
        $audio_tones = $this->config->getAudioTones();
        
        $prompt = "FACT TOPIC:\n\"" . trim($data['topic']) . "\"

NUMBER OF SCENES:\n" . intval($data['scenes']) . "

SCENE DURATION:\n8 seconds

TOTAL DURATION:\n" . (intval($data['scenes']) * 8) . " seconds

VISUAL STYLE:\n" . $visual_styles[$data['visual_style']]['name'] . "

FACT INTENSITY:\n" . $fact_intensities[$data['fact_intensity']]['name'] . "

AUDIO NARRATION TONE:\n" . $audio_tones[$data['audio_tone']] . "

CONTINUITY MODE:\n" . $continuity . "

SUBTITLE MODE:\n" . $subtitles . "

OUTPUT REQUIREMENTS:
- Generate exactly " . intval($data['scenes']) . " sequential video prompts
- Vertical video format 9:16
- Realistic 3D cinematic visuals
- Apply scene role logic automatically
- No narration or music in video prompts
- Generate ONE audio narration matching total duration
- English only

SCENE ROLE MAPPING:
- Scene 1 → Visual Hook (attention-grabbing opening, establishes context)
";

        // Add middle scenes
        for ($i = 2; $i < intval($data['scenes']); $i++) {
            $prompt .= "- Scene $i → Visual Development (exploration, explanation, detail expansion)\n";
        }
        
        if (intval($data['scenes']) > 1) {
            $prompt .= "- Scene " . intval($data['scenes']) . " → Visual Conclusion (strong closing image, sense of completion)\n";
        }

        $prompt .= "
STRICT OUTPUT FORMAT:

=== VIDEO PROMPTS ===

SCENE 1 (8 seconds – HOOK):
[Prompt]\n";

        for ($i = 2; $i <= intval($data['scenes']); $i++) {
            $role = $i === intval($data['scenes']) ? 'CONCLUSION' : 'DEVELOPMENT';
            $prompt .= "\nSCENE $i (8 seconds – $role):\n[Prompt]\n";
        }

        $prompt .= "
=== AUDIO NARRATION (~" . (intval($data['scenes']) * 8) . " seconds) ===
[Single continuous narration script]

=== ELEVENLABS AUDIO SETTINGS ===
Language: English
Tone: " . $audio_tones[$data['audio_tone']] . "
Speed: Medium
Emotion: Neutral / Curious
No background music
No sound effects
";

        if ($subtitles === 'Enabled') {
            $prompt .= "
=== SUBTITLE SUGGESTIONS ===
Scene 1:
Scene 2:
";
            for ($i = 3; $i <= intval($data['scenes']); $i++) {
                $prompt .= "Scene $i:\n";
            }
        }

        return $prompt;
    }
    
    private function callOpenRouter($user_prompt, $scene_count) {
        $model = $this->config->get('ai_model');
        
        $payload = [
            'model' => $model,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $this->config->getSystemPrompt()
                ],
                [
                    'role' => 'user',
                    'content' => $user_prompt
                ]
            ],
            'max_tokens' => min(4000, 1000 + ($scene_count * 500)),
            'temperature' => 0.7
        ];
        
        $ch = curl_init('https://openrouter.ai/api/v1/chat/completions');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->api_key,
                'Content-Type: application/json',
                'HTTP-Referer: ' . ($_SERVER['HTTP_ORIGIN'] ?? 'https://localhost'),
                'X-Title: AI Video Prompt Generator'
            ],
            CURLOPT_TIMEOUT => 60
        ]);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($response === false) {
            throw new Exception('Failed to connect to OpenRouter API');
        }
        
        if ($http_code !== 200) {
            $error_data = json_decode($response, true);
            $error_msg = $error_data['error']['message'] ?? 'Unknown API error';
            throw new Exception("OpenRouter API error: $error_msg");
        }
        
        return json_decode($response, true);
    }
    
    private function parseResponse($response, $original_data) {
        if (!isset($response['choices'][0]['message']['content'])) {
            throw new Exception('Invalid API response format');
        }
        
        $content = $response['choices'][0]['message']['content'];
        $parsed = $this->parseGeneratedContent($content, $original_data);
        
        return [
            'success' => true,
            'data' => $parsed,
            'raw' => $content,
            'total_duration' => intval($original_data['scenes']) * 8,
            'scene_count' => intval($original_data['scenes'])
        ];
    }
    
    private function parseGeneratedContent($content, $data) {
        $result = [
            'video_prompts' => [],
            'audio_narration' => '',
            'elevenlabs_settings' => '',
            'subtitle_suggestions' => []
        ];
        
        // Parse video prompts
        preg_match_all('/SCENE (\d+) \(.*?:\s*([^)]+)\):\s*\n([^\n]+(?:\n[^=\n]+)*)/i', $content, $scene_matches, PREG_SET_ORDER);
        
        foreach ($scene_matches as $match) {
            $scene_num = intval($match[1]);
            $scene_role = trim($match[2]);
            $scene_prompt = trim($match[3]);
            
            $result['video_prompts'][] = [
                'scene' => $scene_num,
                'role' => $scene_role,
                'prompt' => $scene_prompt
            ];
        }
        
        // Parse audio narration
        preg_match('/=== AUDIO NARRATION ===\s*\n(.+?)(?=\n===|$)/s', $content, $audio_match);
        if (isset($audio_match[1])) {
            $result['audio_narration'] = trim($audio_match[1]);
        }
        
        // Parse ElevenLabs settings
        preg_match('/=== ELEVENLABS AUDIO SETTINGS ===\s*\n(.+?)(?=\n===|$)/s', $content, $eleven_match);
        if (isset($eleven_match[1])) {
            $result['elevenlabs_settings'] = trim($eleven_match[1]);
        }
        
        // Parse subtitle suggestions if enabled
        if (isset($data['subtitle_suggestions']) && $data['subtitle_suggestions']) {
            preg_match_all('/Scene (\d+):\s*\n(.+?)(?=\nScene|\n===|$)/s', $content, $subtitle_matches, PREG_SET_ORDER);
            
            foreach ($subtitle_matches as $match) {
                $scene_num = intval($match[1]);
                $subtitle = trim($match[2]);
                if (!empty($subtitle)) {
                    $result['subtitle_suggestions'][$scene_num] = $subtitle;
                }
            }
        }
        
        return $result;
    }
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON input');
    }
    
    $generator = new PromptGenerator();
    $result = $generator->generatePrompts($input);
    
    echo json_encode($result);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}