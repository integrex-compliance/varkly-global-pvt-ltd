<?php
session_start();
$recaptchaHelperPath = __DIR__ . '/include/recaptcha_helper.php';
if (file_exists($recaptchaHelperPath)) {
    require_once $recaptchaHelperPath;
}
$recaptchaFrontend = function_exists('aitf_get_recaptcha_frontend_config') ? aitf_get_recaptcha_frontend_config() : [
    'enabled' => false,
    'version' => 'v2_checkbox',
    'site_key' => '6LesEtlsAAAAANCPXY9V5jFkOKv7Gd4YN6WLkYVt',
    'action' => 'submit',
    'theme' => 'light'
];
$recaptchaBypass = function_exists('aitf_should_bypass_recaptcha') ? aitf_should_bypass_recaptcha() : false;
$recaptchaFrontendEnabled = !empty($recaptchaFrontend['enabled']) && !$recaptchaBypass && trim((string)$recaptchaFrontend['site_key']) !== '';
$recaptchaVersion = (string)($recaptchaFrontend['version'] ?? 'v2_checkbox');
$recaptchaSiteKey = (string)($recaptchaFrontend['site_key'] ?? '');
$recaptchaTheme = (string)($recaptchaFrontend['theme'] ?? 'light');
$recaptchaAction = (string)($recaptchaFrontend['action'] ?? 'submit');
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <?php include './headsource.php'; ?>
        <title>Varkly - Sign In</title>
        <!-- Font Awesome for icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <?php if ($recaptchaFrontendEnabled && $recaptchaVersion === 'v2_checkbox'): ?>
            <script src="https://www.google.com/recaptcha/api.js?onload=aitfRecaptchaOnload&render=explicit" async defer></script>
        <?php elseif ($recaptchaFrontendEnabled && $recaptchaVersion === 'v3'): ?>
            <script src="https://www.google.com/recaptcha/api.js?render=<?php echo htmlspecialchars($recaptchaSiteKey, ENT_QUOTES, 'UTF-8'); ?>" async defer></script>
        <?php endif; ?>
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
            
            :root {
                --primary-color: #000000;
                --secondary-color: #1a1a1a;
                --accent-color: #333333;
                --light-color: #f0f0f0;
                --text-light: #ffffff;
                --text-dark: #000000;
                --text-muted: #666666;
                --border-color: #e0e0e0;
                --border-radius: 8px;
                --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
                --transition: all 0.3s ease;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Poppins', sans-serif;
            }

            body {
                background: #ffffff;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                margin: 0;
                padding: 0;
                color: var(--text-dark);
                font-family: 'Inter', sans-serif;
            }
            
            .page-wrapper {
                flex: 1;
                display: flex;
                flex-direction: column;
                min-height: 100vh;
                width: 100%;
            }
            
            .main-content {
                flex: 1;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
                width: 100%;
            }

            .login-container {
                display: flex;
                max-width: 1000px;
                width: 100%;
                background: #ffffff;
                border: 1px solid var(--border-color);
                border-radius: var(--border-radius);
                box-shadow: var(--box-shadow);
                overflow: hidden;
                position: relative;
                z-index: 1;
            }

            .login-illustration {
                flex: 1;
                background: #f8f8f8;
                padding: 60px 40px;
                color: var(--text-dark);
                display: flex;
                flex-direction: column;
                justify-content: center;
                position: relative;
                overflow: hidden;
                border-right: 1px solid var(--border-color);
            }

            .login-illustration::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(45deg, rgba(0,0,0,0.02) 0%, transparent 100%);
                z-index: 0;
            }

            .illustration-content {
                position: relative;
                z-index: 2;
                text-align: center;
            }

            .illustration-content h1 {
                font-size: 2.2rem;
                margin-bottom: 20px;
                font-weight: 700;
                color: var(--text-dark);
                position: relative;
                z-index: 1;
            }

            .illustration-content p {
                color: var(--text-muted);
                line-height: 1.6;
                margin-bottom: 30px;
                position: relative;
                z-index: 1;
                max-width: 90%;
            }

            .login-illustration img {
                display: none;
            }

            .login-form-container {
                flex: 1;
                padding: 60px 50px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                background: #ffffff;
                width: 100%;
            }
            
            .login-selection-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            }
            
            .login-selection-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: var(--text-primary);
            }

            .login-header {
                text-align: center;
                margin-bottom: 40px;
                width: 100%;
                max-width: 400px;
            }

            .login-header h2 {
                font-size: 1.8rem;
                color: var(--text-dark);
                margin-bottom: 10px;
                font-weight: 700;
                letter-spacing: -0.5px;
            }

            .login-header p {
                color: var(--text-muted);
                font-size: 0.95rem;
                margin-top: 5px;
            }
            
            .login-selection-title i {
                margin-right: 12px;
                color: var(--text-primary);
            }

            .login-selection-subtitle {
                font-size: 15px;
                color: var(--text-secondary);
                text-align: center;
                margin-bottom: 30px;
                line-height: 1.6;
                max-width: 360px;
                margin-left: auto;
                margin-right: auto;
            }

            .auth-tabs {
                display: flex;
                background: #f5f5f5;
                border-radius: 8px;
                padding: 6px;
                margin: 0 auto 30px auto;
                position: relative;
                border: 1px solid var(--border-color);
                max-width: 400px;
                width: 100%;
            }

            .tab-btn {
                flex: 1;
                padding: 10px 16px;
                border: none;
                background: transparent;
                font-size: 0.9rem;
                font-weight: 500;
                color: var(--text-muted);
                cursor: pointer;
                border-radius: 4px;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                z-index: 2;
            }

            .tab-btn i {
                font-size: 1.1rem;
            }

            .tab-btn.active {
                color: var(--text-dark);
                background: #ffffff;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
                font-weight: 600;
            }

            .tab-indicator {
                display: none;
            }
            
            .login-tab-btn i {
                font-size: 16px;
                transition: var(--transition);
            }

            .login-tab-btn:hover {
                background: var(--hover-bg);
                transform: translateY(-2px);
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            }

            .login-tab-btn.active {
                background: var(--active-bg);
                color: #ffffff;
                border-color: var(--active-bg);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }
            
            .login-tab-btn.active i {
                color: #ffffff;
            }

            .login-panels {
                margin-top: 8px;
            }

            .login-panel {
                display: none;
                animation: fadeIn 0.3s ease;
            }

            .login-panel.active {
                display: block;
            }

            .login-panel form {
                max-width: 360px;
                margin: 0 auto;
            }

            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }

            .input-group {
                position: relative;
                margin-bottom: 24px;
            }
            
            .input-with-icon i {
                position: absolute;
                left: 15px;
                top: 50%;
                transform: translateY(-50%);
                color: var(--text-muted);
                font-size: 1rem;
                z-index: 2;
                width: 20px;
                text-align: center;
            }

            .form-control {
                width: 100%;
                padding: 12px 15px 12px 45px;
                border: 1px solid var(--border-color);
                border-radius: var(--border-radius);
                font-size: 0.95rem;
                transition: var(--transition);
                height: 48px;
                background-color: #f9f9f9;
                box-sizing: border-box;
                display: block;
            }

            .login-panel input[type="email"]:focus {
                outline: none;
                border-color: var(--text-primary);
                box-shadow: 0 0 0 2px rgba(33, 37, 41, 0.1);
            }

            .password-toggle:hover {
                background-color: rgba(0, 0, 0, 0.05);
            }
            
            .password-toggle:active {
                background-color: rgba(0, 0, 0, 0.1);
            }

            .btn {
                display: inline-block;
                font-weight: 600;
                text-align: center;
                white-space: nowrap;
                vertical-align: middle;
                user-select: none;
                border: 2px solid transparent;
                padding: 12px 24px;
                font-size: 1rem;
                line-height: 1.5;
                border-radius: 10px;
                transition: var(--transition);
                cursor: pointer;
                position: relative;
                overflow: hidden;
                z-index: 1;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .btn-primary {
                background: var(--text-dark);
                color: white;
                border-color: var(--text-dark);
                font-weight: 500;
                height: 48px;
                padding: 0 24px;
                transition: all 0.2s ease;
            }

            .btn-primary:hover:not(:disabled) {
                background: #333333;
                border-color: #333333;
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }

            .btn-primary:disabled {
                background: #cccccc;
                border-color: #cccccc;
                color: #666666;
                cursor: not-allowed;
                opacity: 0.6;
                transform: none;
                box-shadow: none;
            }

            .btn i {
                margin-right: 8px;
                font-size: 0.9em;
            }

            .btn-block {
                display: block;
                width: 100%;
            }

            .login-panel input[type="submit"]:hover {
                background: transparent;
                color: var(--text-primary);
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }

            .login-panel input[type="submit"]:active {
                transform: translateY(0);
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            }

            .login-loading-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(15, 23, 42, 0.82);
                display: none;
                align-items: center;
                justify-content: center;
                z-index: 99999;
            }

            .login-loading-box {
                background: #0b1220;
                border-radius: 16px;
                padding: 22px 26px 18px;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
                max-width: 320px;
                width: 90%;
                text-align: center;
                border: 1px solid rgba(148, 163, 184, 0.4);
            }

            .login-loading-spinner {
                width: 42px;
                height: 42px;
                border-radius: 50%;
                border: 3px solid rgba(148, 163, 184, 0.5);
                border-top-color: #38bdf8;
                border-right-color: #4f46e5;
                animation: login-spin 0.9s linear infinite;
                margin: 0 auto 14px;
            }

            .login-loading-title {
                color: #e5e7eb;
                font-size: 15px;
                font-weight: 600;
                margin-bottom: 4px;
            }

            .login-loading-subtitle {
                color: #9ca3af;
                font-size: 12px;
            }

            @keyframes login-spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }

            .form-group {
                margin-bottom: 25px;
                text-align: left;
                width: 100%;
                max-width: 400px;
                margin-left: auto;
                margin-right: auto;
            }

            label {
                display: block;
                margin-bottom: 8px;
                font-weight: 500;
                color: var(--text-dark);
                font-size: 0.95rem;
                text-align: left;
                width: 100%;
            }

            .forgot-password {
                display: inline-block;
                color: var(--text-muted);
                text-decoration: none;
                font-size: 0.85rem;
                font-weight: 500;
                transition: var(--transition);
                margin-top: 15px;
                position: relative;
            }

            .forgot-password:hover {
                color: var(--text-dark);
                text-decoration: none;
            }

            .divider {
                display: flex;
                align-items: center;
                text-align: center;
                margin: 24px 0;
                color: var(--text-muted);
                font-size: 0.85rem;
                font-weight: 400;
            }

            .divider::before,
            .divider::after {
                content: '';
                flex: 1;
                border-bottom: 1px solid var(--border-color);
                opacity: 0.7;
            }

            .divider::before {
                margin-right: 15px;
            }

            .divider::after {
                margin-left: 15px;
            }

            footer {
                width: 100%;
                margin-top: auto;
            }
            
            .form-footer {
                text-align: center;
                margin-top: 25px;
                color: var(--text-muted);
                font-size: 0.9rem;
                width: 100%;
                max-width: 400px;
                margin-left: auto;
                margin-right: auto;
            }

            .login-form {
                width: 100%;
                max-width: 400px;
                margin: 0 auto;
                display: flex;
                flex-direction: column;
                align-items: center;
            }
            
            .login-error-alert {
                background-color: #fef2f2;
                border: 1px solid #fecaca;
                border-left: 4px solid #ef4444;
                color: #b91c1c;
                padding: 16px;
                border-radius: 8px;
                margin: 0 auto 25px;
                width: 100%;
                max-width: 400px;
                display: flex;
                align-items: flex-start;
                gap: 12px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
                animation: fadeIn 0.3s ease-out;
            }
            
            .alert-icon {
                font-size: 20px;
                color: #ef4444;
                margin-top: 2px;
            }
            
            .alert-content h4 {
                margin: 0 0 4px 0;
                font-size: 15px;
                font-weight: 600;
            }
            
            .alert-content p {
                margin: 0;
                font-size: 14px;
                line-height: 1.4;
                color: #7f1d1d;
            }
            
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(-10px); }
                to { opacity: 1; transform: translateY(0); }
            }

            @media (max-width: 768px) {
                .login-container {
                    flex-direction: column;
                    max-width: 100%;
                    border-radius: 0;
                    border: none;
                    box-shadow: none;
                }

                .login-illustration {
                    padding: 40px 20px 30px;
                    text-align: center;
                    border-right: none;
                    border-bottom: 1px solid var(--border-color);
                }

                .login-form-container {
                    padding: 40px 25px 30px;
                }

                .illustration-content h1 {
                    font-size: 1.8rem;
                    margin-bottom: 15px;
                }
                
                .login-header h2 {
                    font-size: 1.6rem;
                }
            }

            @media (max-width: 576px) {
                .login-selection-card {
                    padding: 24px 18px 30px;
                    border-radius: 18px;
                }

                .login-tabs {
                    flex-direction: column;
                }

                .login-tab-btn {
                    width: 100%;
                    text-align: center;
                }
            }
        </style>
    </head>
    <body id="home" data-spy="scroll" data-target="#navbar-wd" data-offset="98">
        <head>
            <?php include './headerSource.php'; ?>
        </head>

        <div class="page-wrapper">
        <div class="main-content">
        <div class="login-container">
            <div class="login-illustration">
                <div class="illustration-content">
                    <h1>Welcome</h1>
                    <p>Sign in to access your account and manage your profile.</p>
                </div>
            </div>
            
            <div class="login-form-container">
                <div class="login-header">
                    <h2>Varkly Sign In</h2>
                    <p>Select login type to continue</p>
                    <div id="login-form-error" class="login-error-alert" role="alert" style="display:none;">
                        <div class="alert-icon">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="alert-content">
                            <h4>Sign In Failed</h4>
                            <p></p>
                        </div>
                    </div>
                    <?php if (isset($_SESSION['login_error']) && $_SESSION['login_error']): ?>
                        <div class="login-error-alert">
                            <div class="alert-icon">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                            <div class="alert-content">
                                <h4>Login Failed</h4>
                                <p>Invalid email or password/agreement no. Please try again.</p>
                            </div>
                        </div>
                        <?php unset($_SESSION['login_error']); ?>
                    <?php endif; ?>
                </div>

                <div class="auth-tabs">
                    <div class="tab-indicator" style="width: calc(50% - 6px); transform: translateX(0);"></div>
                    <button type="button" class="tab-btn active" data-tab="admin">
                        <i class="fas fa-building"></i> Office
                    </button>
                    <button type="button" class="tab-btn" data-tab="client">
                        <i class="fas fa-users"></i> Client
                    </button>
                </div>

                <!-- Admin Login Form -->
                <form id="admin-login-form" class="login-form" action="login.php" method="post" style="display: block;">
                    <div class="form-group">
                        <label for="useremail">Email Address</label>
                        <div class="input-with-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" class="form-control" id="useremail" name="useremail" placeholder="Enter your email" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <div style="position: relative;">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required style="padding-right: 40px;">
                                <button type="button" class="password-toggle" id="togglePassword" style="position: absolute; right: 1px; top: 1px; bottom: 1px; width: 38px; background: none; border: none; color: #6c757d; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center; border-radius: 0 6px 6px 0;">
                                    <i class="far fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <?php if ($recaptchaFrontendEnabled && $recaptchaVersion === 'v2_checkbox'): ?>
                        <div class="form-group" style="display:flex; justify-content:center;">
                            <div id="recaptcha-admin"></div>
                        </div>
                    <?php elseif ($recaptchaFrontendEnabled && $recaptchaVersion === 'v3'): ?>
                        <input type="hidden" name="g-recaptcha-response" id="admin-recaptcha-token" value="">
                    <?php endif; ?>
                    
                    <button type="submit" class="btn btn-primary btn-block"<?php echo $recaptchaFrontendEnabled ? ' disabled' : ''; ?>>
                        <i class="fas fa-<?php echo $recaptchaFrontendEnabled ? 'lock' : 'sign-in-alt'; ?>"></i> <?php echo $recaptchaFrontendEnabled ? 'Please verify captcha' : 'Sign In'; ?>
                    </button>
                </form>

                <!-- Client Login Form -->
                <form id="client-login-form" class="login-form" action="login.php" method="post" style="display: none;">
                    <div class="form-group">
                        <label for="clientemail">Client Email</label>
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <input type="email" class="form-control" id="clientemail" name="clientemail" placeholder="Enter your client email" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="clientcid">Agreement No.</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <div style="position: relative;">
                                <input type="password" class="form-control" id="clientcid" name="clientcid" placeholder="Enter your agreement no." autocomplete="off" required style="padding-right: 40px;">
                                <button type="button" class="password-toggle" id="toggleClientPassword" style="position: absolute; right: 1px; top: 1px; bottom: 1px; width: 38px; background: none; border: none; color: #6c757d; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center; border-radius: 0 6px 6px 0;">
                                    <i class="far fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <?php if ($recaptchaFrontendEnabled && $recaptchaVersion === 'v2_checkbox'): ?>
                        <div class="form-group" style="display:flex; justify-content:center;">
                            <div id="recaptcha-client"></div>
                        </div>
                    <?php elseif ($recaptchaFrontendEnabled && $recaptchaVersion === 'v3'): ?>
                        <input type="hidden" name="g-recaptcha-response" id="client-recaptcha-token" value="">
                    <?php endif; ?>
                    
                    <button type="submit" name="login" class="btn btn-primary btn-block"<?php echo $recaptchaFrontendEnabled ? ' disabled' : ''; ?>>
                        <i class="fas fa-<?php echo $recaptchaFrontendEnabled ? 'lock' : 'sign-in-alt'; ?>"></i> <?php echo $recaptchaFrontendEnabled ? 'Please verify captcha' : 'Sign In'; ?>
                    </button>
                </form>

                <div class="form-footer">
                    <!-- Removed contact support link -->
                </div>
            </div>
        </div>
        </div>
        <?php include './footer.php'; ?>
        </div>

        <script>
            const AITF_RECAPTCHA_ENABLED = <?php echo $recaptchaFrontendEnabled ? 'true' : 'false'; ?>;
            const AITF_RECAPTCHA_VERSION = <?php echo json_encode($recaptchaVersion); ?>;
            const AITF_RECAPTCHA_SITE_KEY = <?php echo json_encode($recaptchaSiteKey); ?>;
            const AITF_RECAPTCHA_THEME = <?php echo json_encode($recaptchaTheme); ?>;
            const AITF_RECAPTCHA_ACTION = <?php echo json_encode($recaptchaAction); ?>;
            let aitfRecaptchaAdminId = null;
            let aitfRecaptchaClientId = null;

            function aitfRecaptchaOnload() {
                if (!AITF_RECAPTCHA_ENABLED || AITF_RECAPTCHA_VERSION !== 'v2_checkbox' || typeof grecaptcha === 'undefined') {
                    return;
                }
                const adminEl = document.getElementById('recaptcha-admin');
                const clientEl = document.getElementById('recaptcha-client');
                if (adminEl) {
                    aitfRecaptchaAdminId = grecaptcha.render(adminEl, {
                        'sitekey': AITF_RECAPTCHA_SITE_KEY,
                        'theme': AITF_RECAPTCHA_THEME,
                        'callback': onAdminRecaptchaSuccess,
                        'expired-callback': onAdminRecaptchaExpired
                    });
                }
                if (clientEl) {
                    aitfRecaptchaClientId = grecaptcha.render(clientEl, {
                        'sitekey': AITF_RECAPTCHA_SITE_KEY,
                        'theme': AITF_RECAPTCHA_THEME,
                        'callback': onClientRecaptchaSuccess,
                        'expired-callback': onClientRecaptchaExpired
                    });
                }
            }

            // Callback functions for reCAPTCHA v2
            function onAdminRecaptchaSuccess() {
                const submitBtn = document.querySelector('#admin-login-form button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i> Sign In';
                }
            }

            function onAdminRecaptchaExpired() {
                const submitBtn = document.querySelector('#admin-login-form button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-lock"></i> Please verify captcha';
                }
            }

            function onClientRecaptchaSuccess() {
                const submitBtn = document.querySelector('#client-login-form button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i> Sign In';
                }
            }

            function onClientRecaptchaExpired() {
                const submitBtn = document.querySelector('#client-login-form button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-lock"></i> Please verify captcha';
                }
            }

            function showLoginFormError(message) {
                const errorBox = document.getElementById('login-form-error');
                if (!errorBox) return;
                errorBox.querySelector('.alert-content p').textContent = message;
                errorBox.style.display = 'flex';
            }

            function clearLoginFormError() {
                const errorBox = document.getElementById('login-form-error');
                if (errorBox) errorBox.style.display = 'none';
            }

            document.addEventListener('DOMContentLoaded', function () {
                // Tab switching functionality
                const tabButtons = document.querySelectorAll('.tab-btn');
                const tabIndicator = document.querySelector('.tab-indicator');
                const loginForms = document.querySelectorAll('.login-form');
                
                // Set initial active tab
                let activeTab = 'admin';
                
                // Tab click handler
                tabButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const tabName = this.getAttribute('data-tab');
                        if (tabName === activeTab) return;
                        
                        // Update active tab
                        document.querySelector('.tab-btn.active').classList.remove('active');
                        this.classList.add('active');
                        activeTab = tabName;
                        
                        // Move indicator
                        const buttonWidth = this.offsetWidth;
                        const buttonLeft = this.offsetLeft;
                        tabIndicator.style.transform = `translateX(${buttonLeft - 6}px)`;
                        
                        // Show corresponding form
                        loginForms.forEach(form => {
                            form.style.display = 'none';
                        });
                        document.getElementById(`${tabName}-login-form`).style.display = 'block';

                        if (AITF_RECAPTCHA_ENABLED && AITF_RECAPTCHA_VERSION === 'v2_checkbox' && typeof grecaptcha !== 'undefined') {
                            if (tabName === 'admin' && aitfRecaptchaAdminId !== null) {
                                grecaptcha.reset(aitfRecaptchaAdminId);
                            }
                            if (tabName === 'client' && aitfRecaptchaClientId !== null) {
                                grecaptcha.reset(aitfRecaptchaClientId);
                            }
                        }
                    });
                });
                
                // Password toggle functionality
                const togglePassword = (toggleBtn, passwordField) => {
                    if (!toggleBtn || !passwordField) return;
                    
                    toggleBtn.addEventListener('click', function() {
                        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                        passwordField.setAttribute('type', type);
                        const icon = this.querySelector('i');
                        icon.classList.toggle('fa-eye');
                        icon.classList.toggle('fa-eye-slash');
                    });
                };
                
                // Initialize password toggles
                togglePassword(
                    document.querySelector('#togglePassword'),
                    document.querySelector('#password')
                );
                
                togglePassword(
                    document.querySelector('#toggleClientPassword'),
                    document.querySelector('#clientcid')
                );
                
                // Form submission handling
                const forms = document.querySelectorAll('.login-form');
                forms.forEach(form => {
                    form.addEventListener('submit', async function(e) {
                        e.preventDefault();
                        clearLoginFormError();
                        const isAdmin = this.id === 'admin-login-form';
                        const submitBtn = this.querySelector('button[type="submit"]');

                        if (AITF_RECAPTCHA_ENABLED) {
                            if (AITF_RECAPTCHA_VERSION === 'v2_checkbox' && typeof grecaptcha !== 'undefined') {
                                const wid = isAdmin ? aitfRecaptchaAdminId : aitfRecaptchaClientId;
                                const token = wid !== null ? grecaptcha.getResponse(wid) : '';
                                if (!token) {
                                    showLoginFormError('Please complete the captcha.');
                                    return;
                                }
                            }

                            if (AITF_RECAPTCHA_VERSION === 'v3' && typeof grecaptcha !== 'undefined') {
                                const tokenInput = document.getElementById(isAdmin ? 'admin-recaptcha-token' : 'client-recaptcha-token');
                                try {
                                    const token = await grecaptcha.execute(AITF_RECAPTCHA_SITE_KEY, { action: AITF_RECAPTCHA_ACTION });
                                    if (tokenInput) tokenInput.value = token || '';
                                } catch (error) {
                                    showLoginFormError('Captcha verification could not be completed. Please try again.');
                                    return;
                                }
                            }
                        }

                        const identifier = this.querySelector(isAdmin ? '[name="useremail"]' : '[name="clientemail"]').value.trim();
                        const password = this.querySelector(isAdmin ? '[name="password"]' : '[name="clientcid"]').value;
                        let role = 'Client';
                        const originalButtonHtml = submitBtn ? submitBtn.innerHTML : '';

                        if (submitBtn) {
                            submitBtn.disabled = true;
                            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing In...';
                        }

                        const sendLoginRequest = async (values) => {
                            const response = await fetch('login.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                credentials: 'same-origin',
                                body: new URLSearchParams(values).toString()
                            });
                            let data;
                            try {
                                data = await response.json();
                            } catch (error) {
                                throw new Error('Sign-in service returned an invalid response. Please try again.');
                            }
                            if (!data || typeof data !== 'object') {
                                throw new Error('Sign-in service returned an invalid response. Please try again.');
                            }
                            if (!response.ok && !data.message) {
                                throw new Error('Sign-in request failed. Please try again.');
                            }
                            return data;
                        };

                        try {
                            if (isAdmin) {
                                const account = await sendLoginRequest({
                                    action: 'check_account',
                                    identifier: identifier
                                });
                                if (!account.success || !account.role) {
                                    showLoginFormError(account.message || 'We could not find this account.');
                                    return;
                                }
                                role = account.role;
                            }

                            const result = await sendLoginRequest({
                                action: 'login',
                                identifier: identifier,
                                password: password,
                                role: role
                            });
                            if (result.success && result.redirect) {
                                window.location.assign(result.redirect);
                                return;
                            }
                            showLoginFormError(result.message || 'Sign in failed. Please check your details and try again.');
                        } catch (error) {
                            showLoginFormError(error instanceof Error ? error.message : 'Unable to reach the sign-in service. Please try again.');
                        } finally {
                            if (submitBtn) {
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = originalButtonHtml;
                            }
                        }
                    });
                });
            });
        </script>
    </body>
</html>



