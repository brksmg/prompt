# AI Video Prompt Generator - Project Outline

## File Structure

### Core Application Files
- **index.php** - Main application interface with form and results display
- **admin.php** - Admin panel for API configuration and settings
- **api.php** - Backend API endpoint for OpenRouter integration
- **config.php** - Configuration management and settings storage
- **auth.php** - Simple password authentication for admin panel

### Frontend Assets
- **style.css** - Complete responsive CSS with mobile-first design
- **app.js** - Client-side JavaScript for interactions and API calls
- **resources/** - Image assets and media files
  - hero-ai-video-generation.png - Main hero image
  - cinematic-bg.jpg - Background textures
  - icons/ - UI icons and graphics

### Configuration Files
- **settings.json** - Server-side settings storage (file-based)
- **vercel.json** - Vercel deployment configuration
- **.env** - Environment variables (for local development)

## Page Structure

### Index.php - Main Application
1. **Header Section**
   - App title and branding
   - Hero image with cinematic composition
   - Total duration display and scene counter

2. **Input Form Section**
   - Fact topic text input
   - Scene number slider (1-10)
   - Visual style dropdown with previews
   - Fact intensity radio buttons
   - Audio tone selection
   - Toggle switches for continuity and subtitles
   - Generate button (sticky on mobile)

3. **Results Display Section**
   - Scene-by-scene video prompts
   - Audio narration script
   - ElevenLabs configuration block
   - Subtitle suggestions (if enabled)
   - Copy buttons for each section
   - JSON export option

4. **Footer**
   - Copyright and app information

### Admin.php - Admin Panel
1. **Login Section**
   - Password protection form
   - Error handling for invalid access

2. **API Configuration**
   - OpenRouter API key input
   - AI model selection dropdown
   - Test connection button

3. **Default Settings**
   - Global toggle defaults
   - Save configuration button
   - Status indicators

4. **Settings Management**
   - Import/export settings
   - Reset to defaults option

## Backend Logic

### API Integration (api.php)
- OpenRouter API client
- Request formatting for AI prompts
- Response parsing and validation
- Error handling and retry logic
- Rate limiting and quota management

### Configuration Management (config.php)
- File-based settings storage
- Environment variable handling
- Default value management
- Settings validation

### Authentication (auth.php)
- Simple password-based access
- Session management
- CSRF protection
- Admin access verification

## Key Features Implementation

### Scene Role Logic
- Automatic scene role assignment based on scene count
- Hook scene for first scene
- Development scenes for middle content
- Conclusion scene for final scene

### Prompt Generation
- Structured AI system prompt (hardcoded)
- Dynamic user prompt based on form inputs
- Strict output format enforcement
- Quality validation and sanitization

### Mobile Optimizations
- Touch-friendly interface elements
- Responsive form controls
- Sticky navigation elements
- Optimized typography and spacing
- Horizontal scrolling for content cards

### Copy Functionality
- One-click copy for all prompt sections
- Visual feedback for successful copies
- Mobile clipboard integration
- Bulk copy options

## Deployment Configuration

### Vercel Setup
- Serverless function configuration
- Environment variable handling
- Static asset optimization
- PHP runtime setup

### Performance Optimizations
- CSS and JS minification
- Image optimization
- Lazy loading for non-critical assets
- Progressive enhancement

### Error Handling
- Comprehensive error messages
- Fallback states for API failures
- User-friendly error reporting
- Logging for debugging