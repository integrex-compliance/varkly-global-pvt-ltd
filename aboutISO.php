<!DOCTYPE html>
<html lang="en">
<head>
    <?php include './headSource.php'; ?>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #000000;
            --secondary: #ffffff;
            --accent: #ffffff;
            --gray-50: #fafafa;
            --gray-100: #f5f5f5;
            --gray-200: #e5e5e5;
            --gray-300: #d4d4d4;
            --gray-400: #a3a3a3;
            --gray-500: #737373;
            --gray-600: #525252;
            --gray-700: #404040;
            --gray-800: #262626;
            --gray-900: #171717;
            --border: #e5e5e5;
            --text-primary: #000000;
            --text-secondary: #525252;
            --text-muted: #737373;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: var(--gray-50);
            font-family: 'Space Grotesk', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--text-primary);
            line-height: 1.6;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* Typography */
        h1, h2, h3, h4, h5, h6 {
            font-weight: 600;
            line-height: 1.2;
            letter-spacing: -0.025em;
        }
        
        /* Layout */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .section {
            padding: 6rem 0;
        }
        
        /* Hero Section */
        .hero {
            background: var(--primary);
            color: var(--secondary);
            padding: 8rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, var(--primary) 0%, var(--gray-900) 100%);
            z-index: 0;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
            text-align: center;
        }
        
        .hero h1 {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            margin-bottom: 1.5rem;
            letter-spacing: -0.05em;
        }
        
        .hero .subtitle {
            font-size: 1.25rem;
            color: var(--gray-300);
            max-width: 600px;
            margin: 0 auto 3rem;
            font-weight: 400;
        }
        
        /* Cards */
        .card {
            background: var(--secondary);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 3rem;
            margin-bottom: 2rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--primary);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }
        
        .card:hover::before {
            transform: scaleX(1);
        }
        
        .card:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            transform: translateY(-4px);
        }
        
        .card-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .card-icon {
            width: 48px;
            height: 48px;
            background: var(--primary);
            color: var(--secondary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        
        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .card-body {
            color: var(--text-secondary);
            line-height: 1.7;
        }
        
        .card-body p {
            margin-bottom: 1.5rem;
            font-size: 1.05rem;
        }
        
        /* Grid Layout */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }
        
        /* Feature Boxes */
        .feature-box {
            background: var(--secondary);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .feature-box:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
            border-color: var(--gray-300);
        }

        /* ISO Navigation Styles */
        .iso-navigation {
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .nav-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background: rgba(0, 0, 0, 0.05);
            color: var(--primary);
        }

        .divider {
            color: var(--gray-400);
            margin: 0 0.5rem;
            font-weight: 300;
        }

        .iso-section {
            scroll-margin-top: 100px;
            padding-top: 20px;
        }
        
        .feature-icon {
            width: 64px;
            height: 64px;
            background: var(--primary);
            color: var(--secondary);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .feature-box:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
        }
        
        .feature-box h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text-primary);
        }
        
        .feature-box p {
            color: var(--text-secondary);
            line-height: 1.6;
            font-size: 0.95rem;
        }
        
        /* Lists */
        .benefit-list {
            list-style: none;
            padding: 0;
            margin: 2rem 0;
        }
        
        .benefit-list li {
            padding: 1rem 0;
            padding-left: 2.5rem;
            position: relative;
            border-bottom: 1px solid var(--border);
            color: var(--text-secondary);
            font-size: 1rem;
            line-height: 1.6;
        }
        
        .benefit-list li:last-child {
            border-bottom: none;
        }
        
        .benefit-list li::before {
            content: '✓';
            position: absolute;
            left: 0;
            top: 1rem;
            width: 24px;
            height: 24px;
            background: var(--primary);
            color: var(--secondary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.875rem;
        }
        
        /* CTA Section */
        .cta-section {
            background: var(--primary);
            color: var(--secondary);
            padding: 4rem 3rem;
            border-radius: 16px;
            text-align: center;
            margin: 4rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, var(--gray-900) 0%, var(--primary) 100%);
            opacity: 0.9;
            z-index: 0;
        }
        
        .cta-content {
            position: relative;
            z-index: 1;
        }
        
        .cta-section h3 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            letter-spacing: -0.025em;
        }
        
        .cta-section p {
            font-size: 1.1rem;
            color: var(--gray-300);
            max-width: 600px;
            margin: 0 auto 2rem;
            line-height: 1.6;
        }
        
        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--secondary);
            color: var(--primary);
            padding: 1rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            border: 2px solid var(--secondary);
            cursor: pointer;
        }
        
        .btn:hover {
            background: transparent;
            color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(255, 255, 255, 0.2);
        }
        
        /* Section Headers */
        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }
        
        .section-header h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text-primary);
            letter-spacing: -0.025em;
        }
        
        .section-header p {
            font-size: 1.1rem;
            color: var(--text-secondary);
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-up {
            animation: fadeInUp 0.8s ease-out;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }
            
            .section {
                padding: 4rem 0;
            }
            
            .hero {
                padding: 6rem 0;
            }
            
            .card {
                padding: 2rem;
            }
            
            .grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .cta-section {
                padding: 3rem 2rem;
            }
            
            .section-header h2 {
                font-size: 2rem;
            }
        }
        
        /* Code styling for technical sections */
        .code-block {
            background: var(--gray-900);
            color: var(--gray-100);
            padding: 1.5rem;
            border-radius: 8px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.9rem;
            margin: 1.5rem 0;
            overflow-x: auto;
            border: 1px solid var(--gray-800);
        }
        
        /* Footer overrides */
        .footer-box {
            background: var(--primary) !important;
            color: var(--secondary) !important;
            border-top: 1px solid var(--gray-800) !important;
        }
        
        .footer-title {
            color: var(--secondary) !important;
        }
        
        .copyright {
            color: var(--gray-400) !important;
        }
    </style>
