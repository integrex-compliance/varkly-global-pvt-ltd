<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'headsource.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documents - VGPL</title>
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
            margin-top: auto;
            align-self: flex-start;
        }

        .document-card-actions {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-top: auto;
            padding-top: 0.5rem;
        }

        .btn-doc {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.6rem 1.15rem;
            font-size: 0.875rem;
            font-weight: 600;
            border-radius: 6px;
            text-decoration: none !important;
            transition: var(--transition);
            font-family: inherit;
            cursor: pointer;
            line-height: 1.4;
        }

        .btn-apply {
            background: #000000;
            color: #ffffff !important;
            border: 1.5px solid #000000;
        }

        .btn-apply:hover {
            background: #333333;
            border-color: #333333;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        .btn-download {
            background: #ffffff;
            color: #000000 !important;
            border: 1.5px solid #000000;
        }

        .btn-download:hover {
            background: #000000;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <?php include './headerSource.php'; ?>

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
                    <h3>APPLICATION FORM</h3>
                    <p>Application form for certification and audit services.</p>
                    <div class="document-card-actions">
                        <a href="application.php" class="btn-doc btn-apply">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                <polyline points="15 3 21 3 21 9"></polyline>
                                <line x1="10" y1="14" x2="21" y2="3"></line>
                            </svg>
                            Apply Online
                        </a>
                        <a href="office docs/Audit application form QMS.doc" download="Audit application form QMS.doc" class="btn-doc btn-download">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="7 10 12 15 17 10"></polyline>
                                <line x1="12" y1="15" x2="12" y2="3"></line>
                            </svg>
                            Download Form
                        </a>
                    </div>
                </div>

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
                    <p>Official circulars and notifications from VGPL.</p>
                    <span class="coming-soon">Coming Soon</span>
                </div>
                
                <div class="document-card">
                    <i class="fas fa-file-alt"></i>
                    <h3>LOGO USAGE GUIDELINE</h3>
                    <p>Guidelines for proper usage of VGPL certification logo.</p>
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
                    <p>VGPL corporate policies and procedures.</p>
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
