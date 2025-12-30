<?php
// Validation script for AI Video Prompt Generator
// Run this to check if all required files and configurations are present

echo "AI Video Prompt Generator - Validation Check\n";
echo "============================================\n\n";

$required_files = [
    'index.php' => 'Main application interface',
    'admin.php' => 'Admin panel',
    'api.php' => 'API endpoint for OpenRouter',
    'config.php' => 'Configuration management',
    'auth.php' => 'Authentication system',
    'style.css' => 'Responsive CSS styles',
    'app.js' => 'Client-side JavaScript',
    'vercel.json' => 'Vercel deployment configuration',
    'resources/hero-ai-video-generation.png' => 'Hero image'
];

$all_good = true;

foreach ($required_files as $file => $description) {
    if (file_exists($file)) {
        echo "✅ $file - $description\n";
    } else {
        echo "❌ $file - $description (MISSING)\n";
        $all_good = false;
    }
}

echo "\nConfiguration Check:\n";
echo "====================\n";

// Check PHP version
if (version_compare(PHP_VERSION, '7.4.0', '>=')) {
    echo "✅ PHP Version: " . PHP_VERSION . " (Compatible)\n";
} else {
    echo "❌ PHP Version: " . PHP_VERSION . " (Requires 7.4+)\n";
    $all_good = false;
}

// Check required PHP extensions
$required_extensions = ['curl', 'json', 'session'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ PHP $ext extension: Available\n";
    } else {
        echo "❌ PHP $ext extension: Missing\n";
        $all_good = false;
    }
}

// Test configuration loading
try {
    require_once 'config.php';
    $config = getConfig();
    echo "✅ Configuration system: Working\n";
    
    // Check default settings
    $defaults = [
        'ai_model' => 'claude-3.5-sonnet',
        'continuity_lock_default' => true,
        'subtitle_suggestions_default' => true
    ];
    
    foreach ($defaults as $key => $expected) {
        $actual = $config->get($key);
        if ($actual === $expected) {
            echo "✅ Default $key: $actual\n";
        } else {
            echo "⚠️  Default $key: $actual (Expected: $expected)\n";
        }
    }
    
} catch (Exception $e) {
    echo "❌ Configuration system: Error - " . $e->getMessage() . "\n";
    $all_good = false;
}

echo "\nFile Permissions Check:\n";
echo "========================\n";

// Check write permissions for settings
if (is_writable('.')) {
    echo "✅ Directory permissions: Writable (settings can be saved)\n";
} else {
    echo "⚠️  Directory permissions: Read-only (settings won't persist)\n";
}

// Check if settings.json exists or can be created
if (file_exists('settings.json')) {
    echo "✅ Settings file: Exists\n";
} else {
    echo "ℹ️  Settings file: Will be created on first save\n";
}

echo "\nDeployment Readiness:\n";
echo "=====================\n";

if ($all_good) {
    echo "✅ All systems ready for deployment!\n";
    echo "\nNext steps:\n";
    echo "1. Deploy to Vercel: vercel --prod\n";
    echo "2. Access admin panel: YOUR_URL/admin\n";
    echo "3. Configure OpenRouter API key\n";
    echo "4. Start generating prompts!\n";
} else {
    echo "❌ Issues found. Please fix before deploying.\n";
}

echo "\nSystem Information:\n";
echo "===================\n";
echo "PHP Version: " . PHP_VERSION . "\n";
echo "Operating System: " . PHP_OS . "\n";
echo "Server Software: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "\n";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "\n";
?>