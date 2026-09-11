<!DOCTYPE html>
<html lang="en">
<head>
    <?php include './headsource.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>VARKLY GLOBAL PRIVATE LIMITED | Independent Conformity Assessment & Certification Body</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* ==========================================================================
           VARKLY GLOBAL - INDEPENDENT CONFORMITY ASSESSMENT BODY STYLES
           ========================================================================== */
        
        :root {
            --primary: #0f172a;
            --primary-dark: #020617;
            --accent: #FF6B00;
            --accent-hover: #e55e00;
            --accent-glow: rgba(255, 107, 0, 0.18);
            --surface: #f8fafc;
            --surface-card: #ffffff;
            --border: #e2e8f0;
            --border-hover: #cbd5e1;
            --text-dark: #0f172a;
            --text-muted: #475569;
            --text-light: #64748b;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            padding: 0 !important;
            padding-top: 0 !important; /* Hero image starts from the very top */
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #ffffff;
            color: var(--text-dark);
            line-height: 1.65;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* Container Layout */
        .page-container {
            width: 100%;
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .section-wrapper {
            padding: 85px 0;
            position: relative;
        }

        .section-wrapper.bg-alt {
            background-color: var(--surface);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        /* Section Headings */
        .section-header-center {
            text-align: center;
            max-width: 780px;
            margin: 0 auto 50px auto;
        }

        .section-eyebrow {
            display: inline-block;
            color: var(--accent);
            font-size: 0.9rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 10px;
        }

        .section-title {
            font-size: clamp(2rem, 3.8vw, 2.6rem);
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1.25;
            margin: 0 0 12px 0;
            letter-spacing: -0.5px;
        }

        .section-subtitle {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--accent);
            margin: 0 0 16px 0;
        }

        .section-desc {
            font-size: 1.05rem;
            color: var(--text-muted);
            line-height: 1.75;
            margin: 0;
        }

        /* ==========================================================================
           EXECUTIVE HERO SECTION (FULL-BLEED BEHIND NAVBAR)
           ========================================================================== */
        .hero-fullscreen-wrap {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            overflow: hidden;
            background-color: #070b16;
            padding-top: 110px; /* Perfect clearance for floating navbar */
            padding-bottom: 60px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .hero-bg-media {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .hero-bg-media img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            object-position: center right !important;
            display: block !important;
            filter: brightness(0.92) contrast(1.05);
            transform: scale(1.02);
            transition: transform 14s ease;
        }

        .hero-fullscreen-wrap:hover .hero-bg-media img {
            transform: scale(1.06);
        }

        /* Directional Gradient Scrim: Crisp contrast on left, glowing auditors & screens on right */
        .hero-bg-scrim {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 2;
            background: 
                /* Horizontal scrim: deep slate on left, fading smoothly towards the right */
                linear-gradient(90deg, 
                    rgba(7, 11, 22, 0.96) 0%, 
                    rgba(7, 11, 22, 0.90) 38%, 
                    rgba(7, 11, 22, 0.65) 58%, 
                    rgba(7, 11, 22, 0.20) 78%, 
                    rgba(7, 11, 22, 0.40) 100%
                ),
                /* Top & bottom vignettes */
                linear-gradient(180deg, 
                    rgba(7, 11, 22, 0.85) 0%, 
                    rgba(7, 11, 22, 0.20) 25%, 
                    rgba(7, 11, 22, 0.15) 75%, 
                    rgba(7, 11, 22, 0.98) 100%
                );
        }

        .hero-grid-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 3;
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
            background-size: 48px 48px;
            pointer-events: none;
        }

        .hero-split-content {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 40px;
            align-items: center;
            width: 100%;
        }

        /* Hero Left: Content */
        .hero-main-content {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            text-align: left;
            max-width: 680px;
            color: #ffffff;
        }

        .hero-eyebrow-pill {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: rgba(255, 107, 0, 0.14);
            border: 1px solid rgba(255, 107, 0, 0.45);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 750;
            color: #ff9d42;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 18px;
            backdrop-filter: blur(10px);
        }

        .hero-pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #FF6B00;
            box-shadow: 0 0 0 0 rgba(255, 107, 0, 0.7);
            animation: pulseOrange 2s infinite;
        }

        @keyframes pulseOrange {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(255, 107, 0, 0.7);
            }
            70% {
                transform: scale(1);
                box-shadow: 0 0 0 8px rgba(255, 107, 0, 0);
            }
            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(255, 107, 0, 0);
            }
        }

        .hero-headline {
            font-size: clamp(2.2rem, 3.8vw, 3.2rem);
            font-weight: 900;
            line-height: 1.15;
            letter-spacing: -0.6px;
            margin: 0 0 14px 0;
            color: #ffffff;
        }

        .hero-headline .gradient-text {
            background: linear-gradient(135deg, #FF6B00 0%, #FFA800 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline;
        }

        .hero-tagline {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: clamp(1.05rem, 1.6vw, 1.25rem);
            font-weight: 650;
            color: #FF8C00;
            margin-bottom: 18px;
            letter-spacing: 0.3px;
        }

        .hero-tagline::before {
            content: '';
            width: 22px;
            height: 3px;
            background: #FF6B00;
            border-radius: 2px;
        }

        .hero-lead-text {
            font-size: 1.05rem;
            line-height: 1.7;
            color: #e2e8f0;
            margin-bottom: 10px;
            font-weight: 400;
        }

        .hero-sublead-text {
            font-size: 0.95rem;
            line-height: 1.65;
            color: #94a3b8;
            margin-bottom: 26px;
        }

        .hero-cta-group {
            display: flex;
            gap: 14px;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .btn-hero-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #FF6B00 0%, #FF8C00 100%);
            color: #ffffff !important;
            padding: 14px 32px;
            border-radius: 50px;
            font-size: 0.98rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            border: 2px solid #FF6B00;
            box-shadow: 0 8px 24px rgba(255, 107, 0, 0.45);
            transition: all 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
            cursor: pointer;
        }

        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(255, 107, 0, 0.65);
            background: linear-gradient(135deg, #FF7A1A 0%, #FF991A 100%);
        }

        .btn-hero-primary .arrow-icon {
            transition: transform 0.3s ease;
        }

        .btn-hero-primary:hover .arrow-icon {
            transform: translateX(4px);
        }

        .btn-hero-secondary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff !important;
            padding: 14px 28px;
            border-radius: 50px;
            font-size: 0.98rem;
            font-weight: 600;
            letter-spacing: 0.3px;
            border: 2px solid rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            transition: all 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
            cursor: pointer;
        }

        .btn-hero-secondary:hover {
            background: rgba(255, 255, 255, 0.18);
            border-color: #ffffff;
            transform: translateY(-3px);
        }

        .hero-trust-chips {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            width: 100%;
        }

        .trust-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.86rem;
            font-weight: 500;
            color: #cbd5e1;
        }

        .trust-chip i {
            color: #FF6B00;
            font-size: 0.92rem;
        }

        /* Hero Right: Modern Floating Glass Badge */
        .hero-visual-side {
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .hero-glass-card {
            background: rgba(15, 23, 42, 0.68);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            max-width: 360px;
            width: 100%;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .hero-glass-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 28px 60px rgba(0, 0, 0, 0.65), 0 0 25px rgba(255, 107, 0, 0.25);
            border-color: rgba(255, 107, 0, 0.5);
        }

        .glass-card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .glass-card-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(255, 107, 0, 0.25), rgba(255, 140, 0, 0.45));
            color: #FF8C00;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
            border: 1px solid rgba(255, 107, 0, 0.45);
        }

        .glass-card-title {
            font-size: 1rem;
            font-weight: 750;
            color: #ffffff;
            line-height: 1.25;
            margin: 0;
        }

        .glass-card-sub {
            font-size: 0.78rem;
            color: #ff9d42;
            font-weight: 600;
            margin-top: 3px;
        }

        .glass-card-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.12);
            margin: 12px 0;
        }

        .glass-card-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .mini-pill {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #e2e8f0;
            font-size: 0.74rem;
            font-weight: 600;
            padding: 4px 11px;
            border-radius: 50px;
            letter-spacing: 0.3px;
        }

        /* Buttons */
        .btn-brand-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #FF6B00 0%, #FF8C00 100%);
            color: #ffffff !important;
            padding: 15px 36px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.4px;
            border: 2px solid #FF6B00;
            box-shadow: 0 6px 22px rgba(255, 107, 0, 0.4);
            transition: all 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
            cursor: pointer;
        }

        .btn-brand-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255, 107, 0, 0.6);
            background: linear-gradient(135deg, #FF7A1A 0%, #FF991A 100%);
        }

        .btn-brand-secondary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff !important;
            padding: 15px 34px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 0.4px;
            border: 2px solid rgba(255, 255, 255, 0.35);
            backdrop-filter: blur(8px);
            transition: all 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
            cursor: pointer;
        }

        .btn-brand-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: #ffffff;
            transform: translateY(-3px);
        }

        .btn-brand-outline-dark {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: transparent;
            color: var(--text-dark) !important;
            padding: 14px 34px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 700;
            border: 2px solid var(--border-hover);
            transition: all 0.3s ease;
        }

        .btn-brand-outline-dark:hover {
            background: var(--text-dark);
            color: #ffffff !important;
            border-color: var(--text-dark);
            transform: translateY(-2px);
        }

        /* 2-Column Showcase Cards (About, Conformity Assessment, ISO 9001) */
        .showcase-card {
            background: var(--surface-card);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: clamp(32px, 5vw, 56px);
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 48px;
            align-items: center;
            box-shadow: 0 8px 30px rgba(15, 23, 42, 0.04);
            transition: all 0.35s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .showcase-card:hover {
            box-shadow: 0 16px 45px rgba(15, 23, 42, 0.08);
            border-color: rgba(255, 107, 0, 0.3);
        }

        .showcase-card.reverse {
            grid-template-columns: 0.85fr 1.15fr;
        }

        .showcase-text h2 {
            font-size: clamp(1.8rem, 3.2vw, 2.3rem);
            font-weight: 800;
            color: var(--text-dark);
            margin: 0 0 10px 0;
        }

        .showcase-text h3 {
            font-size: 1.18rem;
            font-weight: 600;
            color: var(--accent);
            margin: 0 0 22px 0;
        }

        .showcase-text p {
            font-size: 1.05rem;
            line-height: 1.8;
            color: var(--text-muted);
            margin-bottom: 18px;
        }

        .showcase-text p:last-child {
            margin-bottom: 0;
        }

        .showcase-media {
            width: 100%;
            height: 360px;
            border-radius: 18px;
            overflow: hidden;
            background: #f8fafc;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.04);
        }

        .showcase-media img {
            max-width: 100% !important;
            max-height: 100% !important;
            width: auto !important;
            height: auto !important;
            object-fit: contain !important;
            border-radius: 12px;
            transition: transform 0.4s ease;
        }

        .showcase-card:hover .showcase-media img {
            transform: scale(1.04);
        }

        /* Service Cards Grid (ISO 9001, 14001, 45001) */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-bottom: 45px;
        }

        .service-box {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
            display: flex;
            flex-direction: column;
            transition: all 0.35s cubic-bezier(0.2, 0.8, 0.2, 1);
            position: relative;
        }

        .service-box:hover {
            transform: translateY(-8px);
            border-color: var(--accent);
            box-shadow: 0 20px 45px rgba(255, 107, 0, 0.16);
        }

        .service-box-img {
            width: 100%;
            height: 220px;
            overflow: hidden;
            position: relative;
            background: #f1f5f9;
        }

        .service-box-img img {
            width: 100% !important;
            height: 100% !important;
            max-height: 220px !important;
            object-fit: cover !important;
            display: block !important;
            transition: transform 0.5s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .service-box:hover .service-box-img img {
            transform: scale(1.08);
        }

        .service-box-content {
            padding: 28px 24px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .service-box-content h4 {
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--text-dark);
            margin: 0 0 6px 0;
        }

        .service-box-content strong {
            display: block;
            color: var(--accent);
            font-size: 0.96rem;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .service-box-content p {
            font-size: 0.96rem;
            line-height: 1.65;
            color: var(--text-muted);
            margin: 0;
        }

        /* Our Principles (5 Cards with illusimage) */
        .principles-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
        }

        .principle-box {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            text-align: center;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
            transition: all 0.35s cubic-bezier(0.2, 0.8, 0.2, 1);
            position: relative;
        }

        .principle-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #FF6B00, #FF8C00);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .principle-box:hover {
            transform: translateY(-8px);
            border-color: rgba(255, 107, 0, 0.45);
            box-shadow: 0 16px 36px rgba(255, 107, 0, 0.14);
        }

        .principle-box:hover::before {
            opacity: 1;
        }

        .principle-box-media {
            width: 100%;
            height: 155px;
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 14px;
            overflow: hidden;
        }

        .principle-box-media img {
            max-width: 100% !important;
            max-height: 100% !important;
            width: auto !important;
            height: auto !important;
            object-fit: contain !important;
            display: block !important;
            margin: 0 auto;
            transition: transform 0.4s ease;
        }

        .principle-box:hover .principle-box-media img {
            transform: scale(1.08);
        }

        .principle-box-body {
            padding: 22px 18px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .principle-box-body h4 {
            font-size: 1.18rem;
            font-weight: 800;
            color: var(--text-dark);
            margin: 0 0 10px 0;
        }

        .principle-box-body p {
            font-size: 0.92rem;
            line-height: 1.6;
            color: var(--text-muted);
            margin: 0;
        }

        /* Why Varkly Global (4 Feature Cards) */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }

        .feature-item-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px 22px;
            text-align: left;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            transition: all 0.35s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-item-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #FF6B00, #FF8C00);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .feature-item-card:hover {
            transform: translateY(-6px);
            border-color: rgba(255, 107, 0, 0.4);
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
        }

        .feature-item-card:hover::before {
            opacity: 1;
        }

        .feature-icon-badge {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: rgba(255, 107, 0, 0.1);
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 16px;
        }

        .feature-item-card h4 {
            font-size: 1.15rem;
            font-weight: 750;
            color: var(--text-dark);
            margin: 0 0 10px 0;
        }

        .feature-item-card p {
            font-size: 0.92rem;
            line-height: 1.6;
            color: var(--text-muted);
            margin: 0;
        }

        /* Certification Process (5 Step Cards) */
        .process-steps-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .process-step-box {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 26px 20px;
            text-align: left;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            transition: all 0.35s ease;
            position: relative;
        }

        .process-step-box:hover {
            transform: translateY(-6px);
            border-color: var(--accent);
            box-shadow: 0 14px 32px rgba(255, 107, 0, 0.12);
        }

        .step-num-pill {
            display: inline-block;
            font-size: 0.85rem;
            font-weight: 800;
            color: var(--accent);
            background: rgba(255, 107, 0, 0.1);
            padding: 4px 12px;
            border-radius: 20px;
            margin-bottom: 14px;
            letter-spacing: 0.5px;
        }

        .process-step-box h4 {
            font-size: 1.15rem;
            font-weight: 750;
            color: var(--text-dark);
            margin: 0 0 10px 0;
        }

        .process-step-box p {
            font-size: 0.92rem;
            line-height: 1.6;
            color: var(--text-muted);
            margin: 0;
        }

        /* Certificate Verification (Highlight Box) */
        .verification-box {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: clamp(36px, 6vw, 60px);
            text-align: center;
            max-width: 900px;
            margin: 0 auto;
            box-shadow: 0 10px 35px rgba(15, 23, 42, 0.04);
            transition: all 0.35s ease;
        }

        .verification-box:hover {
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
            border-color: rgba(255, 107, 0, 0.3);
        }

        .verification-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: rgba(255, 107, 0, 0.1);
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 20px auto;
        }

        /* Start Your Certification (CTA Dark Banner) */
        .cta-dark-banner {
            background: linear-gradient(135deg, #0b1120 0%, #1e293b 100%);
            border-radius: 24px;
            padding: clamp(40px, 6vw, 64px);
            text-align: center;
            color: #ffffff;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
            max-width: 1080px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
        }

        .cta-dark-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 107, 0, 0.08) 0%, transparent 60%);
            pointer-events: none;
        }

        .cta-dark-banner h2 {
            font-size: clamp(2rem, 3.8vw, 2.6rem);
            font-weight: 800;
            color: #ffffff;
            margin: 0 0 10px 0;
        }

        .cta-dark-banner h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #FF8C00;
            margin: 0 0 20px 0;
        }

        .cta-dark-banner p.lead-text {
            font-size: 1.15rem;
            color: #f1f5f9;
            margin: 0 auto 10px auto;
            max-width: 720px;
        }

        .cta-dark-banner p.sub-text {
            font-size: 1rem;
            color: #cbd5e1;
            margin: 0 auto 32px auto;
            max-width: 720px;
        }

        /* ==========================================================================
           MODERN CLASSY LANDING & SCROLL ANIMATION SYSTEM
           ========================================================================== */

        /* Top Reading Scroll Progress Indicator */
        .scroll-progress-indicator {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0%;
            background: linear-gradient(90deg, #FF6B00 0%, #FF8C00 45%, #FFA800 80%, #FF6B00 100%);
            z-index: 999999;
            box-shadow: 0 0 14px rgba(255, 107, 0, 0.7);
            transition: width 0.08s ease-out;
            pointer-events: none;
        }

        /* Hero Ambient Glowing Orb */
        .hero-ambient-orb {
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 107, 0, 0.16) 0%, rgba(255, 140, 0, 0.05) 50%, transparent 70%);
            top: 15%;
            left: 40%;
            z-index: 2;
            filter: blur(60px);
            pointer-events: none;
            animation: ambientPulse 8s ease-in-out infinite alternate;
        }

        @keyframes ambientPulse {
            0% {
                opacity: 0.35;
                transform: scale(0.95) translate(0, 0);
            }
            100% {
                opacity: 0.7;
                transform: scale(1.15) translate(25px, -15px);
            }
        }

        /* Hero Initial Landing Keyframes (Page Load) */
        @keyframes heroFadeDown {
            0% {
                opacity: 0;
                transform: translateY(-20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes heroFadeUp {
            0% {
                opacity: 0;
                transform: translateY(32px);
                filter: blur(4px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
                filter: blur(0);
            }
        }

        @keyframes heroGlassIn {
            0% {
                opacity: 0;
                transform: translateX(45px) scale(0.94);
                filter: blur(5px);
            }
            100% {
                opacity: 1;
                transform: translateX(0) scale(1);
                filter: blur(0);
            }
        }

        @keyframes heroFloatAmbient {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-12px) rotate(0.4deg);
            }
        }

        @keyframes heroBgZoom {
            0% {
                transform: scale(1.08);
            }
            100% {
                transform: scale(1.02);
            }
        }

        /* Applied Hero Landing Entrance */
        .hero-bg-media img {
            animation: heroBgZoom 3.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .hero-eyebrow-pill {
            animation: heroFadeDown 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.12s both;
        }

        .hero-headline {
            animation: heroFadeUp 0.95s cubic-bezier(0.16, 1, 0.3, 1) 0.25s both;
        }

        .hero-tagline {
            animation: heroFadeUp 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.38s both;
        }

        .hero-lead-text {
            animation: heroFadeUp 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.50s both;
        }

        .hero-sublead-text {
            animation: heroFadeUp 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.60s both;
        }

        .hero-cta-group {
            animation: heroFadeUp 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.72s both;
        }

        .hero-trust-chips .trust-chip:nth-child(1) {
            animation: heroFadeUp 0.75s cubic-bezier(0.16, 1, 0.3, 1) 0.84s both;
        }
        .hero-trust-chips .trust-chip:nth-child(2) {
            animation: heroFadeUp 0.75s cubic-bezier(0.16, 1, 0.3, 1) 0.94s both;
        }
        .hero-trust-chips .trust-chip:nth-child(3) {
            animation: heroFadeUp 0.75s cubic-bezier(0.16, 1, 0.3, 1) 1.04s both;
        }

        .hero-visual-side {
            animation: heroGlassIn 1.1s cubic-bezier(0.16, 1, 0.3, 1) 0.4s both;
        }

        .hero-glass-card {
            animation: heroFloatAmbient 6.5s ease-in-out 1.6s infinite alternate;
        }

        .hero-glass-card:hover {
            animation-play-state: paused;
        }

        /* ==========================================================================
           SCROLL REVEAL & STAGGER SYSTEM
           ========================================================================== */
        .reveal-fade {
            opacity: 0;
            transform: translateY(32px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), 
                        transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }

        .reveal-fade.is-revealed {
            opacity: 1;
            transform: translateY(0);
        }

        /* Staggered Grid Items */
        .reveal-stagger > * {
            opacity: 0;
            transform: translateY(32px);
            transition: opacity 0.75s cubic-bezier(0.16, 1, 0.3, 1), 
                        transform 0.75s cubic-bezier(0.16, 1, 0.3, 1),
                        box-shadow 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                        border-color 0.35s ease,
                        transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }

        .reveal-stagger.is-revealed > *:nth-child(1) { opacity: 1; transform: translateY(0); transition-delay: 0.06s; }
        .reveal-stagger.is-revealed > *:nth-child(2) { opacity: 1; transform: translateY(0); transition-delay: 0.15s; }
        .reveal-stagger.is-revealed > *:nth-child(3) { opacity: 1; transform: translateY(0); transition-delay: 0.24s; }
        .reveal-stagger.is-revealed > *:nth-child(4) { opacity: 1; transform: translateY(0); transition-delay: 0.33s; }
        .reveal-stagger.is-revealed > *:nth-child(5) { opacity: 1; transform: translateY(0); transition-delay: 0.42s; }
        .reveal-stagger.is-revealed > *:nth-child(6) { opacity: 1; transform: translateY(0); transition-delay: 0.51s; }

        /* Showcase Cards Split Reveal */
        .showcase-card {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1), 
                        transform 0.85s cubic-bezier(0.16, 1, 0.3, 1),
                        box-shadow 0.4s ease,
                        border-color 0.4s ease;
        }

        .showcase-card.is-revealed {
            opacity: 1;
            transform: translateY(0);
        }

        .showcase-card .showcase-text {
            opacity: 0;
            transform: translateX(-24px);
            transition: opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.15s,
                        transform 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.15s;
        }

        .showcase-card.reverse .showcase-text {
            transform: translateX(24px);
        }

        .showcase-card.is-revealed .showcase-text {
            opacity: 1;
            transform: translateX(0);
        }

        .showcase-card .showcase-media {
            opacity: 0;
            transform: scale(0.95);
            transition: opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.22s,
                        transform 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.22s;
            overflow: hidden;
            border-radius: 18px;
        }

        .showcase-card.is-revealed .showcase-media {
            opacity: 1;
            transform: scale(1);
        }

        .showcase-card .showcase-media img {
            transition: transform 0.75s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .showcase-card:hover .showcase-media img {
            transform: scale(1.05);
        }

        /* Verification Box & CTA Banner Entrance */
        .verification-box, .cta-dark-banner {
            opacity: 0;
            transform: scale(0.96) translateY(24px);
            transition: opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1), 
                        transform 0.85s cubic-bezier(0.16, 1, 0.3, 1),
                        box-shadow 0.4s ease,
                        border-color 0.4s ease;
        }

        .verification-box.is-revealed, .cta-dark-banner.is-revealed {
            opacity: 1;
            transform: scale(1) translateY(0);
        }

        .verification-box:hover {
            box-shadow: 0 18px 50px rgba(15, 23, 42, 0.08);
            border-color: rgba(255, 107, 0, 0.25);
        }

        /* Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Responsive Breakpoints */
        @media (max-width: 1100px) {
            .principles-grid, .process-steps-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 992px) {
            .hero-fullscreen-wrap {
                padding-top: 110px;
                min-height: auto;
                padding-bottom: 60px;
            }
            .hero-split-content {
                grid-template-columns: 1fr;
                gap: 36px;
                text-align: center;
            }
            .hero-main-content {
                align-items: center;
                text-align: center;
                max-width: 100%;
            }
            .hero-tagline::before {
                display: none;
            }
            .hero-cta-group {
                justify-content: center;
            }
            .hero-trust-chips {
                justify-content: center;
            }
            .hero-visual-side {
                justify-content: center;
            }
            .hero-glass-card {
                max-width: 440px;
            }
            .showcase-card, .showcase-card.reverse {
                grid-template-columns: 1fr;
                gap: 32px;
                text-align: center;
            }
            .showcase-media {
                max-width: 380px;
                height: 280px;
                margin: 0 auto;
            }
            .services-grid {
                grid-template-columns: 1fr;
                max-width: 440px;
                margin-left: auto;
                margin-right: auto;
            }
        }

        @media (max-width: 720px) {
            .section-wrapper {
                padding: 60px 0;
            }
            .principles-grid, .features-grid, .process-steps-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }
            .hero-cta-group {
                flex-direction: column;
                width: 100%;
            }
            .btn-hero-primary, .btn-hero-secondary, .btn-brand-primary, .btn-brand-secondary, .btn-brand-outline-dark {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 540px) {
            .hero-fullscreen-wrap {
                padding-top: 100px;
                padding-bottom: 45px;
            }
            .hero-trust-chips {
                flex-direction: column;
                gap: 10px;
            }
        }

        @media (max-width: 480px) {
            .principles-grid, .features-grid, .process-steps-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Top Reading Scroll Progress Bar -->
    <div class="scroll-progress-indicator" id="scrollProgress"></div>

    <?php include './headerSource.php'; ?>

    <!-- ==========================================
         SECTION 1: HERO SECTION (FULL-BLEED BEHIND NAVBAR)
         ========================================== -->
    <section class="hero-fullscreen-wrap" id="hero">
        <!-- High-res Executive Auditor Background extending behind navbar -->
        <div class="hero-bg-media">
            <img src="aitfImages/hero_executive.jpg" alt="Varkly Global Corporate Audit Assessment">
        </div>
        
        <!-- Multi-layer Directional Scrim for crisp typography & glowing holographic UI -->
        <div class="hero-bg-scrim"></div>
        <div class="hero-grid-pattern"></div>
        <div class="hero-ambient-orb"></div>

        <div class="page-container" style="position: relative; z-index: 5;">
            <div class="hero-split-content">
                <!-- Left Column: Content & Actions -->
                <div class="hero-main-content">
                    <div class="hero-eyebrow-pill">
                        <span class="hero-pulse-dot"></span>
                        VARKLY GLOBAL PRIVATE LIMITED
                    </div>

                    <h1 class="hero-headline">
                        Independent Conformity <br>
                        <span class="gradient-text">Assessment &amp; Certification</span> Body
                    </h1>

                    <div class="hero-tagline">
                        Independent. Impartial. Unbiased.
                    </div>

                    <p class="hero-lead-text">
                        Varkly Global Private Limited provides conformity assessment and certification services for management systems based on internationally recognized ISO standards.
                    </p>

                    <p class="hero-sublead-text">
                        We assess organizations against applicable requirements and provide certification through an unbiased and impartial certification process.
                    </p>

                    <div class="hero-cta-group">
                        <a href="application.php" class="btn-hero-primary">
                            <span>Apply for Certification</span>
                            <i class="fas fa-arrow-right arrow-icon"></i>
                        </a>
                        <a href="#services" class="btn-hero-secondary">
                            <i class="fas fa-layer-group"></i>
                            <span>Explore Our Services</span>
                        </a>
                    </div>

                    <div class="hero-trust-chips">
                        <div class="trust-chip">
                            <i class="fas fa-shield-halved"></i>
                            <span>ISO Standards Certified</span>
                        </div>
                        <div class="trust-chip">
                            <i class="fas fa-scale-balanced"></i>
                            <span>100% Impartial &amp; Independent</span>
                        </div>
                        <div class="trust-chip">
                            <i class="fas fa-user-check"></i>
                            <span>Competent Assessors</span>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Interactive Frosted Glass Card -->
                <div class="hero-visual-side">
                    <div class="hero-glass-card">
                        <div class="glass-card-header">
                            <div class="glass-card-icon">
                                <i class="fas fa-award"></i>
                            </div>
                            <div>
                                <div class="glass-card-title">Conformity Assessment</div>
                                <div class="glass-card-sub">Impartial &amp; Independent Body</div>
                            </div>
                        </div>
                        <div class="glass-card-divider"></div>
                        <div class="glass-card-badges">
                            <span class="mini-pill">ISO 9001 (QMS)</span>
                            <span class="mini-pill">ISO 14001 (EMS)</span>
                            <span class="mini-pill">ISO 45001 (OHSMS)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         SECTION 2: ABOUT VARKLY GLOBAL
         ========================================== -->
    <section class="section-wrapper reveal-fade" id="about">
        <div class="page-container">
            <div class="showcase-card">
                <div class="showcase-text">
                    <span class="section-eyebrow">ABOUT VARKLY GLOBAL</span>
                    <h2>About Varkly Global</h2>
                    <h3>Independent Assessment. Trusted Certification.</h3>
                    <p style="font-weight: 500; color: var(--text-dark);">
                        Varkly Global Private Limited is an independent conformity assessment body providing management system certification services.
                    </p>
                    <p>
                        Our work is built around <strong>independence, impartiality and professional competence</strong>. We assess management systems against applicable ISO standards and make certification decisions based on the results of the assessment.
                    </p>
                </div>
                <div class="showcase-media">
                    <img src="aitfImages/qulity img.jpeg" alt="About Varkly Global Assessment">
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         SECTION 3: OUR SERVICES
         ========================================== -->
    <section class="section-wrapper bg-alt reveal-fade" id="services">
        <div class="page-container">
            <div class="section-header-center">
                <span class="section-eyebrow">OUR SERVICES</span>
                <h2 class="section-title">Our Services</h2>
                <div class="section-subtitle">Management System Certification</div>
                <p class="section-desc">
                    We provide conformity assessment and certification services for internationally recognized management system standards.
                </p>
            </div>

            <div class="services-grid reveal-stagger">
                <!-- ISO 9001 -->
                <div class="service-box">
                    <div class="service-box-img">
                        <img src="aitfImages/qms.jpeg" alt="ISO 9001 Quality Management System">
                    </div>
                    <div class="service-box-content">
                        <h4>ISO 9001</h4>
                        <strong>Quality Management System</strong>
                        <p>Certification of Quality Management Systems based on the requirements of ISO 9001.</p>
                    </div>
                </div>

                <!-- ISO 14001 -->
                <div class="service-box">
                    <div class="service-box-img">
                        <img src="aitfImages/ems.jpeg" alt="ISO 14001 Environmental Management System">
                    </div>
                    <div class="service-box-content">
                        <h4>ISO 14001</h4>
                        <strong>Environmental Management System</strong>
                        <p>Certification of Environmental Management Systems based on the requirements of ISO 14001.</p>
                    </div>
                </div>

                <!-- ISO 45001 -->
                <div class="service-box">
                    <div class="service-box-img">
                        <img src="aitfImages/ohsms.jpeg" alt="ISO 45001 Occupational Health & Safety">
                    </div>
                    <div class="service-box-content">
                        <h4>ISO 45001</h4>
                        <strong>Occupational Health &amp; Safety Management System</strong>
                        <p>Certification of Occupational Health &amp; Safety Management Systems based on the requirements of ISO 45001.</p>
                    </div>
                </div>
            </div>

            <div style="text-align: center;">
                <a href="aboutISO.php" class="btn-brand-outline-dark">View All Services</a>
            </div>
        </div>
    </section>

    <!-- ==========================================
         SECTION 4: OUR PRINCIPLES (ILLUSIMAGE)
         ========================================== -->
    <section class="section-wrapper reveal-fade" id="principles">
        <div class="page-container">
            <div class="section-header-center">
                <span class="section-eyebrow">OUR PRINCIPLES</span>
                <h2 class="section-title">Our Principles</h2>
                <div class="section-subtitle">What We Stand For</div>
            </div>

            <div class="principles-grid reveal-stagger">
                <!-- Impartiality -->
                <div class="principle-box">
                    <div class="principle-box-media">
                        <img src="illusimage/impartiality.jpg" alt="Impartiality">
                    </div>
                    <div class="principle-box-body">
                        <h4>Impartiality</h4>
                        <p>We maintain impartiality throughout our assessment and certification activities.</p>
                    </div>
                </div>

                <!-- Independence -->
                <div class="principle-box">
                    <div class="principle-box-media">
                        <img src="illusimage/independence.jpg" alt="Independence">
                    </div>
                    <div class="principle-box-body">
                        <h4>Independence</h4>
                        <p>Our certification activities are carried out independently and without conflicts of interest.</p>
                    </div>
                </div>

                <!-- Competence -->
                <div class="principle-box">
                    <div class="principle-box-media">
                        <img src="illusimage/competance.webp" alt="Competence">
                    </div>
                    <div class="principle-box-body">
                        <h4>Competence</h4>
                        <p>Our assessments are conducted by qualified, certified auditors with relevant technical knowledge and experience.</p>
                    </div>
                </div>

                <!-- Confidentiality -->
                <div class="principle-box">
                    <div class="principle-box-media">
                        <img src="illusimage/Confidentiality.avif" alt="Confidentiality">
                    </div>
                    <div class="principle-box-body">
                        <h4>Confidentiality</h4>
                        <p>We ensure complete confidentiality and strictly protect all client information, proprietary data, and audit findings.</p>
                    </div>
                </div>

                <!-- Integrity -->
                <div class="principle-box">
                    <div class="principle-box-media">
                        <img src="illusimage/integrity.webp" alt="Integrity">
                    </div>
                    <div class="principle-box-body">
                        <h4>Integrity</h4>
                        <p>We uphold the highest standards of integrity, ethics, and transparency in all our certification activities.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         SECTION 5: CONFORMITY ASSESSMENT
         ========================================== -->
    <section class="section-wrapper bg-alt reveal-fade" id="conformity-assessment">
        <div class="page-container">
            <div class="showcase-card reverse">
                <div class="showcase-media">
                    <img src="aitfImages/quality 2.jpeg" alt="Conformity Assessment by Varkly Global">
                </div>
                <div class="showcase-text">
                    <span class="section-eyebrow">ASSESSMENT METHODOLOGY</span>
                    <h2>Conformity Assessment</h2>
                    <h3>Assessment Against ISO Requirements</h3>
                    <p style="font-weight: 500; color: var(--text-dark);">
                        Varkly Global assesses management systems against the requirements of the relevant ISO standard.
                    </p>
                    <p>
                        Our assessments are carried out by competent assessors within a defined certification framework, with the final certification decision based on the assessment results.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         SECTION 6: WHY VARKLY GLOBAL
         ========================================== -->
    <section class="section-wrapper reveal-fade" id="why-varkly">
        <div class="page-container">
            <div class="section-header-center">
                <h2 class="section-title">Why Varkly Global</h2>
                <div class="section-subtitle">A Reliable Certification Process</div>
            </div>

            <div class="features-grid reveal-stagger">
                <!-- Impartial Decisions -->
                <div class="feature-item-card">
                    <div class="feature-icon-badge">
                        <i class="fas fa-gavel"></i>
                    </div>
                    <h4>Impartial Decisions</h4>
                    <p>Certification decisions are made without bias or conflict of interest.</p>
                </div>

                <!-- Competent Assessors -->
                <div class="feature-item-card">
                    <div class="feature-icon-badge">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h4>Competent Assessors</h4>
                    <p>Our assessors bring relevant technical knowledge and extensive audit experience.</p>
                </div>

                <!-- Consistent Process -->
                <div class="feature-item-card">
                    <div class="feature-icon-badge">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h4>Consistent Process</h4>
                    <p>Our certification activities follow established procedures and requirements.</p>
                </div>

                <!-- Ethical Standards -->
                <div class="feature-item-card">
                    <div class="feature-icon-badge">
                        <i class="fas fa-award"></i>
                    </div>
                    <h4>Ethical Standards</h4>
                    <p>We maintain high standards of integrity, confidentiality and ethical conduct.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         SECTION 7: ISO 9001 CERTIFICATION
         ========================================== -->
    <section class="section-wrapper bg-alt reveal-fade" id="iso-9001">
        <div class="page-container">
            <div class="showcase-card">
                <div class="showcase-text">
                    <span class="section-eyebrow">FEATURED STANDARD</span>
                    <h2>ISO 9001 Certification</h2>
                    <h3>Quality Management System Certification</h3>
                    <p style="font-weight: 500; color: var(--text-dark);">
                        ISO 9001 is the internationally recognized standard for Quality Management Systems.
                    </p>
                    <p>
                        Varkly Global conducts conformity assessments against ISO 9001 requirements and provides certification to organizations that meet the applicable requirements of the standard.
                    </p>
                    <div style="margin-top: 24px;">
                        <a href="aboutISO.php" class="btn-brand-outline-dark">Explore ISO 9001</a>
                    </div>
                </div>
                <div class="showcase-media">
                    <img src="aitfImages/ISO_9001-2015.jpg" alt="ISO 9001:2015 Certification">
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         SECTION 8: CERTIFICATION ROADMAP
         ========================================== -->
    <section class="section-wrapper reveal-fade" id="certification-roadmap">
        <div class="page-container">
            <div class="section-header-center">
                <span class="section-eyebrow">ROADMAP</span>
                <h2 class="section-title">Certification Roadmap</h2>
                <div class="section-subtitle">Key Stages of the 3-Year Assessment & Certification Cycle</div>
            </div>

            <div class="process-steps-grid reveal-stagger">
                <!-- 01 -->
                <div class="process-step-box">
                    <span class="step-num-pill">PHASE 01</span>
                    <h4>01 — Application & Scoping</h4>
                    <p>Scope determination, standard selection, and initial application review.</p>
                </div>

                <!-- 02 -->
                <div class="process-step-box">
                    <span class="step-num-pill">PHASE 02</span>
                    <h4>02 — Two-Stage Audit</h4>
                    <p>Stage 1 documentation evaluation followed by on-site Stage 2 compliance audit.</p>
                </div>

                <!-- 03 -->
                <div class="process-step-box">
                    <span class="step-num-pill">PHASE 03</span>
                    <h4>03 — Technical Review</h4>
                    <p>Objective evaluation of audit findings, compliance evidence, and corrective actions.</p>
                </div>

                <!-- 04 -->
                <div class="process-step-box">
                    <span class="step-num-pill">PHASE 04</span>
                    <h4>04 — Decision & Granting</h4>
                    <p>Independent certification granting decision by an impartial technical committee.</p>
                </div>

                <!-- 05 -->
                <div class="process-step-box">
                    <span class="step-num-pill">PHASE 05</span>
                    <h4>05 — Surveillance & Cycle</h4>
                    <p>Annual surveillance audits to ensure ongoing conformity throughout the 3-year cycle.</p>
                </div>
            </div>

            <div style="text-align: center;">
                <a href="certificationProcess.php" class="btn-brand-outline-dark">View Complete Detailed Process</a>
            </div>
        </div>
    </section>

    <!-- ==========================================
         SECTION 9: CERTIFICATE VERIFICATION
         ========================================== -->
    <section class="section-wrapper bg-alt reveal-fade" id="certificate-verification">
        <div class="page-container">
            <div class="verification-box">
                <div class="verification-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <span class="section-eyebrow">ONLINE VALIDATION</span>
                <h2 class="section-title">Certificate Verification</h2>
                <div class="section-subtitle">Verify a Varkly Global Certificate</div>
                <p class="section-desc" style="margin-bottom: 30px;">
                    Verify the certification status and scope of certificates issued by Varkly Global.
                </p>
                <div>
                    <a href="validation.php" class="btn-brand-primary">Verify Certificate</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         SECTION 10: START YOUR CERTIFICATION
         ========================================== -->
    <section class="section-wrapper reveal-fade" id="start-certification">
        <div class="page-container">
            <div class="cta-dark-banner">
                <span class="section-eyebrow" style="color: #FF8C00;">GET STARTED</span>
                <h2>Start Your Certification</h2>
                <h3>Apply for ISO Certification</h3>
                <p class="lead-text">
                    Take the first step towards certification with Varkly Global.
                </p>
                <p class="sub-text">
                    Submit your certification application and our team will review the details of your request.
                </p>
                <div class="hero-cta-group" style="justify-content: center;">
                    <a href="application.php" class="btn-brand-primary">Apply for Certification</a>
                    <a href="contactUS.php" class="btn-brand-secondary">Contact Us</a>
                </div>
            </div>
        </div>
    </section>

    <?php include './footer.php'; ?>

    <!-- Bootstrap JS bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Navbar transparent-to-solid transition & Scroll Progress Tracker
            const topHeader = document.querySelector('.top-header');
            const scrollProgressBar = document.getElementById('scrollProgress');

            function handleScroll() {
                const scrollY = window.scrollY;
                if (topHeader) {
                    if (scrollY > 35) {
                        topHeader.classList.add('header-scrolled');
                    } else {
                        topHeader.classList.remove('header-scrolled');
                    }
                }

                // Top scroll reading progress bar
                if (scrollProgressBar) {
                    const totalDocHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                    if (totalDocHeight > 0) {
                        const progress = (scrollY / totalDocHeight) * 100;
                        scrollProgressBar.style.width = Math.min(100, Math.max(0, progress)) + '%';
                    }
                }
            }

            window.addEventListener('scroll', handleScroll, { passive: true });
            handleScroll();

            // Smooth Scroll Reveal via IntersectionObserver
            const animatedTargets = document.querySelectorAll(
                '.reveal-fade, .reveal-stagger, .showcase-card, .verification-box, .cta-dark-banner'
            );

            if ('IntersectionObserver' in window) {
                const revealObserver = new IntersectionObserver(function(entries, observer) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-revealed');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { 
                    threshold: 0.12,
                    rootMargin: '0px 0px -40px 0px'
                });

                animatedTargets.forEach(function(el) {
                    revealObserver.observe(el);
                });
            } else {
                animatedTargets.forEach(function(el) {
                    el.classList.add('is-revealed');
                });
            }
        });
    </script>
</body>
</html>
