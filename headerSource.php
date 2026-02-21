<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Core JS: jQuery first with local fallback, then Bootstrap -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js" type="text/javascript"></script>
<script type="text/javascript">
    // Fallback to local copy if CDN fails
    if (typeof window.jQuery === 'undefined') {
        document.write('<script src="/js/outer/jquery.min.js"><\/script>');
    }
</script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js" type="text/javascript"></script>
<script type="text/javascript">
    // Fallback Bootstrap in case CDN fails (requires jQuery already present)
    if (typeof window.bootstrap === 'undefined') {
        document.write('<script src="/js/outer/bootstrap.min.js"><\/script>');
    }
</script>
<style type="text/css">
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap');

    /* Fallback fonts */
    body, .navbar, .nav-link {
        font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif !important;
    }

    :root {
        --nav-bg: linear-gradient(135deg, #1e3a8a 0%, #3730a3 25%, #4c1d95 50%, #312e81 75%, #1e1b4b 100%);
        --nav-text: #dce7f6;
        --nav-strong: #eef4ff;
        --nav-accent: #2bb3c5;
        --nav-accent-light: #1f7fd5;
        --nav-accent-glow: rgba(43, 179, 197, 0.32);
        --nav-hover-bg: rgba(43, 179, 197, 0.16);
        --nav-glass: rgba(11, 17, 31, 0.8);
        --nav-border: rgba(255, 255, 255, 0.1);
        --nav-deep: #0a0f1c;
    }

    /* Fixed Navbar */
    @keyframes gradient {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .top-header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        width: 100%;
        z-index: 9999;
        background: #f8f9fa; /* Solid light background */
        border-bottom: 1px solid #e9ecef;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        box-sizing: border-box;
        font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
        height: 90px;
        overflow: hidden; /* Prevent content from bleeding */
    }

    /* Navbar full width styling */
    .navbar {
        background: linear-gradient(90deg, 
            #e8eaee 0%, 
            #d8dcee 20%, 
            #c8cde0 40%, 
            #b8bfd2 60%, 
            #a8b0c4 80%,
            #98a2b6 100%
        ) !important;
        background-size: 400% 100%;
        animation: gradient 8s ease infinite;
        border: none !important;
        border-radius: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        box-shadow: none !important;
        height: 90px !important;
        min-height: 90px !important;
        max-height: 90px !important;
        overflow: visible !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
    }

    .navbar .container-fluid {
        padding: 0 0 0 0 !important;
        margin: 0 !important;
        max-width: 100% !important;
        width: 100% !important;
        display: flex;
        align-items: center;
        justify-content: space-between !important;
        flex-wrap: nowrap;
        overflow: visible !important;
        height: 100% !important;
    }

    .navbar-collapse {
        justify-content: flex-end !important;
        width: auto !important;
        margin-left: auto !important;
        flex: 0 0 auto !important;
    }

    .nav-primary {
        display: flex;
        align-items: center;
        justify-content: flex-end !important;
        flex: 0 0 auto !important;
        margin-left: auto !important;
        margin-right: 60px !important;
        white-space: nowrap;
        padding: 10px 0px 10px 8px !important;
        width: auto;
        min-height: 52px !important;
        height: auto !important;
        overflow: visible !important;
        scrollbar-width: none;
        gap: 4px;
        background: linear-gradient(135deg, rgba(17, 24, 39, 0.92) 0%, rgba(2, 6, 23, 0.92) 55%, rgba(15, 23, 42, 0.92) 100%);
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow: 0 18px 36px rgba(0, 0, 0, 0.32), inset 0 1px 0 rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        position: relative;
        align-self: center;
    }

    .nav-primary::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 999px;
        background: radial-gradient(420px 70px at 12% 10%, rgba(59, 130, 246, 0.20), transparent 60%),
                    radial-gradient(420px 70px at 88% 10%, rgba(168, 85, 247, 0.20), transparent 60%);
        pointer-events: none;
        opacity: 0.85;
    }

    .nav-primary > div { position: relative; z-index: 1; }

    .nav-primary::-webkit-scrollbar {
        display: none;
    }

    .nav-primary>div {
        margin: 0;
        flex-shrink: 0;
        min-width: auto;
    }

    .nav-primary>div:last-child {
        margin-left: auto;
    }

    .nav-primary>.dropdown {
        position: relative;
    }

    .nav-primary .nav-link {
        padding: 0.34rem 0.65rem !important;
        font-size: 0.78rem !important;
        white-space: nowrap;
        border-radius: 999px;
        font-weight: 600;
        letter-spacing: 0.015em;
        line-height: 1.2 !important;
        text-transform: capitalize !important;
        color: var(--nav-text) !important;
        background: transparent !important;
        border: 1px solid transparent !important;
        box-shadow: none !important;
        transition: all 0.25s ease;
        position: relative;
    }

    /* Varkly Logo Styling */
    .navbar-brand {
        padding: 0 !important;
        height: 90px;
        max-height: 90px;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        margin-right: auto !important;
        margin-left: 10px !important;
        transition: transform 0.3s ease;
        width: auto;
        flex-shrink: 0;
        position: relative;
        z-index: 10;
        background: transparent !important;
        border-radius: 0;
        box-shadow: none;
    }

    .navbar-brand:hover {
        transform: scale(1.02);
    }

    .navbar-brand {
        background-color: #e8eaee; /* Light gray background to match the logo */
        padding: 5px 15px;
        border-radius: 4px;
        margin-right: 15px;
    }
    
    .navbar-brand img {
        height: 78px !important;
        width: auto !important;
        max-height: 78px !important;
        max-width: 300px !important;
        min-width: 0 !important;
        min-height: 0 !important;
        object-fit: contain !important;
        filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.1));
    }

    .header-nav .nav-link {
        position: relative;
        font-weight: 500;
        letter-spacing: 0.02em;
        text-transform: capitalize;
        color: var(--nav-text);
        padding: 0.5rem 0.9rem;
        opacity: 0.95;
        text-shadow: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
    }

    /* Desktop nav items (excluding Login) - modern style */
    .header-nav .nav-link:not(.login-btn) {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: transparent;
        border: none !important;
        text-decoration: none;
        overflow: hidden;
        box-sizing: border-box;
        position: relative;
    }

    /* Underline animation effect */
    .header-nav .nav-link:not(.login-btn)::after {
        content: '';
        position: absolute;
        bottom: 6px;
        left: 50%;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, var(--nav-accent), var(--nav-accent-light));
        border-radius: 2px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        transform: translateX(-50%);
    }

    /* Ensure all navbar links are dark for white background */
    .navbar a:not(.login-btn),
    .navbar .dropdown>a,
    .nav-primary .nav-link {
        color: var(--nav-text) !important;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.25);
    }

    .header-nav .nav-link:not(.login-btn)::after {
        content: '';
    }

    .header-nav .nav-link:hover,
    .header-nav .nav-link:focus-visible {
        color: var(--nav-accent) !important;
    }

    /* Remove pseudo-elements that cause unwanted icons */
    .nav-primary .nav-link:not(.login-btn)::after {
        display: none !important;
    }

    /* Enhanced active page styling */
    .nav-primary .nav-link.active {
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%) !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        border: 2px solid rgba(59, 130, 246, 0.8) !important;
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.6), inset 0 0 10px rgba(59, 130, 246, 0.2) !important;
        transform: translateY(-1px) scale(1.02) !important;
        text-shadow: 0 0 10px rgba(59, 130, 246, 0.8) !important;
    }
    
    .nav-primary .nav-link:not(.login-btn):hover,
    .nav-primary .nav-link:not(.login-btn):focus-visible {
        background: #000000 !important;
        color: var(--nav-text) !important;
        border-color: transparent !important;
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.35) !important;
        transform: translateY(-2px);
        text-shadow: none;
        border-radius: 999px !important;
    }

    /* Remove hover pseudo-elements */
    .nav-primary .nav-link:not(.login-btn):hover::after,
    .nav-primary .nav-link:not(.login-btn):focus-visible::after,
    .nav-primary .nav-link:not(.login-btn).active::after,
    .nav-primary .dropdown:hover>.nav-link:not(.login-btn)::after {
        display: none !important;
    }

    /* Force all navigation links to be dark */
    .header-nav .nav-link,
    .header-nav .nav-link:not(.login-btn),
    .header-nav .nav-link:not(.login-btn):hover,
    .header-nav .nav-link:not(.login-btn):focus,
    .header-nav .nav-link:not(.login-btn):active,
    .header-nav .dropdown>a,
    .header-nav .dropdown>a:hover,
    .header-nav .dropdown>a:focus,
    .header-nav .dropdown>a:active,
    .nav-primary .nav-link,
    .nav-primary .nav-link:hover,
    .nav-primary .nav-link:focus,
    .nav-primary .nav-link:active {
        color: var(--nav-text) !important;
    }

    .header-nav .nav-link.login-btn {
        padding: 9px 16px !important;
        background: linear-gradient(135deg, 
            #4f46e5 0%, 
            #7c3aed 25%, 
            #9333ea 50%, 
            #c026d3 75%, 
            #db2777 100%
        ) !important;
        color: #ffffff !important;
        font-weight: 600 !important;
        text-shadow: 0 1px 2px rgba(0,0,0,0.2) !important;
        border: none !important;
        box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3) !important;
        border-radius: 999px !important;
        font-weight: 700 !important;
        font-size: 13px !important;
        text-transform: none !important;
        letter-spacing: 0.5px !important;
        transition: all 0.3s ease !important;
        margin: 0 6px !important;
        white-space: nowrap;
        position: relative !important;
        overflow: hidden !important;
        z-index: 1 !important;
        line-height: 1.2;
        font-family: 'Poppins', sans-serif !important;
        flex-shrink: 0;
        box-shadow: 0 8px 25px rgba(245, 158, 11, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.2) !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3) !important;
    }

    .header-nav .nav-link.login-btn::before {
        content: "\f023";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        font-size: 12px;
        opacity: 0.9;
        transform: translateY(1px);
    }

    .header-nav .nav-link.login-btn:hover {
        background: linear-gradient(135deg, #fbbf24 0%, #fb923c 25%, #f97316 50%, #ef4444 75%, #dc2626 100%) !important;
        transform: translateY(-2px) scale(1.05) !important;
        box-shadow: 0 12px 35px rgba(245, 158, 11, 0.6), inset 0 1px 0 rgba(255, 255, 255, 0.3) !important;
        color: #ffffff !important;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }

    @media (max-width: 1200px) {
        .nav-primary {
            gap: 1.5rem;
        }
    }

    @media (max-width: 992px) {
        .nav-primary {
            gap: 1rem;
        }
        
        /* Hide desktop nav on mobile */
        .nav-primary {
            display: none !important;
        }
        
        /* Show and style mobile toggle button */
        .navbar-toggler {
            display: block !important;
            position: relative !important;
            width: 44px !important;
            height: 44px !important;
            background: rgba(15, 23, 42, 0.55) !important;
            border: 1px solid rgba(148, 163, 184, 0.45) !important;
            border-radius: 14px !important;
            cursor: pointer !important;
            padding: 0 !important;
            margin-left: auto !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            flex-direction: column !important;
            gap: 6px !important;
            box-shadow: 0 14px 35px rgba(2, 6, 23, 0.6) !important;
            backdrop-filter: blur(10px) !important;
            -webkit-backdrop-filter: blur(10px) !important;
            transition: transform 0.18s ease, background 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease !important;
        }

        /* Hamburger menu bars */
        .mobile-toggle-bar {
            display: block !important;
            width: 22px !important;
            height: 2.5px !important;
            background: #ffffff !important;
            margin: 0 !important;
            transition: transform 0.22s ease, opacity 0.18s ease, background 0.25s ease !important;
            border-radius: 2px !important;
            transform-origin: center !important;
        }

        body.mobile-nav-open .navbar-toggler {
            background: rgba(2, 6, 23, 0.72) !important;
            border-color: rgba(96, 165, 250, 0.65) !important;
            box-shadow: 0 18px 45px rgba(2, 6, 23, 0.7) !important;
        }

        body.mobile-nav-open .navbar-toggler .mobile-toggle-bar:nth-child(1) {
            transform: translateY(8.5px) rotate(45deg) !important;
        }

        body.mobile-nav-open .navbar-toggler .mobile-toggle-bar:nth-child(2) {
            opacity: 0 !important;
            transform: scaleX(0.5) !important;
        }

        body.mobile-nav-open .navbar-toggler .mobile-toggle-bar:nth-child(3) {
            transform: translateY(-8.5px) rotate(-45deg) !important;
        }

        .navbar-toggler:active {
            transform: scale(0.96) !important;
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

    @media all and (min-width: 992px) {

        /*.navbar{ padding-top: 0; padding-bottom: 0; }*/
        .navbar .has-megamenu {
            position: static !important;
        }

        .navbar .megamenu {
            left: 0;
            right: 0;
            width: 100%;
            padding: 00px;
        }

        /*.navbar .nav-link{ padding-top:1rem; padding-bottom:1rem;  }*/
    }

    /* Dropdown section styling */
    .dropdown-section {
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .dropdown-section:last-child {
        border-bottom: none;
    }

    .dropdown-section a {
        display: block;
        padding: 8px 16px;
        text-decoration: none;
        color: #333;
        transition: background-color 0.2s;
    }

    .dropdown-section a:hover {
        background-color: #f5f5f5;
    }

    /* Training Dropdown - Clean White Style */
    .dropdown-content.dropdown-modern-grid {
        display: none;
        position: fixed !important;
        top: 102px !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        background: #ffffff !important;
        width: 600px !important;
        max-width: 90vw !important;
        padding: 30px 40px !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 50px rgba(0, 0, 0, 0.15) !important;
        z-index: 9999 !important;
        opacity: 0;
        visibility: hidden;
    }

    .dropdown:hover .dropdown-content.dropdown-modern-grid,
    .dropdown.open .dropdown-content.dropdown-modern-grid {
        display: block !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    .dropdown-grid-row {
        display: flex !important;
        gap: 0 !important;
        margin-bottom: 0 !important;
    }

    .dropdown-grid-col.training-section {
        flex: 1 !important;
        padding: 22px 28px !important;
        cursor: pointer !important;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1) !important;
        border-radius: 12px !important;
        position: relative !important;
        overflow: hidden !important;
    }

    .dropdown-grid-col.training-section::before {
        content: '' !important;
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: auto !important;
        height: 100% !important;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.08) 0%, rgba(59, 130, 246, 0.02) 100%) !important;
        opacity: 0 !important;
        transition: opacity 0.35s ease !important;
        z-index: 0 !important;
    }

    .dropdown-grid-col.training-section:hover::before {
        opacity: 1 !important;
    }

    .dropdown-grid-col.training-section:hover {
        background: transparent !important;
        transform: translateY(-3px) !important;
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.15) !important;
    }

    .dropdown-grid-col.training-section:hover .dropdown-section-icon {
        transform: scale(1.1) rotate(5deg) !important;
        background: linear-gradient(135deg, #3b82f6, #60a5fa) !important;
        color: #ffffff !important;
        border-color: transparent !important;
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4) !important;
    }

    .dropdown-grid-col.training-section:hover .dropdown-section-title {
        color: #3b82f6 !important;
    }

    .dropdown-grid-col.training-section.active {
        background: #eff6ff !important;
    }

    /* Vertical Divider */
    .dropdown-divider-vertical {
        width: 1px !important;
        min-height: 80px !important;
        align-self: stretch !important;
        background: linear-gradient(180deg, transparent 0%, #cbd5e1 20%, #cbd5e1 80%, transparent 100%) !important;
        margin: 15px 0 !important;
        position: relative !important;
        overflow: hidden !important;
        transition: all 0.4s ease !important;
        opacity: 0.3 !important;
    }

    /* Animated vertical divider effect */
    .dropdown-divider-vertical::before {
        content: '' !important;
        position: absolute !important;
        top: -100% !important;
        left: 0 !important;
        width: auto !important;
        height: 100% !important;
        background: linear-gradient(180deg, transparent 0%, rgba(59, 130, 246, 0.6) 50%, transparent 100%) !important;
        opacity: 0 !important;
        transition: all 0.3s ease !important;
    }

    .dropdown-content:hover .dropdown-divider-vertical {
        background: linear-gradient(180deg, transparent 0%, #3b82f6 20%, #3b82f6 80%, transparent 100%) !important;
        box-shadow: 0 0 8px rgba(59, 130, 246, 0.4) !important;
        opacity: 1 !important;
    }

    .dropdown-content:hover .dropdown-divider-vertical::before {
        opacity: 1 !important;
        animation: verticalDividerGlow 3s ease-in-out infinite !important;
        background: linear-gradient(180deg, transparent 0%, rgba(255, 255, 255, 0.8) 50%, transparent 100%) !important;
    }

    /* Horizontal Divider with Plus */
    .dropdown-divider-horizontal {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 8px 0 !important;
        position: relative !important;
        overflow: visible !important;
    }

    .dropdown-divider-horizontal .divider-line {
        flex: 1 !important;
        height: 1px !important;
        background: linear-gradient(90deg, transparent 0%, #cbd5e1 10%, #cbd5e1 90%, transparent 100%) !important;
        position: relative !important;
        overflow: hidden !important;
        transition: all 0.4s ease !important;
        opacity: 0.3 !important;
    }

    /* Animated horizontal divider effect */
    .dropdown-divider-horizontal .divider-line::before {
        content: '' !important;
        position: absolute !important;
        left: -100% !important;
        top: 0 !important;
        width: auto !important;
        height: 2px !important;
        background: linear-gradient(90deg, transparent 0%, rgba(59, 130, 246, 0.8) 50%, transparent 100%) !important;
        opacity: 0 !important;
        transition: all 0.3s ease !important;
    }

    .dropdown-content:hover .dropdown-divider-horizontal .divider-line {
        background: linear-gradient(90deg, transparent 0%, #3b82f6 10%, #3b82f6 90%, transparent 100%) !important;
        height: 2px !important;
        box-shadow: 0 0 6px rgba(59, 130, 246, 0.3) !important;
        opacity: 1 !important;
    }

    .dropdown-content:hover .dropdown-divider-horizontal .divider-line::before {
        opacity: 1 !important;
        animation: horizontalDividerSlide 4s ease-in-out infinite !important;
        height: 3px !important;
        background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.9) 50%, transparent 100%) !important;
    }

    .dropdown-divider-horizontal .divider-plus {
        width: 28px !important;
        height: 28px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: #3b82f6 !important;
        font-size: 18px !important;
        font-weight: 400 !important;
        background: #eff6ff !important;
        border-radius: 50% !important;
        border: 1px solid #dbeafe !important;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1) !important;
        position: relative !important;
        overflow: hidden !important;
        z-index: 10 !important;
    }

    /* Pulsing effect for plus icon */
    .dropdown-divider-horizontal .divider-plus::before {
        content: '' !important;
        position: absolute !important;
        top: 50% !important;
        left: 50% !important;
        width: auto !important;
        height: 100% !important;
        background: rgba(59, 130, 246, 0.2) !important;
        border-radius: 50% !important;
        transform: translate(-50%, -50%) scale(0) !important;
        opacity: 0 !important;
        transition: all 0.3s ease !important;
    }

    .dropdown-content:hover .dropdown-divider-horizontal .divider-plus {
        transform: rotate(90deg) scale(1.1) !important;
        background: linear-gradient(135deg, #3b82f6, #2563eb) !important;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4), 0 0 20px rgba(59, 130, 246, 0.2) !important;
        border-color: #3b82f6 !important;
    }

    .dropdown-content:hover .dropdown-divider-horizontal .divider-plus::before {
        opacity: 1 !important;
        animation: plusIconPulse 3s ease-in-out infinite !important;
        background: rgba(255, 255, 255, 0.3) !important;
        transform: translate(-50%, -50%) scale(1.5) !important;
    }

    /* Add active state for click interaction */
    .dropdown-divider-horizontal .divider-plus:active {
        transform: rotate(90deg) scale(0.95) !important;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.6) !important;
    }

    .dropdown-section-icon {
        width: 48px !important;
        height: 48px !important;
        border-radius: 12px !important;
        background: linear-gradient(135deg, #eff6ff, #dbeafe) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: #3b82f6 !important;
        margin-bottom: 14px !important;
        border: 1px solid #dbeafe !important;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1) !important;
        position: relative !important;
        z-index: 1 !important;
    }

    .dropdown-section-icon svg {
        width: 24px !important;
        height: 24px !important;
        transition: all 0.3s ease !important;
    }

    .dropdown-section-content {
        margin-bottom: 0 !important;
        position: relative !important;
        z-index: 1 !important;
    }

    .dropdown-section-title {
        font-size: 15px !important;
        font-weight: 700 !important;
        color: #1e293b !important;
        margin: 0 !important;
        text-transform: none !important;
        letter-spacing: 0 !important;
        text-shadow: none !important;
        transition: color 0.3s ease !important;
    }

    .dropdown-section-desc {
        display: none !important;
    }

    /* Links List - Hidden by default with dynamic lines */
    .dropdown-links-list {
        display: none !important;
        flex-direction: column !important;
        gap: 0 !important;
        margin-top: 15px !important;
        padding-top: 0 !important;
        border-top: none !important;
        padding-left: 10px !important;
        border-left: 2px solid #3b82f6 !important;
    }

    .dropdown-links-list.show {
        display: flex !important;
    }

    .dropdown-links-list a {
        font-family: 'Poppins', 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #334155 !important;
        text-decoration: none !important;
        padding: 12px 16px !important;
        border-radius: 0 !important;
        transition: all 0.25s ease !important;
        display: flex !important;
        align-items: center !important;
        background: #f8fafc !important;
        position: relative !important;
        margin-left: 0 !important;
        margin-bottom: 8px !important;
        border-radius: 8px !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06) !important;
        letter-spacing: 0.2px !important;
    }

    /* Dynamic Highlighted Line */
    .dropdown-links-list a .link-line {
        position: absolute !important;
        left: 0 !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        width: 0 !important;
        height: 2px !important;
        background: linear-gradient(90deg, #3b82f6, #60a5fa) !important;
        transition: width 0.3s ease !important;
        border-radius: 2px !important;
    }

    .dropdown-links-list a:hover .link-line {
        width: 20px !important;
    }

    .dropdown-links-list a::before {
        content: '' !important;
        display: none !important;
    }

    .dropdown-links-list a:hover {
        background: #eff6ff !important;
        color: #3b82f6 !important;
        padding-left: 30px !important;
        box-shadow: 0 2px 6px rgba(59, 130, 246, 0.2) !important;
    }

    /* Animation for list items appearing */
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-10px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* Divider Animations */
    @keyframes verticalDividerGlow {
        0% {
            top: -100%;
            opacity: 0;
        }

        50% {
            opacity: 1;
        }

        100% {
            top: 100%;
            opacity: 0;
        }
    }

    @keyframes horizontalDividerSlide {
        0% {
            left: -100%;
            opacity: 0;
        }

        50% {
            opacity: 1;
        }

        100% {
            left: 100%;
            opacity: 0;
        }
    }

    @keyframes plusIconPulse {
        0% {
            transform: translate(-50%, -50%) scale(0);
            opacity: 1;
        }

        50% {
            transform: translate(-50%, -50%) scale(1.2);
            opacity: 0.6;
        }

        100% {
            transform: translate(-50%, -50%) scale(1.5);
            opacity: 0;
        }
    }

    .dropdown-links-list.show a {
        animation: slideInLeft 0.3s ease forwards !important;
    }

    .dropdown-links-list.show a:nth-child(1) {
        animation-delay: 0.05s !important;
    }

    .dropdown-links-list.show a:nth-child(2) {
        animation-delay: 0.1s !important;
    }

    .dropdown-links-list.show a:nth-child(3) {
        animation-delay: 0.15s !important;
    }

    .dropdown-links-list.show a:nth-child(4) {
        animation-delay: 0.2s !important;
    }

    .dropdown-links-list.show a:nth-child(5) {
        animation-delay: 0.25s !important;
    }

    /* Highlighted Section Style */
    .training-section.highlighted-section {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.08), rgba(59, 130, 246, 0.02)) !important;
        border-radius: 10px !important;
        border: 1px solid rgba(59, 130, 246, 0.2) !important;
    }

    .training-section.highlighted-section:hover {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(59, 130, 246, 0.05)) !important;
    }

    /* Training Dropdown Menu Styles - Higher Specificity */
    .top-header .dropdown {
        position: relative !important;
        display: inline-block !important;
    }

    .top-header .training-dropdown {
        position: fixed !important;
        top: 100px !important;
        left: 50% !important;
        width: 90vw !important;
        max-width: 1100px !important;
        min-width: auto !important;
        background: #ffffff !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15) !important;
        padding: 20px !important;
        margin-top: 0 !important;
        opacity: 0 !important;
        visibility: hidden !important;
        transform: translateX(-50%) translateY(-10px) !important;
        transition: all 0.3s ease !important;
        z-index: 1000 !important;
        overflow-x: hidden !important;
        display: none;
        /* Default state */
    }

    .top-header .dropdown:hover .training-dropdown {
        opacity: 1 !important;
        visibility: visible !important;
        transform: translateX(-50%) translateY(0) !important;
    }

    .top-header .dropdown-container {
        display: flex !important;
        justify-content: space-between !important;
        gap: 30px !important;
        width: auto !important;
        visibility: visible !important;
        opacity: 1 !important;
        height: auto !important;
        min-height: 200px !important;
    }

    .top-header .dropdown-column {
        display: flex !important;
        flex-direction: column !important;
        gap: 8px !important;
        visibility: visible !important;
        opacity: 1 !important;
        height: auto !important;
        flex: 1 !important;
        min-width: 220px !important;
    }

    .top-header .dropdown-header {
        font-family: 'Poppins', sans-serif !important;
        font-size: 14px !important;
        font-weight: 700 !important;
        color: #1e293b !important;
        margin-bottom: 12px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        border-bottom: 2px solid #3b82f6 !important;
        padding-bottom: 6px !important;
        visibility: visible !important;
        opacity: 1 !important;
        height: auto !important;
    }

    .top-header .dropdown-item {
        font-family: 'Inter', sans-serif !important;
        font-size: 16px !important;
        font-weight: 800 !important;
        color: #000000 !important;
        padding: 14px 18px !important;
        border-radius: 8px !important;
        text-decoration: none !important;
        transition: all 0.2s ease !important;
        border-left: 6px solid #2563eb !important;
        background: #ffffff !important;
        white-space: normal !important;
        display: block !important;
        line-height: 1.4 !important;
        height: auto !important;
        margin: 4px 0 !important;
        visibility: visible !important;
        opacity: 1 !important;
        position: relative !important;
        z-index: 9999 !important;
        text-align: center !important;
        box-shadow: 0 4px 8px rgba(37, 99, 235, 0.3) !important;
        border: 2px solid #2563eb !important;
        text-shadow: none !important;
    }

    .top-header .dropdown-item:hover {
        background: #eff6ff !important;
        color: #000000 !important;
        border-left-color: #3b82f6 !important;
        transform: translateX(3px) !important;
        text-decoration: none !important;
    }

    /* Force override any conflicting styles */
    .training-dropdown .dropdown-item,
    .dropdown-menu .dropdown-item,
    .dropdown-container .dropdown-item {
        color: #000000 !important;
        background: #ffffff !important;
        font-weight: 800 !important;
        font-size: 16px !important;
    }

    /* Force dropdown to show on hover */
    .top-header .dropdown:hover>.training-dropdown {
        display: block !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    /* Additional dropdown menu styles */
    .top-header .dropdown-menu {
        position: absolute !important;
        top: 100% !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        min-width: 900px !important;
        max-width: 1100px !important;
        width: 92vw !important;
        max-height: 70vh !important;
        overflow-y: auto !important;
        padding: 22px !important;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15) !important;
        border-radius: 12px !important;
        background-color: #ffffff !important;
        z-index: 1000 !important;
        opacity: 0 !important;
        visibility: hidden !important;
        transition: all 0.2s ease !important;
        display: block !important;
        pointer-events: none !important;
    }

    .top-header .dropdown:hover .dropdown-menu {
        opacity: 1 !important;
        visibility: visible !important;
        pointer-events: auto !important;
    }

    /* Mobile dropdown adjustments */
    @media (max-width: 1200px) {
        .top-header .dropdown-container {
            flex-wrap: wrap !important;
        }

        .top-header .dropdown-column {
            min-width: 260px !important;
        }

        .top-header .dropdown-menu {
            min-width: 850px !important;
            max-width: 950px !important;
            width: 94vw !important;
        }
    }

    @media (max-width: 992px) {
        .top-header .dropdown-container {
            flex-wrap: wrap !important;
            justify-content: center !important;
        }

        .top-header .dropdown-column {
            min-width: 240px !important;
            flex: 0 0 45% !important;
        }

        .top-header .dropdown-menu {
            min-width: 680px !important;
            max-width: 760px !important;
            width: 96vw !important;
        }
    }

    @media (max-width: 768px) {
        .top-header .dropdown-container {
            flex-direction: column !important;
        }

        .top-header .dropdown-column {
            min-width: 100% !important;
            flex: 1 !important;
        }

        .top-header .dropdown-menu {
            min-width: 300px !important;
            max-width: 360px !important;
            width: 96vw !important;
        }
    }
</style>
<script type="text/javascript">
    /// some script
    // jquery ready start
    $(document).ready(function () {
        // jQuery code

        //////////////////////// Prevent closing from click inside dropdown
        $(document).on('hover', '.dropdown-menu', function (e) {
            e.stopPropagation();
        });

        // Training Section Click to Expand
        $('.training-section').on('click', function (e) {
            e.stopPropagation();
            var $this = $(this);
            var $linksList = $this.find('.dropdown-links-list');

            // If clicking on a link inside, don't toggle
            if ($(e.target).is('a') || $(e.target).closest('a').length) {
                return;
            }

            // Close other sections
            $('.training-section').not($this).removeClass('active');
            $('.training-section').not($this).find('.dropdown-links-list').removeClass('show').hide();

            // Toggle current section
            $this.toggleClass('active');
            if ($this.hasClass('active')) {
                $linksList.addClass('show').slideDown(200);
            } else {
                $linksList.removeClass('show').slideUp(200);
            }
        });

        // Reset when dropdown closes
        $('.dropdown').on('mouseleave', function () {
            var $dropdown = $(this);
            setTimeout(function () {
                if (!$dropdown.is(':hover')) {
                    $dropdown.find('.training-section').removeClass('active');
                    $dropdown.find('.dropdown-links-list').removeClass('show').hide();
                }
            }, 300);
        });

    }); // jquery end
</script>
<!-- Start header -->

<head>
    <!-- Force hide mobile menu on page load -->
    <style>
        .mobile-nav-overlay {
            display: none !important;
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 100% !important;
            background-color: rgba(0, 0, 0, 0.5) !important;
            z-index: 1000 !important;
        }
        .mobile-nav-overlay.is-open {
            display: flex !important;
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
        }
        
        /* Enhanced Mobile Menu Styling */
        .mobile-nav-overlay {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 100% !important;
            background: rgba(2, 6, 23, 0.55) !important;
            z-index: 1000 !important;
            align-items: stretch !important;
            justify-content: flex-end !important;
            backdrop-filter: blur(14px) !important;
            -webkit-backdrop-filter: blur(14px) !important;
            padding-top: env(safe-area-inset-top, 0px) !important;
            padding-bottom: env(safe-area-inset-bottom, 0px) !important;
        }
        
        .mobile-nav-drawer {
            width: min(380px, 88vw) !important;
            height: 100% !important;
            background: linear-gradient(180deg, #0b1220 0%, #0f172a 55%, #111827 100%) !important;
            box-shadow: -18px 0 55px rgba(2, 6, 23, 0.65) !important;
            border-left: 1px solid rgba(148, 163, 184, 0.18) !important;
            border-radius: 18px 0 0 18px !important;
            transform: translateX(110%) !important;
            transition: transform 0.32s cubic-bezier(0.2, 0.8, 0.2, 1) !important;
            will-change: transform !important;
            position: relative !important;
            display: flex !important;
            flex-direction: column !important;
        }

        .mobile-nav-overlay.is-open .mobile-nav-drawer {
            transform: translateX(0) !important;
        }
        
        .mobile-nav-panel-header {
            background: rgba(2, 6, 23, 0.35) !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.18) !important;
            padding: 18px 18px 14px !important;
            position: sticky !important;
            top: 0 !important;
            z-index: 2 !important;
            backdrop-filter: blur(14px) !important;
            -webkit-backdrop-filter: blur(14px) !important;
        }
        
        .mobile-nav-title {
            font-family: 'Poppins', sans-serif !important;
            font-size: 18px !important;
            font-weight: 700 !important;
            color: #ffffff !important;
            text-transform: uppercase !important;
            letter-spacing: 1.2px !important;
            text-shadow: 0 10px 30px rgba(2, 6, 23, 0.7) !important;
        }
        
        .mobile-nav-list {
            padding: 14px 14px 22px !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 10px !important;
        }
        
        .mobile-nav-item {
            font-family: 'Inter', sans-serif !important;
            font-size: 16px !important;
            font-weight: 600 !important;
            color: #e2e8f0 !important;
            text-decoration: none !important;
            display: flex !important;
            align-items: center !important;
            padding: 16px 18px !important;
            min-height: 54px !important;
            margin-bottom: 0 !important;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.02)) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-radius: 16px !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            position: relative !important;
            overflow: hidden !important;
            -webkit-tap-highlight-color: transparent !important;
        }

        .mobile-nav-item::after {
            content: '' !important;
            margin-left: auto !important;
            width: 9px !important;
            height: 9px !important;
            border-right: 2px solid rgba(226, 232, 240, 0.55) !important;
            border-bottom: 2px solid rgba(226, 232, 240, 0.55) !important;
            transform: rotate(-45deg) !important;
            flex: 0 0 auto !important;
        }
        
        .mobile-nav-item::before {
            content: '' !important;
            position: absolute !important;
            top: 0 !important;
            left: -100% !important;
            width: 100% !important;
            height: 100% !important;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.2), transparent) !important;
            transition: left 0.5s ease !important;
        }
        
        .mobile-nav-item:hover {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(59, 130, 246, 0.08)) !important;
            border-color: rgba(59, 130, 246, 0.4) !important;
            color: #ffffff !important;
            transform: translateY(-1px) scale(1.01) !important;
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.2) !important;
        }
        
        .mobile-nav-item:hover::before {
            left: 100% !important;
        }
        
        .mobile-login-btn {
            background: linear-gradient(135deg, #3b82f6, #2563eb) !important;
            border-color: #3b82f6 !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 1px !important;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3) !important;
        }
        
        .mobile-login-btn:hover {
            background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4) !important;
            transform: translateY(-1px) scale(1.02) !important;
        }
        
        .mobile-nav-panels {
            flex: 1 !important;
            overflow-y: auto !important;
            position: relative !important;
        }
        
        .mobile-nav-panel {
            width: 100% !important;
            min-height: 100% !important;
        }
        
        .mobile-nav-close {
            position: absolute !important;
            top: 15px !important;
            right: 15px !important;
            background: rgba(2, 6, 23, 0.55) !important;
            color: #ffffff !important;
            border: 1px solid rgba(148, 163, 184, 0.55) !important;
            width: 40px !important;
            height: 40px !important;
            border-radius: 50% !important;
            font-size: 20px !important;
            font-weight: 700 !important;
            transition: all 0.3s ease !important;
            z-index: 10 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer !important;
            backdrop-filter: blur(12px) !important;
            -webkit-backdrop-filter: blur(12px) !important;
        }
        
        .mobile-nav-close:hover {
            background: rgba(2, 6, 23, 0.72) !important;
            transform: rotate(90deg) scale(1.06) !important;
            box-shadow: 0 18px 45px rgba(2, 6, 23, 0.65) !important;
        }

        .mobile-nav-item:active {
            transform: scale(0.99) !important;
        }

        @media (prefers-reduced-motion: reduce) {
            .mobile-nav-drawer,
            .mobile-nav-item,
            .navbar-toggler,
            .mobile-toggle-bar {
                transition: none !important;
            }
        }
    </style>

