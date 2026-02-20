<?php
include './headSource.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Varkly Global Private Limited</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg: #ffffff;
            --surface: #f6f7fb;
            --card: #ffffff;
            --border: #e5e7eb;
            --text: #0f172a;
            --muted: #475569;
            --accent: #0f172a;

            --primary: var(--accent);
            --secondary: var(--bg);
            --dark: var(--text);
            --light: var(--bg);
            --shadow-sm: 0 1px 3px rgba(15, 23, 42, 0.06);
            --shadow: 0 10px 30px rgba(15, 23, 42, 0.10);
            --shadow-lg: 0 20px 40px rgba(15, 23, 42, 0.12);
            --rounded: 8px;
            --rounded-lg: 12px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
            min-height: 100vh;
            line-height: 1.7;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            width: 100%;
        }

        .hero {
            padding: 8rem 0;
            text-align: center;
            background: var(--surface);
            color: var(--text);
            padding: 100px 0;
            text-align: center;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            position: relative;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxkZWZzPjxwYXR0ZXJuIGlkPSJwYXR0ZXJuIiB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHBhdHRlcm5Vbml0cz0idXNlclNwYWNlT25Vc2UiIHBhdHRlcm5UcmFuc2Zvcm09InJvdGF0ZSg0NSkiPjxyZWN0IHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCIgZmlsbD0icmdiYSgwLDAsMCwwLjAzKSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0idXJsKCNwYXR0ZXJuKSIvPjwvc3ZnPg==');
            opacity: 0.3;
        }

        .hero h1 {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: clamp(2.2rem, 4vw, 3.2rem);
            font-weight: 800;
            margin-bottom: 1.5rem;
            color: var(--text);
            position: relative;
            line-height: 1.2;
            letter-spacing: -0.02em;
        }

        .hero p {
            font-size: 1.15rem;
            max-width: 700px;
            margin: 0 auto 2rem;
            opacity: 0.9;
            font-weight: 300;
            color: var(--muted);
        }

        .services {
            padding: 6rem 0;
            background: var(--bg);
        }

        .services h2 {
            text-align: center;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(2rem, 4vw, 3rem);
            margin-bottom: 50px;
            color: var(--text);
            font-weight: 900;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .service-card {
            background: var(--card);
            border: 1px solid var(--border);
            padding: 2.5rem 2rem;
            border-radius: 20px;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 0, 0, 0.03), transparent);
            transition: left 0.6s ease;
        }

        .service-card:hover::before {
            left: 100%;
        }

        .service-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.10);
            border-color: rgba(15, 23, 42, 0.18);
            background: var(--card);
        }

        .service-card i {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            color: var(--accent);
            background: rgba(15, 23, 42, 0.08);
            width: 90px;
            height: 90px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            margin-bottom: 1.5rem;
            border: 1px solid var(--border);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 2;
        }

        .service-card h3 {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 1.6rem;
            margin-bottom: 1rem;
            color: var(--text);
            font-weight: 700;
            position: relative;
            z-index: 2;
        }

        .service-card p {
            color: var(--muted);
            line-height: 1.8;
            font-size: 1.05rem;
            position: relative;
            z-index: 2;
        }

        .about-section {
            padding: 6rem 0;
            background: var(--bg);
        }

        .about-section h2 {
            text-align: center;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(2rem, 4vw, 3rem);
            margin-bottom: 50px;
            color: var(--text);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 900;
        }

        .about-content {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 1rem;
            background: var(--surface);
            padding: 3rem;
            border-radius: var(--rounded);
            box-shadow: var(--shadow);
            margin-top: -5rem;
            position: relative;
            z-index: 2;
            border: 1px solid var(--border);
        }

        .about-content h2 {
            font-family: 'Playfair Display', Georgia, serif;
            color: var(--text);
            font-size: clamp(1.75rem, 3vw, 2.5rem);
            margin-bottom: 2rem;
            font-weight: 900;
            line-height: 1.2;
            text-align: center;
        }

        .about-content h3 {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: var(--text);
            font-size: 1.75rem;
            margin: 3rem 0 1.5rem;
            font-weight: 600;
            line-height: 1.3;
            position: relative;
            padding-bottom: 0.75rem;
        }

        .about-content h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--primary);
            border-radius: 2px;
        }

        .about-content p {
            color: var(--muted);
        }

        .values {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .value-item {
            background: var(--card);
            border: 1px solid var(--border);
            padding: 2.5rem 2rem;
            border-radius: 20px;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            position: relative;
            overflow: hidden;
        }

        .value-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 0, 0, 0.03), transparent);
            transition: left 0.6s ease;
        }

        .value-item:hover::before {
            left: 100%;
        }

        .value-item:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.10);
            border-color: rgba(15, 23, 42, 0.18);
            background: var(--card);
        }

        .value-item i {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            color: var(--accent);
            background: rgba(15, 23, 42, 0.08);
            width: 85px;
            height: 85px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            margin-bottom: 1.5rem;
            border: 1px solid var(--border);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 2;
        }

        .value-item:hover i {
            background: rgba(15, 23, 42, 0.10);
            color: var(--accent);
            border-color: rgba(15, 23, 42, 0.18);
            transform: rotateY(180deg) scale(1.1);
        }

        .value-item h4 {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 1.4rem;
            margin-bottom: 1rem;
            color: var(--text);
            font-weight: 700;
            position: relative;
            z-index: 2;
        }

        .value-item p {
            color: var(--muted);
            font-size: 1rem;
            line-height: 1.7;
            position: relative;
            z-index: 2;
        }

        .cta {
            text-align: center;
            padding: 5rem 0;
            background: var(--surface);
            color: var(--text);
            padding: 4rem 0;
            position: relative;
            overflow: hidden;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxkZWZzPjxwYXR0ZXJuIGlkPSJwYXR0ZXJuIiB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHBhdHRlcm5Vbml0cz0idXNlclNwYWNlT25Vc2UiIHBhdHRlcm5UcmFuc2Zvcm09InJvdGF0ZSg0NSkiPjxyZWN0IHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCIgZmlsbD0icmdiYSgwLDAsMCwwLjAzKSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0idXJsKCNwYXR0ZXJuKSIvPjwvc3ZnPg==');
            opacity: 0.3;
        }

        .cta h2 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(1.75rem, 3vw, 2.5rem);
            margin-bottom: 1.25rem;
            color: var(--text);
            position: relative;
            line-height: 1.2;
            font-weight: 900;
        }

        .cta p {
            font-size: 1.1rem;
            margin: 0 auto 2.5rem;
            max-width: 700px;
            color: var(--muted);
            font-weight: 300;
            position: relative;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.875rem 2.5rem;
            background: var(--accent);
            color: var(--bg);
            border: 2px solid var(--accent);
            text-decoration: none;
            border-radius: 50px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.18);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn:hover {
            background: #111827;
            border-color: #111827;
            color: var(--bg);
            transform: translateY(-1px);
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.16);
        }

        .btn:active {
            transform: translateY(1px);
        }

        @media (max-width: 992px) {
            .hero h1 {
                font-size: 2.75rem;
            }
            
            .hero p {
                font-size: 1.15rem;
            }
        }

        @media (max-width: 768px) {
            .hero {
                padding: 6rem 0;
            }
            
            .hero h1 {
                font-size: 2.25rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .service-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .values {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .about-content h2 {
                font-size: 2rem;
            }
            
            .about-content h3 {
                font-size: 1.5rem;
                margin: 2.5rem 0 1.25rem;
            }
            
            .cta h2 {
                font-size: 2rem;
            }
            
            .cta p {
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 480px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .btn {
                width: 100%;
                padding: 0.875rem 1.5rem;
            }
        }

        /* Remove any bottom margin from the about section */
        #about {
            margin-bottom: 0 !important;
            padding-bottom: 0 !important;
        }
        
        /* Remove top margin from the methodology section */
        .bg-light {
            margin-top: 0 !important;
            padding-top: 10px !important;
        }
        
        /* Adjust content card spacing */
        .content-card {
            margin: 0 !important;
            padding: 20px !important;
        }
        
        /* Make sure no other elements are adding space */
        .row, .container, .col-md-12 {
            margin: 0 !important;
            padding: 0 !important;
        }
    </style>
</head>
<style>
:root {
    --primary-color: #0f172a;
    --secondary-color: #475569;
    --accent-color: #0f172a;
    --accent-hover: #111827;
    --success-color: #0f172a;
    --warning-color: #0f172a;
    --text-light: #0f172a;
    --text-muted: #475569;
    --text-secondary: #0f172a;
    --bg-gradient: linear-gradient(135deg, #ffffff 0%, #f6f7fb 100%);
    --hero-gradient: linear-gradient(90deg, rgba(255,255,255,0.92) 0%, rgba(255,255,255,0.86) 50%, rgba(255,255,255,0.90) 100%);
    --card-bg: #ffffff;
    --transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    line-height: 1.6;
    color: var(--text-secondary);
    overflow-x: hidden;
    background: #ffffff;
}

/* Simple Static Background */
.animated-bg {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: #ffffff;
    z-index: -2;
}

/* Removed Particles - Causing Performance Issues */

/* Removed Geometric Shapes - Causing Performance Issues */

.about-hero {
    background: var(--hero-gradient);
    color: white;
    padding: 80px 0 30px !important;
    position: relative;
    overflow: hidden;
    min-height: auto !important;
    display: flex;
    align-items: center;
    margin: 0 !important;
}

.hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    background: rgba(255, 255, 255, 0.05);
    padding: 50px 40px;
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    max-width: 800px;
    margin: 0 auto;
}

.about-hero h1 {
    font-size: 4rem;
    font-weight: 700;
    margin-bottom: 10px;
    background: linear-gradient(135deg, #ffffff, #f5f5f5);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: -2px;
}

.about-hero h1::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 2px;
    background: linear-gradient(90deg, transparent, #ffffff, transparent);
    border-radius: 1px;
}

.about-hero p {
    font-size: 1.3rem;
    color: #f5f5f5;
    max-width: 800px;
    margin: 0 auto 15px;
    line-height: 1.5;
    font-weight: 300;
}

.hero-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-hero {
    padding: 15px 35px;
    font-size: 1rem;
    font-weight: 600;
    border-radius: 50px;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    border: 2px solid transparent;
}

.btn-primary {
    background: linear-gradient(135deg, #ffffff, #f0f0f0);
    color: #000000;
    box-shadow: 0 5px 15px rgba(255, 255, 255, 0.2);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 255, 255, 0.2);
    background: linear-gradient(135deg, #f0f0f0, #ffffff);
}

.btn-hero i {
    font-size: 1.1rem;
}

.btn-outline {
    background: transparent;
    color: white;
    border-color: rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
}

.btn-outline:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.5);
    transform: translateY(-3px);
}

.section {
    padding: 0 !important;
    position: relative;
    background: linear-gradient(135deg, #000000 0%, #0a0a0a 100%);
    margin: 0 !important;
}

.section:nth-child(even) {
    background: linear-gradient(135deg, #0a0a0a 0%, #000000 100%);
}

.section-title {
    font-size: 3rem;
    font-weight: 800;
    color: #f5f5f5;
    margin-bottom: 15px;
    position: relative;
    padding-bottom: 15px;
    text-align: center;
    letter-spacing: -1px;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 5px;
    background: linear-gradient(90deg, #ffffff, #f0f0f0, #ffffff);
    border-radius: 3px;
    box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
}

.section-subtitle {
    font-size: 1.2rem;
    color: #c0c0c0;
    margin-bottom: 25px;
    max-width: 800px;
    text-align: center;
    margin-left: auto;
    margin-right: auto;
    font-weight: 400;
    line-height: 1.8;
}

.content-card {
    background: rgba(30, 41, 59, 0.8);
    border-radius: 16px;
    padding: 30px !important;
    position: relative;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 1;
    overflow: hidden;
    backdrop-filter: blur(20px);
    color: #f5f5f5;
}

.content-card p {
    color: #f5f5f5;
    line-height: 1.8;
    font-size: 1.1rem;
    margin-bottom: 20px;
    text-align: right;
    font-weight: 300;
    letter-spacing: 0.3px;
}

.content-card h3 {
    color: #ffffff;
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 20px;
    position: relative;
    padding-bottom: 10px;
}

.content-card h3::after {
    content: '';
    position: absolute;
    bottom: 0;
    right: 0;
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, transparent, #60a5fa);
    border-radius: 3px;
}

.content-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #2563eb, #3b82f6, #6366f1, #8b5cf6);
    background-size: 300% 100%;
    transform: scaleX(0);
    transition: transform 0.4s ease;
    animation: gradientMove 3s ease-in-out infinite;
}

@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.content-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
    border-color: rgba(96, 165, 250, 0.3);
}

.content-card:hover::before {
    transform: scaleX(1);
}

.content-card::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 50% 50%, rgba(59, 130, 246, 0.03) 0%, transparent 70%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.content-card:hover::after {
    opacity: 1;
}

.feature-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 40px;
    margin: 60px 0;
}

.feature-item {
    background: linear-gradient(145deg, rgba(15, 23, 42, 0.9), rgba(30, 41, 59, 0.9));
    padding: 45px;
    border-radius: 24px;
    border: 2px solid rgba(255, 255, 255, 0.2);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
    box-shadow: 
        0 10px 30px rgba(0, 0, 0, 0.3),
        0 0 60px rgba(59, 130, 246, 0.1);
    color: #f5f5f5;
}

.feature-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.08));
    opacity: 0;
    transition: opacity 0.4s ease;
}

