<link rel="icon" href="data:," />
<link rel="shortcut icon" href="data:," />
<link rel="icon" href="data:," />
<link rel="shortcut icon" href="data:," />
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
        --nav-bg: #ffffff;
        --nav-text: #0f172a;
        --nav-strong: #020617;
        --nav-accent: #FF6B00;
        --nav-accent-light: #FF8C00;
        --nav-accent-glow: rgba(255, 107, 0, 0.25);
        --nav-hover-bg: rgba(255, 107, 0, 0.08);
        --nav-glass: rgba(255, 255, 255, 0.96);
        --nav-border: #e2e8f0;
        --nav-deep: #0f172a;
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
        background: rgba(255, 255, 255, 0.96) !important;
        border-bottom: 1px solid rgba(226, 232, 240, 0.9) !important;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06) !important;
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        box-sizing: border-box;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        height: 76px !important;
        min-height: 76px !important;
        overflow: visible;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .top-header.header-scrolled {
        background: #ffffff !important;
        border-bottom: 1px solid #e2e8f0 !important;
        box-shadow: 0 8px 30px rgba(15, 23, 42, 0.1) !important;
    }

    /* Navbar full width styling */
    .top-header .navbar {
        background: transparent !important;
        border: none !important;
        border-radius: 0 !important;
        padding: 0 24px !important;
        margin: 0 auto !important;
        width: 100% !important;
        max-width: 1380px !important;
        box-shadow: none !important;
        height: 76px !important;
        min-height: 76px !important;
        max-height: 76px !important;
        overflow: visible !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
    }

    .top-header .navbar .container-fluid {
        padding: 0 !important;
        margin: 0 !important;
        max-width: 100% !important;
        width: 100% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        flex-wrap: nowrap !important;
        gap: 14px !important;
        overflow: visible !important;
        height: 100% !important;
    }

    .top-header .navbar #navbar-wd.navbar-collapse {
        position: static !important;
        right: auto !important;
        top: auto !important;
        height: auto !important;
        padding: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
        overflow: visible !important;
        justify-content: flex-end !important;
        width: auto !important;
        margin-left: auto !important;
        flex: 1 1 auto !important;
        min-width: 0 !important;
    }

    .top-header .navbar #navbar-wd .nav-primary {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: flex-end !important;
        flex-wrap: nowrap !important;
        flex: 0 0 auto !important;
        margin-left: auto !important;
        margin-right: 0 !important;
        white-space: nowrap !important;
        padding: 5px 6px !important;
        width: auto !important;
        min-height: 46px !important;
        height: auto !important;
        overflow: visible !important;
        scrollbar-width: none;
        gap: 2px !important;
        background: #f8fafc !important;
        border-radius: 999px !important;
        border: 1px solid rgba(226, 232, 240, 0.95) !important;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04) !important;
        position: relative;
        align-self: center;
    }

    .nav-primary::before {
        display: none !important;
    }

    .nav-primary > div {
        position: relative;
        z-index: 1;
        margin: 0 !important;
        flex-shrink: 0;
        min-width: auto;
    }

    .nav-primary::-webkit-scrollbar {
        display: none;
    }

    .nav-primary>.dropdown {
        position: relative;
    }

    /* Varkly Logo Styling */
    .top-header .navbar a.navbar-brand {
        padding: 4px 0 !important;
        height: auto !important;
        max-height: 68px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: flex-start !important;
        gap: 10px !important;
        margin-right: auto !important;
        margin-left: 0 !important;
        transition: transform 0.25s ease;
        width: auto !important;
        flex-shrink: 0 !important;
        position: relative;
        z-index: 10;
        background: transparent !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        border: none !important;
        text-decoration: none !important;
    }

    .top-header .navbar a.navbar-brand:hover {
        transform: scale(1.02);
    }

    .top-header .navbar a.navbar-brand img {
        height: 62px !important;
        width: auto !important;
        max-height: 64px !important;
        max-width: 180px !important;
        min-width: 0 !important;
        min-height: 0 !important;
        object-fit: contain !important;
        display: block !important;
        border-radius: 8px !important;
        background: #ffffff;
        padding: 2px;
        filter: drop-shadow(0 1px 3px rgba(15, 23, 42, 0.08));
    }

    /* High-specificity desktop nav links (beats css/outer/style.css) */
    .top-header .header-nav .navbar-collapse .nav-primary > div > a.nav-link:not(.login-btn) {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        height: auto !important;
        padding: 8px 11px !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        letter-spacing: 0.01em !important;
        line-height: 1.25 !important;
        text-transform: none !important;
        color: #0f172a !important;
        background: transparent !important;
        border: 1px solid transparent !important;
        border-radius: 999px !important;
        box-shadow: none !important;
        text-shadow: none !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        position: relative !important;
        overflow: visible !important;
        box-sizing: border-box !important;
        transition: color 0.2s ease, background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease !important;
    }

    .top-header .header-nav .navbar-collapse .nav-primary > div > a.nav-link::after {
        display: none !important;
        content: none !important;
    }

    .top-header .header-nav .navbar-collapse .nav-primary > div > a.nav-link:not(.login-btn):hover,
    .top-header .header-nav .navbar-collapse .nav-primary > div > a.nav-link:not(.login-btn):focus-visible {
        background: rgba(255, 107, 0, 0.09) !important;
        color: #FF6B00 !important;
        border-color: transparent !important;
        box-shadow: none !important;
        transform: translateY(-1px);
        text-shadow: none !important;
    }

    .top-header .header-nav .navbar-collapse .nav-primary > div > a.nav-link:not(.login-btn).active {
        background: rgba(255, 107, 0, 0.13) !important;
        color: #FF6B00 !important;
        font-weight: 700 !important;
        border: 1px solid rgba(255, 107, 0, 0.32) !important;
        box-shadow: none !important;
        transform: none !important;
        text-shadow: none !important;
    }

    .top-header .header-nav .navbar-collapse .nav-primary > div > a.nav-link.login-btn {
        height: auto !important;
        padding: 8px 18px !important;
        background: linear-gradient(135deg, #FF6B00 0%, #FF8C00 100%) !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.18) !important;
        border: 1px solid #FF6B00 !important;
        box-shadow: 0 4px 14px rgba(255, 107, 0, 0.38) !important;
        border-radius: 999px !important;
        font-size: 13px !important;
        text-transform: none !important;
        letter-spacing: 0.3px !important;
        transition: all 0.25s cubic-bezier(0.2, 0.8, 0.2, 1) !important;
        margin: 0 2px 0 4px !important;
        white-space: nowrap !important;
        position: relative !important;
        z-index: 1 !important;
        line-height: 1.25 !important;
        font-family: 'Inter', sans-serif !important;
        flex-shrink: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
    }

    .top-header .header-nav .navbar-collapse .nav-primary > div > a.nav-link.login-btn:hover,
    .top-header .header-nav .navbar-collapse .nav-primary > div > a.nav-link.login-btn:focus-visible {
        background: linear-gradient(135deg, #FF7A1A 0%, #FFA033 100%) !important;
        box-shadow: 0 6px 20px rgba(255, 107, 0, 0.52) !important;
        transform: translateY(-1px) !important;
        color: #ffffff !important;
    }

    /* Compact laptop / small desktop adjustments so all links fit cleanly on one row */
    @media (min-width: 992px) and (max-width: 1320px) {
        .top-header .navbar {
            padding: 0 16px !important;
        }
        .top-header .navbar a.navbar-brand img {
            height: 52px !important;
            max-height: 54px !important;
        }
        .top-header .header-nav .navbar-collapse .nav-primary > div > a.nav-link:not(.login-btn) {
            padding: 7px 8px !important;
            font-size: 12px !important;
        }
        .top-header .header-nav .navbar-collapse .nav-primary > div > a.nav-link.login-btn {
            padding: 7px 14px !important;
            font-size: 12px !important;
        }
    }

    @media (min-width: 992px) and (max-width: 1120px) {
        .top-header .navbar {
            padding: 0 12px !important;
        }
        .top-header .navbar .container-fluid {
            gap: 8px !important;
        }
        .top-header .navbar a.navbar-brand img {
            height: 46px !important;
            max-height: 48px !important;
        }
        .top-header .navbar #navbar-wd .nav-primary {
            padding: 4px 5px !important;
            gap: 1px !important;
        }
        .top-header .header-nav .navbar-collapse .nav-primary > div > a.nav-link:not(.login-btn) {
            padding: 6px 6.5px !important;
            font-size: 11.2px !important;
        }
        .top-header .header-nav .navbar-collapse .nav-primary > div > a.nav-link.login-btn {
            padding: 6px 11px !important;
            font-size: 11.5px !important;
        }
    }

    @media (max-width: 991.98px) {
        .top-header {
            position: fixed !important;
            height: 68px !important;
            min-height: 68px !important;
        }

        .top-header .navbar {
            padding: 0 16px !important;
            height: 68px !important;
            min-height: 68px !important;
            max-height: 68px !important;
        }

        /* Hide desktop nav on mobile */
        .top-header .navbar #navbar-wd.navbar-collapse,
        .top-header .navbar #navbar-wd .nav-primary {
            display: none !important;
        }

        /* Show and style mobile toggle button */
        .top-header .navbar .navbar-toggler {
            display: flex !important;
            position: relative !important;
            width: 42px !important;
            height: 42px !important;
            background: #f1f5f9 !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 10px !important;
            cursor: pointer !important;
            padding: 0 !important;
            margin: 0 0 0 auto !important;
            align-items: center !important;
            justify-content: center !important;
            flex-direction: column !important;
            gap: 5px !important;
            flex-shrink: 0 !important;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08) !important;
            transition: all 0.2s ease !important;
        }

        .top-header .navbar .navbar-toggler::before,
        .top-header .navbar .navbar-toggler::after {
            display: none !important;
            content: none !important;
        }

        /* Hamburger menu bars */
        .top-header .navbar .mobile-toggle-bar {
            display: block !important;
            width: 20px !important;
            height: 2px !important;
            background: #0f172a !important;
            margin: 0 !important;
            transition: transform 0.22s ease, opacity 0.18s ease, background 0.25s ease !important;
            border-radius: 2px !important;
            transform-origin: center !important;
        }

        body.mobile-nav-open .top-header .navbar .navbar-toggler {
            background: #0f172a !important;
            border-color: #0f172a !important;
            box-shadow: 0 4px 15px rgba(15, 23, 42, 0.2) !important;
        }

        body.mobile-nav-open .top-header .navbar .navbar-toggler .mobile-toggle-bar {
            background: #ffffff !important;
        }

        body.mobile-nav-open .top-header .navbar .navbar-toggler .mobile-toggle-bar:nth-child(1) {
            transform: translateY(7px) rotate(45deg) !important;
        }

        body.mobile-nav-open .top-header .navbar .navbar-toggler .mobile-toggle-bar:nth-child(2) {
            opacity: 0 !important;
            transform: scaleX(0.5) !important;
        }

        body.mobile-nav-open .top-header .navbar .navbar-toggler .mobile-toggle-bar:nth-child(3) {
            transform: translateY(-7px) rotate(-45deg) !important;
        }

        .top-header .navbar .navbar-toggler:active {
            transform: scale(0.96) !important;
        }
    }

    @media (max-width: 768px) {
        .top-header .navbar a.navbar-brand {
            margin-left: 0 !important;
            width: auto !important;
            height: 54px !important;
        }

        .top-header .navbar a.navbar-brand img {
            width: auto !important;
            height: 50px !important;
            max-height: 50px !important;
            min-height: auto !important;
            min-width: 0 !important;
            object-fit: contain !important;
        }

        .top-header {
            height: 64px !important;
            min-height: 64px !important;
        }

        .top-header .navbar {
            height: 64px !important;
            min-height: 64px !important;
            max-height: 64px !important;
        }
    }

    @media (max-width: 480px) {
        .top-header .navbar {
            padding: 0 12px !important;
        }

        .top-header .navbar a.navbar-brand {
            width: auto !important;
            height: 48px !important;
        }

        .top-header .navbar a.navbar-brand img {
            width: auto !important;
            height: 46px !important;
            max-height: 46px !important;
            min-width: 0 !important;
            object-fit: contain !important;
        }
    }

    @media all and (min-width: 992px) {
        .top-header .navbar .navbar-toggler {
            display: none !important;
        }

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
            z-index: 10050 !important;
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
            z-index: 10050 !important;
            align-items: stretch !important;
            justify-content: flex-end !important;
            backdrop-filter: blur(14px) !important;
            -webkit-backdrop-filter: blur(14px) !important;
            padding-top: env(safe-area-inset-top, 0px) !important;
            padding-bottom: env(safe-area-inset-bottom, 0px) !important;
        }
        
        .mobile-nav-drawer {
            width: min(360px, 86vw) !important;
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
            background: rgba(2, 6, 23, 0.45) !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.18) !important;
            padding: 14px 64px 14px 18px !important;
            position: sticky !important;
            top: 0 !important;
            z-index: 2 !important;
            backdrop-filter: blur(14px) !important;
            -webkit-backdrop-filter: blur(14px) !important;
            display: flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            gap: 12px !important;
        }

        .mobile-nav-brand-logo {
            height: 40px !important;
            width: auto !important;
            border-radius: 6px !important;
            background: #ffffff !important;
            padding: 2px !important;
            object-fit: contain !important;
        }
        
        .mobile-nav-title {
            font-family: 'Poppins', sans-serif !important;
            font-size: 16px !important;
            font-weight: 700 !important;
            color: #ffffff !important;
            text-transform: uppercase !important;
            letter-spacing: 1px !important;
            text-shadow: 0 2px 10px rgba(2, 6, 23, 0.5) !important;
        }
        
        .mobile-nav-list {
            list-style: none !important;
            margin: 0 !important;
            padding: 14px 14px 22px !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 8px !important;
        }

        .mobile-nav-list li {
            list-style: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        
        .mobile-nav-item {
            font-family: 'Inter', sans-serif !important;
            font-size: 15px !important;
            font-weight: 600 !important;
            color: #e2e8f0 !important;
            text-decoration: none !important;
            display: flex !important;
            align-items: center !important;
            padding: 13px 16px !important;
            min-height: 48px !important;
            margin-bottom: 0 !important;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.02)) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-radius: 14px !important;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
            position: relative !important;
            overflow: hidden !important;
            -webkit-tap-highlight-color: transparent !important;
        }

        .mobile-nav-item.active {
            background: rgba(255, 107, 0, 0.16) !important;
            border-color: rgba(255, 107, 0, 0.45) !important;
            color: #FF8C00 !important;
        }

        .mobile-nav-item::after {
            content: '' !important;
            margin-left: auto !important;
            width: 8px !important;
            height: 8px !important;
            border-right: 2px solid rgba(226, 232, 240, 0.55) !important;
            border-bottom: 2px solid rgba(226, 232, 240, 0.55) !important;
            transform: rotate(-45deg) !important;
            flex: 0 0 auto !important;
        }

        .mobile-nav-item.mobile-login-btn::after {
            display: none !important;
        }
        
        .mobile-nav-item::before {
            content: '' !important;
            position: absolute !important;
            top: 0 !important;
            left: -100% !important;
            width: 100% !important;
            height: 100% !important;
            background: linear-gradient(90deg, transparent, rgba(255, 107, 0, 0.16), transparent) !important;
            transition: left 0.5s ease !important;
        }
        
        .mobile-nav-item:hover {
            background: rgba(255, 107, 0, 0.14) !important;
            border-color: rgba(255, 107, 0, 0.4) !important;
            color: #ffffff !important;
            transform: translateY(-1px) !important;
        }
        
        .mobile-nav-item:hover::before {
            left: 100% !important;
        }
        
        .mobile-login-btn {
            background: linear-gradient(135deg, #FF6B00, #FF8C00) !important;
            border-color: #FF6B00 !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            justify-content: center !important;
            gap: 8px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.8px !important;
            box-shadow: 0 4px 15px rgba(255, 107, 0, 0.4) !important;
            margin-top: 6px !important;
        }
        
        .mobile-login-btn:hover {
            background: linear-gradient(135deg, #FF7A1A, #FFA033) !important;
            box-shadow: 0 6px 20px rgba(255, 107, 0, 0.55) !important;
            transform: translateY(-1px) !important;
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
            top: 14px !important;
            right: 14px !important;
            background: rgba(255, 255, 255, 0.12) !important;
            color: #ffffff !important;
            border: 1px solid rgba(148, 163, 184, 0.4) !important;
            width: 38px !important;
            height: 38px !important;
            border-radius: 50% !important;
            font-size: 20px !important;
            font-weight: 700 !important;
            line-height: 1 !important;
            transition: all 0.25s ease !important;
            z-index: 10 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer !important;
            backdrop-filter: blur(12px) !important;
            -webkit-backdrop-filter: blur(12px) !important;
        }
        
        .mobile-nav-close:hover {
            background: rgba(255, 107, 0, 0.9) !important;
            border-color: #FF6B00 !important;
            transform: rotate(90deg) scale(1.06) !important;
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

<header class="top-header">
    <nav class="navbar header-nav navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php"><img src="imageused/varkley-logo.png" alt="Varkly Global Logo"></a>
            <button class="navbar-toggler d-lg-none" type="button" aria-controls="navbar-wd" aria-expanded="false"
                aria-label="Toggle navigation" data-mobile-nav-toggle>
                <span class="mobile-toggle-bar"></span>
                <span class="mobile-toggle-bar"></span>
                <span class="mobile-toggle-bar"></span>
            </button>
            <div class="navbar-collapse justify-content-end" id="navbar-wd">
                <?php $currentNavPage = basename($_SERVER['PHP_SELF'] ?? ''); ?>
                <div class="navbar-nav nav-primary d-flex">
                    <div><a class="nav-link <?php echo $currentNavPage === 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a></div>
                    <div><a class="nav-link <?php echo $currentNavPage === 'aboutISO.php' ? 'active' : ''; ?>" href="aboutISO.php">ISO</a></div>
                    <div><a class="nav-link <?php echo $currentNavPage === 'certificationProcess.php' ? 'active' : ''; ?>" href="certificationProcess.php">Certification Process</a></div>
                    <div><a class="nav-link <?php echo $currentNavPage === 'validation.php' ? 'active' : ''; ?>" href="validation.php">Certification Validation</a></div>
                    <div><a class="nav-link <?php echo $currentNavPage === 'complaintsAppeals.php' ? 'active' : ''; ?>" href="complaintsAppeals.php">Complaints & Appeals</a></div>
                    <div><a class="nav-link <?php echo ($currentNavPage === 'document.php' || $currentNavPage === 'Document.php') ? 'active' : ''; ?>" href="Document.php">Download</a></div>
                    <div><a class="nav-link <?php echo $currentNavPage === 'policy.php' ? 'active' : ''; ?>" href="policy.php">Policy</a></div>
                    <div><a class="nav-link <?php echo $currentNavPage === 'aboutus.php' ? 'active' : ''; ?>" href="aboutus.php">About Us</a></div>
                    <div><a class="nav-link <?php echo $currentNavPage === 'contactUS.php' ? 'active' : ''; ?>" href="contactUS.php">Contact Us</a></div>
                    <div><a class="nav-link login-btn" href="loginSelection.php"><svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 10h-1V7a4 4 0 0 0-8 0v3H7a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2Zm-7-3a2 2 0 1 1 4 0v3h-4V7Z"/></svg>Login</a></div>
                </div>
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
                        <img src="imageused/varkley-logo.png" alt="Varkly Global Logo" class="mobile-nav-brand-logo">
                        <div class="mobile-nav-title">Varkly Global</div>
                    </div>
                    <ul class="mobile-nav-list">
                        <li>
                            <a class="mobile-nav-item <?php echo $currentNavPage === 'index.php' ? 'active' : ''; ?>" href="index.php">
                                <span>Home</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item <?php echo $currentNavPage === 'aboutISO.php' ? 'active' : ''; ?>" href="aboutISO.php">
                                <span>ISO</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item <?php echo $currentNavPage === 'certificationProcess.php' ? 'active' : ''; ?>" href="certificationProcess.php">
                                <span>Certification Process</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item <?php echo $currentNavPage === 'validation.php' ? 'active' : ''; ?>" href="validation.php">
                                <span>Certification Validation</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item <?php echo $currentNavPage === 'complaintsAppeals.php' ? 'active' : ''; ?>" href="complaintsAppeals.php">
                                <span>Complaints & Appeals</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item <?php echo ($currentNavPage === 'document.php' || $currentNavPage === 'Document.php') ? 'active' : ''; ?>" href="Document.php">
                                <span>Download</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item <?php echo $currentNavPage === 'policy.php' ? 'active' : ''; ?>" href="policy.php">
                                <span>Policy</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item <?php echo $currentNavPage === 'aboutus.php' ? 'active' : ''; ?>" href="aboutus.php">
                                <span>About Us</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item <?php echo $currentNavPage === 'contactUS.php' ? 'active' : ''; ?>" href="contactUS.php">
                                <span>Contact Us</span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-nav-item mobile-login-btn" href="loginSelection.php">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 10h-1V7a4 4 0 0 0-8 0v3H7a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2Zm-7-3a2 2 0 1 1 4 0v3h-4V7Z"/></svg>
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

        // Close dropdown or mobile nav when pressing Escape key
        $(document).on('keydown', function (e) {
            if (e.key === 'Escape') {
                if (activeDropdown) {
                    closeActiveDropdown();
                }
                if (isNavOpen) {
                    closeMobileNav();
                }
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
