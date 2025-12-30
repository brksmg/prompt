<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - AI Video Prompt Generator</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    require_once 'config.php';
    require_once 'auth.php';
    
    $config = getConfig();
    $error = '';
    $success = '';
    
    // Handle login
    if (isset($_POST['login'])) {
        if (Auth::login($_POST['password'] ?? '')) {
            header('Location: admin.php');
            exit;
        } else {
            $error = 'Invalid password. Please try again.';
        }
    }
    
    // Handle logout
    if (isset($_POST['logout'])) {
        Auth::logout();
        header('Location: admin.php');
        exit;
    }
    
    // Handle settings update
    if (isAdmin() && isset($_POST['update_settings'])) {
        if (!Auth::validateCSRFToken($_POST['csrf_token'] ?? '')) {
            $error = 'Invalid request. Please try again.';
        } else {
            $settings = [
                'openrouter_api_key' => trim($_POST['openrouter_api_key'] ?? ''),
                'ai_model' => $_POST['ai_model'] ?? 'claude-3.5-sonnet',
                'continuity_lock_default' => isset($_POST['continuity_lock_default']),
                'subtitle_suggestions_default' => isset($_POST['subtitle_suggestions_default'])
            ];
            
            $config->setMultiple($settings);
            $success = 'Settings updated successfully!';
        }
    }
    
    // Handle API test
    $api_test_result = '';
    if (isAdmin() && isset($_POST['test_api'])) {
        $api_key = trim($_POST['openrouter_api_key'] ?? $config->get('openrouter_api_key'));
        if (!empty($api_key)) {
            $test_result = testOpenRouterConnection($api_key);
            if ($test_result['success']) {
                $api_test_result = '<div class="api-test-success">✅ API connection successful!</div>';
            } else {
                $api_test_result = '<div class="api-test-error">❌ API connection failed: ' . htmlspecialchars($test_result['error']) . '</div>';
            }
        } else {
            $api_test_result = '<div class="api-test-error">❌ Please enter an API key to test.</div>';
        }
    }
    
    function testOpenRouterConnection($api_key) {
        $ch = curl_init('https://openrouter.ai/api/v1/models');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $api_key,
                'Content-Type: application/json'
            ],
            CURLOPT_TIMEOUT => 10
        ]);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($response === false) {
            return ['success' => false, 'error' => 'Connection failed'];
        }
        
        if ($http_code === 200) {
            return ['success' => true];
        } else {
            $error_data = json_decode($response, true);
            $error_msg = $error_data['error']['message'] ?? 'Authentication failed';
            return ['success' => false, 'error' => $error_msg];
        }
    }
    ?>

    <div class="admin-container">
        <?php if (!isAdmin()): ?>
            <!-- Login Form -->
            <div class="admin-login">
                <div class="login-header">
                    <h1 class="admin-title">Admin Panel</h1>
                    <p class="admin-subtitle">Configure API settings and defaults</p>
                </div>
                
                <?php if ($error): ?>
                    <div class="admin-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST" class="login-form">
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-input" 
                            required
                            placeholder="Enter admin password"
                        >
                    </div>
                    <button type="submit" name="login" class="admin-button admin-button-primary">
                        Login
                    </button>
                </form>
                
                <div class="login-info">
                    <p><strong>Default Password:</strong> admin123</p>
                    <p>Please change this in production for security.</p>
                </div>
            </div>
        
        <?php else: ?>
            <!-- Admin Dashboard -->
            <div class="admin-dashboard">
                <div class="admin-header">
                    <h1 class="admin-title">Admin Panel</h1>
                    <form method="POST" class="logout-form">
                        <input type="hidden" name="csrf_token" value="<?php echo Auth::getCSRFToken(); ?>">
                        <button type="submit" name="logout" class="admin-button admin-button-secondary">
                            Logout
                        </button>
                    </form>
                </div>
                
                <?php if ($error): ?>
                    <div class="admin-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="admin-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <form method="POST" class="admin-settings-form">
                    <input type="hidden" name="csrf_token" value="<?php echo Auth::getCSRFToken(); ?>">
                    
                    <!-- API Configuration -->
                    <div class="settings-section">
                        <h2 class="settings-section-title">API Configuration</h2>
                        
                        <div class="form-group">
                            <label for="openrouter_api_key" class="form-label">
                                OpenRouter API Key
                                <span class="field-required">*</span>
                            </label>
                            <input 
                                type="password" 
                                id="openrouter_api_key" 
                                name="openrouter_api_key" 
                                class="form-input" 
                                value="<?php echo htmlspecialchars($config->get('openrouter_api_key')); ?>"
                                placeholder="sk-or-..."
                            >
                            <div class="field-description">
                                Get your API key from <a href="https://openrouter.ai/keys" target="_blank">OpenRouter</a>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="ai_model" class="form-label">AI Model</label>
                            <select id="ai_model" name="ai_model" class="form-select">
                                <option value="claude-3.5-sonnet" <?php echo $config->get('ai_model') === 'claude-3.5-sonnet' ? 'selected' : ''; ?>>
                                    Claude 3.5 Sonnet (Default)
                                </option>
                                <option value="gpt-4.1" <?php echo $config->get('ai_model') === 'gpt-4.1' ? 'selected' : ''; ?>>
                                    GPT-4.1
                                </option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" name="test_api" class="admin-button admin-button-secondary">
                                Test API Connection
                            </button>
                            <?php echo $api_test_result; ?>
                        </div>
                    </div>
                    
                    <!-- Default Settings -->
                    <div class="settings-section">
                        <h2 class="settings-section-title">Default Settings</h2>
                        
                        <div class="form-group">
                            <label class="toggle-option">
                                <input 
                                    type="checkbox" 
                                    name="continuity_lock_default" 
                                    <?php echo $config->get('continuity_lock_default') ? 'checked' : ''; ?>
                                >
                                <span class="toggle-slider"></span>
                                <div class="toggle-content">
                                    <div class="toggle-title">Continuity Lock Default</div>
                                    <div class="toggle-description">Enable continuity lock by default for new sessions</div>
                                </div>
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label class="toggle-option">
                                <input 
                                    type="checkbox" 
                                    name="subtitle_suggestions_default" 
                                    <?php echo $config->get('subtitle_suggestions_default') ? 'checked' : ''; ?>
                                >
                                <span class="toggle-slider"></span>
                                <div class="toggle-content">
                                    <div class="toggle-title">Subtitle Suggestions Default</div>
                                    <div class="toggle-description">Enable subtitle suggestions by default for new sessions</div>
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Security Note -->
                    <div class="settings-section">
                        <h2 class="settings-section-title">Security</h2>
                        <div class="security-note">
                            <p><strong>Important:</strong> Please change the default admin password in production.</p>
                            <p>To change the password, edit the <code>admin_password</code> value in the config file.</p>
                        </div>
                    </div>
                    
                    <div class="settings-actions">
                        <button type="submit" name="update_settings" class="admin-button admin-button-primary">
                            Save Settings
                        </button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>