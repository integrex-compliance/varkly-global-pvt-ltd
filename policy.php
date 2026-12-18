<?php
$pageTitle = 'Organisation Policy | Varkly Global';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include './headsource.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Organisation Policy | Varkly Global</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #FF6B00;
            --text-dark: #1e293b;
            --text-body: #334155;
            --bg: #f8fafc;
            --border: #e2e8f0;
        }

        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg);
            color: var(--text-dark);
            line-height: 1.8;
        }

        .policy-wrapper {
            padding: 120px 20px 80px;
            min-height: 75vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .policy-container {
            max-width: 1140px;
            width: 100%;
            background: #ffffff;
            border-radius: 20px;
            padding: 48px 44px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.06);
            border: 1px solid var(--border);
        }

        .policy-header {
            margin-bottom: 35px;
            padding-bottom: 18px;
            border-bottom: 2px solid #f1f5f9;
            position: relative;
        }

        .policy-header::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 60px;
            height: 2px;
            background: var(--primary);
        }

        .policy-header h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .policy-grid {
            display: grid;
            grid-template-columns: 1.25fr 0.75fr;
            gap: 40px;
            align-items: start;
        }

        .policy-content p {
            font-size: 15.5px;
            line-height: 1.8;
            color: var(--text-body);
            margin-bottom: 18px;
            text-align: left;
        }

        .policy-pillars {
            list-style: none;
            padding: 0;
            margin: 18px 0 22px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .policy-pillars li {
            background: #f8fafc;
            border: 1px solid var(--border);
            border-left: 4px solid var(--primary);
            border-radius: 10px;
            padding: 14px 18px;
            font-size: 15px;
            line-height: 1.7;
            color: var(--text-body);
        }

        .policy-pillars li strong {
            color: #0f172a;
            font-weight: 700;
        }

        .policy-signoff {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 14.5px;
            color: #0f172a;
        }

        .policy-signoff-meta {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .policy-rev {
            font-weight: 600;
            color: var(--text-body);
        }

        .policy-date {
            color: var(--text-body);
        }

        .policy-director {
            font-weight: 700;
            color: #0f172a;
        }

        .policy-image-box {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .policy-img-card {
            background: #ffffff;
            padding: 10px;
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.07);
            transition: all 0.3s ease;
            width: 100%;
            max-width: 460px;
            position: relative;
            overflow: hidden;
        }

        .policy-img-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 42px rgba(15, 23, 42, 0.11);
            border-color: rgba(255, 107, 0, 0.35);
        }

        .policy-img {
            width: 100%;
            height: auto;
            border-radius: 12px;
            display: block;
            object-fit: cover;
        }

        @media (max-width: 991px) {
            .policy-grid {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            .policy-image-box {
                order: -1;
            }

            .policy-img-card {
                max-width: 520px;
            }
        }

        @media (max-width: 768px) {
            .policy-wrapper {
                padding: 95px 15px 50px;
            }

            .policy-container {
                padding: 30px 20px;
            }

            .policy-header h1 {
                font-size: 26px;
            }

            .policy-content p {
                font-size: 15px;
                line-height: 1.75;
            }
        }
    </style>
</head>
<body id="home">
    <?php include './headerSource.php'; ?>

    <main class="policy-wrapper">
        <div class="policy-container">
            <div class="policy-header">
                <h1>ORGANISATION POLICY</h1>
            </div>
            <div class="policy-grid">
                <div class="policy-content">
                    <p>Varkly Global Private Limited (VGPL) is dedicated to providing assessment and management system certification services. Our commitment is built on following pillars:</p>

                    <ul class="policy-pillars">
                        <li><strong>Compliance &amp; Standards:</strong> We operate in accordance with ISO/IEC 17021-1, ISO/IEC 17021-3, and relevant guidelines of the Accreditation Body.</li>
                        <li><strong>Impartiality &amp; Ethics:</strong> We deliver services independently and impartially, strictly adhering to our Code of Conduct. We proactively manage conflicts of interest to ensure total integrity, objectivity, and confidentiality.</li>
                        <li><strong>Legal Responsibility:</strong> We comply with all applicable legal and statutory requirements while protecting the interests of our stakeholders.</li>
                        <li><strong>Continual Improvement:</strong> We are committed to the ongoing enhancement of our certification processes and the effectiveness of our management system.</li>
                        <li><strong>Resource Management:</strong> We provide necessary resources and periodic, role-specific training to ensure our personnel are highly competent in the certification process.</li>
                    </ul>

                    <p>We establish, monitor, and analyse key performance objectives periodically to ensure this policy and management system of VGPL is effectively implemented and maintained.</p>

                  
                </div>
                <div class="policy-image-box">
                    <div class="policy-img-card">
                        <img src="illusimage/policy.jpg" alt="VGPL Organisation Policy" class="policy-img">
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include './footer.php'; ?>
</body>
</html>
