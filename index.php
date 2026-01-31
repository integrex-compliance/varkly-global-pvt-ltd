<!DOCTYPE html>
<html lang="en">
<head>
    <?php include './headSource.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Varkly | Premium Solutions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #000000;
            --surface: #0a0a0a;
            --card: #111111;
            --border: #1a1a1a;
            --text: #ffffff;
            --muted: #888888;
            --accent: #ffffff;
            --gray-light: #f5f5f5;
            --gray-medium: #666666;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
            line-height: 1.6;
        }

        .dropdown-menu.training-dropdown,
        .dropdown-menu,
        .dropdown-container,
        .dropdown-column,
        .dropdown-item {
            background: #0f0f0f !important;
            color: #ffffff !important;
            border-color: #1f1f1f !important;
        }
        .dropdown-item:hover {
            background: #111111 !important;
            color: #f5f5f5 !important;
        }
        a { color: inherit; text-decoration: none; }
        
        /* Full Screen Hero Section */
        .hero-fullscreen {
            position: relative;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            overflow: hidden;
        }
        
        .hero-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            position: absolute;
            top: 0;
            left: 0;
        }
        
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, 
                rgba(0,0,0,0.8) 0%, 
                rgba(0,0,0,0.6) 50%,
                rgba(0,0,0,0.9) 100%);
            z-index: 2;
        }
        
        .hero-content {
            position: relative;
            z-index: 3;
            text-align: center;
            color: white;
            padding: 20px;
            max-width: 1200px;
            width: 100%;
        }
        
        .hero-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(3rem, 8vw, 6rem);
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -0.02em;
            margin: 0 0 30px;
            color: #ffffff !important;
            text-shadow: 
                3px 3px 6px rgba(0,0,0,0.9),
                0 0 20px rgba(0,0,0,0.7),
                0 0 40px rgba(0,0,0,0.5),
                2px 2px 8px rgba(255,255,255,0.4);
            animation: heroTitleFadeIn 1.5s ease-out;
            background: none !important;
            -webkit-background-clip: unset !important;
            -webkit-text-fill-color: #ffffff !important;
            background-clip: unset !important;
            filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.8));
        }
        
        .hero-subtitle {
            font-size: clamp(1.2rem, 3vw, 1.8rem);
            font-weight: 300;
            margin: 0 0 40px;
            color: #e0e0e0;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.8);
            animation: heroSubtitleFadeIn 1.5s ease-out 0.3s both;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .hero-cta {
            display: inline-flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
            animation: heroCtaFadeIn 1.5s ease-out 0.6s both;
        }
        
        .btn-hero {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 18px 40px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: all 0.3s ease;
            text-decoration: none;
            border: 2px solid transparent;
        }
        
        .btn-hero-primary {
            background: linear-gradient(135deg, #ffffff 0%, #f0f0f0 100%);
            color: #000000;
            box-shadow: 0 10px 30px rgba(255,255,255,0.2);
        }
        
        .btn-hero-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(255,255,255,0.3);
        }
        
        .btn-hero-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        
        .btn-hero-secondary:hover {
            background: white;
            color: black;
            transform: translateY(-2px);
        }
        
        @keyframes heroTitleFadeIn {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes heroSubtitleFadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes heroCtaFadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Content sections after hero */
        .content-section {
            padding: 80px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 900;
            text-align: center;
            margin-bottom: 50px;
            color: var(--text);
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        
        .feature-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(255,255,255,0.1);
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #ffffff 0%, #f0f0f0 100%);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: black;
        }
        
        .feature-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text);
        }
        
        .feature-description {
            color: var(--muted);
            line-height: 1.6;
        }
            border-radius: 4px;
            border: 1px solid var(--border);
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            transition: all 0.3s ease;
            cursor: pointer;
            background: var(--surface);
            color: var(--text);
        }
        .btn-primary {
            background: var(--accent);
            color: var(--bg);
            border-color: var(--accent);
        }
        .btn-secondary {
            background: transparent;
            border-color: var(--border);
            color: var(--text);
        }
        .btn-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
        }
        .btn-primary:hover {
            background: var(--gray-light);
            color: var(--bg);
        }
        .btn-secondary:hover {
            background: var(--surface);
            border-color: var(--text);
        }
        .hero-media {
            position: relative;
            display: grid;
            gap: 20px;
        }
        .media-card {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            background: var(--surface);
            border: 1px solid var(--border);
        }
        .media-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            filter: grayscale(100%) contrast(1.1);
            transition: filter 0.3s ease;
        }
        .media-card:hover img {
            filter: grayscale(0%);
        }
        .media-stack {
            position: relative;
            height: 480px;
        }
        .media-stack .main {
            position: absolute;
            inset: 0;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid var(--border);
            background: var(--card);
        }
        .media-stack .float-1 {
            position: absolute;
            bottom: -20px;
            left: -20px;
            width: 40%;
            aspect-ratio: 4/3;
            border-radius: 4px;
            overflow: hidden;
            border: 1px solid var(--border);
            z-index: 3;
        }
        .media-stack .float-2 {
            position: absolute;
            top: -20px;
            right: -20px;
            width: 42%;
            aspect-ratio: 4/3;
            border-radius: 4px;
            overflow: hidden;
            border: 1px solid var(--border);
            z-index: 3;
        }
        .small-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-top: 24px;
        }
        .info-card {
            padding: 20px;
            border-radius: 8px;
            background: var(--surface);
            border: 1px solid var(--border);
            display: grid;
            gap: 8px;
        }
        .info-card .title {
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text);
        }
        .info-card .meta {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.5;
        }
        .footer-note {
            margin: 60px auto 40px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .hero-title { font-size: clamp(2.5rem, 6vw, 4rem); }
            .hero-subtitle { font-size: clamp(1rem, 2.5vw, 1.4rem); }
            .features-grid { grid-template-columns: 1fr; gap: 20px; }
        }
        
        @media (max-width: 640px) {
            .hero-title { font-size: clamp(2rem, 5vw, 3rem); }
            .hero-subtitle { font-size: clamp(0.9rem, 2vw, 1.2rem); }
            .btn-hero { padding: 14px 28px; font-size: 14px; }
            .hero-cta { gap: 12px; }
            .content-section { padding: 60px 20px; }
        }
    </style>
