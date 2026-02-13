<!DOCTYPE html>
<html lang="en">
<head>
    <?php include './headSource.php'; ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        :root {
            --primary: #3b82f6;  /* Premium blue */
            --primary-light: #60a5fa;
            --primary-dark: #2563eb;
            --secondary: #1d4ed8;  /* Darker blue for contrast */
            --accent: #60a5fa;     /* Lighter blue for accents */
            --dark: #0f172a;       /* Dark blue background */
            --darker: #020617;     /* Even darker for contrast */
            --light: #f8fafc;      /* Light text */
            --glass: rgba(30, 58, 138, 0.2);
            --glass-border: rgba(99, 102, 241, 0.3);
            --text: #1e293b;       /* Dark blue-gray text */
            --text-secondary: #475569;  /* Slightly darker for secondary text */
            --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            --card-shadow: 0 10px 30px -15px rgba(2, 12, 27, 0.1);
            --card-hover-shadow: 0 20px 50px -10px rgba(2, 12, 27, 0.2);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            line-height: 1.8;
            overflow-x: hidden;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: subpixel-antialiased;
            -moz-osx-font-smoothing: auto;
            font-size: 1.05rem;
        }
        
        .policy-hero {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            color: white;
            padding: 120px 0 100px;
            text-align: center;
            position: relative;
            overflow: hidden;
            border-radius: 0 0 30px 30px;
            margin-bottom: 60px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .policy-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxkZWZzPjxwYXR0ZXJuIGlkPSJwYXR0ZXJuIiB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSIgcGF0dGVyblRyYW5zZm9ybT0icm90YXRlKDQ1KSI+PHJlY3Qgd2lkdGg9IjUwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJyZ2JhKDI1NSwyNTUsMjU1LDAuMDMpIi8+PC9wYXR0ZXJuPjwvZGVmcz48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJ1cmwoI3BhdHRlcm4pIi8+PC9zdmc+');
            opacity: 0.1;
            z-index: 1;
        }
        
        .policy-hero .container {
            position: relative;
            z-index: 2;
            max-width: 900px;
        }
        
        .policy-hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background: linear-gradient(90deg, #fff, #e0f2fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
            position: relative;
            z-index: 2;
            letter-spacing: -0.5px;
            margin-top: 1rem;
        }
        
        .policy-hero h1 span {
            color: #fff;
            position: relative;
            display: inline-block;
            padding: 0 15px;
            z-index: 1;
            margin: 0 5px;
        }
        
        .policy-hero h1 span::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.15);
            z-index: -1;
            border-radius: 6px;
            transform: none;
        }
        
        .policy-hero p.lead {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 0 auto 3rem;
            color: #ffffff;
            position: relative;
            z-index: 2;
            line-height: 1.8;
            font-weight: 400;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
            padding: 20px 25px;
            background: rgba(30, 58, 138, 0.3);
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }
        
        /* Add some decorative elements */
        .policy-hero::after {
            content: '';
            position: absolute;
            bottom: -50px;
            left: 0;
            right: 0;
            height: 100px;
            background: #f8f9ff;
            transform: skewY(-2deg);
            z-index: 1;
        }
        
        .policy-section {
            padding: 80px 0;
            position: relative;
            background: white;
            border-radius: 20px;
            margin: 30px auto;
            max-width: 1200px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.03);
            transition: var(--transition);
            overflow: hidden;
        }
        
        .policy-section:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .policy-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxkZWZzPjxwYXR0ZXJuIGlkPSJwYXR0ZXJuIiB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSIgcGF0dGVyblRyYW5zZm9ybT0icm90YXRlKDQ1KSI+PHJlY3Qgd2lkdGg9IjUwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJyZ2JhKDU5LDEzMCwyNDYsMC4wMikiLz48L3BhdHRlcm4+PC9kZWZzPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9InVybCgjcGF0dGVybikiLz48L3N2Zz4=');
            opacity: 0.3;
            z-index: 0;
        }
        
        .policy-section::before {
            content: '';
            position: absolute;
            top: -50px;
            left: 0;
            right: 0;
            height: 100px;
            background: var(--light-bg);
            transform: skewY(-2deg);
            z-index: -1;
        }
        
        .policy-card {
            background: white !important;
            border-radius: 16px;
            padding: 35px 30px;
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            height: 100%;
            border: 1px solid rgba(59, 130, 246, 0.1);
            position: relative;
            overflow: hidden;
            transform: translateZ(0);
            -webkit-transform: translateZ(0);
            -webkit-backface-visibility: hidden;
            -webkit-font-smoothing: subpixel-antialiased;
        }
        
        .policy-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0) 100%);
            z-index: 1;
            opacity: 0;
            transition: var(--transition);
        }
        
        .policy-card:hover::before {
            opacity: 1;
        }
        
        .policy-card:hover {
            transform: translateY(-10px) scale(1.01);
            box-shadow: var(--card-hover-shadow);
        }
        
        .policy-card h3 {
            color: var(--primary);
            margin-bottom: 1.8rem;
            font-weight: 700;
            font-size: 1.8rem;
            position: relative;
            display: inline-block;
            line-height: 1.3;
            letter-spacing: -0.3px;
        }
        
        .policy-card h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -10px;
            width: 50px;
            height: 3px;
            background: var(--primary);
            border-radius: 3px;
            transition: width 0.3s ease;
        }
        
        .policy-card:hover h3::after {
            width: 80px;
        }
        
        .policy-card p {
            color: var(--text-secondary) !important;
            margin-bottom: 1.5rem;
            font-size: 1.05rem !important;
            line-height: 1.8 !important;
            font-weight: 400 !important;
            letter-spacing: 0.01em;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: subpixel-antialiased;
            text-shadow: 0 0 0.5px rgba(0, 0, 0, 0.2);
        }
        
        .policy-feature {
            display: flex;
            align-items: flex-start;
            margin-bottom: 25px;
            background: rgba(59, 130, 246, 0.03);
            padding: 22px 25px;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px dashed rgba(59, 130, 246, 0.1);
        }
        
        .policy-feature:hover {
            background: rgba(67, 97, 238, 0.08);
            transform: translateX(5px);
        }
        
        .feature-icon {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-right: 20px;
            flex-shrink: 0;
            box-shadow: 0 10px 20px -5px rgba(67, 97, 238, 0.3);
            transition: var(--transition);
        }
        
        .policy-feature:hover .feature-icon {
            transform: rotate(5deg) scale(1.1);
            box-shadow: 0 15px 30px -5px rgba(67, 97, 238, 0.4);
        }
        
        .feature-content {
            flex: 1;
        }
        
        .feature-content h4 {
            color: var(--dark-text);
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 1.25rem;
            font-weight: 600;
        }
        
        .feature-content p {
            margin-bottom: 0;
            font-size: 0.95rem;
            color: var(--light-text);
        }
        
        .policy-image {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 20px 50px -10px rgba(0, 0, 0, 0.1);
            height: 100%;
            transition: var(--transition);
            position: relative;
        }
        
        .policy-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(67, 97, 238, 0.3), rgba(63, 55, 201, 0.1));
            opacity: 0;
            transition: var(--transition);
            z-index: 1;
        }
        
        .policy-image:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px -10px rgba(67, 97, 238, 0.2);
        }
        
        .policy-image:hover::before {
            opacity: 1;
        }
        
        .policy-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.2, 0.96, 0.34, 0.99);
        }
        
        .policy-image:hover img {
            transform: scale(1.05);
        }
        
        .commitment-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            position: relative;
            overflow: hidden;
        }
        
        .commitment-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxkZWZzPjxwYXR0ZXJuIGlkPSJwYXR0ZXJuIiB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSIgcGF0dGVyblRyYW5zZm9ybT0icm90YXRlKDQ1KSI+PHJlY3Qgd2lkdGg9IjUwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJyZ2JhKDU5LDEzMCwyNDYsMC4wMikiLz48L3BhdHRlcm4+PC9kZWZzPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9InVybCgjcGF0dGVybikiLz48L3N2Zz4=');
            opacity: 0.3;
            z-index: 0;
        }
        
        .commitment-section .container {
            position: relative;
            z-index: 2;
        }
        
        .commitment-item {
            background: white !important;
            padding: 35px 25px;
            border-radius: 16px;
            text-align: center;
            height: 100%;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(59, 130, 246, 0.1);
            position: relative;
            z-index: 1;
            overflow: hidden;
            transform: translateZ(0);
            -webkit-transform: translateZ(0);
            -webkit-backface-visibility: hidden;
            -webkit-font-smoothing: subpixel-antialiased;
        }
        
        .commitment-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.3) 0%, rgba(255, 255, 255, 0) 100%);
            z-index: -1;
            opacity: 0;
            transition: var(--transition);
        }
        
        .commitment-item:hover::before {
            opacity: 1;
        }
        
        .commitment-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border-color: rgba(59, 130, 246, 0.2);
        }
        
        .commitment-icon {
            width: 90px;
            height: 90px;
            margin: 0 auto 30px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.2rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 1;
            box-shadow: 0 15px 30px rgba(59, 130, 246, 0.2);
        }
        
        .commitment-icon::after {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 30px;
            z-index: -1;
            opacity: 0.5;
            transition: var(--transition);
        }
        
        .commitment-item:hover .commitment-icon {
            transform: translateY(-10px) scale(1.1);
            box-shadow: 0 15px 30px rgba(59, 130, 246, 0.3);
        }
        
        .commitment-item:hover .commitment-icon::after {
            transform: scale(1.1);
            opacity: 0.8;
        }
        
        .commitment-item h4 {
            color: var(--dark);
            margin: 0 0 20px 0;
            font-weight: 700;
            font-size: 1.5rem;
            position: relative;
            display: inline-block;
            padding-bottom: 12px;
            line-height: 1.4;
        }
        
        .commitment-item h4::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 2px;
            background: rgba(255, 255, 255, 0.5);
            transition: all 0.3s ease;
        }
        
        .commitment-item:hover h4::after {
            width: 60px;
            background: #fff;
        }
        
        .commitment-item p {
            color: var(--text-secondary) !important;
            margin: 0 0 1rem 0;
            font-size: 1.05rem !important;
            line-height: 1.8 !important;
            font-weight: 400 !important;
            letter-spacing: 0.01em;
            padding: 0 5px;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: subpixel-antialiased;
            text-shadow: 0 0 0.5px rgba(0, 0, 0, 0.2);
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
        
        /* Responsive Styles */
        @media (max-width: 1199.98px) {
            .policy-hero h1 {
                font-size: 3rem;
            }
            
            .policy-section {
                padding: 60px 0;
            }
        }
        
        @media (max-width: 991.98px) {
            .policy-hero {
                padding: 100px 0;
                clip-path: none;
            }
            
            .policy-hero h1 {
                font-size: 2.8rem;
            }
            
            .policy-hero p.lead {
                font-size: 1.2rem;
                padding: 15px 20px;
                margin: 15px 20px 30px;
            }
            
            .policy-card {
                padding: 40px 30px;
            }
        }
        
        @media (max-width: 767.98px) {
            .policy-hero {
                padding: 80px 0 60px;
                margin-bottom: 40px;
                border-radius: 0 0 20px 20px;
            }
            
            .policy-hero h1 {
                font-size: 2.2rem;
                padding: 0 20px;
                margin-bottom: 1.2rem;
            }
            
            .policy-hero p.lead {
                font-size: 1.15rem;
                padding: 0 15px;
                margin-bottom: 2rem;
            }
            
            .policy-hero h1 span::after {
                height: 12px;
                bottom: 3px;
            }
            
            .policy-hero p.lead {
                font-size: 1.1rem;
                padding: 12px 15px;
                margin: 10px 15px 20px;
                padding: 0 30px;
            }
            
            .policy-section {
                padding: 70px 0;
            }
            
            .policy-card {
                padding: 30px 25px;
                margin-bottom: 30px;
            }
            
            .policy-feature {
                flex-direction: column;
                text-align: center;
                padding: 25px 20px;
            }
            
            .feature-icon {
                margin: 0 auto 15px;
            }
            
            .commitment-section {
                padding: 80px 0;
                clip-path: polygon(0 5%, 100% 0, 100% 100%, 0% 100%);
            }
            
            .commitment-item {
                padding: 0 15px;
                margin-bottom: 30px;
            }
            
            .commitment-icon {
                font-size: 2.8rem;
                margin-bottom: 20px;
            }
        }
        
        @media (max-width: 576px) {
            .policy-hero {
                padding: 80px 0 60px;
            }
            
            .policy-hero h1 {
                font-size: 1.8rem;
                line-height: 1.3;
            }
            
            .policy-hero h1 span::after {
                height: 10px;
                bottom: 2px;
            }
            
            .policy-card h3 {
                font-size: 1.5rem;
            }
            
            .commitment-section {
                clip-path: none;
            }
        }

        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            background: radial-gradient(1000px 400px at 10% -10%, rgba(124,58,237,0.35), transparent 55%),
                        radial-gradient(900px 420px at 95% 0%, rgba(6,182,212,0.22), transparent 55%),
                        linear-gradient(180deg, #060810, #0b1020);
            color: #e8eefc;
        }

        .policy-wrap { padding: 110px 0 70px; }
        .policy-hero {
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px 16px 0;
            background: transparent !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            overflow: visible !important;
            text-align: left !important;
        }
        .policy-hero::before, .policy-hero::after { content: none !important; }
        .policy-hero-inner {
            background: linear-gradient(135deg, rgba(124,58,237,0.22), rgba(6,182,212,0.10));
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 20px;
            padding: 28px 22px;
            box-shadow: 0 22px 60px rgba(0,0,0,0.45);
            position: relative;
            overflow: hidden;
        }
        .policy-hero-inner::before {
            content: '';
            position: absolute;
            inset: -2px;
            background: radial-gradient(600px 240px at 15% 20%, rgba(255,255,255,0.12), transparent 55%),
                        radial-gradient(520px 220px at 85% 40%, rgba(255,255,255,0.10), transparent 60%);
            pointer-events: none;
        }
        .policy-title {
            font-weight: 800;
            letter-spacing: -0.02em;
            font-size: clamp(28px, 3vw, 44px);
            margin: 0 0 10px;
            position: relative;
            color: rgba(255,255,255,0.96);
            background: none !important;
            -webkit-text-fill-color: rgba(255,255,255,0.96) !important;
            text-shadow: none !important;
        }
        .policy-subtitle {
            color: rgba(232,238,252,0.74);
            max-width: 900px;
            margin: 0;
            font-size: 15px;
            position: relative;
        }

        .policy-grid {
            max-width: 1200px;
            margin: 22px auto 0;
            padding: 0 16px;
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 16px;
            align-items: start;
        }

        .policy-nav {
            position: sticky;
            top: 92px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 18px;
            padding: 14px;
            box-shadow: 0 18px 45px rgba(0,0,0,0.35);
            backdrop-filter: blur(10px);
        }
        .policy-nav h3 {
            font-size: 13px;
            letter-spacing: 0.10em;
            text-transform: uppercase;
            margin: 0 0 10px;
            color: rgba(232,238,252,0.78);
        }
        .policy-nav a {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 12px;
            text-decoration: none;
            color: rgba(232,238,252,0.86);
            border: 1px solid transparent;
            transition: 160ms ease;
            font-weight: 600;
            font-size: 13px;
        }
        .policy-nav a:hover {
            background: rgba(255,255,255,0.06);
            border-color: rgba(255,255,255,0.10);
            color: rgba(255,255,255,0.96);
        }
        .policy-nav a.active {
            background: rgba(255,255,255,0.08);
            border-color: rgba(255,255,255,0.16);
            color: rgba(255,255,255,0.98);
        }
        .policy-nav a.active .dot {
            box-shadow: 0 0 0 4px rgba(6,182,212,0.16);
        }
        .policy-nav .dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: linear-gradient(135deg, #7c3aed, #06b6d4);
            box-shadow: 0 0 0 4px rgba(124,58,237,0.16);
            flex: 0 0 auto;
        }

        .policy-main {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 18px;
            padding: 16px;
            box-shadow: 0 22px 60px rgba(0,0,0,0.45);
            backdrop-filter: blur(10px);
        }

        .policy-lead {
            background: linear-gradient(135deg, rgba(124,58,237,0.18), rgba(6,182,212,0.10));
            border: 1px solid rgba(255,255,255,0.14);
            border-radius: 16px;
            padding: 14px 14px;
            margin: 0 0 14px;
            color: rgba(232,238,252,0.88);
            font-weight: 600;
        }

        details.policy-item {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 10px;
            scroll-margin-top: 120px;
        }
        details.policy-item[open] {
            background: rgba(255,255,255,0.075);
            border-color: rgba(255,255,255,0.16);
        }

        summary.policy-head {
            list-style: none;
            cursor: pointer;
            padding: 14px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            user-select: none;
        }
        summary.policy-head::-webkit-details-marker { display: none; }

        .policy-head-left { display: flex; align-items: center; gap: 12px; }
        .policy-badge {
            width: 38px;
            height: 38px;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(124,58,237,0.55), rgba(6,182,212,0.35));
            border: 1px solid rgba(255,255,255,0.16);
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            box-shadow: 0 10px 26px rgba(0,0,0,0.35);
        }
        .policy-badge span {
            font-weight: 800;
            font-size: 14px;
            color: rgba(255,255,255,0.92);
        }
        .policy-head h4 {
            margin: 0;
            font-weight: 800;
            letter-spacing: -0.01em;
            font-size: 16px;
            color: rgba(255,255,255,0.94);
        }
        .policy-chevron {
            width: 34px;
            height: 34px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.14);
            background: rgba(0,0,0,0.18);
            display: grid;
            place-items: center;
            flex: 0 0 auto;
        }
        .policy-chevron svg {
            width: 18px;
            height: 18px;
            fill: rgba(255,255,255,0.86);
            transform: rotate(0deg);
            transition: 180ms ease;
        }
        details[open] .policy-chevron svg { transform: rotate(180deg); }

        .policy-body {
            padding: 0 14px 14px;
            color: rgba(232,238,252,0.80);
            font-size: 15px;
            line-height: 1.75;
        }
        .policy-body p { margin: 0 0 10px; }
        .policy-body ul { margin: 0; padding-left: 18px; }
        .policy-body li { margin: 6px 0; }

        .policy-image {
            margin-top: 14px;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.04);
        }
        .policy-image img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            filter: saturate(1.05) contrast(1.02);
        }

        @media (max-width: 992px) {
            .policy-grid { grid-template-columns: 1fr; }
            .policy-nav { position: relative; top: 0; }
        }
    </style>
