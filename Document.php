<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'headSource.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documents - Varkley Global</title>
    <style>
        :root {
            --primary: #000000;
            --secondary: #333333;
            --dark: #000000;
            --light: #f8f9fa;
            --gray-100: #f8f9fa;
            --gray-200: #e9ecef;
            --gray-300: #dee2e6;
            --gray-700: #495057;
            --gray-800: #343a40;
            --gray-900: #212529;
            --success: #28a745;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.1);
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
            --rounded: 0.5rem;
            --rounded-lg: 0.75rem;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: #ffffff;
            color: #000000;
            line-height: 1.7;
            -webkit-font-smoothing: antialiased;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .documents-header {
            text-align: center;
            padding: 5rem 0 3rem;
            background: #ffffff;
        }

        .documents-header h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 3rem;
            color: #000000;
            margin-bottom: 1.5rem;
            font-weight: 700;
        }

        .documents-header p {
            font-size: 1.25rem;
            color: #495057;
            max-width: 700px;
            margin: 0 auto 2rem;
        }

        .documents-container {
            padding: 3rem 0 6rem;
        }

        .documents-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .document-card {
            background: #ffffff;
            border: 1px solid #e9ecef;
            border-radius: var(--rounded);
            padding: 2rem;
            transition: all 0.3s ease;
            box-shadow: var(--shadow);
        }

        .document-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .document-card i {
            display: none !important;
        }

        .document-card h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.5rem;
            color: #000000;
            margin-bottom: 1rem;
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
                        <li><a class="mobile-nav-item" href="Document.php"><span>Document</span></a></li>
                        <li><a class="mobile-nav-item" href="training.php"><span>Training</span></a></li>
                        <li><a class="mobile-nav-item" href="aboutus.php"><span>About Us</span></a></li>
                        <li><a class="mobile-nav-item" href="contactUS.php"><span>Contact Us</span></a></li>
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
            <p>Access all necessary documents and resources in one place. We regularly update this section with the latest information and forms you might need.</p>
        </div>
    </header>

    <!-- Documents Grid -->
    <section class="documents-container">
        <div class="container">
            <div class="documents-grid">
                <div class="document-card">
                    <i class="fas fa-file-alt"></i>
                    <h3>Application Forms</h3>
                    <p>Download the latest application forms for our certification services.</p>
                    <span class="coming-soon">Coming Soon</span>
                </div>
                
                <div class="document-card">
                    <i class="fas fa-book"></i>
                    <h3>Guidelines</h3>
                    <p>Comprehensive guides and manuals for our certification process.</p>
                    <span class="coming-soon">Coming Soon</span>
                </div>
                
                <div class="document-card">
                    <i class="fas fa-file-pdf"></i>
                    <h3>Brochures</h3>
                    <p>Download our latest brochures and informational materials.</p>
                    <span class="coming-soon">Coming Soon</span>
                </div>
                
                <div class="document-card">
                    <i class="fas fa-clipboard-list"></i>
                    <h3>Checklists</h3>
                    <p>Helpful checklists to prepare for your certification audit.</p>
                    <span class="coming-soon">Coming Soon</span>
                </div>
                
                <div class="document-card">
                    <i class="fas fa-file-contract"></i>
                    <h3>Policies</h3>
                    <p>Our company policies and terms of service.</p>
                    <span class="coming-soon">Coming Soon</span>
                </div>
                
                <div class="document-card">
                    <i class="fas fa-question-circle"></i>
                    <h3>FAQs</h3>
                    <p>Frequently asked questions about our services and certification process.</p>
                    <span class="coming-soon">Coming Soon</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section style="background: #f8f9fa; padding: 4rem 0; text-align: center; border-top: 1px solid #e9ecef; border-bottom: 1px solid #e9ecef;">
        <div class="container">
            <h2 style="font-family: 'Poppins', sans-serif; font-size: 2rem; margin-bottom: 1.5rem; color: #000000;">Need Help Finding a Document?</h2>
            <p style="font-size: 1.1rem; color: #495057; max-width: 700px; margin: 0 auto 2rem;">If you can't find what you're looking for, our team is here to help.</p>
            <a href="contactUS.php" style="display: inline-block; background: #000000; color: #ffffff; padding: 0.875rem 2.5rem; text-decoration: none; border-radius: 50px; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 1.1rem; transition: all 0.3s ease; border: 1px solid #000000; margin-top: 1rem;">Contact Us</a>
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
