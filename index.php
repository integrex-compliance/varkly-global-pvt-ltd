﻿﻿﻿﻿﻿﻿﻿﻿﻿﻿﻿﻿﻿﻿﻿<!DOCTYPE html>
<html lang="en">
<head>
    <?php include './headSource.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Varkly Global Private Limited | Assessments and Audits</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS for responsive utilities -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Base Styles */     
      
        :root {
            --bg: #ffffff;
            --surface: #f6f7fb;
            --card: #ffffff;
            --border: #e5e7eb;
            --text: #0f172a;
            --muted: #475569;
            --accent: #0f172a;
            --gray-light: #f1f5f9;
            --gray-medium: #64748b;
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
            background: #ffffff !important;
            color: #0f172a !important;
            border-color: #e5e7eb !important;
        }
        .dropdown-item:hover {
            background: #f1f5f9 !important;
            color: #0f172a !important;
        }
        /* FAQ Section */
        .faq-section {
            padding: 80px 0;
        }
        
        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .faq-item {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .faq-item:hover {
            border-color: var(--accent);
            transform: translateY(-2px);
        }
        
        .faq-question {
            padding: 25px 30px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            color: var(--text);
            transition: all 0.3s ease;
        }
        
        .faq-question:hover {
            background: rgba(15, 23, 42, 0.04);
        }
        
        .faq-icon {
            font-size: 1.2rem;
            color: var(--accent);
            transition: transform 0.3s ease;
        }
        
        .faq-item.active .faq-icon {
            transform: rotate(45deg);
        }
        
        .faq-answer {
            padding: 0 30px;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            color: var(--muted);
            line-height: 1.6;
        }
        
        .faq-item.active .faq-answer {
            padding: 0 30px 25px;
            max-height: 500px;
        }

        /* FAQ Search */
        .faq-search-container {
            max-width: 600px;
            margin: 0 auto 40px;
        }
        
        .search-box {
            position: relative;
            display: flex;
            align-items: center;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 50px;
            padding: 15px 20px;
            margin-bottom: 30px;
        }
        
        .search-icon {
            color: var(--muted);
            margin-right: 15px;
            font-size: 16px;
        }
        
        .search-input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            color: var(--text);
            font-size: 16px;
            padding: 5px 0;
        }
        
        .search-input::placeholder {
            color: var(--muted);
        }
        
        .clear-btn {
            background: var(--accent);
            color: var(--bg);
            border: none;
            padding: 8px 16px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-left: 10px;
        }
        
        .clear-btn:hover {
            background: var(--text);
            color: var(--bg);
            transform: translateY(-2px);
        }
        
        .search-results {
            margin-top: 20px;
            padding: 15px;
            background: var(--card);
            border-radius: 12px;
            border: 1px solid var(--border);
            display: none;
        }
        
        .search-results.active {
            display: block;
        }
        
        .no-results {
            text-align: center;
            color: var(--muted);
            padding: 20px;
            font-style: italic;
        }
        
        .highlight {
            background: rgba(15, 23, 42, 0.08);
            padding: 2px 4px;
            border-radius: 4px;
            font-weight: 700;
        }

        a { color: inherit; text-decoration: none; }
        
        /* Modern Hero Section */
        .hero-fullscreen {
            position: relative;
            width: 100%;
            min-height: 100vh;
            padding-top: 100px; /* Added padding to move content below navbar */
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 0;
        }
        
        /* Enhanced Hero Section Background */
        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            overflow: hidden;
        }
        
        .hero-background::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, 
                rgba(255, 107, 0, 0.08) 0%, 
                rgba(15, 23, 42, 0.05) 25%, 
                rgba(255, 140, 0, 0.08) 50%,
                rgba(15, 23, 42, 0.05) 75%,
                rgba(255, 107, 0, 0.08) 100%);
            animation: heroBackgroundShift 12s ease-in-out infinite alternate;
        }

        @keyframes heroBackgroundShift {
            from {
                transform: translateX(0) translateY(0) scale(1);
            }
            to {
                transform: translateX(-30px) translateY(-30px) scale(1.05);
            }
        }

        /* Floating particles effect */
        .hero-background::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(255, 107, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(255, 140, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(15, 23, 42, 0.05) 0%, transparent 50%);
            animation: floatingParticles 15s ease-in-out infinite alternate;
        }

        @keyframes floatingParticles {
            from {
                transform: translateX(0) translateY(0) rotate(0deg);
            }
            to {
                transform: translateX(20px) translateY(-20px) rotate(5deg);
            }
        }
        
        .hero-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            position: absolute;
            top: 0;
            left: 0;
            filter: blur(2px) brightness(1.05) saturate(1.05);
        }
        
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                rgba(255,255,255,0.92) 0%, 
                rgba(255,255,255,0.86) 50%,
                rgba(255,255,255,0.90) 100%);
            z-index: 2;
        }
        
        .hero-content {
            position: relative;
            z-index: 3;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            align-items: center;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            padding: 0 20px;
            min-height: calc(100vh - 90px);
            box-sizing: border-box;
        }
        
        .hero-text-content {
            text-align: left;
            color: var(--text);
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 28px;
            border-radius: 50px;
            background: linear-gradient(135deg, rgba(255, 107, 0, 0.20) 0%, rgba(255, 140, 0, 0.15) 100%);
            border: 2px solid rgba(255, 107, 0, 0.30);
            color: #FF6B00;
            font-weight: 800;
            font-size: 1.15rem;
            letter-spacing: 0.03em;
            margin: 0 0 24px;
            width: fit-content;
            box-shadow: 0 20px 40px rgba(255, 107, 0, 0.20);
            animation: heroEyebrowPulse 3s ease-in-out infinite alternate, heroEyebrowFadeIn 1s ease-out;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .hero-eyebrow::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            animation: shimmer 4s ease-in-out infinite;
        }

        .hero-eyebrow::after {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #FF6B00, #FF8C00, #FF6B00);
            border-radius: 50px;
            z-index: -1;
            opacity: 0.6;
            animation: borderGlow 3s ease-in-out infinite alternate;
        }

        @keyframes borderGlow {
            from {
                opacity: 0.4;
                box-shadow: 0 0 20px rgba(255, 107, 0, 0.3);
            }
            to {
                opacity: 0.8;
                box-shadow: 0 0 30px rgba(255, 107, 0, 0.5);
            }
        }

        @keyframes heroEyebrowFadeIn {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes heroEyebrowPulse {
            from {
                transform: translateY(0);
                box-shadow: 0 15px 35px rgba(255, 107, 0, 0.15);
            }
            to {
                transform: translateY(-2px);
                box-shadow: 0 20px 45px rgba(255, 107, 0, 0.25);
            }
        }

        @keyframes shimmer {
            to {
                left: 100%;
            }
        }

        .hero-tagline {
            margin: 0 0 22px;
            color: var(--muted);
            font-weight: 700;
            font-size: 1.35rem;
            letter-spacing: -0.01em;
        }
        
        .hero-title {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: clamp(3rem, 5vw, 4.5rem);
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -0.04em;
            margin: 0 0 32px;
            color: var(--text) !important;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 30%, #334155 70%, #0f172a 100%);
            -webkit-background-clip: text !important;
            -webkit-text-fill-color: transparent !important;
            background-clip: text !important;
            max-width: 700px;
            position: relative;
            animation: heroTitleFadeIn 1.2s ease-out 0.3s both;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        .hero-title::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 0;
            width: 120px;
            height: 5px;
            background: linear-gradient(90deg, #FF6B00 0%, #FF8C00 50%, #FF6B00 100%);
            border-radius: 3px;
            animation: titleUnderline 2s ease-out 0.8s both;
            box-shadow: 0 2px 10px rgba(255, 107, 0, 0.3);
        }

        .hero-title::before {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, rgba(255, 107, 0, 0.3) 0%, transparent 100%);
            animation: titleLineExtend 2s ease-out 1s both;
        }

        @keyframes titleUnderline {
            from {
                width: 0;
                opacity: 0;
                transform: scaleX(0);
            }
            to {
                width: 120px;
                opacity: 1;
                transform: scaleX(1);
            }
        }

        @keyframes titleLineExtend {
            from {
                width: 120px;
                opacity: 0;
            }
            to {
                width: 100%;
                opacity: 1;
            }
        }
        
        .hero-subtitle {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: clamp(1.2rem, 2vw, 1.45rem);
            font-weight: 400;
            margin: 0 0 45px;
            color: var(--muted);
            line-height: 1.8;
            max-width: 580px;
            opacity: 0.95;
            animation: heroSubtitleFadeIn 1.2s ease-out 0.6s both;
            position: relative;
            padding-left: 24px;
            border-left: 4px solid rgba(255, 107, 0, 0.4);
            background: linear-gradient(90deg, rgba(255, 107, 0, 0.05) 0%, transparent 100%);
            padding-top: 8px;
            padding-bottom: 8px;
            border-radius: 0 8px 8px 0;
        }
        
        .hero-cta {
            display: inline-flex;
            gap: 20px;
            flex-wrap: wrap;
            align-items: center;
            animation: heroCtaFadeIn 1.2s ease-out 0.9s both;
            margin-top: 10px;
        }
        
        .btn-hero {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 18px 38px;
            border-radius: 12px;
            font-size: 17px;
            font-weight: 700;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            border: 2px solid transparent;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .btn-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: all 0.6s;
        }

        .btn-hero:hover::before {
            left: 100%;
        }
        
        .btn-hero-primary {
            background: var(--accent);
            color: #ffffff;
            border: 2px solid var(--accent);
        }
        
        .btn-hero-primary:hover {
            background: #111827;
            transform: translateY(-1px);
        }
        
        .btn-hero-secondary {
            background: transparent;
            color: var(--text);
            border: 2px solid rgba(15, 23, 42, 0.22);
        }
        
        .btn-hero-secondary:hover {
            background: rgba(15, 23, 42, 0.06);
            border-color: rgba(15, 23, 42, 0.32);
            transform: translateY(-1px);
        }
        
        .hero-visual {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .iso-graphic {
            width: 100%;
            max-width: 420px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.9) 100%);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border-radius: 20px;
            border: 2px solid rgba(255, 107, 0, 0.15);
            box-shadow: 0 25px 50px rgba(15, 23, 42, 0.15), 0 0 0 1px rgba(255, 255, 255, 0.5) inset;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: heroVisualFadeIn 1.2s ease-out 1.2s both;
        }

        .iso-graphic::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #FF6B00 0%, #FF8C00 50%, #FF6B00 100%);
            animation: topBorderGlow 3s ease-in-out infinite alternate;
        }

        @keyframes heroVisualFadeIn {
            from {
                opacity: 0;
                transform: translateX(50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }

        @keyframes topBorderGlow {
            from {
                box-shadow: 0 0 10px rgba(255, 107, 0, 0.5);
            }
            to {
                box-shadow: 0 0 20px rgba(255, 107, 0, 0.8);
            }
        }
        
        .iso-benefit-item {
            display: flex;
            align-items: center;
            width: 100%;
            margin-bottom: 20px;
            text-align: left;
        }
        
        .iso-benefit-item:last-child {
            margin-bottom: 0;
        }
        
        .iso-benefit-icon {
            font-size: 1.8rem;
            margin-right: 16px;
            opacity: 0.9;
            min-width: 35px;
            transition: all 0.3s ease;
        }

        .iso-dropdown-item:hover .iso-benefit-icon {
            transform: scale(1.1);
            opacity: 1;
        }
        
        .iso-benefit-text {
            font-size: 1rem;
            color: var(--text);
            line-height: 1.4;
            font-weight: 600;
            margin: 0;
            transition: color 0.3s ease;
        }

        .iso-dropdown-item:hover .iso-benefit-text {
            color: #FF6B00;
        }
        
        /* Dropdown Styles */
        .iso-dropdown-container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            padding: 0 15px;
            box-sizing: border-box;
        }
        
        @media (max-width: 768px) {
            .iso-dropdown-container {
                padding: 0 20px;
                width: 100%;
            }
            
            .iso-dropdown-item {
                margin-bottom: 15px;
                border-radius: 10px !important;
                overflow: hidden;
                width: 100%;
            }
            
            .iso-dropdown-header {
                padding: 18px 15px !important;
                align-items: center;
                width: 100%;
            }
            
            .iso-benefit-icon {
                font-size: 24px !important;
                margin-right: 15px !important;
                flex-shrink: 0;
            }
            
            .iso-benefit-text {
                font-size: 16px !important;
                line-height: 1.4;
                margin: 0 !important;
                flex: 1;
                text-align: left;
            }
            
            .dropdown-arrow {
                margin-left: 10px;
                transition: transform 0.3s ease;
                flex-shrink: 0;
            }
            
            .iso-dropdown-content {
                padding: 0 15px 15px 15px !important;
                font-size: 15px;
                line-height: 1.5;
            }
            
            .iso-dropdown-content p {
                margin: 0;
                padding: 0;
            }
        }
        
        @media (max-width: 480px) {
            .iso-dropdown-header {
                padding: 15px !important;
            }
            
            .iso-benefit-icon {
                font-size: 20px !important;
                margin-right: 12px !important;
            }
            
            .iso-benefit-text {
                font-size: 15px !important;
            }
            
            .iso-dropdown-content {
                padding: 0 15px 12px 15px !important;
                font-size: 14px;
            }
        }
        
        .iso-dropdown-item {
            margin-bottom: 16px;
            border-radius: 12px;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.8) 0%, rgba(248, 250, 252, 0.6) 100%);
            border: 1px solid rgba(255, 107, 0, 0.12);
            width: 100%;
            box-sizing: border-box;
            transition: all 0.3s ease;
            position: relative;
        }

        .iso-dropdown-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 107, 0, 0.05), transparent);
            transition: all 0.5s ease;
        }

        .iso-dropdown-item:hover::before {
            left: 100%;
        }

        .iso-dropdown-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.1);
            border-color: rgba(255, 107, 0, 0.25);
        }
        
        .iso-dropdown-item:last-child {
            margin-bottom: 0;
        }
        
        .iso-dropdown-header {
            width: 100%;
            display: flex;
            align-items: center;
            padding: 20px;
            background: transparent;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: left;
            margin: 0;
            box-sizing: border-box;
            position: relative;
        }

        .iso-dropdown-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 20px;
            right: 20px;
            height: 1px;
            background: linear-gradient(90deg, rgba(255, 107, 0, 0.1) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .iso-dropdown-header:hover::after {
            opacity: 1;
        }
        
        .iso-dropdown-header:hover {
            background: rgba(255, 107, 0, 0.04);
        }
        
        .iso-dropdown-header .iso-benefit-icon {
            margin-right: 12px;
        }
        
        .iso-dropdown-header .iso-benefit-text {
            flex: 1;
            margin: 0;
        }
        
        .dropdown-arrow {
            font-size: 0.8rem;
            color: var(--muted);
            transition: transform 0.3s ease;
            margin-left: 8px;
        }
        
        .iso-dropdown-item.active .dropdown-arrow {
            transform: rotate(180deg);
        }
        
        .iso-dropdown-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
            padding: 0 16px;
            margin: 0;
            box-sizing: border-box;
        }
        
        .iso-dropdown-item.active .iso-dropdown-content {
            max-height: 200px;
            padding: 0 16px 16px 16px;
        }
        
        .iso-dropdown-content p {
            color: var(--muted);
            font-size: 0.85rem;
            line-height: 1.5;
            margin: 0;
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

        .section-lead {
            max-width: 920px;
            margin: -28px auto 38px;
            text-align: center;
            color: var(--muted);
            font-size: 1.1rem;
            line-height: 1.75;
        }

        .info-points {
            max-width: 1000px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
        }

        .info-point {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px 18px;
            text-align: left;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .info-point:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.10);
        }

        .info-point-title {
            display: block;
            font-weight: 800;
            margin-bottom: 6px;
            color: var(--text);
        }

        .info-point-text {
            margin: 0;
            color: var(--muted);
            font-size: 1rem;
            line-height: 1.65;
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
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.10);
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
            color: var(--text);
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
        
        /* Quality Audit Card Specific Styling */
        .quality-audit-card {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 2px solid rgba(15, 23, 42, 0.12);
        }
        
        .quality-audit-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            border-color: rgba(15, 23, 42, 0.18);
        }
        
        .quality-audit-image {
            height: 220px;
            overflow: hidden;
            position: relative;
            border-bottom: 1px solid rgba(15, 23, 42, 0.10);
        }
        
        .quality-audit-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,107,0,0.1) 0%, rgba(0,0,0,0.2) 100%);
            z-index: 1;
        }
        
        .quality-audit-image::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.75) 100%);
            z-index: 2;
        }
        
        .quality-audit-image img {
            transition: transform 0.5s ease;
        }
        
        .quality-audit-card:hover .quality-audit-image img {
            transform: scale(1.05);
        }
        
        .quality-audit-content {
            padding: 35px;
            text-align: center;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(180deg, var(--card) 0%, var(--surface) 100%);
            position: relative;
        }
        
        .quality-audit-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,107,0,0.3), transparent);
        }
        
        .quality-audit-card .feature-title {
            margin-bottom: 15px;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--text);
            text-shadow: none;
        }
        
        .quality-audit-card .feature-description {
            color: var(--muted);
            line-height: 1.7;
            margin: 0;
            font-size: 0.95rem;
        }
        
        /* Enhanced Mobile Responsive Design */
        @media (max-width: 992px) {
            .hero-content {
                grid-template-columns: 1fr;
                gap: 60px;
                text-align: center;
                padding: 120px 20px 60px;
                min-height: auto;
            }
            .hero-text-content {
                text-align: center;
                margin: 0 auto;
            }
            .hero-subtitle {
                max-width: 600px;
                margin: 0 auto 40px;
            }
            .hero-cta {
                justify-content: center;
            }
            .hero-visual {
                display: block;
                margin-top: 20px;
            }
            .hero-title { 
                font-size: clamp(2.5rem, 6vw, 3.5rem); 
                text-align: center;
                margin: 0 auto 32px !important;
                max-width: 100%;
            }
            .hero-title::after {
                left: 50%;
                transform: translateX(-50%);
            }
            .hero-title::before {
                left: 0;
            }
            .hero-subtitle { 
                font-size: clamp(1.1rem, 3vw, 1.3rem); 
                text-align: center;
                margin: 0 auto 40px !important;
                max-width: 100%;
                border-left: none;
                border-top: 4px solid rgba(255, 107, 0, 0.4);
                padding-left: 0;
                padding-top: 20px;
                background: linear-gradient(180deg, rgba(255, 107, 0, 0.05) 0%, transparent 100%);
                border-radius: 8px 8px 0 0;
            }
            .hero-eyebrow {
                margin: 0 auto 24px;
                font-size: 1rem;
                padding: 12px 24px;
            }
            .section-title {
                font-size: clamp(2rem, 5vw, 2.8rem) !important;
            }
            .hero-fullscreen {
                min-height: auto;
                padding: 0;
            }
            .iso-graphic {
                max-width: 100%;
                padding: 30px;
                margin: 0 auto;
            }
        }
        
        @media (max-width: 768px) {
            .hero-fullscreen {
                padding: 25px 0;
                min-height: auto;
            }
            .hero-content {
                padding: 0 20px;
                max-width: 100%;
            }
            .hero-text-content {
                text-align: center;
                width: 100%;
            }
            .hero-title {
                font-size: 1.8rem;
                line-height: 1.1;
                margin-bottom: 12px;
                word-wrap: break-word;
                overflow-wrap: break-word;
                hyphens: auto;
            }
            .hero-subtitle {
                font-size: 0.95rem;
                line-height: 1.4;
                margin-bottom: 20px;
                max-width: 100%;
            }
            .hero-cta {
                flex-direction: column;
                gap: 12px;
                width: 100%;
                max-width: 280px;
                margin: 0 auto;
            }
            .btn-hero {
                padding: 14px 20px;
                font-size: 14px;
                border-radius: 8px;
                width: 100%;
                justify-content: center;
            }
            .hero-visual {
                margin-top: 30px;
                display: block;
            }
        }
        
        /* Small Mobile Optimizations */
        @media (max-width: 480px) {
            .hero-fullscreen {
                padding: 0;
                min-height: auto;
            }
            .hero-content {
                padding: 80px 12px 40px;
                gap: 30px;
            }
            .hero-title {
                font-size: clamp(1.8rem, 8vw, 2.5rem) !important;
                line-height: 1.1;
                margin-bottom: 16px !important;
            }
            .hero-title::after {
                width: 80px;
                height: 3px;
            }
            .hero-subtitle {
                font-size: clamp(0.95rem, 4vw, 1.1rem) !important;
                line-height: 1.5;
                margin-bottom: 25px !important;
                padding-top: 12px;
            }
            .hero-eyebrow {
                font-size: 0.85rem !important;
                padding: 8px 16px !important;
                margin-bottom: 16px !important;
                gap: 6px;
            }
            .hero-eyebrow i {
                display: none; /* Hide stars on very small screens */
            }
            .btn-hero {
                padding: 14px 18px;
                font-size: 14px;
                border-radius: 8px;
            }
            .hero-cta {
                max-width: 260px;
                gap: 12px;
            }
            .hero-visual {
                margin-top: 25px;
            }
            .iso-graphic {
                padding: 20px !important;
                border-radius: 12px;
            }
            .iso-dropdown-header {
                padding: 12px !important;
            }
            .iso-benefit-icon {
                font-size: 1.3rem !important;
                margin-right: 10px !important;
            }
            .iso-benefit-text {
                font-size: 0.9rem !important;
                line-height: 1.3;
            }
            .dropdown-arrow {
                font-size: 0.7rem !important;
            }
        }
        
        /* Responsive Navbar */
        @media (max-width: 991px) {
            .navbar-brand {
                padding: 5px 10px !important;
            }
            .navbar-brand img {
                height: 70px !important;
                width: 200px !important;
                max-height: 70px !important;
                max-width: 200px !important;
                min-width: 200px !important;
                min-height: 70px !important;
            }
            .navbar {
                height: 80px !important;
                min-height: 80px !important;
                max-height: 80px !important;
            }
            .top-header {
                height: 80px !important;
            }
            .navbar-toggler {
                padding: 0.5rem 0.75rem;
                font-size: 1.25rem;
                line-height: 1;
                background-color: transparent;
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 0.25rem;
            }
            .navbar-collapse {
                background: #1a1a1a;
                padding: 20px;
                margin-top: 10px;
                border-radius: 8px;
            }
            .nav-primary {
                flex-direction: column;
                gap: 15px;
            }
            .nav-link {
                padding: 10px 15px !important;
                border-radius: 6px;
            }
            .nav-link:hover {
                background: rgba(255, 255, 255, 0.1);
            }
        }

        @media (max-width: 991px) {
            .hero-content {
                grid-template-columns: 1fr;
                gap: 30px;
                padding: 80px 15px 40px;
                min-height: auto;
            }
            
            .hero-text-content {
                order: 1;
                text-align: center;
            }
            
            .hero-visual {
                order: 2;
                margin-top: 0;
            }
            
            .hero-title {
                font-size: 32px !important;
                line-height: 1.3;
                text-align: center;
                margin: 0 auto 20px !important;
                max-width: 100%;
            }
            
            .hero-subtitle {
                font-size: 16px !important;
                text-align: center;
                margin: 0 auto 30px !important;
                max-width: 100%;
            }
            
            .hero-cta {
                justify-content: center;
                max-width: 100% !important;
                margin: 0 auto;
            }
            
            .section-title {
                font-size: 28px !important;
            }
            
            .hero-fullscreen {
                min-height: auto;
                padding: 0;
            }
        }
        
        @media (max-width: 768px) {
            .hero-fullscreen {
                min-height: auto;
                padding: 0;
            }
            
            .hero-content {
                padding: 70px 15px 30px;
                gap: 25px;
            }
            
            .hero-title {
                font-size: 26px !important;
                margin-bottom: 15px !important;
            }
            
            .hero-subtitle {
                font-size: 15px !important;
                margin-bottom: 25px !important;
            }
            
            .hero-cta {
                flex-direction: column;
                gap: 12px;
                width: 100%;
            }
            
            .btn-hero {
                width: 100%;
                justify-content: center;
                padding: 14px 20px;
            }
            
            .hero-visual {
                margin-top: 20px;
            }
            
            .iso-graphic {
                padding: 15px !important;
            }
            
            .iso-dropdown-header {
                padding: 12px 15px !important;
            }
            
            .iso-benefit-icon {
                font-size: 20px !important;
                margin-right: 12px !important;
            }
        }

        @media (max-width: 480px) {
            .hero-content {
                padding: 60px 12px 30px;
            }
            
            .hero-title {
                font-size: 24px !important;
                margin-bottom: 12px !important;
            }
            
            .hero-subtitle {
                font-size: 14px !important;
                margin-bottom: 20px !important;
            }
            
            .btn-hero {
                padding: 12px 15px;
                font-size: 14px;
            }
            
            .iso-dropdown-header {
                padding: 10px 12px !important;
            }
            
            .iso-benefit-icon {
                font-size: 18px !important;
                margin-right: 10px !important;
            }
            
            .iso-benefit-text {
                font-size: 14px !important;
            }
            .hero-subtitle {
                font-size: 0.85rem;
                margin-bottom: 15px;
            }
            .btn-hero {
                padding: 10px 16px;
                font-size: 12px;
            }
            .hero-cta {
                max-width: 220px;
            }
        }
        
        /* Enhanced Mobile Dropdown Styles */
        @media (max-width: 992px) {
            .hero-visual {
                display: block;
                margin-top: 30px;
            }
            .iso-graphic {
                max-width: 100%;
                padding: 30px;
                margin: 0 auto;
            }
            .iso-dropdown-item {
                margin-bottom: 12px;
                border-radius: 10px;
            }
            .iso-dropdown-header {
                padding: 16px;
                align-items: center;
            }
            .iso-dropdown-header .iso-benefit-icon {
                font-size: 1.4rem;
                margin-right: 12px;
                flex-shrink: 0;
            }
            .iso-dropdown-header .iso-benefit-text {
                font-size: 0.95rem;
                line-height: 1.4;
                margin: 0;
                flex: 1;
                text-align: left;
            }
            .dropdown-arrow {
                margin-left: 10px;
                transition: transform 0.3s ease;
                flex-shrink: 0;
            }
            .iso-dropdown-content {
                padding: 0 16px 16px 16px;
                font-size: 0.9rem;
                line-height: 1.5;
            }
            .iso-dropdown-content p {
                margin: 0;
                padding: 0;
            }
        }
        
        @media (max-width: 768px) {
            .iso-graphic {
                padding: 18px;
            }
            .iso-dropdown-header {
                padding: 10px;
            }
            .iso-dropdown-header .iso-benefit-icon {
                font-size: 1.1rem;
                margin-right: 8px;
            }
            .iso-dropdown-header .iso-benefit-text {
                font-size: 0.8rem;
            }
            .iso-dropdown-content p {
                font-size: 0.75rem;
            }
        }
        
        @media (max-width: 480px) {
            .iso-graphic {
                padding: 15px;
            }
            .iso-dropdown-item {
                margin-bottom: 6px;
            }
            .iso-dropdown-header {
                padding: 8px;
            }
            .iso-dropdown-header .iso-benefit-icon {
                font-size: 1rem;
                margin-right: 6px;
            }
            .iso-dropdown-header .iso-benefit-text {
                font-size: 0.75rem;
            }
            .dropdown-arrow {
                font-size: 0.6rem;
            }
            .iso-dropdown-content p {
                font-size: 0.7rem;
                line-height: 1.4;
            }
        }
        
 
    </style>