</head>

<body id="home" data-spy="scroll" data-target="#navbar-wd" data-offset="98">
    <?php include './headerSource.php'; ?>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content animate-up">
                <h1>ISO Certification Excellence</h1>
                <p class="subtitle">Empowering businesses with internationally recognized standards for sustainable growth and operational excellence</p>
                
                <div class="feature-box" style="max-width: 400px; margin: 0 auto; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);">
                    <div class="feature-icon" style="background: rgba(255,255,255,0.2); color: white;">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h3 style="color: white; font-size: 1.3rem;">Global Standards</h3>
                    <p style="color: rgba(255,255,255,0.8);">Internationally recognized frameworks developed through expert consensus</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Section -->
    <!-- ISO Navigation -->
    <section class="section" style="padding: 2rem 0;">
        <div class="container">
            <div class="iso-navigation">
                <a href="#iso9001" class="nav-link">ISO 9001</a>
                <span class="divider">/</span>
                <a href="#iso14001" class="nav-link">ISO 14001</a>
                <span class="divider">/</span>
                <a href="#iso45001" class="nav-link">ISO 45001</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header animate-up">
                <h2>Understanding ISO Standards</h2>
               
            </div>

            <!-- Main Card -->
            <div class="card animate-up">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3 class="card-title">Our Certification Methodology</h3>
                </div>
                <div class="card-body">
                    <p>Our ISO certification services are designed to evaluate and strengthen structured management systems within organizations. Beyond demonstrating compliance, the process supports improved operational effectiveness, better risk control, and enhanced trust among interested parties.</p>
                
                    <div style="margin: 2.5rem 0; text-align: center;">
                        <a href="application.php" class="btn btn-primary" style="background: linear-gradient(135deg, #FF6B00 0%, #FF8C00 100%); color: #ffffff; padding: 14px 35px; border-radius: 50px; text-decoration: none; font-weight: 700; display: inline-block; transition: all 0.3s ease; border: none; box-shadow: 0 4px 15px rgba(255, 107, 0, 0.3); text-transform: uppercase; font-size: 1.05rem; letter-spacing: 0.5px;">
                            Apply Now <i class="fas fa-arrow-right" style="margin-left: 10px; transition: transform 0.3s ease;"></i>
                        </a>
                        <style>
                            .btn-primary:hover {
                                transform: translateY(-2px);
                                box-shadow: 0 6px 20px rgba(255, 107, 0, 0.4);
                            }
                            .btn-primary:hover i {
                                transform: translateX(4px);
                            }
                        </style>
                    </div>
                    
                    <div id="iso9001" class="iso-section">
                        <h3 style="color: var(--text-primary); font-size: 1.6rem; font-weight: 600; margin: 2.5rem 0 1.5rem;">ISO 9001:2015 - Quality Management Framework</h3>
                        
                        <div style="float: left; margin-right: 2rem; margin-bottom: 1rem;">
                            <img src="aitfImages/qms.jpeg" alt="ISO 9001 Quality Management" style="max-width: 300px; height: auto; border-radius: 8px; box-shadow: 0 6px 18px rgba(0,0,0,0.15);">
                        </div>
                        
                        <p>ISO 9001 represents the global benchmark for quality management systems, enabling organizations to demonstrate consistent delivery of products and services that meet customer and regulatory expectations.</p>
                        <p>Key benefits of ISO 9001 certification include:</p>
                        <ul style="margin: 1rem 0 1.5rem 2rem;">
                            <li>Enhanced customer satisfaction through consistent quality</li>
                            <li>Improved operational efficiency and reduced waste</li>
                            <li>Better decision-making through data-driven insights</li>
                            <li>Increased market credibility and competitive advantage</li>
                            <li>Continuous improvement of organizational processes</li>
                        </ul>
                        <p>ISO 9001 is applicable to organizations of all sizes and industries, providing a framework for managing processes and improving overall performance.</p>
                    </div>

                    <div id="iso14001" class="iso-section" style="margin-top: 4rem;">
                        <h3 style="color: var(--text-primary); font-size: 1.6rem; font-weight: 600; margin: 2.5rem 0 1.5rem;">ISO 14001:2015 - Environmental Management System</h3>
                        <div style="float: left; margin-right: 2rem; margin-bottom: 1rem;">
                            <img src="aitfImages/ems.jpeg" alt="ISO 14001 Environmental Management" style="max-width: 300px; height: auto; border-radius: 8px; box-shadow: 0 6px 18px rgba(0,0,0,0.15);">
                        </div>
                        <p>ISO 14001 is the international standard for environmental management systems, helping organizations improve their environmental performance through more efficient use of resources and reduction of waste.</p>
                        <p>Key aspects of ISO 14001 include:</p>
                        <ul style="margin: 1rem 0 1.5rem 2rem;">
                            <li>Systematic approach to managing environmental responsibilities</li>
                            <li>Compliance with environmental regulations and requirements</li>
                            <li>Reduction of environmental impacts and carbon footprint</li>
                            <li>Improved resource efficiency and cost savings</li>
                            <li>Enhanced corporate image and stakeholder confidence</li>
                        </ul>
                        <p>This standard helps organizations achieve environmental and economic goals through an effective environmental management system.</p>
                        <div style="clear: both;"></div>
                    </div>

                    <div id="iso45001" class="iso-section" style="margin-top: 4rem;">
                        <h3 style="color: var(--text-primary); font-size: 1.6rem; font-weight: 600; margin: 2.5rem 0 1.5rem;">ISO 45001:2018 - Occupational Health and Safety</h3>
                        <div style="float: left; margin-right: 2rem; margin-bottom: 1rem;">
                            <img src="aitfImages/ohsms.jpeg" alt="ISO 45001 Occupational Health and Safety" style="max-width: 300px; height: auto; border-radius: 8px; box-shadow: 0 6px 18px rgba(0,0,0,0.15);">
                        </div>
                        <p>ISO 45001 is an international standard for occupational health and safety management systems, providing a framework to improve employee safety, reduce workplace risks, and create better, safer working conditions.</p>
                        <p>Key features of ISO 45001 include:</p>
                        <ul style="margin: 1rem 0 1.5rem 2rem;">
                            <li>Proactive approach to preventing work-related injuries and ill health</li>
                            <li>Compliance with legal and regulatory requirements</li>
                            <li>Improved safety culture and employee engagement</li>
                            <li>Reduced workplace incidents and associated costs</li>
                            <li>Enhanced reputation as a responsible employer</li>
                        </ul>
                        <p>This standard is applicable to organizations of all sizes and industries that aim to provide safe and healthy workplaces.</p>
                        <div style="clear: both;"></div>
                    </div>
                    
                    <p style="background: var(--gray-100); padding: 1.5rem; border-radius: 8px; border-left: 4px solid var(--primary); margin: 2rem 0;">
                        At Varkly, we implement a streamlined certification pathway tailored to your organization's unique requirements and industry context.
                    </p>
                    
                    <div class="grid">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <i class="fas fa-search"></i>
                            </div>
                            <h3>Initial Assessment</h3>
                            <p>Comprehensive evaluation of existing processes against ISO requirements to identify improvement opportunities</p>
                        </div>
                        
                        <div class="feature-box">
                            <div class="feature-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <h3>Documentation Development</h3>
                            <p>Creation of tailored documentation and procedures that align with ISO standards and your business objectives</p>
                        </div>
                        
                        <div class="feature-box">
                            <div class="feature-icon">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <h3>System Implementation</h3>
                            <p>Guided integration of ISO requirements into daily operations with minimal disruption to business activities</p>
                        </div>
                        
                        <div class="feature-box">
                            <div class="feature-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h3>Team Development</h3>
                            <p>Specialized training programs ensuring your team can effectively maintain and improve the management system</p>
                        </div>
                        
                        <div class="feature-box">
                            <div class="feature-icon">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <h3>Internal Verification</h3>
                            <p>Thorough internal audits to validate system effectiveness before external certification assessment</p>
                        </div>
                        
                        <div class="feature-box">
                            <div class="feature-icon">
                                <i class="fas fa-award"></i>
                            </div>
                            <h3>Certification Achievement</h3>
                            <p>Expert guidance through the final certification process with accredited international bodies</p>
                        </div>
                    </div>
                    
                    <h3 style="color: var(--text-primary); font-size: 1.6rem; font-weight: 600; margin: 2.5rem 0 1.5rem;">Strategic Advantages of ISO Certification</h3>
                    <ul class="benefit-list">
                        <li>Establishes a structured framework for documenting organizational knowledge and best practices</li>
                        <li>Ensures consistent quality standards across all products and service delivery</li>
                        <li>Creates clear accountability and transparency in organizational roles and responsibilities</li>
                        <li>Enhances traceability and visibility throughout operational processes</li>
                        <li>Reduces operational failures and associated costs through systematic risk management</li>
                        <li>Fosters improved collaboration and relationships among team members</li>
                    </ul>
                </div>
            </div>
            
            <!-- CTA Section -->
            <div class="cta-section animate-up">
                <div class="cta-content">
                    <h3>Begin Your ISO Certification Journey</h3>
                    <p>Take the decisive step toward operational excellence and global market recognition. Our expert consultants are ready to guide you through every phase of your certification process.</p>
                    <a href="contactUS.php" class="btn">
                        <i class="fas fa-rocket"></i>
                        Start Your Certification
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <?php include './footer.php'; ?>
    
    <!-- Scroll to Top Button -->
    <a href="#" id="scroll-to-top" style="display: none; position: fixed; bottom: 30px; right: 30px; background: var(--primary); color: var(--secondary); width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; box-shadow: 0 4px 12px rgba(0,0,0,0.15); transition: all 0.3s ease; z-index: 1000;">
        <i class="fas fa-arrow-up"></i>
    </a>
    
    <script>
        // Enhanced scroll to top functionality
        window.addEventListener('scroll', function() {
            const scrollToTopBtn = document.getElementById('scroll-to-top');
            if (window.pageYOffset > 300) {
                scrollToTopBtn.style.display = 'flex';
                scrollToTopBtn.style.opacity = '1';
            } else {
                scrollToTopBtn.style.opacity = '0';
                setTimeout(() => {
                    if (window.pageYOffset <= 300) {
                        scrollToTopBtn.style.display = 'none';
                    }
                }, 300);
            }
        });
        
        document.getElementById('scroll-to-top').addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all animate-up elements
        document.addEventListener('DOMContentLoaded', function() {
            const animatedElements = document.querySelectorAll('.animate-up');
            animatedElements.forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(30px)';
                el.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
                observer.observe(el);
            });
        });
    </script>
</body>
</html>