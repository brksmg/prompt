// AI Video Prompt Generator - Client Side JavaScript
class VideoPromptGenerator {
    constructor() {
        this.initializeElements();
        this.bindEvents();
        this.initializeDefaults();
        this.initializeAnimations();
    }

    initializeElements() {
        // Form elements
        this.form = document.getElementById('promptForm');
        this.factTopic = document.getElementById('factTopic');
        this.sceneSlider = document.getElementById('sceneSlider');
        this.sceneInfo = document.getElementById('sceneInfo');
        this.totalDuration = document.getElementById('totalDuration');
        this.sceneCount = document.getElementById('sceneCount');
        this.visualStyle = document.getElementById('visualStyle');
        this.styleDescription = document.getElementById('styleDescription');
        this.audioTone = document.getElementById('audioTone');
        this.generateButton = document.getElementById('generateButton');
        this.buttonText = this.generateButton.querySelector('.button-text');
        this.buttonLoading = this.generateButton.querySelector('.button-loading');

        // Results elements
        this.resultsSection = document.getElementById('resultsSection');
        this.videoPrompts = document.getElementById('videoPrompts');
        this.audioNarration = document.getElementById('audioNarration');
        this.audioDuration = document.getElementById('audioDuration');
        this.elevenlabsSettings = document.getElementById('elevenlabsSettings');
        this.subtitleSection = document.getElementById('subtitleSection');
        this.subtitleSuggestions = document.getElementById('subtitleSuggestions');

        // Action buttons
        this.copyAllButton = document.getElementById('copyAllButton');
        this.jsonExportButton = document.getElementById('jsonExportButton');
        this.copyAudioButton = document.getElementById('copyAudioButton');
        this.copyElevenButton = document.getElementById('copyElevenButton');

        // Toast
        this.copyToast = document.getElementById('copyToast');
    }

    bindEvents() {
        // Form events
        this.sceneSlider.addEventListener('input', this.updateSceneInfo.bind(this));
        this.visualStyle.addEventListener('change', this.updateStyleDescription.bind(this));
        this.form.addEventListener('submit', this.handleSubmit.bind(this));

        // Copy events
        this.copyAllButton.addEventListener('click', this.copyAllPrompts.bind(this));
        this.jsonExportButton.addEventListener('click', this.exportJSON.bind(this));
        this.copyAudioButton.addEventListener('click', () => this.copyToClipboard(this.audioNarration.textContent, 'Audio narration copied!'));
        this.copyElevenButton.addEventListener('click', () => this.copyToClipboard(this.elevenlabsSettings.textContent, 'ElevenLabs settings copied!'));
    }

    initializeDefaults() {
        this.updateSceneInfo();
        this.updateStyleDescription();
        
        // Set example placeholders
        this.setExamplePlaceholders();
    }

    setExamplePlaceholders() {
        const examples = [
            "The deepest part of the ocean and what lives there",
            "How bees make honey and communicate through dance",
            "The history of coffee and its journey around the world",
            "Why the sky changes color during sunset",
            "The science behind aurora borealis"
        ];
        
        const randomExample = examples[Math.floor(Math.random() * examples.length)];
        this.factTopic.placeholder = `Example: "${randomExample}"`;
    }

    initializeAnimations() {
        // Animate form elements on load
        anime({
            targets: '.form-group',
            translateY: [20, 0],
            opacity: [0, 1],
            delay: anime.stagger(100),
            duration: 600,
            easing: 'easeOutQuart'
        });
    }

    updateSceneInfo() {
        const scenes = parseInt(this.sceneSlider.value);
        const duration = scenes * 8;
        
        // Update duration display
        this.totalDuration.textContent = `${duration}s`;
        this.sceneCount.textContent = `${scenes} Scene${scenes > 1 ? 's' : ''}`;
        
        // Update scene info with role mapping
        let info = `${scenes} Scene${scenes > 1 ? 's' : ''}`;
        if (scenes === 1) {
            info += ' (Hook)';
        } else if (scenes === 2) {
            info += ' (Hook → Conclusion)';
        } else {
            info += ` (Hook → ${scenes - 2} Development → Conclusion)`;
        }
        this.sceneInfo.textContent = info;
    }

