# AI Prompt Generator - Interaction Design

## Core User Flow

### Main Application Interface
1. **Header Section**: App title with cinematic icon, total duration display
2. **Input Form**: 
   - Fact Topic (text input with placeholder examples)
   - Number of Scenes (slider 1-10 with visual feedback)
   - Visual Style (dropdown with preview descriptions)
   - Fact Intensity (radio buttons with intensity levels)
   - Audio Tone (select dropdown)
   - Toggle switches for Continuity Lock and Subtitle Mode
3. **Real-time Feedback**: 
   - Scene count updates total duration (scenes × 8 seconds)
   - Visual previews of selected styles
4. **Generate Button**: Large, prominent button with loading states

### Results Display
1. **Scene-by-Scene Output**:
   - Collapsible scene cards with role labels (Hook, Development, Conclusion)
   - Copy buttons for individual video prompts
   - Subtitle suggestions (if enabled)
2. **Audio Section**:
   - Full narration script with duration label
   - Copy button for audio prompt
   - ElevenLabs configuration block
3. **Export Options**:
   - Copy all prompts button
   - JSON export toggle

### Admin Panel
1. **Password Protection**: Simple password entry
2. **API Configuration**:
   - OpenRouter API key input (masked)
   - AI model selection dropdown
3. **Default Settings**:
   - Toggle switches for global defaults
   - Save configuration button
4. **Status Indicators**: API connection test, settings saved confirmation

## Interactive Components

### Scene Slider
- Range input (1-10) with visual scene indicators
- Real-time duration calculation
- Scene role preview (Hook, Development, Conclusion)

### Style Previews
- Visual style dropdown with thumbnail previews
- Hover descriptions for each style
- Fact intensity with example facts

### Copy Functionality
- One-click copy buttons for all prompt sections
- Visual feedback on successful copy
- Mobile-optimized touch targets

### Loading States
- Generate button shows processing animation
- Progressive result display
- Error handling with retry options

## Mobile Optimizations
- Sticky generate button at bottom
- Large touch-friendly form controls
- Horizontal scrolling for scene cards
- Collapsible sections to manage screen space
- Swipe gestures for navigation