</head>
<header class="top-header">
    <nav class="navbar header-nav navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php"><img src="aitfImages/LOGOLOGO.png" alt="Varkly Logo"></a>
            <button class="navbar-toggler" type="button" aria-controls="navbar-wd" aria-expanded="false"
                aria-label="Toggle navigation" data-mobile-nav-toggle>
                <span class="mobile-toggle-bar"></span>
                <span class="mobile-toggle-bar"></span>
                <span class="mobile-toggle-bar"></span>
            </button>
            <div class="navbar-collapse justify-content-end" id="navbar-wd">

                <div class="navbar-nav nav-primary d-flex">
                    <div><a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a></div>
                    <div><a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'aboutISO.php' ? 'active' : ''; ?>" href="aboutISO.php">ISO</a></div>
                    <div><a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'certificationProcess.php' ? 'active' : ''; ?>" href="certificationProcess.php">Certification Process</a></div>
                    <div><a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'validation.php' ? 'active' : ''; ?>" href="validation.php">Certification Validation</a></div>
                    <div><a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'complaintsAppeals.php' ? 'active' : ''; ?>" href="complaintsAppeals.php">Complaints & Appeals</a></div>
                    <div><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) === 'document.php' || basename($_SERVER['PHP_SELF']) === 'Document.php') ? 'active' : ''; ?>" href="document.php">Download</a></div>
                    <div><a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'policy.php' ? 'active' : ''; ?>" href="policy.php">Policy</a></div>
                    <div><a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'aboutus.php' ? 'active' : ''; ?>" href="aboutus.php">About Us</a></div>
                    <div><a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'contactUS.php' ? 'active' : ''; ?>" href="contactUS.php">Contact Us</a></div>
                    <div><a class="nav-link login-btn" href="loginSelection.php">Login</a></div>
                </div>
            </div>
    </nav>

    <div class="mobile-nav-overlay" id="mobile-nav-overlay">
        <div class="mobile-nav-drawer">
            <button class="mobile-nav-close mobile-nav-close-fab" type="button" data-mobile-nav-close
                aria-label="Close menu">&times;</button>
            <div class="mobile-nav-panels">
                <section class="mobile-nav-panel" data-panel="root">
                    <div class="mobile-nav-panel-header">
                        <div class="mobile-nav-title">Menu</div>
                    </div>
                    <ul class="mobile-nav-list">
                        <li>
                            <a class="mobile-nav-item" href="index.php">
                                <span>Home</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item" href="aboutISO.php">
                                <span>ISO</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item" href="Document.php">
                                <span>Download</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item" href="policy.php">
                                <span>Policy</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item" href="aboutus.php">
                                <span>About Us</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item" href="contactUS.php">
                                <span>Contact Us</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item" href="certificationProcess.php">
                                <span>Certification Process</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item" href="validation.php">
                                <span>Certification Validation</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item" href="complaintsAppeals.php">
                                <span>Complaints & Appeals</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item mobile-login-btn" href="loginSelection.php">
                                <span>Login</span>
                            </a>
                        </li>
                    </ul>
                </section>
            </div>
        </div>
    </div>