    updateStyleDescription() {
        const style = this.visualStyle.value;
        const descriptions = {
            'realistic_documentary': 'Natural, educational, and informative visual style perfect for factual content',
            'cinematic': 'High-production value, movie-like visuals with dramatic lighting and composition',
            'calm_educational': 'Peaceful, clear, and instructional approach ideal for learning content',
            'dramatic_atmospheric': 'Intense, moody, and emotionally engaging visuals with strong atmosphere'
        };
        
        this.styleDescription.textContent = descriptions[style] || '';
    }

    async handleSubmit(event) {
        event.preventDefault();
        
        // Validate form
        if (!this.validateForm()) {
            return;
        }

        // Show loading state
        this.setLoadingState(true);
        
        try {
            const formData = new FormData(this.form);
            const data = Object.fromEntries(formData.entries());
            
            // Convert checkboxes to booleans
            data.continuity_lock = formData.has('continuity_lock');
            data.subtitle_suggestions = formData.has('subtitle_suggestions');
            
            const response = await fetch('api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                this.displayResults(result);
                this.scrollToResults();
            } else {
                this.showError(result.error || 'Failed to generate prompts');
            }
        } catch (error) {
            console.error('Error:', error);
            this.showError('Network error. Please try again.');
        } finally {
            this.setLoadingState(false);
        }
    }

    validateForm() {
        const topic = this.factTopic.value.trim();
        if (!topic) {
            this.showError('Please enter a fact topic');
            this.factTopic.focus();
            return false;
        }

        if (!this.visualStyle.value) {
            this.showError('Please select a visual style');
            this.visualStyle.focus();
            return false;
        }

        const factIntensity = document.querySelector('input[name="fact_intensity"]:checked');
        if (!factIntensity) {
            this.showError('Please select a fact intensity');
            return false;
        }

        if (!this.audioTone.value) {
            this.showError('Please select an audio tone');
            this.audioTone.focus();
            return false;
        }

        return true;
    }

    setLoadingState(loading) {
        this.generateButton.disabled = loading;
        this.buttonText.style.display = loading ? 'none' : 'inline';
        this.buttonLoading.style.display = loading ? 'flex' : 'none';
        
        if (loading) {
            this.generateButton.style.opacity = '0.8';
        } else {
            this.generateButton.style.opacity = '1';
        }
    }

    displayResults(result) {
        const data = result.data;
        
        // Display video prompts
        this.displayVideoPrompts(data.video_prompts);
        
        // Display audio narration
        this.audioNarration.textContent = data.audio_narration;
        this.audioDuration.textContent = `~${result.total_duration}s`;
        
        // Display ElevenLabs settings
        this.elevenlabsSettings.textContent = data.elevenlabs_settings;
        
        // Display subtitle suggestions if enabled
        if (data.subtitle_suggestions && Object.keys(data.subtitle_suggestions).length > 0) {
            this.displaySubtitleSuggestions(data.subtitle_suggestions);
            this.subtitleSection.style.display = 'block';
        } else {
            this.subtitleSection.style.display = 'none';
        }
        
        // Show results section with animation
        this.resultsSection.style.display = 'block';
        anime({
            targets: this.resultsSection,
            opacity: [0, 1],
            translateY: [20, 0],
            duration: 600,
            easing: 'easeOutQuart'
        });
    }

    displayVideoPrompts(prompts) {
        this.videoPrompts.innerHTML = '';
        
        prompts.forEach((prompt, index) => {
            const sceneCard = this.createSceneCard(prompt, index);
            this.videoPrompts.appendChild(sceneCard);
        });

        // Animate scene cards
        anime({
            targets: '.scene-card',
            translateY: [20, 0],
            opacity: [0, 1],
            delay: anime.stagger(100),
            duration: 600,
            easing: 'easeOutQuart'
        });
    }

    createSceneCard(prompt, index) {
        const card = document.createElement('div');
        card.className = 'scene-card';
        
        const roleClass = prompt.role.toLowerCase().includes('hook') ? 'hook' : 
                         prompt.role.toLowerCase().includes('conclusion') ? 'conclusion' : 'development';
        
        card.innerHTML = `
            <div class="scene-header">
                <div class="scene-title">Scene ${prompt.scene}</div>
                <div class="scene-role ${roleClass}">${prompt.role}</div>
            </div>
            <div class="scene-content">
                <div class="scene-prompt">${this.escapeHtml(prompt.prompt)}</div>
                <div class="scene-actions">
                    <div class="scene-duration">8 seconds</div>
                    <button type="button" class="copy-button" onclick="app.copyToClipboard('${this.escapeJavaScript(prompt.prompt)}', 'Scene ${prompt.scene} prompt copied!')">
                        📋 Copy Prompt
                    </button>
                </div>
            </div>
        `;
        
        return card;
    }