.feature-item:hover {
    transform: translateY(-20px) scale(1.03);
    box-shadow: 
        0 30px 80px rgba(0, 0, 0, 0.5),
        0 0 100px rgba(255, 255, 255, 0.2);
    border-color: #ffffff;
    background: linear-gradient(145deg, rgba(15, 23, 42, 0.95), rgba(30, 41, 59, 0.95));
}

.feature-item:hover::before {
    opacity: 1;
}

.feature-icon {
    width: 90px;
    height: 90px;
    background: linear-gradient(135deg, #2563eb, #3b82f6, #6366f1);
    border-radius: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 36px;
    margin-bottom: 30px;
    transition: var(--transition);
    box-shadow: 0 15px 40px rgba(37, 99, 235, 0.4);
    position: relative;
    overflow: hidden;
}

.feature-icon::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transform: rotate(45deg);
    transition: transform 0.6s;
}

.feature-item:hover .feature-icon {
    transform: rotateY(180deg) scale(1.1);
    background: linear-gradient(135deg, #1d4ed8, #2563eb, #4f46e5);
}

.feature-item:hover .feature-icon::before {
    transform: rotate(45deg) translate(100%, 100%);
}

.feature-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #f1f5f9;
    margin-bottom: 15px;
    position: relative;
    z-index: 2;
}

