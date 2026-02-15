<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'headSource.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documents - Varkly Global</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #000000;
            --primary-dark: #000000;
            --secondary: #333333;
            --dark: #000000;
            --light: #ffffff;
            --gray-50: #ffffff;
            --gray-100: #f5f5f5;
            --gray-200: #e0e0e0;
            --gray-300: #bdbdbd;
            --gray-400: #9e9e9e;
            --gray-500: #757575;
            --gray-600: #616161;
            --gray-700: #424242;
            --gray-800: #212121;
            --gray-900: #000000;
            --success: #000000;
            --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            --rounded: 0.5rem;
            --rounded-lg: 0.75rem;
            --rounded-xl: 1rem;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: #ffffff;
            color: var(--gray-800);
            line-height: 1.7;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            margin: 0;
            padding: 0;
            font-size: 1rem;
            font-weight: 400;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .documents-header {
            text-align: center;
            padding: 6rem 0 4rem;
            background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%);
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .documents-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #000000, #333333);
        }

        .documents-header h1 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(2rem, 4vw, 3rem);
            color: var(--gray-900);
            margin: 0 0 1.5rem;
            font-weight: 900;
            line-height: 1.2;
            position: relative;
            display: inline-block;
        }
        
        .documents-header h1::after {
            content: '';
            position: absolute;
            bottom: -0.75rem;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--primary);
            border-radius: 2px;
        }

        .documents-header p {
            font-size: 1.25rem;
            color: var(--gray-600);
            max-width: 700px;
            margin: 2rem auto 0;
            line-height: 1.7;
            position: relative;
            z-index: 1;
        }

        .documents-container {
            padding: 4rem 0 6rem;
            background: #ffffff;
            position: relative;
        }

        .documents-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 3rem;
        }
        
        @media (max-width: 768px) {
            .documents-grid {
                grid-template-columns: 1fr;
                gap: 1.25rem;
            }
        }

        .document-card {
            background: #ffffff;
            border: 1px solid var(--gray-200);
            border-radius: var(--rounded-lg);
            padding: 2rem;
            transition: var(--transition);
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
            background: #ffffff;
        }
        
        .document-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 0;
            background: #000000;
            transition: var(--transition);
        }

        .document-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            border-color: var(--gray-300);
        }
        
        .document-card:hover::before {
            height: 100%;
        }

        .document-card i {
            display: none !important;
        }

        .document-card h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.375rem;
            color: var(--gray-900);
            margin: 0 0 1rem 0;
            font-weight: 600;
            line-height: 1.4;
            position: relative;
            padding-left: 1.5rem;
        }
        
        .document-card h3::before {
            content: '📄';
            position: absolute;
            left: -1.5rem;
            top: 0;
            font-size: 1.25em;
            opacity: 0.8;
            filter: grayscale(100%) contrast(200%);
        }

        .document-card p {
            color: #495057;
            margin-bottom: 1.5rem;
        }

        .coming-soon {
            background: #f8f9fa;
            color: #6c757d;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.875rem;
            display: inline-block;
            font-weight: 500;
        }

        /* Navbar Capsule Sizing - Match other pages */
        .nav-primary {
            display: flex;
            align-items: center;
            justify-content: flex-end !important;
            flex: 0 0 auto !important;
            margin-left: auto !important;
            margin-right: 60px !important;
            white-space: nowrap;
            padding: 8px 0px 8px 9px !important;
            width: auto;
            height: 100% !important;
            overflow: visible !important;
            scrollbar-width: none;
            gap: 4px;
            background: #000000;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 18px 36px rgba(0, 0, 0, 0.32), inset 0 1px 0 rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        @media (max-width: 992px) {
            /* Hide desktop nav on mobile */
            .nav-primary {
                display: none !important;
            }
            
            /* Show and style mobile toggle button */
            .navbar-toggler {
                display: block !important;
                position: relative !important;
                width: 40px !important;
                height: 40px !important;
                background: transparent !important;
                border: 2px solid rgba(0, 0, 0, 0.3) !important;
                border-radius: 8px !important;
                cursor: pointer !important;
                padding: 8px !important;
                margin-left: auto !important;
            }

            /* Hamburger menu bars */
            .mobile-toggle-bar {
                display: block !important;
                width: 20px !important;
                height: 2px !important;
                background: #000000 !important;
                margin: 4px 0 !important;
                transition: all 0.3s ease !important;
                border-radius: 2px !important;
            }

            /* Ensure desktop navigation is hidden */
            .navbar-collapse {
                display: none !important;
            }
        }

        @media (max-width: 768px) {
            .navbar-brand {
                margin-left: 0 !important;
                width: 200px !important;
            }
            
            .navbar-brand img {
                width: 200px !important;
                height: auto !important;
                max-height: 70px !important;
                min-height: auto !important;
                min-width: 200px !important;
            }
            
            .top-header {
                height: 70px !important;
            }
            
            .navbar {
                height: 70px !important;
                min-height: 70px !important;
                max-height: 70px !important;
            }
        }

        @media (max-width: 480px) {
            .navbar-brand {
                width: 160px !important;
            }
            
            .navbar-brand img {
                width: 160px !important;
                max-height: 60px !important;
                min-width: 160px !important;
            }
            
            .top-header {
                height: 60px !important;
            }
            
            .navbar {
                height: 60px !important;
                min-height: 60px !important;
                max-height: 60px !important;
            }
        }

        /* Default desktop logo sizing */
        .navbar-brand {
            display: flex !important;
            align-items: center !important;
        }
        
        .navbar-brand img {
            height: 90px !important;
            width: 260px !important;
            max-height: 90px !important;
            object-fit: contain !important;
            transition: all 0.3s ease !important;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <?php 
        // Set the current page for active state
        $_SERVER['PHP_SELF'] = 'document.php';
        include 'headerSource.php'; 
        ?>
    </header>

    <!-- Mobile Navigation Overlay -->
    <div class="mobile-nav-overlay" id="mobile-nav-overlay">
        <div class="mobile-nav-drawer">
            <button class="mobile-nav-close mobile-nav-close-fab" type="button" data-mobile-nav-close aria-label="Close menu">&times;</button>
            <div class="mobile-nav-panels">
                <section class="mobile-nav-panel" data-panel="root">
                    <div class="mobile-nav-panel-header">
                        <div class="mobile-nav-title">Menu</div>
                    </div>
                    <ul class="mobile-nav-list">
                        <li><a class="mobile-nav-item" href="index.php"><span>Home</span></a></li>
                        <li><a class="mobile-nav-item" href="aboutISO.php"><span>ISO</span></a></li>
                        <li><a class="mobile-nav-item" href="Document.php"><span>Download</span></a></li>
                        <li><a class="mobile-nav-item" href="training.php"><span>Training</span></a></li>
                        <li><a class="mobile-nav-item" href="aboutus.php"><span>About Us</span></a></li>
                        <li><a class="mobile-nav-item" href="contactUS.php"><span>Contact Us</span></a></li>
                        <li><a class="mobile-nav-item" href="certificationProcess.php"><span>Certification Process</span></a></li>
                        <li><a class="mobile-nav-item" href="complaintsAppeals.php"><span>Complaints & Appeals</span></a></li>
                        <li><a class="mobile-nav-item mobile-login-btn" href="loginSelection.php"><span>Login</span></a></li>
                    </ul>
                </section>
            </div>
        </div>
    </div>

    <!-- Documents Header -->
    <header class="documents-header">
        
        <div class="container">
            <h1>Important Documents</h1>
            <p>Access application forms, assessment procedures, and reference material related to audits and assessments. This section is updated as documents are released.</p>
        </div>
    </header>

    <!-- Documents Grid -->
    <section class="documents-container">
        <div class="container">
            <div class="documents-grid">
                <div class="document-card">
                    <i class="fas fa-file-alt"></i>
                    <h3>NC REPORT & CLOSURE</h3>
                    <p>Non-conformance report and closure procedures for audit findings.</p>
                    <span class="coming-soon">Coming Soon</span>
                </div>
                
                <div class="document-card">
                    <i class="fas fa-file-alt"></i>
                    <h3>INFORMATION UPDATE FORM</h3>
                    <p>Form for updating client information and certification details.</p>
                    <span class="coming-soon">Coming Soon</span>
                </div>
                
                <div class="document-card">
                    <i class="fas fa-file-alt"></i>
                    <h3>CIRCULARS</h3>
                    <p>Official circulars and notifications from Varkly Global.</p>
                    <span class="coming-soon">Coming Soon</span>
                </div>
                
                <div class="document-card">
                    <i class="fas fa-file-alt"></i>
                    <h3>LOGO USAGE GUIDELINE</h3>
                    <p>Guidelines for proper usage of Varkly Global certification logo.</p>
                    <span class="coming-soon">Coming Soon</span>
                </div>
                
                <div class="document-card">
                    <i class="fas fa-file-alt"></i>
                    <h3>TRANSITION GUIDELINE</h3>
                    <p>Transition guidelines for certification standards and procedures.</p>
                    <span class="coming-soon">Coming Soon</span>
                </div>
                
                <div class="document-card">
                    <i class="fas fa-file-alt"></i>
                    <h3>APPLICATION FORM</h3>
                    <p>Application form for certification and audit services.</p>
                    <span class="coming-soon">Coming Soon</span>
                </div>
                
                <div class="document-card">
                    <i class="fas fa-file-alt"></i>
                    <h3>CERTIFICATION GUIDELINE</h3>
                    <p>Comprehensive guidelines for certification processes and requirements.</p>
                    <span class="coming-soon">Coming Soon</span>
                </div>
                
                <div class="document-card">
                    <i class="fas fa-file-alt"></i>
                    <h3>AUDITOR GUIDELINE</h3>
                    <p>Guidelines and procedures for auditors and assessment personnel.</p>
                    <span class="coming-soon">Coming Soon</span>
                </div>
                
                <div class="document-card">
                    <i class="fas fa-file-alt"></i>
                    <h3>Our Policy</h3>
                    <p>Varkly Global corporate policies and procedures.</p>
                    <span class="coming-soon">Coming Soon</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta-section" style="background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%); padding: 5rem 0; text-align: center; position: relative; overflow: hidden; border-top: 1px solid #e0e0e0;">
        <div class="container">
            <div class="cta-content" style="position: relative; z-index: 1;">
                <h2 style="font-family: 'Poppins', sans-serif; font-size: 2.25rem; margin-bottom: 1.5rem; color: #000000; font-weight: 700; line-height: 1.3;">Looking for a Specific Document?</h2>
                <p style="font-size: 1.125rem; color: #424242; max-width: 700px; margin: 0 auto 2.5rem; line-height: 1.7;">Contact us with the document name and your reference details so we can respond with the correct version for your assessment or audit.</p>
                <a href="contactUS.php" class="cta-button" style="display: inline-flex; align-items: center; justify-content: center; background: #000000; color: white; padding: 0.875rem 2.5rem; text-decoration: none; border-radius: 0; font-family: 'Poppins', sans-serif; font-weight: 500; font-size: 1.1rem; transition: all 0.3s ease; border: 2px solid #000000; margin-top: 1rem; letter-spacing: 0.5px; text-transform: uppercase; font-size: 0.875rem;">
                    <span>Contact Us</span>
                    <svg style="margin-left: 0.75rem; width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
            </div>
            <div class="cta-pattern" style="position: absolute; top: 0; right: 0; bottom: 0; left: 0; opacity: 0.03; pointer-events: none;">
                <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                    <pattern id="grid-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse" patternTransform="rotate(45 0 0)">
                        <rect x="0" y="0" width="100%" height="100%" fill="none"/>
                        <path d="M 10,0 v40 M 0,10 h40" stroke="#000000" stroke-width="0.5"/>
                    </pattern>
                    <rect width="100%" height="100%" fill="url(#grid-pattern)" />
                </svg>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- Font Awesome for icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    
    <!-- JavaScript for interactivity -->
    <script>
        // Add any JavaScript functionality here
        document.addEventListener('DOMContentLoaded', function() {
            // You can add document-related functionality here
            console.log('Documents page loaded');
        });
    </script>
</body>
</html>