</head>
<body>
    <?php include './headerSource.php'; ?>

    <!-- Modern Hero Section -->
    <section class="hero-fullscreen">
        <div class="hero-background">
            <img src="aitfImages/hero img.png" alt="Varkly Hero Image" class="hero-image">
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="hero-text-content">
                <div class="hero-eyebrow">
                    <i class="fas fa-star" style="color: #FF6B00; margin-right: 8px;"></i>
                    Welcome to Varkly Global Private Limited
                    <i class="fas fa-star" style="color: #FF6B00; margin-left: 8px;"></i>
                </div>
                <p class="hero-tagline">Driven by Accuracy. Defined by Trust.</p>
                <h1 class="hero-title">Independent ISO Assessments and Structured Audits</h1>
                <p class="hero-subtitle">We conduct audits against ISO requirements (ISO 9001, ISO 45001, ISO 14001). We evaluate systems, processes, and documented information and issue assessment reports with findings.</p>
                <div class="hero-cta">
                  
                    
                        <!-- <a href="#contactUS.php" class="btn-hero btn-hero-secondary">
                            <i class="fas fa-envelope"></i> Contact Us
                        </a> -->
                        <a href="application.php" class="btn-hero" style="background: linear-gradient(135deg, #FF6B00 0%, #FF8C00 100%); color: #ffffff; border: none; box-shadow: 0 4px 15px rgba(255, 107, 0, 0.3); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px 34px;">
                            <i class="fas fa-file-alt" style="margin-right: 10px;"></i> Apply Now
                        </a>
                        <style>
                            .btn-hero[href="application.php"] {
                                transition: all 0.3s ease;
                            }
                            .btn-hero[href="application.php"]:hover {
                                transform: translateY(-3px);
                                box-shadow: 0 8px 25px rgba(255, 107, 0, 0.4);
                                background: linear-gradient(135deg, #FF8C00 0%, #FF6B00 100%);
                            }
                        </style>
                </div>
            </div>
            <div class="hero-visual">
                <div class="iso-graphic">
                    <div class="iso-dropdown-container">
                        <div class="iso-dropdown-item">
                            <button class="iso-dropdown-header">
                                <div class="iso-benefit-icon">📈</div>
                                <p class="iso-benefit-text">Independent Conformity Evidence</p>
                                <span class="dropdown-arrow">▼</span>
                            </button>
                            <div class="iso-dropdown-content">
                                <p>ISO certification audits provide independent evaluation against defined requirements. Audit reports record objective evidence, findings, and nonconformities for the agreed scope.</p>
                            </div>
                        </div>
                        <div class="iso-dropdown-item">
                            <button class="iso-dropdown-header">
                                <div class="iso-benefit-icon">⚡</div>
                                <p class="iso-benefit-text">Process Consistency</p>
                                <span class="dropdown-arrow">▼</span>
                            </button>
                            <div class="iso-dropdown-content">
                                <p>Audits evaluate whether processes are defined, followed, and supported by records. Findings highlight gaps between planned arrangements and actual practice.</p>
                            </div>
                        </div>
                        <div class="iso-dropdown-item">
                            <button class="iso-dropdown-header">
                                <div class="iso-benefit-icon">🛡️</div>
                                <p class="iso-benefit-text">Stronger Risk Management</p>
                                <span class="dropdown-arrow">▼</span>
                            </button>
                            <div class="iso-dropdown-content">
                                <p>Audits evaluate how risks and opportunities are identified and addressed within the management system, based on evidence reviewed during the audit.</p>
                            </div>
                        </div>
                        <div class="iso-dropdown-item">
                            <button class="iso-dropdown-header">
                                <div class="iso-benefit-icon">🌍</div>
                                <p class="iso-benefit-text">Internationally Recognized Standards</p>
                                <span class="dropdown-arrow">▼</span>
                            </button>
                            <div class="iso-dropdown-content">
                                <p>ISO standards are used globally. Certification audits evaluate conformity to the selected standard and provide a basis for certification decisions and ongoing surveillance.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content-section" id="information">
        <h2 class="section-title">Information</h2>
        <p class="section-lead">Varkly Global Private Limited provides independent, evidence-based ISO assessments and structured audits to help organizations demonstrate conformity, identify gaps, and strengthen management system performance.</p>
        <div class="info-points">
            <div class="info-point">
                <span class="info-point-title">Evidence-Based Audits</span>
                <p class="info-point-text">Audit conclusions are supported through objective evidence, sampling, and clear documentation.</p>
            </div>
            <div class="info-point">
                <span class="info-point-title">Clear Findings</span>
                <p class="info-point-text">Reports summarize conformity status, nonconformities, and opportunities for improvement.</p>
            </div>
            <div class="info-point">
                <span class="info-point-title">Relevant ISO Scope</span>
                <p class="info-point-text">Audits are planned against defined scope, criteria, and applicable standard requirements.</p>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="content-section">
        <h2 class="section-title">Why Organizations Select Varkly Global Private Limited</h2>
        <div class="features-grid">
            <div class="feature-card quality-audit-card">
                <div class="quality-audit-image">
                    <img src="aitfImages/quality 2.jpeg" alt="Quality Audit" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                </div>
                <div class="quality-audit-content">
                    <h3 class="feature-title">Quality Audit</h3>
                    <p class="feature-description">Planned audits with defined scope, audit criteria, and objective evidence sampling.</p>
                </div>
            </div>
            <div class="feature-card quality-audit-card">
                <div class="quality-audit-image">
                    <img src="aitfImages/qulity img.jpeg" alt="Auditing Excellence" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                </div>
                <div class="quality-audit-content">
                    <h3 class="feature-title">Auditing Excellence</h3>
                    <p class="feature-description">Consistent methodology, competent auditors, and structured reporting based on evidence.</p>
                </div>
            </div>
            <div class="feature-card quality-audit-card">
                <div class="quality-audit-image">
                    <img src="aitfImages/ISO_9001-2015.jpg" alt="Certification Assessment" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                </div>
                <div class="quality-audit-content">
                    <h3 class="feature-title">Certification Audits</h3>
                    <p class="feature-description">Certification audits aligned to ISO requirements, including document review and on-site evaluation.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ISO Auditing Section -->
    <section class="content-section">
        <h2 class="section-title">ISO Auditing Excellence</h2>
        <div style="text-align: center; max-width: 800px; margin: 0 auto 60px; color: var(--muted); line-height: 1.8;">
            <p style="font-size: 18px; margin-bottom: 20px;">We conduct ISO management system audits and assessments. Each engagement is defined by scope and audit criteria, and results are issued as a structured assessment report.</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🏅</div>
                <h3 class="feature-title">ISO 90001 Quality Management</h3>
                <p class="feature-description">We evaluate the quality management system within scope, including processes and documented information, and report conformity status and nonconformities.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3 class="feature-title">ISO 45001 Occupational Health & Safety</h3>
                <p class="feature-description">We evaluate OH&S management system controls, hazard and risk processes, and records, and issue findings based on objective evidence.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🌱</div>
                <h3 class="feature-title">ISO 14001 Environmental Management</h3>
                <p class="feature-description">We evaluate environmental management controls, compliance obligations, and evidence of system operation, and report findings and nonconformities.</p>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 50px;">
            <h3 style="font-family: 'Playfair Display', Georgia, serif; font-size: 2rem; margin-bottom: 20px; color: var(--text);">Assessment Auditing Process</h3>
            <p style="color: var(--muted); max-width: 700px; margin: 0 auto 30px; line-height: 1.7;">
                Our assessment process is clear and structured. We confirm scope, review documents, evaluate implementation on-site, and share a final report with findings for the defined scope.
            </p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 40px;">
                <div style="text-align: center;">
                    <div style="font-size: 2.5rem; margin-bottom: 10px;">📊</div>
                    <h4 style="color: var(--text); margin-bottom: 10px;">Readiness Assessment</h4>
                    <p style="color: var(--muted); font-size: 14px;">Optional pre-assessment to confirm scope, sites/processes, audit schedule, and availability of key records before the audit.</p>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 2.5rem; margin-bottom: 10px;">🔍</div>
                    <h4 style="color: var(--text); margin-bottom: 10px;">Documentation Review</h4>
                    <p style="color: var(--muted); font-size: 14px;">Review of policies, procedures, manuals, and key records to check alignment with ISO requirements and plan the on-site audit.</p>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 2.5rem; margin-bottom: 10px;">🏭</div>
                    <h4 style="color: var(--text); margin-bottom: 10px;">On-Site Audit</h4>
                    <p style="color: var(--muted); font-size: 14px;">On-site evaluation through interviews, observations, and record sampling to verify implementation across the defined scope.</p>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 2.5rem; margin-bottom: 10px;">📋</div>
                    <h4 style="color: var(--text); margin-bottom: 10px;">Audit Conclusion</h4>
                    <p style="color: var(--muted); font-size: 14px;">Closing meeting, summary of findings, and a structured report with next steps and corrective action timelines (if applicable).</p>
                </div>
            </div>
            <div style="max-width: 820px; margin: 30px auto 0; color: var(--muted); font-size: 14px; line-height: 1.8;">
                Deliverables include an audit plan, clear findings/nonconformity statements (if any), and a formal assessment report. The exact stages may vary based on scope, number of sites, and selected standard(s).
            </div>
        </div>
    </section>

    <!-- Additional Content Section -->
    <section class="content-section">
        <h2 class="section-title">Our Approach</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🏆</div>
                <h3 class="feature-title">Independent Evaluation</h3>
                <p class="feature-description">We evaluate against defined criteria and maintain clear engagement boundaries.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🤝</div>
                <h3 class="feature-title">Evidence-Based Auditing</h3>
                <p class="feature-description">Findings are based on objective evidence reviewed during audits and assessments.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🌍</div>
                <h3 class="feature-title">Clear Reporting</h3>
                <p class="feature-description">Reports state scope, criteria, evidence sampled, and findings in a structured format.</p>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="content-section faq-section">
        <h2 class="section-title">Frequently Asked Questions</h2>
        <div style="text-align: center; max-width: 600px; margin: 0 auto 60px; color: var(--muted); line-height: 1.8;">
            <p style="font-size: 18px;">Common questions about ISO audits, assessments, and certification audit cycles</p>
        </div>
        
        <!-- Search Box -->
        <div class="faq-search-container">
            <div class="search-box">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="faqSearch" placeholder="Search for questions..." class="search-input">
                <button id="clearSearch" class="clear-btn">Clear</button>
            </div>
            <div id="searchResults" class="search-results"></div>
        </div>
        
        <div class="faq-container">
            <div class="faq-item">
                <div class="faq-question">
                    <span>What is ISO certification?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    ISO certification indicates that an independent audit has evaluated a management system against an ISO standard. Certification decisions are based on audit results and applicable rules for the defined scope.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What is the typical timeline for ISO certification process?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    Timing depends on audit scope, number of sites, readiness, and scheduling. The certification audit cycle typically includes Stage 1 (document review) and Stage 2 (on-site audit), followed by reporting and any required verification of nonconformity closure.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What factors determine the cost of ISO certification?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    Audit fees depend on the standard, scope, number of sites, audit duration (audit days), and complexity. Costs are determined by audit time and the effort required to evaluate the defined scope.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Do you provide training or system preparation services?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    No. Varkly Global Private Limited performs independent assessments and audits only. We do not design, develop, or maintain client management systems.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What are the next steps after achieving ISO certification?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    After certification, surveillance audits are conducted periodically within the certification cycle to evaluate ongoing conformity. Organizations address any nonconformities raised during audits.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What are the eligibility requirements for ISO certification?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    Any organization can be audited when scope and criteria are defined. Relevant documented information and records must be available for evaluation, and responsible personnel should be available during the audit.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What is the complete process for obtaining ISO certification?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    A typical certification audit cycle includes: 1) Define scope and selected ISO standard(s), 2) Application and contract review, 3) Stage 1 audit (document review), 4) Stage 2 audit (on-site audit), 5) Nonconformities are addressed by the organization and verified as applicable, 6) Certification decision and certificate issuance, 7) Surveillance audits, 8) Recertification audit at the end of the cycle.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What is the validity period of ISO certificates?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    ISO certificates are typically valid for 3 years from the date of issue. However, this depends on the specific ISO standard and your organization's compliance with surveillance audits. Some certificates may have different validity periods based on the certification body and standard requirements.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Which ISO standards does your team specialize in?</span>
                    <i class="fas fa-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    We specialize in ISO 9001 (Quality Management), ISO 14001 (Environmental Management), ISO 45001 (Occupational Health & Safety), ISO 27001 (Information Security), ISO 22000 (Food Safety), and ISO 50001 (Energy Management).
                </div>
            </div>
        </div>
    </section>

    <?php include './footer.php'; ?>

    <!-- Bootstrap JS for responsive navbar toggler -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Page initialization
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Varkly website loaded successfully');
            
            // Dropdown functionality
            const dropdownHeaders = document.querySelectorAll('.iso-dropdown-header');
            
            dropdownHeaders.forEach(header => {
                header.addEventListener('click', function() {
                    const dropdownItem = this.parentElement;
                    const isActive = dropdownItem.classList.contains('active');
                    
                    // Close all dropdowns
                    document.querySelectorAll('.iso-dropdown-item').forEach(item => {
                        item.classList.remove('active');
                    });
                    
                    // Toggle current dropdown
                    if (!isActive) {
                        dropdownItem.classList.add('active');
                    }
                });
            });

            // FAQ Accordion functionality
            const faqQuestions = document.querySelectorAll('.faq-question');
            
            faqQuestions.forEach(question => {
                question.addEventListener('click', () => {
                    const faqItem = question.parentElement;
                    const isActive = faqItem.classList.contains('active');
                    
                    // Close all FAQ items
                    document.querySelectorAll('.faq-item').forEach(item => {
                        item.classList.remove('active');
                    });
                    
                    // Open clicked item if it wasn't active
                    if (!isActive) {
                        faqItem.classList.add('active');
                    }
                });
            });

            // FAQ Search Functionality
            const faqSearch = document.getElementById('faqSearch');
            const clearSearchBtn = document.getElementById('clearSearch');
            const searchResults = document.getElementById('searchResults');
            const faqItems = document.querySelectorAll('.faq-item');
            
            function performSearch() {
                const searchTerm = faqSearch.value.toLowerCase().trim();
                
                if (searchTerm === '') {
                    // Show all items
                    faqItems.forEach(item => {
                        item.style.display = 'block';
                    });
                    searchResults.classList.remove('active');
                    searchResults.innerHTML = '';
                    return;
                }
                
                let foundCount = 0;
                const searchTerms = searchTerm.split(' ');
                
                faqItems.forEach(item => {
                    const question = item.querySelector('.faq-question span').textContent.toLowerCase();
                    const answer = item.querySelector('.faq-answer').textContent.toLowerCase();
                    
                    const isRelevant = searchTerms.some(term => 
                        question.includes(term) || answer.includes(term)
                    );
                    
                    if (isRelevant) {
                        item.style.display = 'block';
                        // Highlight matching terms
                        const questionElement = item.querySelector('.faq-question span');
                        let highlightedQuestion = question;
                        
                        searchTerms.forEach(term => {
                            if (term.length > 2) {
                                const regex = new RegExp(`(${term})`, 'gi');
                                highlightedQuestion = highlightedQuestion.replace(regex, '<span class="highlight">$1</span>');
                            }
                        });
                        
                        questionElement.innerHTML = highlightedQuestion;
                        foundCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });
                
                // Show search results message
                if (foundCount > 0) {
                    searchResults.classList.add('active');
                    searchResults.innerHTML = `Found <strong>${foundCount}</strong> relevant question${foundCount > 1 ? 's' : ''}`;
                } else {
                    searchResults.classList.add('active');
                    searchResults.innerHTML = '<div class="no-results">No relevant questions found. Try different keywords.</div>';
                }
            }
            
            function clearSearch() {
                faqSearch.value = '';
                faqItems.forEach(item => {
                    item.style.display = 'block';
                    const questionElement = item.querySelector('.faq-question span');
                    questionElement.innerHTML = questionElement.textContent;
                });
                searchResults.classList.remove('active');
                searchResults.innerHTML = '';
            }
            
            // Event listeners
            if (faqSearch) {
                faqSearch.addEventListener('input', performSearch);
                faqSearch.addEventListener('keyup', (e) => {
                    if (e.key === 'Escape') {
                        clearSearch();
                    }
                });
            }
            
            if (clearSearchBtn) {
                clearSearchBtn.addEventListener('click', clearSearch);
            }
        });
    </script>
</body>
</html>
