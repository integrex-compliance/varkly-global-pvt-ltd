<?php
$pageTitle = 'ISO 9001:2015 Certification | Varkly Global';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include './headsource.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --qms-bg: #ffffff;
            --qms-surface: #f8fafc;
            --qms-border: #e2e8f0;
            --qms-text: #0f172a;
            --qms-muted: #475569;
            --qms-accent: #FF6B00;
            --qms-accent-dark: #e55e00;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--qms-bg);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: var(--qms-text);
            line-height: 1.7;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .qms-container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Hero Section */
        .qms-hero {
            background: linear-gradient(135deg, #070b16 0%, #0f172a 60%, #1e293b 100%);
            color: #ffffff;
            padding: 136px 0 84px;
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .qms-hero::after {
            content: '';
            position: absolute;
            top: -120px;
            right: -120px;
            width: 420px;
            height: 420px;
            background: radial-gradient(circle, rgba(255, 107, 0, 0.18) 0%, transparent 70%);
            pointer-events: none;
        }

        .qms-hero-inner {
            position: relative;
            z-index: 1;
            max-width: 820px;
            margin: 0 auto;
            text-align: center;
        }

        .qms-eyebrow {
            display: inline-block;
            background: rgba(255, 107, 0, 0.14);
            border: 1px solid rgba(255, 107, 0, 0.4);
            color: #FF8C00;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            padding: 6px 16px;
            border-radius: 999px;
            margin-bottom: 18px;
        }

        .qms-hero h1 {
            font-size: clamp(2.1rem, 4.2vw, 3.1rem);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.025em;
            color: #ffffff;
            margin: 0 0 12px 0;
        }

        .qms-hero h2 {
            font-size: clamp(1.15rem, 2.2vw, 1.45rem);
            font-weight: 600;
            color: #FF8C00;
            margin: 0 0 24px 0;
        }

        .qms-hero p {
            font-size: 1.05rem;
            color: #cbd5e1;
            line-height: 1.75;
            margin: 0 auto 14px;
            max-width: 720px;
        }

        .qms-hero p:last-child {
            margin-bottom: 0;
        }

        /* Content Sections */
        .qms-section {
            padding: 68px 0;
        }

        .qms-section.alt {
            background: var(--qms-surface);
            border-top: 1px solid var(--qms-border);
            border-bottom: 1px solid var(--qms-border);
        }

        .qms-info-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 36px;
            align-items: center;
        }

        .qms-card {
            background: #ffffff;
            border: 1px solid var(--qms-border);
            border-radius: 18px;
            padding: 36px;
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.05);
        }

        .qms-card-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: rgba(255, 107, 0, 0.12);
            color: var(--qms-accent);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            margin-bottom: 18px;
        }

        .qms-heading {
            font-size: clamp(1.6rem, 2.8vw, 2.1rem);
            font-weight: 800;
            color: var(--qms-text);
            letter-spacing: -0.02em;
            margin: 0 0 14px 0;
            line-height: 1.25;
        }

        .qms-lead {
            font-size: 1.04rem;
            color: var(--qms-muted);
            margin: 0;
            line-height: 1.75;
        }

        .qms-media-box {
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid var(--qms-border);
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
            background: #ffffff;
        }

        .qms-media-box img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: cover;
        }

        /* Process Section */
        .qms-section-head {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 44px;
        }

        .qms-stages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 24px;
        }

        .qms-stage-card {
            background: #ffffff;
            border: 1px solid var(--qms-border);
            border-radius: 16px;
            padding: 28px 24px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            position: relative;
        }

        .qms-stage-card:hover {
            transform: translateY(-4px);
            border-color: var(--qms-accent);
            box-shadow: 0 14px 30px rgba(255, 107, 0, 0.12);
        }

        .qms-stage-num {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--qms-accent);
            background: rgba(255, 107, 0, 0.1);
            border: 1px solid rgba(255, 107, 0, 0.25);
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 14px;
        }

        .qms-stage-card h3 {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--qms-text);
            margin: 0 0 10px 0;
            line-height: 1.35;
        }

        .qms-stage-card p {
            font-size: 0.96rem;
            color: var(--qms-muted);
            margin: 0;
            line-height: 1.65;
        }

        /* Two-card row: Benefits & Commitment */
        .qms-two-col {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 28px;
        }

        .qms-card p + p {
            margin-top: 12px;
        }

        /* Apply CTA Banner */
        .qms-cta-box {
            background: linear-gradient(135deg, #0b1220 0%, #1e293b 100%);
            color: #ffffff;
            border-radius: 22px;
            padding: 54px 36px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .qms-cta-box h2 {
            font-size: clamp(1.65rem, 3vw, 2.2rem);
            font-weight: 800;
            color: #ffffff;
            margin: 0 0 14px 0;
        }

        .qms-cta-box p {
            font-size: 1.05rem;
            color: #cbd5e1;
            max-width: 660px;
            margin: 0 auto 30px;
            line-height: 1.7;
        }

        .qms-cta-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .qms-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #FF6B00 0%, #FF8C00 100%);
            color: #ffffff !important;
            padding: 14px 28px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.98rem;
            text-decoration: none !important;
            box-shadow: 0 8px 24px rgba(255, 107, 0, 0.35);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .qms-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(255, 107, 0, 0.48);
        }

        .qms-btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff !important;
            padding: 14px 28px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.98rem;
            text-decoration: none !important;
            transition: background 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }

        .qms-btn-secondary:hover {
            background: rgba(255, 255, 255, 0.16);
            border-color: rgba(255, 255, 255, 0.45);
            transform: translateY(-2px);
        }

        @media (max-width: 900px) {
            .qms-info-grid,
            .qms-two-col {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .qms-container {
                padding: 0 16px;
            }
            .qms-hero {
                padding: 108px 0 60px;
            }
            .qms-section {
                padding: 48px 0;
            }
            .qms-card {
                padding: 24px 20px;
            }
            .qms-cta-box {
                padding: 38px 20px;
            }
        }
    </style>
</head>

<body id="home" data-spy="scroll" data-target="#navbar-wd" data-offset="98">
    <?php include './headerSource.php'; ?>

    <!-- Hero -->
    <section class="qms-hero">
        <div class="qms-container">
            <div class="qms-hero-inner">
                <span class="qms-eyebrow">QMS CERTIFICATION</span>
                <h1>ISO 9001:2015 Certification</h1>
                <h2>Quality Management System Certification</h2>
                <p>
                    Varkly Global Private Limited provides independent certification services for Quality Management Systems (QMS) against the requirements of ISO 9001:2015.
                </p>
                <p>
                    ISO 9001 is an internationally recognized standard that specifies requirements for establishing and maintaining a Quality Management System.
                </p>
            </div>
        </div>
    </section>

    <!-- About ISO 9001 -->
    <section class="qms-section">
        <div class="qms-container">
            <div class="qms-info-grid">
                <div class="qms-card">
                    <div class="qms-card-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h2 class="qms-heading">About ISO 9001</h2>
                    <p class="qms-lead">
                        ISO 9001 helps organizations establish a systematic approach to managing quality and meeting customer requirements.
                    </p>
                </div>
                <div class="qms-media-box">
                    <img src="aitfImages/qms.jpeg" alt="ISO 9001:2015 Quality Management System Certification">
                </div>
            </div>
        </div>
    </section>

    <!-- ISO 9001 Certification Process -->
    <section class="qms-section alt">
        <div class="qms-container">
            <div class="qms-section-head">
                <h2 class="qms-heading">ISO 9001 Certification Process</h2>
                <p class="qms-lead">
                    Varkly Global follows a defined certification process to assess whether an organization's Quality Management System meets the requirements of ISO 9001:2015.
                </p>
            </div>

            <div class="qms-stages-grid">
                <div class="qms-stage-card">
                    <span class="qms-stage-num">Stage 1</span>
                    <h3>Stage 1 – Application Review</h3>
                    <p>Review of the application, organization details and proposed certification scope.</p>
                </div>

                <div class="qms-stage-card">
                    <span class="qms-stage-num">Stage 2</span>
                    <h3>Stage 2 – Stage 1 Audit</h3>
                    <p>Review of the Quality Management System and evaluation of audit readiness.</p>
                </div>

                <div class="qms-stage-card">
                    <span class="qms-stage-num">Stage 3</span>
                    <h3>Stage 3 – Stage 2 Audit</h3>
                    <p>Assessment of the implementation and effectiveness of the Quality Management System against ISO 9001 requirements.</p>
                </div>

                <div class="qms-stage-card">
                    <span class="qms-stage-num">Stage 4</span>
                    <h3>Stage 4 – Technical Review and Certification Decision</h3>
                    <p>Review of audit findings and relevant evidence before making an independent certification decision.</p>
                </div>

                <div class="qms-stage-card">
                    <span class="qms-stage-num">Stage 5</span>
                    <h3>Stage 5 – Surveillance Audits</h3>
                    <p>Periodic audits to verify that the certified organization continues to meet ISO 9001 requirements.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits & Commitment -->
    <section class="qms-section">
        <div class="qms-container">
            <div class="qms-two-col">
                <div class="qms-card">
                    <div class="qms-card-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2 class="qms-heading">Benefits of ISO 9001 Certification</h2>
                    <p class="qms-lead">
                        ISO 9001 certification demonstrates that an organization's Quality Management System has been independently assessed against the requirements of the standard.
                    </p>
                </div>

                <div class="qms-card">
                    <div class="qms-card-icon">
                        <i class="fas fa-scale-balanced"></i>
                    </div>
                    <h2 class="qms-heading">Varkly Global – Our Commitment</h2>
                    <p class="qms-lead">
                        As an impartial Certification Body, Varkly Global is committed to impartiality, independence and competence.
                    </p>
                    <p class="qms-lead">
                        All certification decisions are based on audit evidence.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Apply CTA -->
    <section class="qms-section alt">
        <div class="qms-container">
            <div class="qms-cta-box">
                <h2>Apply for ISO 9001 Certification</h2>
                <p>
                    Organizations interested in ISO 9001:2015 certification can submit an application to Varkly Global Private Limited for certification assessment.
                </p>
                <div class="qms-cta-actions">
                    <a href="application.php" class="qms-btn-primary">
                        <span>Apply for Certification</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="contactUS.php" class="qms-btn-secondary">
                        <i class="fas fa-envelope"></i>
                        <span>Contact Us</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php include './footer.php'; ?>
</body>
</html>
