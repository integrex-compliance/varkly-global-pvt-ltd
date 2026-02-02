<?php include 'headSource.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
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
            font-size: 2.5rem;
            color: #000000;
            margin-bottom: 1.5rem;
            display: block;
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

        @media (max-width: 768px) {
            .documents-header h1 {
                font-size: 2.25rem;
            }
            
            .documents-header p {
                font-size: 1.1rem;
            }
            
            .documents-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <?php include 'headerSource.php'; ?>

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