</header>
<!-- End header -->

<script type="text/javascript">
    $(document).ready(function () {
        // Enhanced dropdown menu functionality - No transitions, instant show/hide
        var activeDropdown = null;

        function closeActiveDropdown() {
            if (activeDropdown) {
                var $activeMenu = activeDropdown.find('.dropdown-content');
                activeDropdown.removeClass('open');
                activeDropdown.find('> a').removeClass('active');
                $activeMenu.css({
                    'opacity': '0',
                    'visibility': 'hidden',
                    'pointer-events': 'none',
                    'display': 'none'
                });
                activeDropdown = null;
            }
        }

        $('.navbar .dropdown').each(function () {
            var $dropdown = $(this);
            var $toggle = $dropdown.find('> a');
            var $menu = $dropdown.find('.dropdown-content');
            var isHovered = false;

            // Function to open dropdown
            function openDropdown() {
                // Close other dropdowns first
                if (activeDropdown && activeDropdown[0] !== $dropdown[0]) {
                    closeActiveDropdown();
                }

                $dropdown.addClass('open');
                $menu.css({
                    'opacity': '1',
                    'visibility': 'visible',
                    'pointer-events': 'auto',
                    'display': 'block'
                });

                activeDropdown = $dropdown;
                $toggle.addClass('active');
            }

            // Function to close dropdown
            function closeDropdown() {
                $dropdown.removeClass('open');
                $menu.css({
                    'opacity': '0',
                    'visibility': 'hidden',
                    'pointer-events': 'none',
                    'display': 'none'
                });
                $toggle.removeClass('active');

                if (activeDropdown && activeDropdown[0] === $dropdown[0]) {
                    activeDropdown = null;
                }
            }

            // Toggle on click
            $toggle.on('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                if ($dropdown.hasClass('open')) {
                    closeDropdown();
                } else {
                    openDropdown();
                }
            });

            var closeTimer;

            // Hover behavior for the dropdown toggle
            $toggle.hover(
                function () {
                    clearTimeout(closeTimer);
                    isHovered = true;
                    openDropdown();
                },
                function () {
                    isHovered = false;
                    if (activeDropdown && activeDropdown[0] === $dropdown[0]) {
                        closeTimer = setTimeout(function () {
                            closeDropdown();
                        }, 300); // 300ms delay before closing
                    }
                }
            );

            // Hover behavior for the dropdown menu
            $menu.hover(
                function () {
                    clearTimeout(closeTimer);
                    isHovered = true;
                },
                function () {
                    isHovered = false;
                    closeTimer = setTimeout(function () {
                        closeDropdown();
                    }, 300); // 300ms delay before closing
                }
            );

            // Clear timeout when entering the dropdown again
            $dropdown.add($menu).on('mouseenter', function () {
                clearTimeout(closeTimer);
                isHovered = true;
            });
        });

        // Close when clicking outside
        $(document).on('click', function (e) {
            if (!$(e.target).closest('.dropdown').length) {
                closeActiveDropdown();
            }
        });

        // Close dropdown when clicking on a link
        $('.dropdown-content a').on('click', function (e) {
            e.stopPropagation();
            closeActiveDropdown();
        });

        // Close dropdown when pressing Escape key
        $(document).on('keydown', function (e) {
            if (e.key === 'Escape' && activeDropdown) {
                closeActiveDropdown();
            }
        });

        // Ensure mobile nav overlay is attached directly to <body>
        // so it can truly span the full viewport on all pages.
        var $overlay = $('#mobile-nav-overlay');
        if ($overlay.length && !$overlay.parent().is('body')) {
            $overlay.appendTo('body');
        }
        var $panelsContainer = $overlay.find('.mobile-nav-panels');
        var isNavOpen = false;
        var firstToggle = true; // ensure first click always opens menu
        var closeTimerId = null;
        var panelIndex = {
            'root': 0,
            'certification': 1,
            'training': 2,
            'download': 3
        };

        function setPanel(name) {
            var index = panelIndex[name] || 0;
            $panelsContainer.css('transform', 'translateX(-' + (index * 100) + '%)');
        }

        function openMobileNav() {
            // Clear any inline hiding from initial force close
            if (closeTimerId) {
                clearTimeout(closeTimerId);
                closeTimerId = null;
            }
            $overlay.css({
                'visibility': 'visible',
                'display': 'flex'
            });
            if ($overlay[0]) {
                $overlay[0].offsetHeight;
            }
            $overlay.addClass('is-open');
            $('body').addClass('mobile-nav-open').css('overflow', 'hidden');
            setPanel('root');
            isNavOpen = true;
        }

        function closeMobileNav() {
            $overlay.removeClass('is-open');
            isNavOpen = false;
            if (closeTimerId) {
                clearTimeout(closeTimerId);
            }
            closeTimerId = setTimeout(function () {
                if (!isNavOpen) {
                    $overlay.css({
                        'visibility': 'hidden',
                        'display': 'none'
                    });
                }
                closeTimerId = null;
            }, 340);
            $('body').removeClass('mobile-nav-open').css('overflow', '');
            // Always reset panels back to the root menu when closing
            setPanel('root');
        }

        // Force a clean initial state on first load / back navigation
        $overlay.removeClass('is-open').css({ 'visibility': 'hidden', 'display': 'none' });
        $('body').removeClass('mobile-nav-open').css('overflow', '');
        isNavOpen = false;
        
        // Additional force close on page load
        setTimeout(function() {
            $overlay.removeClass('is-open').css({ 'visibility': 'hidden', 'display': 'none' });
            $('body').removeClass('mobile-nav-open').css('overflow', '');
            isNavOpen = false;
        }, 100);

        $('[data-mobile-nav-toggle]').on('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            // On the very first tap, always force the menu to open
            if (firstToggle) {
                openMobileNav();
                firstToggle = false;
                return false;
            }

            if (isNavOpen) {
                closeMobileNav();
            } else {
                openMobileNav();
            }

            return false;
        });

        $overlay.on('click', function (e) {
            if ($(e.target).is('#mobile-nav-overlay')) {
                e.preventDefault();
                e.stopPropagation();
                closeMobileNav();
                return false;
            }
        });

        $overlay.find('[data-mobile-nav-close]').on('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            closeMobileNav();
            return false;
        });

        $overlay.find('[data-mobile-nav-open]').on('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var target = $(this).data('mobileNavOpen');
            setPanel(target);
            return false;
        });

        $overlay.find('[data-mobile-nav-back]').on('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var target = $(this).data('mobileNavBack') || 'root';
            setPanel(target);
            return false;
        });
    });
</script>
