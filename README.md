# AI Video Prompt Generator

A professional mobile-first web application for generating AI prompts for short-form vertical videos. Built with PHP, HTML, CSS, and JavaScript, optimized for Vercel deployment.

## Features

### Core Functionality
- **Sequential Video Prompts**: Generate 1-10 video prompts (8 seconds each)
- **Audio Narration**: Single unified script matching total duration
- **Scene Role Logic**: Automatic Hook → Development → Conclusion mapping
- **Multiple Visual Styles**: Realistic Documentary, Cinematic, Calm Educational, Dramatic Atmospheric
- **Fact Intensity Levels**: Light, Medium, Strong content options
- **Subtitle Suggestions**: Optional subtitle generation per scene

### Technical Features
- **Mobile-First Design**: Optimized for touch interfaces
- **OpenRouter Integration**: Supports Claude 3.5 Sonnet and GPT-4.1
- **Admin Panel**: API key management and default settings
- **Real-time Feedback**: Dynamic duration calculation and scene info
- **Copy Functionality**: One-click copying for all prompt sections
- **JSON Export**: Structured data export for automation

## Quick Start

### Prerequisites
- OpenRouter API key (get one at [openrouter.ai/keys](https://openrouter.ai/keys))
- Vercel account for deployment

### Deployment

1. **Clone or download** this application
2. **Deploy to Vercel**:
   ```bash
   vercel --prod
   ```
3. **Access Admin Panel**:
   - Visit your deployed URL + `/admin`
   - Default password: `admin123`
   - Configure your OpenRouter API key
4. **Start Generating**: Return to the main app and create prompts

### Local Development

```bash
# Start PHP development server
php -S localhost:8000

# Open in browser
open http://localhost:8000
```

## Configuration

### Admin Panel Settings

1. **API Configuration**:
   - OpenRouter API Key (required)
   - AI Model Selection (Claude 3.5 Sonnet or GPT-4.1)
   - Test API connection

2. **Default Settings**:
   - Continuity Lock (enabled by default)
   - Subtitle Suggestions (enabled by default)

3. **Security**:
   - Change default admin password in `config.php`
   - Update `admin_password` value

### Environment Variables

For local development, create a `.env` file:
```
OPENROUTER_API_KEY=your_api_key_here
ADMIN_PASSWORD=your_secure_password
```

## Usage Guide

### Creating Prompts

1. **Enter Fact Topic**: Type your educational or factual topic
2. **Select Scenes**: Choose 1-10 scenes (each = 8 seconds)
3. **Visual Style**: Pick from 4 cinematic styles
4. **Fact Intensity**: Select content depth level
5. **Audio Tone**: Choose narration style
6. **Toggle Options**: Enable/disable continuity and subtitles
7. **Generate**: Click to create prompts

### Output Format

The application generates:

```
=== VIDEO PROMPTS ===
SCENE 1 (8 seconds – HOOK):
[Visual prompt for attention-grabbing opening]

SCENE 2 (8 seconds – DEVELOPMENT):
[Visual prompt for content exploration]

SCENE N (8 seconds – CONCLUSION):
[Visual prompt for strong closing]

=== AUDIO NARRATION (~TOTAL seconds) ===
[Single continuous script]

=== ELEVENLABS AUDIO SETTINGS ===
Language: English
Tone: [Selected tone]
Speed: Medium
Emotion: Neutral / Curious
No background music
No sound effects

=== SUBTITLE SUGGESTIONS ===
Scene 1: [Subtitle text]
Scene 2: [Subtitle text]
...
```

### Copy and Export Options

- **Individual Copy**: Each section has its own copy button
- **Copy All**: Export all prompts in one text block
- **JSON Export**: Structured data for automation workflows

## File Structure

```
ai-video-prompt-generator/
├── index.php              # Main application interface
├── admin.php              # Admin panel for configuration
├── api.php                # OpenRouter API integration
├── config.php             # Configuration management
├── auth.php               # Authentication system
├── style.css              # Complete responsive CSS
├── app.js                 # Client-side JavaScript
├── vercel.json            # Vercel deployment config
├── resources/             # Images and assets
│   └── hero-ai-video-generation.png
└── README.md              # This file
```

## Scene Role Logic

The application automatically assigns scene roles based on the total number of scenes:

- **1 Scene**: Hook (complete story in one scene)
- **2 Scenes**: Hook → Conclusion
- **3+ Scenes**: Hook → Development (N-2 scenes) → Conclusion

### Scene Types

**Hook Scene**: Attention-grabbing opening that establishes context and draws viewers in

**Development Scenes**: Exploration, explanation, and expansion of the topic with visual details

**Conclusion Scene**: Strong closing image that provides a sense of completion and resolution

## API Integration

The application uses OpenRouter to support multiple AI models:

### Supported Models
- **Claude 3.5 Sonnet** (default): Balanced performance and cost
- **GPT-4.1**: Higher quality output, higher cost

### Request Format
```json
{
  "model": "claude-3.5-sonnet",
  "messages": [
    {
      "role": "system",
      "content": "[System prompt with rules]"
    },
    {
      "role": "user", 
      "content": "[Dynamic user prompt with form data]"
    }
  ],
  "max_tokens": 4000,
  "temperature": 0.7
}
```

## Mobile Optimization

The application is built mobile-first with:

- Touch-friendly controls (44px minimum touch targets)
- Sticky generate button for easy access
- Horizontal scrolling for scene cards
- Optimized typography and spacing
- Swipe-friendly interface elements

## Security Considerations

1. **Change Default Password**: Update `admin_password` in `config.php`
2. **API Key Storage**: Keys are stored server-side, never exposed to client
3. **CSRF Protection**: All admin actions include CSRF tokens
4. **Input Validation**: Server-side validation of all user inputs
5. **Session Management**: Secure session handling for admin access

## Performance Optimizations

- **CSS/JS**: Minified and optimized for fast loading
- **Images**: Compressed hero image and responsive sizing
- **API Calls**: Efficient OpenRouter integration with timeout handling
- **Caching**: Client-side caching for better UX
- **Progressive Enhancement**: Works without JavaScript for basic functionality

## Troubleshooting

### Common Issues

**API Connection Failed**:
- Verify OpenRouter API key is correct
- Check API key has sufficient credits
- Test connection in admin panel

**Generation Timeout**:
- Reduce number of scenes (try 3-5 scenes)
- Check network connection
- API may be experiencing delays

**Admin Access Denied**:
- Default password is `admin123`
- Change password in production
- Clear browser cookies if issues persist

### Support

For technical issues:
1. Check browser console for errors
2. Verify API key configuration
3. Test with simple prompts first
4. Check OpenRouter status page

## License

This project is provided as-is for educational and commercial use. Please ensure compliance with OpenRouter's terms of service and API usage guidelines.

## Contributing

This is a complete production-ready application. For modifications:

1. Test changes locally first
2. Update version numbers
3. Document any new features
4. Ensure mobile compatibility
5. Test admin panel functionality

---

**Built with ❤️ for content creators and video professionals**