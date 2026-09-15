<?php
include './headsource.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Varkly Global - Varkly Global Private Limited</title>
    <meta name="description" content="Varkly Global Private Limited (VGPL) is an organization engaged in assessment and management system certification services.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #FF6B00;
            --primary-hover: #e05e00;
            --primary-light: rgba(255, 107, 0, 0.08);
            --primary-border: rgba(255, 107, 0, 0.22);
            --text-dark: #0f172a;
            --text-heading: #1e293b;
            --text-body: #334155;
            --text-muted: #64748b;
            --bg: #f8fafc;
            --surface: #ffffff;
            --border: #e2e8f0;
            --shadow-sm: 0 4px 15px rgba(15, 23, 42, 0.04);
            --shadow-md: 0 12px 35px rgba(15, 23, 42, 0.06);
            --shadow-hover: 0 18px 40px rgba(15, 23, 42, 0.1);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            line-height: 1.8;
            color: var(--text-dark);
            background-color: var(--bg);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            width: 100%;
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Hero / Page Header */
        .page-hero {
            position: relative;
            padding: 120px 0 60px;
            background: linear-gradient(180deg, #ffffff 0%, var(--bg) 100%);
            border-bottom: 1px solid var(--border);
            text-align: center;
        }

        .page-hero h1 {
            font-family: 'Poppins', sans-serif;
            font-size: clamp(2.2rem, 4vw, 3rem);
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .page-hero .hero-divider {
            width: 60px;
            height: 3px;
            background: var(--primary);
            margin: 12px auto 0;
            border-radius: 2px;
        }

        /* Main Content Wrapper */
        .content-wrapper {
            padding: 60px 0 80px;
        }

        .content-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 44px 40px;
            box-shadow: var(--shadow-md);
            margin-bottom: 35px;
            transition: var(--transition);
        }

        .content-card:hover {
            box-shadow: var(--shadow-hover);
        }

        .section-header {
            margin-bottom: 24px;
            padding-bottom: 14px;
            border-bottom: 2px solid #f1f5f9;
            position: relative;
        }

        .section-header::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 50px;
            height: 2px;
            background: var(--primary);
        }

        .section-header h2 {
            font-family: 'Poppins', sans-serif;
            font-size: clamp(1.5rem, 2.5vw, 1.85rem);
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
        }

        .content-card p {
            color: var(--text-body);
            font-size: 16px;
            line-height: 1.85;
            margin-bottom: 18px;
            text-align: justify;
        }

        .content-card p:last-child {
            margin-bottom: 0;
        }

        .content-card strong {
            color: var(--text-dark);
            font-weight: 600;
        }

        /* Fundamentals Grid */
        .fundamentals-intro {
            color: var(--text-body);
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 28px;
        }

        .fundamentals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
            gap: 22px;
            margin-top: 20px;
        }

        .fundamental-item {
            background: #fafcff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 26px 24px;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
        }

        .fundamental-item:hover {
            transform: translateY(-3px);
            border-color: var(--primary-border);
            box-shadow: 0 10px 25px rgba(255, 107, 0, 0.08);
            background: #ffffff;
        }

        .fundamental-item-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 14px;
        }

        .fundamental-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 12px;
            background: var(--primary-light);
            border: 1px solid var(--primary-border);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .fundamental-item h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--text-dark);
            margin: 0;
        }

        .fundamental-item p {
            color: var(--text-body);
            font-size: 15px;
            line-height: 1.75;
            margin: 0;
            text-align: left;
        }

        @media (max-width: 768px) {
            .page-hero {
                padding: 100px 0 45px;
            }

            .content-card {
                padding: 30px 22px;
                border-radius: 16px;
                margin-bottom: 25px;
            }

            .fundamentals-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <?php include './headerSource.php'; ?>

    <!-- Page Hero -->
    <header class="page-hero">
        <div class="container">
            <h1>About Varkly Global</h1>
            <div class="hero-divider"></div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="content-wrapper">
        <div class="container">

            <!-- Section: About Varkly Global -->
            <section class="content-card">
                <div class="section-header">
                    <h2>About Varkly Global</h2>
                </div>
                <p>
                    <strong>Varkly Global Private Limited (VGPL)</strong> is an organization engaged in <strong>assessment and management system certification services</strong>. We work with organizations to assess their management systems against applicable standards and certification requirements.
                </p>
                <p>
                    Our work is built around a clear and consistent certification process, competent people, and responsible practices. We aim to make the certification process structured, transparent, and easy to understand for the organizations we work with.
                </p>
            </section>

            <!-- Section: Our Fundamentals -->
            <section class="content-card">
                <div class="section-header">
                    <h2>Our Fundamentals</h2>
                </div>
                <p class="fundamentals-intro">
                    Our work is guided by a few fundamental principles that shape the way we conduct our certification activities:
                </p>

                <div class="fundamentals-grid">

                    <div class="fundamental-item">
                        <div class="fundamental-item-header">
                            <div class="fundamental-icon">
                                <i class="fas fa-scale-balanced"></i>
                            </div>
                            <h3>Impartiality</h3>
                        </div>
                        <p>
                            We maintain impartiality throughout our certification activities and ensure that assessments and decisions are carried out without bias or preference.
                        </p>
                    </div>

                    <div class="fundamental-item">
                        <div class="fundamental-item-header">
                            <div class="fundamental-icon">
                                <i class="fas fa-link-slash"></i>
                            </div>
                            <h3>Independence</h3>
                        </div>
                        <p>
                            We carry out our certification activities independently through defined processes, responsibilities, and decision-making structures.
                        </p>
                    </div>

                    <div class="fundamental-item">
                        <div class="fundamental-item-header">
                            <div class="fundamental-icon">
                                <i class="fas fa-shield-halved"></i>
                            </div>
                            <h3>Confidentiality</h3>
                        </div>
                        <p>
                            We protect the information and documents received during our certification activities and handle client information responsibly.
                        </p>
                    </div>

                    <div class="fundamental-item">
                        <div class="fundamental-item-header">
                            <div class="fundamental-icon">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <h3>Evidence-Based Audit</h3>
                        </div>
                        <p>
                            Our assessments are based on what is observed, checked, and verified during the audit. We review the organizations management system, processes, records, and activities to understand their actual implementation.
                        </p>
                    </div>

                    <div class="fundamental-item">
                        <div class="fundamental-item-header">
                            <div class="fundamental-icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <h3>Competence</h3>
                        </div>
                        <p>
                            We focus on maintaining competent personnel with the knowledge and skills required to carry out certification activities effectively.
                        </p>
                    </div>

                    <div class="fundamental-item">
                        <div class="fundamental-item-header">
                            <div class="fundamental-icon">
                                <i class="fas fa-award"></i>
                            </div>
                            <h3>Integrity</h3>
                        </div>
                        <p>
                            We uphold integrity throughout our certification activities and maintain the credibility of every certification process. Our assessments and decisions are carried out with consistency and responsibility, ensuring that the certification process remains trustworthy and dependable.
                        </p>
                    </div>

                </div>
            </section>

            <!-- Section: Who We Are -->
            <section class="content-card">
                <div class="section-header">
                    <h2>Who We Are</h2>
                </div>
                <p>
                    Varkly Global is a team committed to providing reliable and professional certification services. We follow defined processes and applicable requirements in carrying out our assessment and certification activities.
                </p>
                <p>
                    We believe that a good certification process should provide a clear understanding of an organizations management system and its implementation. Our approach is focused on consistency, professionalism, and maintaining confidence in the certification process.
                </p>
            </section>

            <!-- Section: Our Vision -->
            <section class="content-card">
                <div class="section-header">
                    <h2>Our Vision</h2>
                </div>
                <p>
                    Our vision is to build <strong>Varkly Global as a trusted name in assessment and management system certification</strong>, recognized for its professional approach, consistent processes, and commitment to quality.
                </p>
                <p>
                    We aim to contribute to a culture where organizations continuously improve their management systems and where certification provides meaningful confidence to interested parties.
                </p>
            </section>

        </div>
    </main>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

</body>
</html>
