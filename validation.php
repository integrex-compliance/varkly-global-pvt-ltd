<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Validate Certificate | Varkly Global Private Limited</title>
    <?php include 'headerSource.php'; ?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --primary-light: #6366f1;
            --secondary: #0891b2;
            --accent: #f59e0b;
            --success: #10b981;
            --danger: #ef4444;
            --dark: #111827;
            --gray: #6b7280;
            --gray-light: #9ca3af;
            --gray-lighter: #e5e7eb;
            --white: #ffffff;
            --bg: #f9fafb;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Main Content Area */
        .main-content {
            min-height: calc(100vh - 90px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 20px 0;
            background: var(--bg);
        }

        .validate-wrapper {
            width: 100%;
            max-width: 480px;
        }

        /* Card */
        .validate-card {
            background: var(--white);
            border: 1px solid var(--gray-lighter);
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }

        /* Brand Section */
        .brand-section {
            text-align: center;
            margin-bottom: 32px;
        }

        .brand-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #f97316 0%, #fb923c 50%, #fbbf24 100%);
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            box-shadow: 0 12px 30px -5px rgba(249, 115, 22, 0.4), 0 0 0 4px rgba(251, 146, 60, 0.1);
        }

        .brand-icon i {
            font-size: 32px;
            color: white;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }

        .brand-title {
            font-size: 26px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 8px;
            font-family: 'Inter', sans-serif;
        }

        .brand-subtitle {
            color: var(--gray);
            font-size: 14px;
        }

        /* Divider */
        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--gray-lighter), transparent);
            margin: 24px 0;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 8px;
            height: 8px;
            background: var(--success);
            border-radius: 50%;
            border: 3px solid var(--white);
            box-shadow: 0 0 0 1px var(--gray-lighter);
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            color: var(--dark);
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 14px 14px 14px 44px;
            background: var(--white);
            border: 2px solid var(--gray-lighter);
            border-radius: 10px;
            color: var(--dark);
            font-size: 15px;
            font-weight: 400;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .form-control::placeholder {
            color: var(--gray-light);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-light);
            font-size: 16px;
            transition: all 0.2s ease;
        }

        .form-control:focus + .input-icon,
        .input-wrapper:focus-within .input-icon {
            color: var(--primary);
        }

        /* Suggestions Dropdown - Opens Upward */
        .suggestions-dropdown {
            position: absolute;
            bottom: calc(100% + 8px);
            left: 0;
            right: 0;
            background: var(--white);
            border: 2px solid var(--primary-light);
            border-radius: 12px;
            max-height: 200px;
            min-height: 50px;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 9999;
            box-shadow: 0 -10px 40px rgba(0, 0, 0, 0.15), 0 4px 20px rgba(0, 0, 0, 0.1);
            display: none;
        }

        .suggestions-dropdown::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 30px;
            width: 0;
            height: 0;
            border-left: 8px solid transparent;
            border-right: 8px solid transparent;
            border-top: 8px solid var(--primary-light);
        }

        .suggestions-item {
            padding: 12px 16px;
            cursor: pointer;
            color: var(--dark);
            font-size: 14px;
            font-weight: 500;
            transition: all 0.15s ease;
            border-bottom: 1px solid var(--gray-lighter);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .suggestions-item:last-child {
            border-bottom: none;
        }

        .suggestions-item:first-child {
            border-radius: 10px 10px 0 0;
        }

        .suggestions-item:last-child {
            border-radius: 0 0 10px 10px;
        }

        .suggestions-item:hover {
            background: linear-gradient(135deg, #f9fafb, #eff6ff);
            color: var(--primary);
        }

        .suggestions-item strong {
            color: var(--primary);
            font-weight: 600;
        }

        /* Error Alert */
        .error-alert {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 14px;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            animation: shake 0.4s ease-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-4px); }
            40% { transform: translateX(4px); }
            60% { transform: translateX(-2px); }
            80% { transform: translateX(2px); }
        }

        .error-icon {
            width: 32px;
            height: 32px;
            background: #fee2e2;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .error-icon i {
            color: var(--danger);
            font-size: 14px;
        }

        .error-content {
            flex: 1;
        }

        .error-title {
            color: #b91c1c;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 2px;
        }

        .error-text {
            font-weight: 500;
            transition: color 0.2s ease;
        }

        /* Footer Links - Improved Styling */
        .form-footer {
            text-align: center;
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px dashed var(--gray-lighter);
        }

        .form-footer p {
            color: var(--gray);
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-weight: 500;
        }

        .form-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.25s ease;
            position: relative;
            padding: 2px 0;
        }

        .form-footer a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            transition: width 0.3s ease;
            border-radius: 2px;
        }

        .form-footer a:hover {
            color: var(--primary-dark);
        }

        .form-footer a:hover::after {
            width: 100%;
        }

        /* Security Badge */
        .security-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 16px;
            color: var(--gray);
            font-size: 12px;
        }

        .security-badge i {
            color: var(--success);
            font-size: 12px;
        }

        /* Submit Button - Black Premium Style */
        .btn-validate {
            width: 100%;
            padding: 18px 28px;
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 50%, #0f0f0f 100%);
            border: 2px solid #2a2a2a;
            border-radius: 14px;
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }

        .btn-validate::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.12), transparent);
            transition: left 0.6s ease;
        }

        .btn-validate:hover {
            background: linear-gradient(135deg, #000000 0%, #151515 50%, #000000 100%);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 22px 45px rgba(0, 0, 0, 0.45), 0 0 0 3px rgba(79, 70, 229, 0.2);
            border-color: #4f46e5;
        }

        .btn-validate:hover::before {
            left: 100%;
        }

        .btn-validate:active {
            transform: translateY(-1px) scale(1.01);
        }

        .btn-validate i {
            font-size: 22px;
            color: #6366f1;
            filter: drop-shadow(0 0 10px rgba(99, 102, 241, 0.6));
            transition: all 0.3s ease;
        }

        .btn-validate:hover i {
            color: #818cf8;
            transform: scale(1.15) rotate(-5deg);
            filter: drop-shadow(0 0 15px rgba(129, 140, 248, 0.9));
        }

        .btn-validate span {
            position: relative;
            z-index: 1;
        }

        /* Loading State */
        .btn-validate.loading {
            pointer-events: none;
            opacity: 0.9;
        }

        .btn-validate.loading i {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 640px) {
            .validate-card {
                padding: 28px 20px;
            }

            .brand-title {
                font-size: 22px;
            }

            .main-content {
                padding: 100px 16px 40px;
            }
        }
    </style>
</head>
<body>
    <!-- Main Content -->
    <div class="main-content">
        <div class="validate-wrapper">
            <div class="validate-card">
                <!-- Brand Section -->
                <div class="brand-section">
                    <div class="brand-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h1 class="brand-title">Certificate Verification</h1>
                    <p class="brand-subtitle">Verify your certification status instantly</p>
                </div>

                <div class="divider"></div>

                <!-- Error Alert -->
                <?php if (isset($_SESSION['validation_error']) && $_SESSION['validation_error'] === 'invalid_client_warning') { unset($_SESSION['validation_error']); ?>
                    <div class="error-alert">
                        <div class="error-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="error-content">
                            <div class="error-title">Validation Failed</div>
                            <div class="error-text">Organization name or certificate number not found. Please verify and try again.</div>
                        </div>
                    </div>
                <?php } ?>

                <!-- Form -->
                <form action="login.php" method="post" class="needs-validation" novalidate>
                    <?php if (!isset($errorC) || $errorC == true) { ?>
                        
                        <!-- Organization Name -->
                        <div class="form-group">
                            <label class="form-label">Organization Name</label>
                            <div class="input-wrapper" style="position: relative;">
                                <input 
                                    type="text" 
                                    name="name" 
                                    id="name"
                                    class="form-control" 
                                    placeholder="Enter organization name"
                                    autocomplete="off"
                                    autocorrect="off" 
                                    autocapitalize="off"
                                    spellcheck="false"
                                    required
                                >
                                <i class="fas fa-building input-icon"></i>
                                <div id="orgSuggestions" class="suggestions-dropdown"></div>
                            </div>
                        </div>

                        <!-- Certificate Number -->
                        <div class="form-group">
                            <label class="form-label">Certificate Number</label>
                            <div class="input-wrapper">
                                <input 
                                    type="text" 
                                    name="cno" 
                                    id="cno"
                                    class="form-control" 
                                    placeholder="Enter certificate number"
                                    autocomplete="off" 
                                    required
                                >
                                <i class="fas fa-hashtag input-icon"></i>
                            </div>
                        </div>

 <!-- Certificate Number -->
                     



                        <!-- Submit Button -->
                        <button type="submit" name="Send" id="send" class="btn-validate">
                            <i class="fas fa-shield-check"></i>
                            <span>Verify Certificate</span>
                        </button>

                        <!-- Footer -->
                        <div class="form-footer">
                            <p>Need help?  <br> <a href="contactUS.php">Contact Support</a></p>
                        </div>

                        <!-- Security Badge -->
                        <div class="security-badge">
                            <i class="fas fa-lock"></i>
                            <span>Secure & Encrypted</span>
                        </div>

                    <?php } ?>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Form Validation
        (function() {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            
            forms.forEach(form => {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    } else {
                        const btn = form.querySelector('.btn-validate');
                        if (btn) {
                            btn.classList.add('loading');
                            btn.innerHTML = '<i class="fas fa-circle-notch"></i><span>Validating...</span>';
                        }
                    }
                    form.classList.add('was-validated');
                });
            });
        })();

        // Input Focus Effects
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.01)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // Autocomplete
        (function() {
            const nameInput = document.getElementById('name');
            const suggestions = document.getElementById('orgSuggestions');
            if (!nameInput || !suggestions) return;

            let debounceTimer = null;
            let currentFetch = null;

            nameInput.addEventListener('input', function() {
                const query = this.value.trim();
                
                if (debounceTimer) clearTimeout(debounceTimer);
                if (currentFetch) currentFetch.abort();
                
                if (query.length < 2) { // Minimum 2 characters
                    suggestions.style.display = 'none';
                    suggestions.innerHTML = '';
                    return;
                }

                debounceTimer = setTimeout(function() {
                    const controller = new AbortController();
                    currentFetch = controller;
                    
                    fetch('autoSearch.php?customersearch=' + encodeURIComponent(query), {
                        signal: controller.signal
                    })
                        .then(response => response.json())
                        .then(data => {
                            suggestions.innerHTML = '';
                            
                            if (!Array.isArray(data) || data.length === 0) {
                                suggestions.style.display = 'none';
                                return;
                            }

                            // Filter to only show results starting with query
                            const filtered = data.filter(item => {
                                if (!item || !item.customer_name) return false;
                                return item.customer_name.toLowerCase().includes(query.toLowerCase());
                            }).slice(0, 5); // Limit to 5 results

                            if (filtered.length === 0) {
                                suggestions.style.display = 'none';
                                return;
                            }

                            filtered.forEach(item => {
                                const div = document.createElement('div');
                                div.className = 'suggestions-item';
                                // Highlight matching text
                                const name = item.customer_name;
                                const regex = new RegExp('(' + query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'gi');
                                const highlighted = name.replace(regex, '<strong>$1</strong>');
                                
                                div.innerHTML = '<i class="fas fa-building" style="margin-right: 10px; color: var(--primary); font-size: 14px;"></i>' + highlighted;
                                div.addEventListener('click', function() {
                                    nameInput.value = item.customer_name;
                                    suggestions.style.display = 'none';
                                    suggestions.innerHTML = '';
                                    document.getElementById('cno').focus();
                                });
                                suggestions.appendChild(div);
                            });

                            suggestions.style.display = 'block';
                        })
                        .catch((e) => {
                            if (e.name !== 'AbortError') {
                                suggestions.style.display = 'none';
                            }
                        });
                }, 300); // Increased delay to 300ms
            });

            // Close suggestions when clicking outside
            document.addEventListener('click', function(event) {
                if (!suggestions.contains(event.target) && event.target !== nameInput) {
                    suggestions.style.display = 'none';
                }
            });

            // Close on Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    suggestions.style.display = 'none';
                }
            });
        })();
    </script>
    <?php include 'footer.php'; ?>
</body>
</html>


