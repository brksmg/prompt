# Deployment Guide - AI Video Prompt Generator

## Quick Deployment Steps

### Method 1: Vercel Deployment (Recommended)

1. **Install Vercel CLI** (if not already installed):
   ```bash
   npm i -g vercel
   ```

2. **Deploy to Vercel**:
   ```bash
   cd /path/to/your/project
   vercel --prod
   ```

3. **Configure Environment**:
   - Go to Vercel dashboard → Your project → Settings → Environment Variables
   - Add `OPENROUTER_API_KEY` (optional, can also set in admin panel)

4. **Access Your Application**:
   - Main app: `https://your-app.vercel.app`
   - Admin panel: `https://your-app.vercel.app/admin`
   - Default admin password: `admin123`

### Method 2: Manual Server Setup

1. **Upload Files** to your web server:
   - All PHP files to web root
   - CSS, JS, and resources to same directory
   - Ensure `resources/` directory exists

2. **Set Permissions**:
   ```bash
   chmod 755 *.php
   chmod 644 *.css *.js *.json
   chmod -R 755 resources/
   ```

3. **Configure PHP**:
   - PHP 7.4+ required
   - cURL extension enabled
   - JSON extension enabled
   - Session support enabled

4. **Update Configuration**:
   - Edit `config.php` to change default admin password
   - Set OpenRouter API key via admin panel

## Post-Deployment Setup

### 1. Admin Panel Configuration

1. **Login to Admin Panel**:
   - URL: `https://your-app.vercel.app/admin`
   - Password: `admin123`

2. **Configure API Key**:
   - Get API key from [OpenRouter](https://openrouter.ai/keys)
   - Enter in "OpenRouter API Key" field
   - Click "Test API Connection"

3. **Set Defaults** (optional):
   - Choose default AI model
   - Set Continuity Lock default
   - Set Subtitle Suggestions default

4. **Save Settings**

### 2. Security Hardening

**IMPORTANT**: Change the default admin password!

1. **Edit `config.php`**:
   ```php
   'admin_password' => 'your_secure_password_here', // Change this!
   ```

2. **Redeploy** after changing password

3. **Optional**: Set custom app name:
   ```php
   'app_name' => 'Your Custom App Name'
   ```

### 3. Testing the Application

1. **Basic Functionality Test**:
   - Enter a fact topic (e.g., "How bees make honey")
   - Select 3 scenes
   - Choose "Realistic Documentary" style
   - Select "Medium" fact intensity
   - Choose "Neutral" audio tone
   - Click "Generate"

2. **Expected Results**:
   - 3 video prompts (Hook, Development, Conclusion)
   - 1 audio narration script (~24 seconds)
   - ElevenLabs configuration settings
   - Subtitle suggestions (if enabled)

## File Structure After Deployment

```
/your-web-root/
├── index.php                    # Main application
├── admin.php                    # Admin panel
├── api.php                      # API endpoint
├── config.php                   # Configuration
├── auth.php                     # Authentication
├── style.css                    # Styles
├── app.js                       # JavaScript
├── vercel.json                  # Vercel config
├── settings.json                # Settings (created automatically)
├── resources/
│   └── hero-ai-video-generation.png
└── README.md                    # Documentation
```

## Troubleshooting

### Common Issues

**1. "API Connection Failed"**
- Verify API key is correct
- Check OpenRouter account has credits
- Test connection in admin panel

**2. "Permission Denied" in Admin**
- Clear browser cookies
- Default password is `admin123`
- Check if settings.json is writable

**3. "File Not Found" errors**
- Verify all files uploaded correctly
- Check file permissions
- Ensure .htaccess allows PHP execution

**4. "Generation Timeout"**
- Reduce number of scenes (try 3-5)
- Check network connection
- API may be experiencing delays

### Debug Mode

Enable PHP error reporting for debugging:
```php
// Add to top of config.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## Performance Tips

1. **CDN Integration**: Use a CDN for static assets (CSS, JS, images)
2. **Caching**: Enable browser caching for static files
3. **Compression**: Enable gzip compression on server
4. **Images**: Hero image is optimized, ensure future images are compressed

## Monitoring

### Key Metrics to Track
- API response times
- Error rates
- User engagement
- Generation success rates

### Health Check Endpoint
Access `https://your-app.vercel.app` to verify the application is running.

## Backup and Recovery

### Settings Backup
- `settings.json` contains all admin configurations
- Back up this file regularly
- Contains API keys (encrypted in transit)

### Code Backup
- Keep local copy of all files
- Use version control (Git)
- Tag stable releases

## Scaling Considerations

### High Traffic Scenarios
- Vercel auto-scales serverless functions
- Consider rate limiting for API calls
- Monitor OpenRouter usage quotas

### Multiple Users
- Each user gets independent session
- Admin panel is single-user
- Consider implementing multi-user support for teams

## Support and Maintenance

### Regular Tasks
- Monitor API usage and costs
- Update dependencies (check for PHP updates)
- Review error logs
- Test with new AI models

### Updates
- Follow OpenRouter API changes
- Update AI models when new versions available
- Keep dependencies current
- Test thoroughly before production updates

---

**Deployment Complete!** Your AI Video Prompt Generator is ready to use.