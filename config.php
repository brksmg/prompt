<?php
class Config {
    private static $instance = null;
    private $settings = [];
    private $settings_file = __DIR__ . '/settings.json';
    
    private function __construct() {
        $this->loadSettings();
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Config();
        }
        return self::$instance;
    }
    
    private function loadSettings() {
        if (file_exists($this->settings_file)) {
            $json = file_get_contents($this->settings_file);
            $this->settings = json_decode($json, true) ?: [];
        }
        
        // Set defaults
        $this->settings = array_merge([
            'openrouter_api_key' => '',
            'ai_model' => 'claude-3.5-sonnet',
            'continuity_lock_default' => true,
            'subtitle_suggestions_default' => true,
            'admin_password' => 'admin123', // Change this in production
            'app_name' => 'AI Video Prompt Generator'
        ], $this->settings);
    }
    
    public function get($key, $default = null) {
        return $this->settings[$key] ?? $default;
    }
    
    public function set($key, $value) {
        $this->settings[$key] = $value;
        $this->saveSettings();
    }
    
    public function setMultiple($settings) {
        $this->settings = array_merge($this->settings, $settings);
        $this->saveSettings();
    }
    
    private function saveSettings() {
        file_put_contents($this->settings_file, json_encode($this->settings, JSON_PRETTY_PRINT));
    }
    
    public function getSystemPrompt() {
        return "You are an AI prompt generation engine for short-form vertical video creation.

Rules:
- One video prompt equals one scene of exactly 8 seconds.
- Generate exactly N video prompts.
- Each scene must continue seamlessly from the previous one.
- Maintain strong visual continuity if continuity lock is enabled.
- Visuals must be realistic, cinematic, and coherent.
- No narration, no dialogue, no music in video prompts.
- Generate ONE unified audio narration script.
- Audio duration must match total video duration.
- Output must be clean, structured, and ready to copy.
- Do not explain anything.
- English only.";
    }
    
    public function getVisualStyles() {
        return [
            'realistic_documentary' => [
                'name' => 'Realistic Documentary',
                'description' => 'Natural, educational, and informative visual style'
            ],
            'cinematic' => [
                'name' => 'Cinematic',
                'description' => 'High-production value, movie-like visuals'
            ],
            'calm_educational' => [
                'name' => 'Calm Educational',
                'description' => 'Peaceful, clear, and instructional approach'
            ],
            'dramatic_atmospheric' => [
                'name' => 'Dramatic Atmospheric',
                'description' => 'Intense, moody, and emotionally engaging'
            ]
        ];
    }
    
    public function getFactIntensities() {
        return [
            'light' => [
                'name' => 'Light',
                'description' => 'Common educational facts, widely known information'
            ],
            'medium' => [
                'name' => 'Medium',
                'description' => 'Less known but safe facts, interesting insights'
            ],
            'strong' => [
                'name' => 'Strong',
                'description' => 'Rare, surprising, but factual information'
            ]
        ];
    }
    
    public function getAudioTones() {
        return [
            'calm' => 'Calm',
            'neutral' => 'Neutral',
            'intriguing' => 'Intriguing'
        ];
    }
}

function getConfig() {
    return Config::getInstance();
}