<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'headSource.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISO Assessments and Audits - Varkly Global</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg: #000000;
            --surface: #0a0a0a;
            --card: #111111;
            --border: #1a1a1a;
            --text: #ffffff;
            --muted: #9a9a9a;
        }
        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.7;
            padding-top: 90px;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .hero {
            padding: 80px 0 50px;
            border-bottom: 1px solid var(--border);
            background: linear-gradient(180deg, rgba(255,255,255,0.06), rgba(0,0,0,0));
        }
        .hero h1 {
            margin: 0 0 12px;
            font-size: 44px;
            letter-spacing: -0.02em;
        }
        .hero p {
            margin: 0;
            max-width: 900px;
            color: var(--muted);
            font-size: 18px;
        }
        .section {
            padding: 50px 0;
        }
        .section h2 {
            margin: 0 0 16px;
            font-size: 28px;
        }
        .section p {
            margin: 0 0 16px;
            color: var(--muted);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
            margin-top: 18px;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
        }
        .card h3 {
            margin: 0 0 10px;
            font-size: 18px;
        }
        .card p {
            margin: 0;
            color: var(--muted);
        }
        ul {
            margin: 12px 0 0;
            padding-left: 20px;
            color: var(--muted);
        }
        li { margin-bottom: 8px; }
        .cta {
            border-top: 1px solid var(--border);
            background: var(--surface);
        }
        .cta-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 34px 0;
            flex-wrap: wrap;
        }
        .cta-inner h2 {
            margin: 0;
            font-size: 22px;
        }
        .cta-inner p {
            margin: 8px 0 0;
            color: var(--muted);
            max-width: 700px;
        }
        .cta a {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #ffffff;
            color: #000000;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 999px;
            font-weight: 700;
            border: 1px solid rgba(255,255,255,0.15);
        }
    </style>
</head>
<body>
    <?php include 'headerSource.php'; ?>

    <section class="hero">
        <div class="container">
            <h1>ISO Assessments and Audits</h1>
            <p>We conduct independent assessments and structured audits against ISO requirements. We evaluate systems, processes, and documentation and provide assessment reports with findings and identified gaps.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2>Assessment Scope</h2>
            <p>Each engagement is defined by a documented scope and audit criteria. Typical assessment types include:</p>
            <div class="grid">
                <div class="card">
                    <h3>Gap Assessment</h3>
                    <p>Assessment of current status against ISO requirements, identifying nonconformities and gaps.</p>
                </div>
                <div class="card">
                    <h3>Readiness Assessment</h3>
                    <p>Review of system maturity and evidence availability prior to an external audit.</p>
                </div>
                <div class="card">
                    <h3>Documentation Assessment</h3>
                    <p>Review of documented information and records for completeness and alignment with audit criteria.</p>
                </div>
                <div class="card">
                    <h3>Internal Audit</h3>
                    <p>Planned internal audit execution with objective evidence sampling and structured reporting.</p>
                </div>
                <div class="card">
                    <h3>Stage 1 and Stage 2 Audits</h3>
                    <p>Audit execution aligned to the applicable stage, including document review and on-site evaluation.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section" style="border-top: 1px solid var(--border);">
        <div class="container">
            <h2>How We Conduct Audits</h2>
            <div class="grid">
                <div class="card">
                    <h3>1) Scope and Planning</h3>
                    <p>We confirm scope, sites, audit criteria, and audit schedule and prepare the audit plan.</p>
                </div>
                <div class="card">
                    <h3>2) Document Review</h3>
                    <p>We review policies, procedures, records, and other documented information relevant to the audit scope.</p>
                </div>
                <div class="card">
                    <h3>3) On-Site Audit</h3>
                    <p>We evaluate process execution through interviews, observation, and sampling of objective evidence.</p>
                </div>
                <div class="card">
                    <h3>4) Reporting</h3>
                    <p>We issue a structured report listing findings, nonconformities, and identified gaps.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section" style="border-top: 1px solid var(--border);">
        <div class="container">
            <h2>Boundaries</h2>
            <p>We operate as an independent assessment and audit organization. Engagement boundaries are clear:</p>
            <ul>
                <li>We do not create or revise client documentation.</li>
                <li>We do not design or operate client management systems.</li>
                <li>We do not manage ongoing compliance activities.</li>
                <li>We identify gaps and provide assessment findings and reports.</li>
            </ul>
        </div>
    </section>

    <section class="cta">
        <div class="container">
            <div class="cta-inner">
                <div>
                    <h2>Request an Assessment</h2>
                    <p>Send your scope details and the ISO standard(s). We confirm audit scope, audit days, and reporting deliverables.</p>
                </div>
                <a href="contactUS.php"><i class="fas fa-envelope"></i> Contact Us</a>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
</body>
</html>



