<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'headSource.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Varkly Global</title>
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
            max-width: 920px;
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
            <h1>About Varkly Global</h1>
            <p>Varkly Global is an independent assessment and audit organization. We conduct assessments and audits, evaluate systems, processes, and documentation, and issue assessment findings and reports.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2>What We Do</h2>
            <div class="grid">
                <div class="card">
                    <h3>Independent Assessments</h3>
                    <p>We evaluate compliance status against defined criteria and document findings and gaps.</p>
                </div>
                <div class="card">
                    <h3>Structured Audits</h3>
                    <p>We conduct planned audits using objective evidence sampling and report nonconformities and observations.</p>
                </div>
                <div class="card">
                    <h3>Documented Reviews</h3>
                    <p>We review documented information and records to confirm what is defined and what evidence exists.</p>
                </div>
                <div class="card">
                    <h3>Assessment Reports</h3>
                    <p>We provide reports that clearly state scope, criteria, evidence reviewed, findings, and identified gaps.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section" style="border-top: 1px solid var(--border);">
        <div class="container">
            <h2>Independence and Boundaries</h2>
            <p>We maintain independence by separating assessment activities from system design and operation. Engagement boundaries are clear:</p>
            <ul>
                <li>We do not create, revise, or maintain client documentation.</li>
                <li>We do not design or operate client management systems.</li>
                <li>We do not manage ongoing compliance activities.</li>
                <li>We identify gaps and provide assessment findings and reports.</li>
            </ul>
        </div>
    </section>

    <section class="section" style="border-top: 1px solid var(--border);">
        <div class="container">
            <h2>Typical Assessment Areas</h2>
            <p>Depending on scope and criteria, we evaluate:</p>
            <div class="grid">
                <div class="card">
                    <h3>Processes</h3>
                    <p>Process definition, execution, controls, and records.</p>
                </div>
                <div class="card">
                    <h3>Documentation</h3>
                    <p>Policies, procedures, work instructions, and required documented information.</p>
                </div>
                <div class="card">
                    <h3>System Effectiveness</h3>
                    <p>Evidence that the management system is operating within scope.</p>
                </div>
                <div class="card">
                    <h3>Compliance Status</h3>
                    <p>Conformity and nonconformity against the selected criteria, stated with objective evidence.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container">
            <div class="cta-inner">
                <div>
                    <h2>Contact</h2>
                    <p>Send your scope details and required standard(s). We confirm audit scope, audit days, and reporting deliverables.</p>
                </div>
                <a href="contactUS.php"><i class="fas fa-envelope"></i> Contact Us</a>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
</body>
</html>