    displaySubtitleSuggestions(subtitles) {
        this.subtitleSuggestions.innerHTML = '';
        
        Object.entries(subtitles).forEach(([scene, subtitle]) => {
            const item = document.createElement('div');
            item.className = 'subtitle-item';
            item.innerHTML = `
                <div class="subtitle-scene">Scene ${scene}</div>
                <div class="subtitle-text">${this.escapeHtml(subtitle)}</div>
                <button type="button" class="copy-button" onclick="app.copyToClipboard('${this.escapeJavaScript(subtitle)}', 'Subtitle for scene ${scene} copied!')">
                    📋 Copy
                </button>
            `;
            this.subtitleSuggestions.appendChild(item);
        });
    }

    scrollToResults() {
        this.resultsSection.scrollIntoView({ 
            behavior: 'smooth',
            block: 'start'
        });
    }

    async copyToClipboard(text, message = 'Copied to clipboard!') {
        try {
            await navigator.clipboard.writeText(text);
            this.showToast(message);
        } catch (err) {
            // Fallback for older browsers
            const textArea = document.createElement('textarea');
            textArea.value = text;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
            this.showToast(message);
        }
    }

    copyAllPrompts() {
        const prompts = [];
        
        // Add video prompts
        const videoPromptElements = document.querySelectorAll('.scene-prompt');
        videoPromptElements.forEach((element, index) => {
            prompts.push(`=== SCENE ${index + 1} ===\n${element.textContent}`);
        });
        
        // Add audio narration
        if (this.audioNarration.textContent) {
            prompts.push(`=== AUDIO NARRATION ===\n${this.audioNarration.textContent}`);
        }
        
        // Add ElevenLabs settings
        if (this.elevenlabsSettings.textContent) {
            prompts.push(`=== ELEVENLABS SETTINGS ===\n${this.elevenlabsSettings.textContent}`);
        }
        
        const allText = prompts.join('\n\n');
        this.copyToClipboard(allText, 'All prompts copied to clipboard!');
    }

    exportJSON() {
        const data = {
            timestamp: new Date().toISOString(),
            topic: this.factTopic.value,
            scenes: parseInt(this.sceneSlider.value),
            visual_style: this.visualStyle.value,
            fact_intensity: document.querySelector('input[name="fact_intensity"]:checked')?.value,
            audio_tone: this.audioTone.value,
            continuity_lock: document.querySelector('input[name="continuity_lock"]').checked,
            subtitle_suggestions: document.querySelector('input[name="subtitle_suggestions"]').checked,
            prompts: []
        };
        
        // Collect video prompts
        const videoPromptElements = document.querySelectorAll('.scene-prompt');
        videoPromptElements.forEach((element, index) => {
            data.prompts.push({
                scene: index + 1,
                prompt: element.textContent
            });
        });
        
        // Add audio narration
        if (this.audioNarration.textContent) {
            data.audio_narration = this.audioNarration.textContent;
        }
        
        // Add ElevenLabs settings
        if (this.elevenlabsSettings.textContent) {
            data.elevenlabs_settings = this.elevenlabsSettings.textContent;
        }
        
        const jsonString = JSON.stringify(data, null, 2);
        this.copyToClipboard(jsonString, 'JSON exported to clipboard!');
    }

    showToast(message) {
        const toastMessage = this.copyToast.querySelector('.toast-message');
        toastMessage.textContent = message;
        
        this.copyToast.classList.add('show');
        
        setTimeout(() => {
            this.copyToast.classList.remove('show');
        }, 3000);
    }

    showError(message) {
        this.showToast(`❌ ${message}`);
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    escapeJavaScript(text) {
        return text.replace(/'/g, "\\'").replace(/\n/g, '\\n').replace(/\r/g, '\\r');
    }
}

// Initialize the application when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.app = new VideoPromptGenerator();
});

// Add smooth scrolling for internal links
document.addEventListener('click', (e) => {
    if (e.target.matches('a[href^="#"]')) {
        e.preventDefault();
        const target = document.querySelector(e.target.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }
});

// Add loading animation for page transitions
window.addEventListener('beforeunload', () => {
    document.body.style.opacity = '0.8';
});