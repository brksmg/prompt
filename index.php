<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Video Prompt Generator</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-container">
        <!-- Header Section -->
        <header class="app-header">
            <div class="header-content">
                <div class="app-branding">
                    <div class="app-icon">🎬</div>
                    <h1 class="app-title">AI Video Prompt Generator</h1>
                    <p class="app-subtitle">Create professional prompts for short-form vertical videos</p>
                </div>
                <div class="duration-display">
                    <div class="duration-label">Total Duration</div>
                    <div class="duration-value" id="totalDuration">8s</div>
                    <div class="duration-scenes" id="sceneCount">1 Scene</div>
                </div>
            </div>
            <div class="hero-image">
                <img src="resources/hero-ai-video-generation.png" alt="AI Video Generation" />
            </div>
        </header>

        <!-- Main Form Section -->
        <main class="app-main">
            <form id="promptForm" class="prompt-form">
                <!-- Fact Topic Input -->
                <div class="form-group">
                    <label for="factTopic" class="form-label">Fact Topic</label>
                    <textarea 
                        id="factTopic" 
                        name="topic" 
                        class="form-input form-textarea" 
                        placeholder="Enter your fact topic (e.g., 'The deepest part of the ocean', 'How bees make honey', 'The history of coffee')"
                        required
                    ></textarea>
                </div>

                <!-- Number of Scenes Slider -->
                <div class="form-group">
                    <label for="sceneSlider" class="form-label">
                        Number of Scenes
                        <span class="scene-info" id="sceneInfo">1 Scene (Hook)</span>
                    </label>
                    <div class="slider-container">
                        <input 
                            type="range" 
                            id="sceneSlider" 
                            name="scenes" 
                            min="1" 
                            max="10" 
                            value="1" 
                            class="form-slider"
                        />
                        <div class="slider-labels">
                            <span>1</span>
                            <span>5</span>
                            <span>10</span>
                        </div>
                    </div>
                </div>

                <!-- Visual Style Selection -->
                <div class="form-group">
                    <label for="visualStyle" class="form-label">Visual Style</label>
                    <select id="visualStyle" name="visual_style" class="form-select" required>
                        <option value="">Select visual style...</option>
                        <option value="realistic_documentary">Realistic Documentary</option>
                        <option value="cinematic">Cinematic</option>
                        <option value="calm_educational">Calm Educational</option>
                        <option value="dramatic_atmospheric">Dramatic Atmospheric</option>
                    </select>
                    <div class="style-description" id="styleDescription"></div>
                </div>

                <!-- Fact Intensity Radio Buttons -->
                <div class="form-group">
                    <label class="form-label">Fact Intensity</label>
                    <div class="radio-group">
                        <label class="radio-option">
                            <input type="radio" name="fact_intensity" value="light" required>
                            <span class="radio-custom"></span>
                            <div class="radio-content">
                                <div class="radio-title">Light</div>
                                <div class="radio-description">Common educational facts</div>
                            </div>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="fact_intensity" value="medium" required>
                            <span class="radio-custom"></span>
                            <div class="radio-content">
                                <div class="radio-title">Medium</div>
                                <div class="radio-description">Less known but safe facts</div>
                            </div>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="fact_intensity" value="strong" required>
                            <span class="radio-custom"></span>
                            <div class="radio-content">
                                <div class="radio-title">Strong</div>
                                <div class="radio-description">Rare, surprising facts</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Audio Tone Selection -->
                <div class="form-group">
                    <label for="audioTone" class="form-label">Audio Narration Tone</label>
                    <select id="audioTone" name="audio_tone" class="form-select" required>
                        <option value="">Select tone...</option>
                        <option value="calm">Calm</option>
                        <option value="neutral">Neutral</option>
                        <option value="intriguing">Intriguing</option>
                    </select>
                </div>

                <!-- Toggle Options -->
                <div class="form-group toggles-group">
                    <label class="toggle-option">
                        <input type="checkbox" name="continuity_lock" value="1" checked>
                        <span class="toggle-slider"></span>
                        <div class="toggle-content">
                            <div class="toggle-title">Continuity Lock</div>
                            <div class="toggle-description">Maintain visual consistency across scenes</div>
                        </div>
                    </label>
                    <label class="toggle-option">
                        <input type="checkbox" name="subtitle_suggestions" value="1" checked>
                        <span class="toggle-slider"></span>
                        <div class="toggle-content">
                            <div class="toggle-title">Subtitle Suggestions</div>
                            <div class="toggle-description">Generate subtitle text for each scene</div>
                        </div>
                    </label>
                </div>

                <!-- Generate Button -->
                <div class="generate-button-container">
                    <button type="submit" class="generate-button" id="generateButton">
                        <span class="button-text">Generate Video Prompts</span>
                        <span class="button-loading" style="display: none;">
                            <span class="loading-spinner"></span>
                            Generating...
                        </span>
                    </button>
                </div>
            </form>

            <!-- Results Section -->
            <div id="resultsSection" class="results-section" style="display: none;">
                <div class="results-header">
                    <h2 class="results-title">Generated Prompts</h2>
                    <div class="results-actions">
                        <button type="button" class="copy-all-button" id="copyAllButton">
                            📋 Copy All Prompts
                        </button>
                        <button type="button" class="json-export-button" id="jsonExportButton">
                            📄 JSON Export
                        </button>
                    </div>
                </div>

                <!-- Video Prompts -->
                <div class="video-prompts-section">
                    <h3 class="section-title">Video Prompts</h3>
                    <div id="videoPrompts" class="video-prompts-list"></div>
                </div>

                <!-- Audio Narration -->
                <div class="audio-section">
                    <h3 class="section-title">Audio Narration</h3>
                    <div class="audio-card">
                        <div class="audio-header">
                            <div class="audio-duration" id="audioDuration"></div>
                            <button type="button" class="copy-button" id="copyAudioButton">
                                📋 Copy Script
                            </button>
                        </div>
                        <div class="audio-content">
                            <div id="audioNarration" class="audio-text"></div>
                        </div>
                    </div>
                </div>

                <!-- ElevenLabs Settings -->
                <div class="elevenlabs-section">
                    <h3 class="section-title">ElevenLabs Configuration</h3>
                    <div class="elevenlabs-card">
                        <button type="button" class="copy-button" id="copyElevenButton">
                            📋 Copy Settings
                        </button>
                        <div id="elevenlabsSettings" class="elevenlabs-content"></div>
                    </div>
                </div>

                <!-- Subtitle Suggestions -->
                <div id="subtitleSection" class="subtitle-section" style="display: none;">
                    <h3 class="section-title">Subtitle Suggestions</h3>
                    <div id="subtitleSuggestions" class="subtitle-list"></div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="app-footer">
            <div class="footer-content">
                <p>&copy; 2025 AI Video Prompt Generator. Professional content creation tool.</p>
                <div class="footer-links">
                    <a href="admin.php" class="admin-link">Admin Panel</a>
                </div>
            </div>
        </footer>
    </div>

    <!-- Copy Success Toast -->
    <div id="copyToast" class="copy-toast">
        <span class="toast-icon">✅</span>
        <span class="toast-message">Copied to clipboard!</span>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    <script src="app.js"></script>
</body>
</html>