.feature-description {
    color: #cbd5e1;
    line-height: 1.8;
    position: relative;
    z-index: 2;
    font-size: 1rem;
}

.benefit-list {
    list-style: none;
    padding: 0;
    margin: 40px 0;
}

.benefit-list li {
    padding: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: flex-start;
    transition: var(--transition);
    border-radius: 12px;
    margin-bottom: 10px;
    background: rgba(15, 23, 42, 0.3);
    color: #f5f5f5;
    font-size: 1.05rem;
    line-height: 1.7;
}

.benefit-list li:hover {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.15), rgba(255, 255, 255, 0.15));
    transform: translateX(10px);
    border-color: rgba(255, 255, 255, 0.3);
}

.benefit-list li:last-child {
    border-bottom: none;
}

.benefit-list li::before {
    content: '✓';
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: white;
    border-radius: 50%;
    margin-right: 20px;
    font-weight: bold;
    flex-shrink: 0;
    box-shadow: 0 4px 15px rgba(34, 197, 94, 0.3);
}

.process-timeline {
    position: relative;
    padding: 20px 0;
}

#about {
    padding: 20px 0 0 0 !important;
    margin-bottom: 0 !important;
    position: relative;
    opacity: 0;
    transform: translateX(-50px);
    animation: slideInLeft 0.6s ease-out forwards;
}