</head>
<body>
    <?php include './headerSource.php'; ?>

    <!-- Full Screen Hero Section -->
    <section class="hero-fullscreen">
        <div class="hero-background">
            <img src="aitfImages/hero img.png" alt="Varkly Hero Image" class="hero-image">
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title">Welcome to Varkly</h1>
            <p class="hero-subtitle">Excellence in every detail. We deliver sophisticated solutions with uncompromising quality and precision engineering for the modern enterprise.</p>
            <div class="hero-cta">
                <a href="#" class="btn-hero btn-hero-primary">
                    <span>Discover Solutions</span>
                    <span>→</span>
                </a>
                <a href="#" class="btn-hero btn-hero-secondary">
                    <span>Learn More</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="content-section">
        <h2 class="section-title">Why Choose Varkly</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🔍</div>
                <h3 class="feature-title">Quality Audit</h3>
                <p class="feature-description">Comprehensive quality audit services ensuring compliance with international standards and best practices for your organization.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📋</div>
                <h3 class="feature-title">Auditing Excellence</h3>
                <p class="feature-description">Professional auditing solutions with meticulous attention to detail and systematic evaluation of your quality management systems.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">✅</div>
                <h3 class="feature-title">Certification Assessment</h3>
                <p class="feature-description">Expert certification assessment services with thorough evaluation and documentation to ensure successful compliance outcomes.</p>
            </div>
        </div>
    </section>

    <!-- Additional Content Section -->
    <section class="content-section">
        <h2 class="section-title">Our Commitment</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🏆</div>
                <h3 class="feature-title">Expert Craftsmanship</h3>
                <p class="feature-description">Years of expertise combined with innovative thinking to deliver exceptional results.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🤝</div>
                <h3 class="feature-title">Premium Service</h3>
                <p class="feature-description">White-glove treatment for every client partnership with dedicated support.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🌍</div>
                <h3 class="feature-title">Global Excellence</h3>
                <p class="feature-description">World-class solutions with local expertise and comprehensive support worldwide.</p>
            </div>
        </div>
    </section>

    <?php include './footer.php'; ?>

    <script>
        // Page initialization
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Varkly website loaded successfully');
        });
    </script>
</body>
</html>