</head>

<body id="home">
    <?php include './headerSource.php'; ?>

    <main class="policy-wrap">
        <div class="policy-hero">
            <div class="policy-hero-inner">
                <h1 class="policy-title">Organizational Policy</h1>
                <p class="policy-subtitle">A structured statement of our commitments—ethical conduct, compliance to required standards, and continual improvement in our certification operations.</p>
            </div>
        </div>

        <div class="policy-grid">
            <aside class="policy-nav" aria-label="Policy navigation">
                <h3>On This Page</h3>
                <a href="#commitment"><span class="dot" aria-hidden="true"></span><span>Commitment Statement</span></a>
                <a href="#integrity"><span class="dot" aria-hidden="true"></span><span>Integrity & Impartiality</span></a>
                <a href="#compliance"><span class="dot" aria-hidden="true"></span><span>Standards & Compliance</span></a>
                <a href="#conflict"><span class="dot" aria-hidden="true"></span><span>Conflict of Interest</span></a>
                <a href="#improvement"><span class="dot" aria-hidden="true"></span><span>Continual Improvement</span></a>
                <a href="#competence"><span class="dot" aria-hidden="true"></span><span>Competence & Training</span></a>
                <a href="#trust"><span class="dot" aria-hidden="true"></span><span>Stakeholder Confidence</span></a>
            </aside>

            <section class="policy-main">
                <div class="policy-lead">
                    Varkly Global provides QMS certification assessment services in alignment with ISO/IEC 17021 and relevant accreditation requirements, while ensuring professionalism and ethical practice across all activities.
                </div>

                <details id="commitment" class="policy-item" open>
                    <summary class="policy-head">
                        <div class="policy-head-left">
                            <div class="policy-badge"><span>01</span></div>
                            <h4>Commitment Statement</h4>
                        </div>
                        <div class="policy-chevron" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M12 16.5 4.5 9l1.4-1.4L12 13.7l6.1-6.1L19.5 9z"/></svg>
                        </div>
                    </summary>
                    <div class="policy-body">
                        <p>We deliver assessment and certification services that are consistent, dependable, and useful to clients. Decisions are made against defined criteria and supported by evidence, with transparency and accountability maintained throughout.</p>
                        <ul>
                            <li>Provide outcomes that are repeatable and based on objective audit evidence.</li>
                            <li>Protect confidentiality and manage information responsibly.</li>
                            <li>Communicate clearly with clients and relevant interested parties.</li>
                        </ul>
                    </div>
                </details>

                <details id="integrity" class="policy-item">
                    <summary class="policy-head">
                        <div class="policy-head-left">
                            <div class="policy-badge"><span>02</span></div>
                            <h4>Integrity & Impartiality</h4>
                        </div>
                        <div class="policy-chevron" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M12 16.5 4.5 9l1.4-1.4L12 13.7l6.1-6.1L19.5 9z"/></svg>
                        </div>
                    </summary>
                    <div class="policy-body">
                        <p>We preserve independence in assessment activities to ensure impartial and objective outcomes. Certification decisions are not influenced by external pressure, commercial considerations, or personal preference.</p>
                        <ul>
                            <li>Operate without bias, discrimination, or undue influence.</li>
                            <li>Define responsibilities to support neutral decision-making.</li>
                            <li>Identify and control risks that may affect impartiality.</li>
                        </ul>
                    </div>
                </details>

                <details id="compliance" class="policy-item">
                    <summary class="policy-head">
                        <div class="policy-head-left">
                            <div class="policy-badge"><span>03</span></div>
                            <h4>Standards & Compliance</h4>
                        </div>
                        <div class="policy-chevron" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M12 16.5 4.5 9l1.4-1.4L12 13.7l6.1-6.1L19.5 9z"/></svg>
                        </div>
                    </summary>
                    <div class="policy-body">
                        <p>Our management system and operations follow ISO/IEC 17021 requirements and the applicable guidelines of accreditation bodies. We also comply with relevant legal and regulatory obligations.</p>
                        <ul>
                            <li>Maintain controlled processes and records to ensure consistency.</li>
                            <li>Use defined methods, criteria, and review mechanisms for decisions.</li>
                            <li>Monitor compliance needs and update practices when required.</li>
                        </ul>
                    </div>
                </details>

                <details id="conflict" class="policy-item">
                    <summary class="policy-head">
                        <div class="policy-head-left">
                            <div class="policy-badge"><span>04</span></div>
                            <h4>Conflict of Interest</h4>
                        </div>
                        <div class="policy-chevron" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M12 16.5 4.5 9l1.4-1.4L12 13.7l6.1-6.1L19.5 9z"/></svg>
                        </div>
                    </summary>
                    <div class="policy-body">
                        <p>We identify, assess, and manage any situation that could create—or appear to create—a conflict of interest. This protects the credibility of our certification activities and builds confidence among stakeholders.</p>
                        <ul>
                            <li>Review conflicts before confirming auditor and team assignments.</li>
                            <li>Apply controls to prevent influence over audit outcomes.</li>
                            <li>Document actions to maintain traceability and oversight.</li>
                        </ul>
                    </div>
                </details>

                <details id="improvement" class="policy-item">
                    <summary class="policy-head">
                        <div class="policy-head-left">
                            <div class="policy-badge"><span>05</span></div>
                            <h4>Continual Improvement</h4>
                        </div>
                        <div class="policy-chevron" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M12 16.5 4.5 9l1.4-1.4L12 13.7l6.1-6.1L19.5 9z"/></svg>
                        </div>
                    </summary>
                    <div class="policy-body">
                        <p>We improve our management system and operational processes through planned review and enhancement. Audit results, feedback, performance metrics, and corrective actions are used to raise effectiveness and service quality.</p>
                        <ul>
                            <li>Use feedback and performance insights as improvement inputs.</li>
                            <li>Implement corrective actions and verify effectiveness.</li>
                            <li>Strengthen processes to deliver better consistency and value.</li>
                        </ul>
                        <div class="policy-image">
                            <img src="aitf globalImages/policy-iso-01.jpg" alt="Quality Management System">
                        </div>
                    </div>
                </details>

                <details id="competence" class="policy-item">
                    <summary class="policy-head">
                        <div class="policy-head-left">
                            <div class="policy-badge"><span>06</span></div>
                            <h4>Competence & Training</h4>
                        </div>
                        <div class="policy-chevron" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M12 16.5 4.5 9l1.4-1.4L12 13.7l6.1-6.1L19.5 9z"/></svg>
                        </div>
                    </summary>
                    <div class="policy-body">
                        <p>We maintain competence through planned training and development of auditors, technical experts, and management staff so that knowledge remains current with standards, methods, and industry practices.</p>
                        <ul>
                            <li>Define role-based competence requirements.</li>
                            <li>Provide training and evaluate outcomes periodically.</li>
                            <li>Monitor performance to maintain consistency in delivery.</li>
                        </ul>
                    </div>
                </details>

                <details id="trust" class="policy-item">
                    <summary class="policy-head">
                        <div class="policy-head-left">
                            <div class="policy-badge"><span>07</span></div>
                            <h4>Stakeholder Confidence</h4>
                        </div>
                        <div class="policy-chevron" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M12 16.5 4.5 9l1.4-1.4L12 13.7l6.1-6.1L19.5 9z"/></svg>
                        </div>
                    </summary>
                    <div class="policy-body">
                        <p>We strengthen trust through transparency, integrity, and consistent delivery. Our focus is to support client needs while safeguarding the reliability of certification for the wider community.</p>
                        <ul>
                            <li>Address client needs within agreed and applicable requirements.</li>
                            <li>Maintain efficient operations and timely service.</li>
                            <li>Ensure confidence through responsible and ethical conduct.</li>
                        </ul>
                    </div>
                </details>
            </section>
        </div>
    </main>

    <script>
        (function () {
            var navLinks = Array.prototype.slice.call(document.querySelectorAll('.policy-nav a[href^="#"]'));
            var detailBlocks = Array.prototype.slice.call(document.querySelectorAll('details.policy-item'));

            function getHeaderOffset() {
                var header = document.querySelector('.top-header');
                var h = header && header.offsetHeight ? header.offsetHeight : 90;
                return h + 16;
            }

            function setActive(hash) {
                for (var i = 0; i < navLinks.length; i++) {
                    var a = navLinks[i];
                    var isActive = a.getAttribute('href') === hash;
                    if (isActive) a.classList.add('active');
                    else a.classList.remove('active');
                }
            }

            function openDetailsIfNeeded(el) {
                if (!el) return;
                if (el.tagName && el.tagName.toLowerCase() === 'details') {
                    for (var i = 0; i < detailBlocks.length; i++) {
                        if (detailBlocks[i] !== el) detailBlocks[i].removeAttribute('open');
                    }
                    el.setAttribute('open', 'open');
                }
            }

            function scrollToTarget(id, updateHash) {
                if (!id) return;
                var target = document.getElementById(id);
                if (!target) return;

                openDetailsIfNeeded(target);

                var y = target.getBoundingClientRect().top + window.pageYOffset - getHeaderOffset();
                window.scrollTo({ top: y, behavior: 'smooth' });

                var hash = '#' + id;
                setActive(hash);
                if (updateHash) {
                    history.replaceState(null, '', hash);
                }
            }

            for (var i = 0; i < navLinks.length; i++) {
                (function (a) {
                    a.addEventListener('click', function (e) {
                        var href = a.getAttribute('href') || '';
                        if (!href || href.charAt(0) !== '#') return;
                        e.preventDefault();
                        scrollToTarget(href.slice(1), true);
                    });
                })(navLinks[i]);
            }

            if (location.hash && location.hash.length > 1) {
                setTimeout(function () {
                    scrollToTarget(location.hash.slice(1), false);
                }, 0);
            } else if (navLinks[0]) {
                setActive(navLinks[0].getAttribute('href'));
            }
        })();
    </script>

    <?php include './footer.php'; ?>
</body>
</html>