.process-item:nth-child(1) { animation-delay: 0.1s; }
.process-item:nth-child(2) { animation-delay: 0.2s; }
.process-item:nth-child(3) { animation-delay: 0.3s; }
.process-item:nth-child(4) { animation-delay: 0.4s; }
.process-item:nth-child(5) { animation-delay: 0.5s; }
.process-item:nth-child(6) { animation-delay: 0.6s; }
.process-item:nth-child(7) { animation-delay: 0.7s; }

@keyframes slideInLeft {
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.process-number {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1.5rem;
    margin-right: 40px;
    flex-shrink: 0;
    box-shadow: 0 10px 30px rgba(37, 99, 235, 0.3);
    transition: var(--transition);
}

.process-item:hover .process-number {
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 15px 40px rgba(37, 99, 235, 0.4);
}

.process-content {
    flex: 1;
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.9), rgba(30, 41, 59, 0.9));
    padding: 30px;
    border-radius: 16px;
    box-shadow: 
        0 10px 30px rgba(0, 0, 0, 0.3),
        0 0 60px rgba(59, 130, 246, 0.1);
    border: 2px solid rgba(255, 255, 255, 0.2);
    transition: var(--transition);
    color: #f5f5f5;
}

.process-item:hover .process-content {
    transform: translateY(-5px);
    box-shadow: 0 20px 50px rgba(15, 23, 42, 0.1);
}

.process-title {
    font-size: 1.6rem;
    font-weight: 700;
    color: #f1f5f9;
    margin-bottom: 15px;
}

.process-description {
    color: #cbd5e1;
    line-height: 1.8;
    font-size: 1rem;
}

.contact-info {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    color: white;
    padding: 60px;
    border-radius: 24px;
    margin-top: 60px;
    position: relative;
    overflow: hidden;
}

.contact-info::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 30% 30%, rgba(59, 130, 246, 0.2) 0%, transparent 50%);
}

.contact-info h3 {
    color: white;
    margin-bottom: 30px;
    font-size: 2rem;
    font-weight: 700;
    position: relative;
    z-index: 2;
}

.contact-info p {
    color: #cbd5e1;
    margin-bottom: 15px;
    position: relative;
    z-index: 2;
    font-size: 1.1rem;
    line-height: 1.8;
}

.contact-info a {
    color: #ffffff;
    text-decoration: none;
    font-weight: 500;
    transition: var(--transition);
}

.contact-info a:hover {
    color: #f0f0f0;
    text-decoration: underline;
    transform: translateX(5px);
    display: inline-block;
}

/* Scroll animations */
.scroll-animate {
    opacity: 0;
    transform: translateY(50px);
    transition: all 0.8s ease;
}

.scroll-animate.visible {
    opacity: 1;
    transform: translateY(0);
}

/* Responsive Design */
@media (max-width: 1200px) {
    .about-hero h1 {
        font-size: 3.5rem;
    }
    
    .section-title {
        font-size: 2.5rem;
    }
    
    .feature-grid {
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
    }
}

@media (max-width: 992px) {
    .about-hero {
        padding: 100px 0 60px;
        min-height: auto;
    }
    
    .about-hero h1 {
        font-size: 3rem;
    }
    
    .about-hero p {
        font-size: 1.2rem;
    }
    
    .section {
        padding: 80px 0;
    }
    
    .section-title {
        font-size: 2.2rem;
    }
    
    .content-card {
        padding: 40px;
    }
    
    .feature-item {
        padding: 30px;
    }
}

@media (max-width: 768px) {
    .about-hero h1 {
        font-size: 2.5rem;
    }
    
    .about-hero p {
        font-size: 1.1rem;
    }
    
    .section-title {
        font-size: 2rem;
    }
    
    .content-card {
        padding: 30px 25px;
    }
    
    .process-item {
        flex-direction: column;
    }
    
    .process-number {
        margin-right: 0;
        margin-bottom: 20px;
        width: 60px;
        height: 60px;
        font-size: 1.2rem;
    }
    
    .feature-grid {
        grid-template-columns: 1fr;
        gap: 25px;
    }
    
    .contact-info {
        padding: 40px 30px;
    }
    
    .hero-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .btn-hero {
        width: 100%;
        max-width: 300px;
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .about-hero h1 {
        font-size: 2rem;
    }
    
    .section-title {
        font-size: 1.8rem;
    }
    
    .content-card {
        padding: 25px 20px;
    }
    
    .contact-info {
        padding: 30px 20px;
    }
}
</style>

<body>
    <!-- Header -->
    <?php include './headerSource.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>About Varkly Global Private Limited</h1>
            <p>Professional auditing and assessment services for ISO certifications</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="about-section">
        <div class="container">
            <div class="about-content">
                <h2>Varkly Global Private Limited</h2>
                <p>Varkly Global Private Limited operates as an certification body committed to supporting organizations through effective management system certification. We provide end-to-end certification services that help organizations demonstrate compliance, improve operational performance, and support sustainable growth.</p>
                <p>Leveraging worldwide reach with localized knowledge, we connect international benchmarks with practical business execution, transforming certification into a powerful catalyst for genuine organizational evolution.</p>
                
                <h3>Our Aspiration</h3>
                <p>To emerge as the globe's most reliable certification ally, establishing unprecedented standards in quality, ethics, and client contentment. We foresee tomorrow where every enterprise, irrespective of scale or sector, can access elite certification services fostering substantial organizational advancement.</p>
                <p>Our aspiration transcends mere certification – we strive to cultivate a worldwide network of excellence where standardized practices empower businesses to flourish in an increasingly competitive global landscape.</p>
                
                <h3>Our Capabilities</h3>
                <p>Possessing extensive collective experience spanning numerous sectors, our team delivers unmatched proficiency in:</p>
                
                <div class="service-grid">
                    <div class="service-card">
                        <i class="fas fa-award"></i>
                        <h3>Quality Mastery</h3>
                        <p>Revolutionizing enterprise operations through premier quality management frameworks that elevate client delight and foster perpetual enhancement.</p>
                    </div>
                    
                    <div class="service-card">
                        <i class="fas fa-globe"></i>
                        <h3>Ecological Guardianship</h3>
                        <p>Steering enterprises toward eco-conscious practices that preserve our environment while boosting operational effectiveness and corporate accountability.</p>
                    </div>
                    
                    <div class="service-card">
                        <i class="fas fa-hard-hat"></i>
                        <h3>Workplace Protection & Wellness</h3>
                        <p>Establishing more secure, healthier work atmospheres through all-encompassing occupational health and safety management structures that safeguard your greatest asset – your workforce.</p>
                    </div>
                </div>
                
                <p>Our certification framework is engineered to be revolutionary, cooperative, and outcome-driven:</p>
                
                <h3>Our Framework</h3>
                <p>At Varkly Global Private Limited, we implement a methodical and encouraging certification approach:</p>
                
                <div class="values">
                    <div class="value-item">
                        <i class="fas fa-microscope"></i>
                        <h4>Tactical Evaluation</h4>
                        <p>Thorough analysis of your existing frameworks measured against worldwide protocols and superior methodologies</p>
                    </div>
                    
                    <div class="value-item">
                        <i class="fas fa-cogs"></i>
                        <h4>Workflow Enhancement</h4>
                        <p>Optimizing operational processes and elevating functional productivity through systematic advancement</p>
                    </div>
                    
                    <div class="value-item">
                        <i class="fas fa-building-user"></i>
                        <h4>Field Inspection</h4>
                        <p>Practical examination of actual workplace implementations and conformity execution</p>
                    </div>
                    
                    <div class="value-item">
                        <i class="fas fa-clipboard-list"></i>
                        <h4>Exhaustive Documentation</h4>
                        <p>In-depth analysis with implementable suggestions for enduring progression</p>
                    </div>
                    
                    <div class="value-item">
                        <i class="fas fa-medal"></i>
                        <h4>Accreditation Superiority</h4>
                        <p>Navigating your path to successful accreditation and continuous advancement</p>
                    </div>
                </div>
                
                <p>We collaborate with your enterprise to convert accreditation into a strategic leverage point that fuels enduring expansion and operational distinction.</p>
                
                <h3>The Varkly Global Private Limited Distinction</h3>
                <ul style="list-style-type: none; margin: 20px 0; padding: 0;">
                    <li style="margin-bottom: 10px; padding-left: 25px; position: relative;">
                        <i class="fas fa-check" style="color: #4CAF50; position: absolute; left: 0; top: 5px;"></i>
                        <span>Elite accreditation proficiency spanning every significant business sector</span>
                    </li>
                    <li style="margin-bottom: 10px; padding-left: 25px; position: relative;">
                        <i class="fas fa-check" style="color: #4CAF50; position: absolute; left: 0; top: 5px;"></i>
                        <span>Customized approaches synchronized with your distinctive commercial objectives</span>
                    </li>
                    <li style="margin-bottom: 10px; padding-left: 25px; position: relative;">
                        <i class="fas fa-check" style="color: #4CAF50; position: absolute; left: 0; top: 5px;"></i>
                        <span>Strategic perspectives generating quantifiable organizational enhancements</span>
                    </li>
                    <li style="margin-bottom: 10px; padding-left: 25px; position: relative;">
                        <i class="fas fa-check" style="color: #4CAF50; position: absolute; left: 0; top: 5px;"></i>
                        <span>Uncompromising dedication to principles, openness, and superiority</span>
                    </li>
                    <li style="margin-bottom: 10px; padding-left: 25px; position: relative;">
                        <i class="fas fa-check" style="color: #4CAF50; position: absolute; left: 0; top: 5px;"></i>
                        <span>Complete collaboration from preliminary evaluation to continuous distinction</span>
                    </li>
                </ul>
                
                <p style="font-size: 1.2rem; font-style: italic; margin-top: 30px; padding: 20px; background: rgba(255,255,255,0.05); border-left: 4px solid #4CAF50;">
                    Within Varkly Global Private Limited, we transcend mere system validation – we reinvent enterprises, cultivate enduring superiority, and generate perpetual worth that accelerates your organization toward an illuminated tomorrow.
                </p>
            </div>
        </div>
    </section>
    <section class="hero">
        <div class="container">
            <h1>VARKLEY CERTIFICATION</h1>
            <p>Your trusted partner in management system certification since 2011</p>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services">
        <div class="container">
            <h2>Our Services</h2>
            <div class="service-grid">
                <div class="service-card">
                    <i class="fas fa-certificate"></i>
                    <h3>Who We Are</h3>
                    <p>Varkly Global Private Limited is committed to providing assessments through qualified auditors to improve business performance.</p>
                </div>
                
                <div class="service-card">
                    <i class="fas fa-shield-alt"></i>
                    <h3>NABCB Accredited</h3>
                    <p>NABCB assesses the competence and impartiality of Varkly Global Private Limited based on international standards, ensuring reliable certification services.</p>
                </div>
                
                            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <h2>About Varkly Global Private Limited</h2>
            
            <div class="about-content">
                <h3>Our Methodology</h3>
                <p>We at Varkly Global Private Limited are committed to providing assessments through qualified auditors to improve the business performance of our customers with value-added audits of clients' processes/systems.</p>
                <p>The National Accreditation Board for Certification Bodies (NABCB) is a key entity in India's quality infrastructure, serving as a constituent board of the Quality Council of India (QCI).</p>
            </div>
            
            <div class="about-content">
                <h3>Management System Benefits</h3>
                <p>After implementing our management systems, organizations receive numerous benefits including structured documentation, consistency in quality, transparency in duties, reduced failure costs, and continuous improvement opportunities.</p>
            </div>
            
            <div class="values">
                <div class="value-item">
                    <i class="fas fa-balance-scale"></i>
                    <h4>Impartiality</h4>
                    <p>We maintain impartiality while providing management system certification services, ensuring objectivity in all activities.</p>
                </div>
                
                <div class="value-item">
                    <i class="fas fa-shield-alt"></i>
                    <h4>Independency</h4>
                    <p>Varkly Global Private Limited is fully responsible and does not outsource decisions related to certification, ensuring complete independence.</p>
                </div>
                
                <div class="value-item">
                    <i class="fas fa-lock"></i>
                    <h4>Confidentiality</h4>
                    <p>We maintain strict confidentiality and do not disclose client information without prior written consent.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <h2>Ready to Get Certified?</h2>
            <p>Join thousands of organizations that trust Varkly Global Private Limited for their certification needs</p>
            <a href="contactUS.php" class="btn">Get Started Today</a>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- JavaScript for Basic Functionality -->
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Remove preloader
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            if (preloader) {
                preloader.style.display = 'none';
            }
        });
    </script>
</body>
</html>
