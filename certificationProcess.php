<!DOCTYPE html>
<html lang="en">
<head>
    <?php include './headSource.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Wikipedia-style Documentation Layout with Horizontal Cards */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #ffffff;
            color: #000000;
            line-height: 1.7;
            font-size: 16px;
            padding-top: 110px;
        }
        
        /* Container */
        .documentation-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 40px;
            background: #ffffff;
        }
        
        /* Content Sections with Horizontal Layout */
        .content-section {
            margin: 3em 0;
            padding: 0;
        }
        
        .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin: 2em 0;
        }
        
        /* Content Cards - Enhanced Horizontal Styling */
        .content-card {
            background: #ffffff;
            border: 1px solid #e1e5e9;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 6px rgba(0,0,0,0.07);
            position: relative;
            overflow: hidden;
        }
        
        .content-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #2c3e50 0%, #34495e 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .content-card:hover {
            border-color: #3498db;
            box-shadow: 0 8px 25px rgba(52, 152, 219, 0.15);
            transform: translateY(-5px);
        }
        
        .content-card:hover::before {
            opacity: 1;
        }
        
        .content-card h3 {
            font-size: 1.25rem;
            margin-bottom: 20px;
            color: #2c3e50;
            font-weight: 600;
            border-bottom: 2px solid #ecf0f1;
            padding-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .content-card h3::before {
            content: '📋';
            font-size: 1.2rem;
        }
        
        .content-card h4 {
            font-size: 1.1rem;
            margin-bottom: 15px;
            color: #34495e;
            font-weight: 600;
            border-bottom: 1px solid #ecf0f1;
            padding-bottom: 8px;
        }
        
        .content-card p {
            font-size: 0.95rem;
            line-height: 1.7;
            color: #555555;
            margin-bottom: 20px;
        }
        
        .content-card ul {
            margin: 0;
            padding-left: 0;
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .content-card li {
            font-size: 0.9rem;
            color: #555555;
            padding: 8px 15px;
            position: relative;
            line-height: 1.6;
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 6px;
            flex: 1 1 calc(50% - 15px);
            min-width: 200px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .content-card li::before {
            content: '✓';
            color: #27ae60;
            font-weight: bold;
            font-size: 1rem;
            flex-shrink: 0;
        }
        
        .content-card strong {
            color: #2c3e50;
            font-weight: 600;
        }
        
        /* Horizontal content layout */
        .horizontal-content {
            display: flex;
            gap: 20px;
            align-items: flex-start;
            margin: 20px 0;
        }
        
        .horizontal-content .content-text {
            flex: 1;
        }
        
        .horizontal-content .content-list {
            flex: 1;
        }
        
        /* Typography */
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 700;
            color: #000000;
            line-height: 1.3;
        }
        
        h1 {
            font-size: 2.5rem;
            text-align: left;
            margin: 30px 0 20px 0;
            padding-bottom: 10px;
            border-bottom: 1px solid #a2a9b1;
            font-family: 'Playfair Display', Georgia, serif;
            font-weight: 900;
            letter-spacing: -0.02em;
        }
        
        h2 {
            font-size: 1.8rem;
            margin: 2em 0 1em 0;
            padding-bottom: 5px;
            border-bottom: 1px solid #a2a9b1;
            font-family: 'Playfair Display', Georgia, serif;
            font-weight: 900;
            letter-spacing: -0.02em;
        }
        
        h3 {
            font-size: 1.4rem;
            margin: 1.5em 0 0.8em 0;
            font-weight: bold;
        }
        
        h4 {
            font-size: 1.2rem;
            margin: 1.2em 0 0.6em 0;
            font-weight: bold;
        }
        
        p {
            margin-bottom: 0.8em;
            line-height: 1.7;
            text-align: justify;
        }
        
        /* Links */
        a {
            color: #0645ad;
            text-decoration: none;
        }
        
        a:hover {
            text-decoration: underline;
        }
        
        /* Lists */
        ul, ol {
            margin: 1em 0;
            padding-left: 2em;
        }
        
        li {
            margin-bottom: 0.5em;
        }
        
        /* Process Steps - Wikipedia-style */
        .process-section {
            margin: 3em 0;
            padding: 0;
        }
        
        .process-step {
            margin: 2.5em 0;
            padding: 1.5em 0;
            border-bottom: 1px solid #e8e8e8;
        }
        
        .process-step:last-child {
            border-bottom: none;
        }
        
        .step-number {
            font-size: 1.3rem;
            font-weight: bold;
            color: #000000;
            margin-bottom: 0.8em;
            display: block;
        }
        
        .step-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1.2em;
            color: #000000;
            line-height: 1.3;
        }
        
        .step-description {
            margin: 1.2em 0;
            line-height: 1.7;
        }
        
        .step-description h4 {
            font-size: 1.1rem;
            margin: 1.5em 0 0.8em 0;
            color: #000000;
            font-weight: bold;
        }
        
        .step-description h4:first-child {
            margin-top: 0;
        }
        
        /* Information Box */
        .info-box {
            background: #f8f9fa;
            border: 1px solid #a2a9b1;
            padding: 15px 20px;
            margin: 1.5em 0;
            font-size: 0.9em;
        }
        
        .info-box-title {
            font-weight: bold;
            margin-bottom: 8px;
            color: #000000;
        }
        
        /* Timeline - Simple List Style */
        .timeline-list {
            list-style: none;
            padding: 0;
            margin: 1em 0;
        }
        
        .timeline-item {
            margin: 1em 0;
            padding-left: 1.5em;
            position: relative;
        }
        
        .timeline-item::before {
            content: "•";
            position: absolute;
            left: 0;
            color: #000000;
            font-weight: bold;
        }
        
        .timeline-date {
            font-weight: bold;
            color: #000000;
            font-size: 0.9em;
        }
        
        /* Feature List */
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 1em 0;
        }
        
        .feature-item {
            margin: 0.8em 0;
            padding-left: 1.5em;
            position: relative;
        }
        
        .feature-item::before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #000000;
            font-weight: bold;
        }
        
        /* Highlight Box - Simple */
        .highlight-box {
            background: #f8f9fa;
            border: 1px solid #a2a9b1;
            padding: 15px 20px;
            margin: 1.5em 0;
        }
        
        .highlight-box p {
            margin: 0;
            font-size: 0.9em;
        }
        
        /* Button - Simple Link Style */
        .btn {
            display: inline-block;
            color: #0645ad;
            text-decoration: none;
            border: none;
            background: none;
            padding: 0;
            font-size: 1em;
            cursor: pointer;
        }
        
        .btn:hover {
            text-decoration: underline;
        }
        
        .btn-primary {
            font-weight: bold;
        }
        
        /* Table of Contents */
        .toc {
            background: #f8f9fa;
            border: 1px solid #a2a9b1;
            padding: 15px 20px;
            margin: 20px 0;
            display: flex;
            align-items: center;
            gap: 16px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
        }
        
        .toc-title {
            font-weight: bold;
            font-size: 1.1em;
            color: #2c3e50;
            white-space: nowrap;
        }
        
        .toc-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .toc-item {
            margin: 0;
            flex: 0 0 auto;
        }
        
        .toc-item a {
            color: #0645ad;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            padding: 10px 14px;
            border-radius: 999px;
            border: 1px solid #e1e5e9;
            background: #ffffff;
            font-weight: 600;
            font-size: 0.95rem;
            white-space: nowrap;
            transition: all 0.2s ease;
        }
        
        .toc-item a:hover {
            text-decoration: none;
            transform: translateY(-1px);
            border-color: #3498db;
            box-shadow: 0 10px 24px rgba(52, 152, 219, 0.16);
        }
        
        /* Content Sections */
        .content-section {
            margin: 3em 0;
            padding: 0;
        }
        
        .subsection {
            margin: 2em 0;
            padding: 0;
        }
        
        .subsection:first-child {
            margin-top: 0;
        }
        
        /* Section spacing */
        .process-section {
            margin: 3em 0;
            padding: 0;
        }
        
        .process-step {
            margin: 2.5em 0;
            padding: 1.5em 0;
            border-bottom: 1px solid #e8e8e8;
        }
        
        .process-step:last-child {
            border-bottom: none;
        }
        
        .step-number {
            font-size: 1.3rem;
            font-weight: bold;
            color: #000000;
            margin-bottom: 0.8em;
            display: block;
        }
        
        .step-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1.2em;
            color: #000000;
            line-height: 1.3;
        }
        
        .step-description {
            margin: 1.2em 0;
            line-height: 1.7;
        }
        
        .step-description h4 {
            font-size: 1.1rem;
            margin: 1.5em 0 0.8em 0;
            color: #000000;
            font-weight: bold;
        }
        
        .step-description h4:first-child {
            margin-top: 0;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding-top: 90px;
            }

            .documentation-container {
                padding: 15px 20px;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            h2 {
                font-size: 1.5rem;
            }
            
            h3 {
                font-size: 1.3rem;
            }

            .toc {
                padding: 14px 14px;
                gap: 12px;
            }

            .toc-item a {
                padding: 9px 12px;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding-top: 80px;
            }
        }
        
        /* Simple horizontal rule */
        hr {
            border: none;
            border-top: 1px solid #a2a9b1;
            margin: 2em 0;
        }
        
        /* Citation style */
        .citation {
            font-size: 0.8em;
            color: #555;
            vertical-align: super;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <?php include './headerSource.php'; ?>

    <!-- Main Content -->
    <div class="documentation-container">
        <!-- Page Title -->
        <h1>Certification Process</h1>
        
        <!-- Table of Contents -->
        <div class="toc">
            <div class="toc-title">Contents</div>
            <ul class="toc-list">
                <li class="toc-item"><a href="#overview">1. Overview</a></li>
                <li class="toc-item"><a href="#process-steps">2. Process Steps</a></li>
                <li class="toc-item"><a href="#audit-stages">3. Audit Stages</a></li>
                <li class="toc-item"><a href="#certification-maintenance">4. Certification Maintenance</a></li>
                <li class="toc-item"><a href="#non-conformities">5. Non-Conformities</a></li>
            </ul>
        </div>
        
        <!-- Overview Section -->
        <section id="overview" class="content-section">
            <h2>Overview</h2>
            <p>Varkly Global conducts a planned audit programme throughout the three-year certification cycle. The programme delivers a consistent and objective, evidence-based assessment of the management system against the relevant standard, from initial certification through surveillance and recertification activities.</p>
            
            <div class="info-box">
                <div class="info-box-title">Key Features</div>
                <ul class="feature-list">
                    <li class="feature-item">Evidence-based evaluation methodology</li>
                    <li class="feature-item">Three-year certification cycle</li>
                    <li class="feature-item">Annual surveillance audits</li>
                    <li class="feature-item">Comprehensive documentation review</li>
                </ul>
            </div>
        </section>
        
        <!-- Process Steps Section -->
        <section id="process-steps" class="content-section">
            <h2>Process Steps</h2>
            
            <div class="process-section">
                <div class="process-step">
                    <div class="step-number">1.</div>
                    <div class="step-title">New Inquiry & Application</div>
                    <div class="step-description">
                        <p>Begin your path to ISO certification with Varkly Global. Our audit team confirms scope, scheduling, and required documentation for each step of the process.</p>
                        
                        <h4>Initial Contact</h4>
                        <ul class="feature-list">
                            <li class="feature-item">Contact our certification team to confirm scope and process requirements</li>
                            <li class="feature-item">Complete and submit the certification application form</li>
                            <li class="feature-item">Receive quotation based on required man-days</li>
                        </ul>
                    </div>
                </div>
                
                <div class="process-step">
                    <div class="step-number">2.</div>
                    <div class="step-title">Quotation & Agreement</div>
                    <div class="step-description">
                        <p>Based on the completed questionnaire, the manager reviews the available scopes within Varkly Global and prepares the quotation and registration service agreement.</p>
                        
                        <h4>Quotation Details</h4>
                        <ul class="feature-list">
                            <li class="feature-item">Prepared using uniform policy after confirming audit effort</li>
                            <li class="feature-item">Indicates frequency of surveillance visits</li>
                            <li class="feature-item">Includes terms and conditions for certification</li>
                        </ul>
                        
                        <div class="highlight-box">
                            <p><strong>Note:</strong> In many cases, quotation activity may be combined with agreement process to support timely completion.</p>
                        </div>
                    </div>
                </div>
                
                <div class="process-step">
                    <div class="step-number">3.</div>
                    <div class="step-title">Contract Review & Pre-Assessment</div>
                    <div class="step-description">
                        <p>After receiving the signed service agreement, Varkly Global's contract review team reviews it. If any changes are required, the contract is revised and the client is informed.</p>
                        
                        <h4>Pre-Assessment Review</h4>
                        <p>Varkly Global carries out a pre-assessment review to analyze and plan the certification activity with respect to:</p>
                        <ul class="feature-list">
                            <li class="feature-item">Auditee organization details (scope, name, address)</li>
                            <li class="feature-item">Details of client management system and previous certification status</li>
                            <li class="feature-item">Analysis of Varkly Global's capability to provide requested service</li>
                            <li class="feature-item">Implementation status of the applicant</li>
                            <li class="feature-item">Tentative assessment plan</li>
                        </ul>
                    </div>
                </div>
                
                <div class="process-step">
                    <div class="step-number">4.</div>
                    <div class="step-title">Audit Planning & Assignment</div>
                    <div class="step-description">
                        <p>Varkly Global sends a notification with assignment of auditor(s) to the client for acceptance of planned date(s) and auditor(s), including confirmation of no conflict of interest.</p>
                        
                        <h4>Planning Activities</h4>
                        <ul class="feature-list">
                            <li class="feature-item">Pre-assessment review to analyze inputs and plan the audit</li>
                            <li class="feature-item">Schedule the stage 1 and stage 2 audit dates</li>
                        </ul>
                        
                        <div class="info-box">
                            <div class="info-box-title">Pre-Assessment Focus Areas</div>
                            <p>Scope, processes, sites, and readiness for the certification audit.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Audit Stages Section -->
        <section id="audit-stages" class="content-section">
            <h2>Audit Stages</h2>
            
            <div class="process-section">
                <div class="process-step">
                    <div class="step-number">5.</div>
                    <div class="step-title">Stage 1 Audit (Documentation Review)</div>
                    <div class="step-description">
                        <p>The first stage focuses on reviewing management system documentation and evaluating readiness for the Stage 2 audit.</p>
                        
                        <h4>Objectives</h4>
                        <ul class="timeline-list">
                            <li class="timeline-item">
                                <span class="timeline-date">Documentation Review:</span>
                                Evaluation of your management system documentation against the requirements of the standard
                            </li>
                            <li class="timeline-item">
                                <span class="timeline-date">On-site Assessment:</span>
                                A brief visit to your premises to understand operations and confirm audit planning
                            </li>
                            <li class="timeline-item">
                                <span class="timeline-date">Readiness Evaluation:</span>
                                Confirmation of your organization's readiness for the stage 2 certification audit
                            </li>
                        </ul>
                        
                        <h4>Key Activities</h4>
                        <ul class="feature-list">
                            <li class="feature-item">Verification of management system documentation</li>
                            <li class="feature-item">Evaluation of internal audits and management review</li>
                        </ul>
                    </div>
                </div>
                
                <div class="process-step">
                    <div class="step-number">6.</div>
                    <div class="step-title">Stage 2 Audit (Certification Audit)</div>
                    <div class="step-description">
                        <p>The Stage 2 audit evaluates the implementation and effectiveness of your management system against the requirements of the standard.</p>
                        
                        <h4>Audit Activities</h4>
                        <ul class="feature-list">
                            <li class="feature-item">Comprehensive on-site audit of your management system implementation</li>
                            <li class="feature-item">Verification of compliance with all applicable requirements</li>
                            <li class="feature-item">Documentation of findings and opportunities for improvement</li>
                        </ul>
                        
                        <div class="highlight-box">
                            <p><strong>Audit Duration:</strong> The length of the stage 2 audit depends on the size and complexity of your organization, typically ranging from 2-5 days.</p>
                        </div>
                    </div>
                </div>
                
                <div class="process-step">
                    <div class="step-number">7.</div>
                    <div class="step-title">Certification Decision & Issuance</div>
                    <div class="step-description">
                        <p>After completion of the Stage 2 audit and resolution of any non-conformities, the certification decision is made.</p>
                        
                        <h4>Decision Process</h4>
                        <ul class="timeline-list">
                            <li class="timeline-item">
                                <span class="timeline-date">Step 1:</span>
                                Review of Audit Findings - Our certification committee reviews the audit report and findings
                            </li>
                            <li class="timeline-item">
                                <span class="timeline-date">Step 2:</span>
                                Certification Decision - Decision to grant, defer, or deny certification
                            </li>
                            <li class="timeline-item">
                                <span class="timeline-date">Step 3:</span>
                                Certificate Issuance - Issuance of the ISO certificate with a unique certification number
                            </li>
                        </ul>
                        
                        <h4>Outcomes</h4>
                        <ul class="feature-list">
                            <li class="feature-item">Receive your official ISO certification</li>
                            <li class="feature-item">Your organization is now certified and can use the certification marks</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Certification Maintenance Section -->
        <section id="certification-maintenance" class="content-section">
            <h2>Certification Maintenance</h2>
            
            <div class="process-section">
                <div class="process-step">
                    <div class="step-number">8.</div>
                    <div class="step-title">Surveillance Audits & Maintenance</div>
                    <div class="step-description">
                        <p>To maintain certification, we conduct scheduled surveillance audits to confirm continued conformity with the standard.</p>
                        
                        <h4>Maintenance Activities</h4>
                        <ul class="feature-list">
                            <li class="feature-item">Annual surveillance audits to verify continued compliance</li>
                            <li class="feature-item">Review of ongoing management system performance and improvement activities</li>
                            <li class="feature-item">Maintenance of certification through continued conformity</li>
                        </ul>
                        
                        <div class="highlight-box">
                            <p><strong>Recertification:</strong> After three years, a complete recertification audit is required to maintain your certification.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="subsection">
                <h3>Maintenance Conditions</h3>
                <p>The certification is maintained for a period of 3 years under the following conditions:</p>
                <ul class="feature-list">
                    <li class="feature-item">Surveillance audits are conducted as scheduled to ensure continuance of certification</li>
                    <li class="feature-item">The quality system is maintained and all certified non-conformances are closed to satisfaction</li>
                    <li class="feature-item">Internal audit and management reviews are conducted as scheduled</li>
                    <li class="feature-item">Records of customer complaints and remedial actions are maintained</li>
                    <li class="feature-item">All outstanding dues to Varkly Global are paid</li>
                </ul>
            </div>
        </section>
        
        <!-- Non-Conformities Section -->
        <section id="non-conformities" class="content-section">
            <h2>Non-Conformities & Corrective Actions</h2>
            
            <p>If non-conformities are identified during the audit process, corrective actions are required. Evidence of correction and corrective action is reviewed for closure in line with agreed timeframes.</p>
            
            <div class="content-grid">
                <div class="content-card">
                    <h3>Major Non-Conformities</h3>
                    <div class="horizontal-content">
                        <div class="content-text">
                            <p>Require immediate attention and must be addressed before certification can be granted.</p>
                        </div>
                        <div class="content-list">
                            <ul>
                                <li>Failure to fulfill management system standard requirements</li>
                                <li>Not meeting statutory/regulatory requirements</li>
                                <li>Not taking corrective actions for previous NCRs</li>
                                <li>Repetitive minor non-conformances of similar nature</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="content-card">
                    <h3>Minor Non-Conformities</h3>
                    <div class="horizontal-content">
                        <div class="content-text">
                            <p>Should be addressed within an agreed timeframe.</p>
                        </div>
                        <div class="content-list">
                            <ul>
                                <li>Evidence of implementation observed except isolated cases</li>
                                <li>Defective samples less than 50% of total sample size</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="subsection">
                <h3>Response Timeframes</h3>
                <div class="content-grid">
                    <div class="content-card">
                        <h4>Initial Audit - Minor Nonconformance</h4>
                        <div class="horizontal-content">
                            <div class="content-text">
                                <p>Root-cause analysis and action plan within 2 weeks; closure before granting registration within 90 days</p>
                            </div>
                            <div class="content-list">
                                <ul>
                                    <li>2 weeks for action plan</li>
                                    <li>90 days for closure</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="content-card">
                        <h4>Surveillance - Minor Nonconformance</h4>
                        <div class="horizontal-content">
                            <div class="content-text">
                                <p>3 months to respond; closure at the next audit</p>
                            </div>
                            <div class="content-list">
                                <ul>
                                    <li>3 months response time</li>
                                    <li>Next audit closure</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="content-card">
                        <h4>Renewal - Minor Nonconformance</h4>
                        <div class="horizontal-content">
                            <div class="content-text">
                                <p>Must be closed before expiry date on certificate</p>
                            </div>
                            <div class="content-list">
                                <ul>
                                    <li>Before expiry date</li>
                                    <li>Certificate renewal</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="subsection">
                <h3>Follow-up Audit (If Required)</h3>
                <div class="content-grid">
                    <div class="content-card">
                        <h4>Purpose</h4>
                        <div class="horizontal-content">
                            <div class="content-text">
                                <p>A follow-up audit is recommended when on-site verification is required to verify corrective actions for non-conformances recorded during any base audit.</p>
                            </div>
                            <div class="content-list">
                                <ul>
                                    <li>Verify effectiveness of corrective actions taken</li>
                                    <li>Review revisions to system documents, if any</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Suspension & Withdrawal Section -->
        <section class="content-section">
            <h2>Suspension, Withdrawal & Cancellation</h2>
            
            <div class="content-grid">
                <div class="content-card">
                    <h3>Suspension</h3>
                    <div class="horizontal-content">
                        <div class="content-text">
                            <p>The certificate may be suspended for the following reasons:</p>
                            <p><strong>Suspension Effects:</strong> Under suspension, the client's management system certification is temporarily invalid. The client must refrain from further promotion of its certification.</p>
                        </div>
                        <div class="content-list">
                            <ul>
                                <li>Requested corrective actions are not performed within agreed time limits</li>
                                <li>Improper use of the certificate of conformity or accreditation mark</li>
                                <li>Failure to inform Varkly Global about matters vital to the certified management system</li>
                                <li>Failure to settle outstanding dues</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="content-card">
                    <h3>Withdrawal</h3>
                    <div class="horizontal-content">
                        <div class="content-text">
                            <p>The certificate will be cancelled if the certificate holder does not wish to prolong the agreement. Varkly Global will withdraw/cancel the certificate by informing the certificate holder in writing.</p>
                        </div>
                        <div class="content-list">
                            <ul>
                                <li>Client wishes to terminate agreement</li>
                                <li>Written notification required</li>
                                <li>Immediate cancellation process</li>
                                <li>Certificate becomes invalid</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Contact Section -->
        <section class="content-section">
            <h2>Contact Information</h2>
            <p>For questions about scope, scheduling, deliverables, or certification decision timelines, please contact our certification team.</p>
            
            <div class="highlight-box">
                <p><strong>Ready to begin your certification journey?</strong></p>
                <p>Contact us to request a quotation and the audit application pack.</p>
                <p><a href="contactUS.php" class="btn btn-primary">Contact Us Now</a></p>
            </div>
        </section>
        
        <!-- References -->
        <section class="content-section">
            <h2>References</h2>
            <ul class="feature-list">
                <li class="feature-item">ISO/IEC 17021-1:2015 - Conformity assessment</li>
                <li class="feature-item">IAF MD 1:2018 - Mandatory Documents for Certification Bodies</li>
                <li class="feature-item">Varkly Global Certification Service Agreement</li>
            </ul>
        </section>
    </div>
</body>
</html>
<?php exit; ?>
        
        /* Base Styles */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Montserrat:wght@600;700;800&display=swap');
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            color: var(--text-color);
            line-height: 1.7;
            overflow-x: hidden;
            background-color: #f8fafc;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--dark-color);
            line-height: 1.3;
        }
        
        /* Hero Section */
        .certification-hero {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 120px 0 100px;
            text-align: center;
            position: relative;
            overflow: hidden;
            margin-bottom: 3rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        .certification-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxkZWZzPjxwYXR0ZXJuIGlkPSJwYXR0ZXJuIiB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSIgcGF0dGVyblRyYW5zZm9ybT0icm90YXRlKDQ1KSI+PHJlY3Qgd2lkdGg9IjUwJSIgaGVpZ2h0PSI1MCUiIGZpbGw9InJnYmEoMjU1LDI1NSwyNTUsMC4wMykiLz48L3BhdHRlcm4+PC9kZWZzPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9InVybCgjcGF0dGVybikiLz48L3N2Zz4=');
            opacity: 0.6;
        }
        
        .certification-hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            text-transform: capitalize;
            letter-spacing: -0.5px;
            position: relative;
            display: inline-block;
            padding-bottom: 1rem;
        }
        
        .certification-hero h1::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--accent-color);
            border-radius: 2px;
        }
        
        .certification-hero h1 span {
            color: #4fc3f7;
            position: relative;
            display: inline-block;
        }
        
        /* Main Content Section */
        .certification-section {
            padding: 5rem 0;
            background-color: #f8fafc;
            position: relative;
            z-index: 1;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        /* Process Cards */
        .process-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            padding: 2.5rem;
            margin-bottom: 2.5rem;
            transition: var(--transition);
            border-top: 4px solid var(--accent-color);
            position: relative;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            background-color: #fff;
        }
        
        .process-card::before {
            content: attr(data-step);
            position: absolute;
            right: 1.5rem;
            top: 1.5rem;
            font-size: 5.5rem;
            font-weight: 900;
            color: rgba(66, 153, 225, 0.05);
            line-height: 1;
            z-index: 0;
            font-family: 'Montserrat', sans-serif;
            pointer-events: none;
        }
        
        .process-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: var(--accent-color);
        }
        
        .process-card h2 {
            color: var(--primary-color);
            font-size: 1.75rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 1rem;
            z-index: 1;
            font-weight: 700;
            display: flex;
            align-items: center;
        }
        
        .process-card h2::before {
            content: '';
            display: inline-block;
            width: 30px;
            height: 30px;
            background-color: var(--accent-light);
            border-radius: 8px;
            margin-right: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent-color);
            font-weight: 700;
            font-size: 1rem;
        }
        
        .process-card h2:after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background: #2c7be5;
        }
        
        .process-card p {
            color: #4a5568;
            line-height: 1.8;
            margin-bottom: 20px;
            font-size: 1.05rem;
            position: relative;
            z-index: 1;
        }
        
        /* Process Features */
        .process-feature {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.25rem;
            position: relative;
            z-index: 1;
            background: #f8fafc;
            padding: 1rem 1.25rem;
            border-radius: 8px;
            transition: var(--transition);
            border-left: 3px solid var(--accent-color);
        }
        
        .process-feature:hover {
            transform: translateX(5px);
            background: #f1f5f9;
        }
        
        .process-feature .icon {
            color: var(--accent-color);
            font-size: 1.25rem;
            margin-right: 1rem;
            margin-top: 0.25rem;
            min-width: 24px;
            text-align: center;
            background: rgba(66, 153, 225, 0.1);
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .process-feature .content {
            flex: 1;
        }
        
        .process-image {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin: 30px 0;
            transition: transform 0.3s ease;
        }
        
        .process-image img {
            width: 100%;
            display: block;
            transition: transform 0.5s ease;
        }
        
        .process-image:hover img {
            transform: scale(1.05);
        }
        
        /* Certification flow diagram (image replacement) */
        .cert-diagram-container {
            background:
                radial-gradient(circle at 10% 0%, rgba(66, 165, 245, 0.55), transparent 60%),
                radial-gradient(circle at 90% 100%, rgba(236, 64, 122, 0.55), transparent 60%),
                linear-gradient(180deg, #050a30 0%, #12002f 50%, #050a30 100%);
            padding: 26px 16px;
            border-radius: 20px;
            position: relative;
            margin-top: 16px;
        }

        .cert-diagram-container::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 0% 100%, rgba(255, 255, 255, 0.08), transparent 55%),
                radial-gradient(circle at 100% 0%, rgba(255, 255, 255, 0.06), transparent 55%);
            mix-blend-mode: screen;
            opacity: 0.7;
            pointer-events: none;
        }

        .cert-diagram {
            max-width: 980px;
            margin: 0 auto;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            gap: 40px;
            position: relative;
            z-index: 1;
        }

        .cert-column {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            flex: 1 1 0;
            position: relative;
            padding-bottom: 18px;
        }

        .cert-node {
            color: #ffffff;
            text-align: center;
            padding: 10px 14px;
            width: 100%;
            max-width: 430px;
            box-shadow: 0 16px 30px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.35);
        }

        .cert-node-oval {
            border-radius: 999px;
        }

        .cert-node-rect {
            border-radius: 18px;
        }

        .cert-color-blue {
            background: radial-gradient(circle at top, #42a5f5, #0d47a1);
        }

        .cert-color-light-blue {
            background: radial-gradient(circle at top, #29b6f6, #01579b);
        }

        .cert-color-green {
            background: radial-gradient(circle at top, #9ccc65, #2e7d32);
        }

        .cert-color-orange {
            background: radial-gradient(circle at top, #ffb74d, #ef6c00);
        }

        .cert-color-deep-orange {
            background: radial-gradient(circle at top, #ff8a65, #e65100);
        }

        .cert-color-pink {
            background: radial-gradient(circle at top, #f06292, #ad1457);
        }

        .cert-color-deep-blue {
            background: radial-gradient(circle at top, #64b5f6, #1e88e5);
        }

        .cert-node-title-main {
            font-size: 0.9rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .cert-node-sub {
            margin-top: 4px;
            font-size: 0.78rem;
            line-height: 1.5;
            font-weight: 500;
        }

        .cert-arrow-vertical {
            width: 3px;
            height: 26px;
            margin: 4px 0 6px;
            position: relative;
            background-image: linear-gradient(to bottom, #ffeb3b 40%, rgba(255, 235, 59, 0) 40%);
            background-size: 3px 14px;
            background-repeat: repeat-y;
            animation: cert-diagram-vertical 1.7s linear infinite;
        }

        .cert-arrow-vertical::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            border-width: 8px 6px 0 6px;
            border-style: solid;
            border-color: #ffeb3b transparent transparent transparent;
        }

        .cert-stage-wrapper {
            margin-top: 10px;
        }

        .cert-stage-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 6px;
        }

        .cert-stage-box {
            padding: 6px 14px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.7);
            background: rgba(255, 255, 255, 0.12);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .cert-stage-arrow {
            flex: 0 0 40px;
            height: 2px;
            position: relative;
            background-image: linear-gradient(to right, #ffeb3b 50%, rgba(255, 235, 59, 0.2) 50%);
            background-size: 12px 2px;
            background-repeat: repeat-x;
            animation: cert-diagram-horizontal 1.7s linear infinite;
        }

        .cert-stage-arrow::after {
            content: '';
            position: absolute;
            right: -8px;
            top: 50%;
            transform: translateY(-50%);
            border-width: 5px 0 5px 8px; 
            border-style: solid;
            border-color: transparent transparent transparent #ffeb3b;
        }

        .cert-cross-arrow {
            position: absolute;
            bottom: 4px;
            right: -255px;
            width: 470px;
        }

        .cert-node-wide-text {
            max-width: 480px;
        }

        .cert-node-with-side {
            display: flex;
            align-items: stretch;
            gap: 18px;
        }

        /* make planning block an anchor for the bridge */
        .cert-node.cert-color-deep-orange {
            position: relative;
        }

        .cert-node-main {
            flex: 1;
        }

        .cert-arrow-horizontal {
            align-self: center;
            width: 60px;
            height: 2px;
            position: relative;
            background-image: linear-gradient(to right, #ffeb3b 50%, rgba(255, 235, 59, 0.2) 50%);
            background-size: 14px 3px;
            background-repeat: repeat-x;
            animation: cert-diagram-horizontal 1.7s linear infinite;
        }

        .cert-arrow-horizontal::after {
            content: '';
            position: absolute;
            right: -8px;
            top: 50%;
            transform: translateY(-50%);
            border-width: 5px 0 5px 8px;
            border-style: solid;
            border-color: transparent transparent transparent #ffeb3b;
        }

        .cert-side-panel {
            min-width: 190px;
            padding: 16px 14px;
            border-radius: 18px;
            background: rgba(3, 7, 30, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.6);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 8px;
        }

        .cert-side-icon {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            border: 2px solid rgba(255, 255, 255, 0.75);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 4px;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.25);
            font-size: 1.4rem;
        }

        .cert-side-icon::before {
            content: '\23F2';
        }

        .cert-side-text-line {
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .cert-bridge {
            position: absolute;
            top: 24px;
            left: 100%;
            width: 236px;
            height: 485px;
            transform: translate(12px, 0);
            pointer-events: none;
            border-left: 2px dashed #ffeb3b;
            border-top: 2px dashed #ffeb3b;
            border-radius: 14px 14px 0 0;
        }

        .cert-bridge::after {
            content: '';
            position: absolute;
            right: -10px;
            top: -6px;
            border-width: 6px 0 6px 10px;
            border-style: solid;
            border-color: transparent transparent transparent #ffeb3b;
        }

        /* hide old bridge segments */
        .cert-bridge-vertical,
        .cert-bridge-horizontal {
            display: none;
        }

        @media (max-width: 768px) {
            .cert-diagram-container {
                padding: 28px 14px;
            }
            .cert-node {
                min-width: 100%;
                padding: 14px 16px;
            }
            .cert-node-with-side {
                flex-direction: column;
                align-items: center;
            }
            .cert-arrow-horizontal {
                width: 56px;
            }
            .cert-side-panel {
                width: 100%;
                max-width: 260px;
            }
            .cert-diagram {
                max-width: 580px;
                flex-direction: column;
                gap: 10px;
            }
            .cert-column {
                width: 100%;
            }
            .cert-cross-arrow {
                position: relative;
                align-self: center;
                bottom: auto;
                right: auto;
                width: 120px;
                margin-left: 0;
                margin-right: 0;
                margin-top: 6px;
                margin-bottom: 6px;
            }
            .cert-bridge {
                display: none;
            }
        }

        /* Highlight Box */
        .highlight-box {
            background: rgba(66, 153, 225, 0.05);
            border-left: 4px solid var(--accent-color);
            padding: 1.5rem;
            margin: 2rem 0;
            border-radius: 8px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }
        
        .highlight-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.5) 100%);
            z-index: 0;
            pointer-events: none;
        }
        
        .highlight-box:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .highlight-box p {
            margin: 0;
            font-style: italic;
            color: #2c7be5;
            font-weight: 500;
        }
        
        /* Timeline */
        .timeline {
            position: relative;
            padding-left: 2rem;
            margin: 2.5rem 0;
            border-left: 2px solid #e2e8f0;
            padding-left: 3rem;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: -2px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, var(--accent-color), #90cdf4);
        }
        
        .timeline:before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e2e8f0;
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 2rem;
            padding-left: 2rem;
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            border-left: 3px solid var(--accent-color);
            transition: var(--transition);
        }
        
        .timeline-item:hover {
            transform: translateX(5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        
        .timeline-item:before {
            content: '';
            position: absolute;
            left: -2.5rem;
            top: 1.5rem;
            width: 1rem;
            height: 1rem;
            border-radius: 50%;
            background: var(--accent-color);
            border: 3px solid white;
            box-shadow: 0 0 0 2px var(--accent-color);
        }
        
        .timeline-item h4 {
            color: var(--primary-color);
            margin-bottom: 0.75rem;
            font-size: 1.25rem;
            font-weight: 700;
            display: flex;
            align-items: center;
        }
        
        .timeline-item h4::before {
            content: '→';
            color: var(--accent-color);
            margin-right: 0.5rem;
            font-weight: bold;
        }
        
        .timeline-item p {
            margin: 0;
            color: #4a5568;
        }
        
        .timeline-item .timeline-date {
            display: inline-block;
            background: var(--accent-light);
            color: var(--accent-color);
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-weight: 700;
        }
        
        .step-number {
            display: inline-block;
            width: 30px;
            height: 30px;
            background: #2c7be5;
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 30px;
            margin-right: 15px;
            font-weight: bold;
        }
        
        /* Buttons */
        /* Buttons */
        .btn {
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            transition: var(--transition);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.875rem;
            position: relative;
            overflow: hidden;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        .btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            z-index: -1;
            transition: var(--transition);
            opacity: 0.9;
        }
        
        .btn-primary {
            color: white;
            background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
            border: none;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            z-index: -1;
            transition: var(--transition);
            opacity: 0;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(66, 153, 225, 0.3);
        }
        
        .btn-primary:hover::before {
            opacity: 1;
        }
        
        /* Responsive Design */
        @media (max-width: 1200px) {
            .container {
                max-width: 100%;
                padding: 0 2rem;
            }
        }
        
        @media (max-width: 992px) {
            .certification-hero {
                padding: 6rem 0 4rem;
            }
            
            .certification-hero h1 {
                font-size: 2.75rem;
            }
            
            .process-card {
                padding: 2rem 1.75rem;
            }
            
            .timeline {
                padding-left: 1.5rem;
                margin-left: 0.5rem;
            }
            
            .timeline-item {
                padding: 1.25rem;
            }
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 0 1.5rem;
            }
            
            .certification-hero {
                padding: 5rem 0 3.5rem;
            }
            
            .certification-hero h1 {
                font-size: 2.25rem;
                padding-bottom: 0.75rem;
            }
            
            .certification-hero h1::after {
                width: 80px;
                height: 3px;
            }
            
            .process-card {
                padding: 1.75rem 1.5rem;
                margin-bottom: 2rem;
            }
            
            .process-card h2 {
                font-size: 1.5rem;
                flex-direction: column;
                align-items: flex-start;
            }
            
            .process-card h2::before {
                margin-bottom: 0.75rem;
                margin-left: -0.5rem;
            }
            
            .timeline {
                padding-left: 1.25rem;
                margin-left: 0.5rem;
            }
            
            .timeline-item {
                padding: 1.25rem;
            }
            
            .highlight-box {
                padding: 1.25rem;
                margin: 1.5rem 0;
            }
            
            .btn {
                padding: 0.65rem 1.5rem;
                font-size: 0.8rem;
            }
        }
        
        @media (max-width: 576px) {
            .container {
                padding: 0 1.25rem;
            }
            
            .certification-hero {
                padding: 4rem 0 3rem;
            }
            
            .certification-hero h1 {
                font-size: 2rem;
                padding-bottom: 0.75rem;
            }
            
            .certification-hero h1::after {
                width: 60px;
                height: 3px;
            }
            
            .process-card {
                padding: 1.5rem 1.25rem;
                margin-bottom: 1.75rem;
            }
            
            .process-card h2 {
                font-size: 1.35rem;
                margin-bottom: 1.25rem;
            }
            
            .process-card p {
                font-size: 0.95rem;
                line-height: 1.7;
            }
            
            .process-feature {
                padding: 0.875rem 1rem;
            }
            
            .timeline {
                padding-left: 1rem;
                margin-left: 0.5rem;
            }
            
            .timeline-item {
                padding: 1.125rem;
            }
            
            .timeline-item::before {
                left: -2rem;
                top: 1.25rem;
                width: 0.875rem;
                height: 0.875rem;
            }
            
            .btn {
                padding: 0.6rem 1.25rem;
                font-size: 0.775rem;
                width: 100%;
                margin-bottom: 0.5rem;
            }
        }
        
        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes cert-diagram-vertical {
            0% {
                background-position-y: 0;
            }
            100% {
                background-position-y: 16px;
            }
        }

        @keyframes cert-diagram-horizontal {
            0% {
                background-position-x: 0;
            }
            100% {
                background-position-x: 14px;
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        /* Utility Classes */
        .text-center {
            text-align: center;
        }
        
        .mt-3 {
            margin-top: 1.5rem;
        }
        
        .mt-5 {
            margin-top: 3rem;
        }
        
        .mb-4 {
            margin-bottom: 2rem;
        }
        
        .lead {
            font-size: 1.25rem;
            font-weight: 400;
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 2rem;
        }
    </style>
</head>

<body id="home" data-spy="scroll" data-target="#navbar-wd" data-offset="98">
    <?php include './headerSource.php'; ?>

    <!-- Hero Section -->
    <section class="certification-hero">
        <div class="container">
            <h1>CERTIFICATION <span>PROCESS</span></h1>
            <p class="lead" style="max-width: 800px; margin: 0 auto; font-size: 1.2rem; opacity: 0.9;">
                A step-by-step overview of the ISO certification cycle
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="certification-section">
        <div class="container">
            <div class="process-card" data-step="01">
                <h2>Assessment Process Overview</h2>
                <p>Varkly Global operates a structured audit program for the full 3-year certification cycle. The process provides a consistent, evidence-based evaluation of your management system against the applicable standard, from the initial audit through surveillance and recertification.</p>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-check-circle"></i></div>
                    <div class="content">
                        <p>Two-stage initial audit process (Stage 1 and Stage 2) for complete evaluation</p>
                    </div>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-check-circle"></i></div>
                    <div class="content">
                        <p>Annual surveillance audits to confirm continued conformity</p>
                    </div>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-check-circle"></i></div>
                    <div class="content">
                        <p>Recertification audit in the third year to renew certification</p>
                    </div>
                </div>
                
                <div class="cert-diagram-container">
                    <div class="cert-diagram">
                        <div class="cert-column">
                            <div class="cert-node cert-node-oval cert-color-blue">
                                <div class="cert-node-title-main">AUDIT APPLICATION BY (AUDITEE) ORGANIZATION</div>
                            </div>

                            <div class="cert-arrow-vertical"></div>

                            <div class="cert-node cert-node-rect cert-color-light-blue">
                                <div class="cert-node-title-main">APPLICATION REVIEW AND ACCEPTANCE BY VARKLY GLOBAL</div>
                            </div>

                            <div class="cert-arrow-vertical"></div>

                            <div class="cert-node cert-node-rect cert-color-green">
                                <div class="cert-node-title-main">ISSUANCE OF PROPOSAL / CERTIFICATION SERVICE AGREEMENT / CONTRACT</div>
                            </div>

                            <div class="cert-arrow-vertical"></div>

                            <div class="cert-node cert-node-oval cert-color-orange">
                                <div class="cert-node-title-main">ACCEPTANCE BY ORGANIZATION</div>
                            </div>

                            <div class="cert-arrow-vertical"></div>

                            <div class="cert-node cert-node-rect cert-color-deep-orange">
                                <div class="cert-node-title-main">AUDIT PLANNING, NOTIFICATION, AND ASSIGNMENT OF AUDITOR</div>
                            </div>

                            <div class="cert-bridge">
                                <div class="cert-bridge-vertical"></div>
                                <div class="cert-bridge-horizontal"></div>
                            </div>
                        </div>

                        <div class="cert-column">

                            <div class="cert-node cert-node-rect cert-color-pink cert-stage-wrapper">
                                <div class="cert-node-title-main">INITIAL CERTIFICATION AUDIT</div>
                                <div class="cert-stage-row">
                                    <div class="cert-stage-box">STAGE 1 AUDIT</div>
                                    <div class="cert-stage-arrow"></div>
                                    <div class="cert-stage-box">STAGE 2 AUDIT</div>
                                </div>
                            </div>

                            <div class="cert-arrow-vertical"></div>

                            <div class="cert-node cert-node-rect cert-color-green">
                                <div class="cert-node-title-main cert-node-wide-text">REVIEW OF AUDIT PROCESSES, REPORTS, RECOMMENDATIONS AND INITIAL GRANTING OF CERTIFICATION</div>
                            </div>

                            <div class="cert-arrow-vertical"></div>

                            <div class="cert-node cert-node-rect cert-color-deep-blue">
                                <div class="cert-node-title-main">FIRST SURVEILLANCE</div>
                                <div class="cert-node-sub">Before 12 months from Initial Granting of Certification</div>
                            </div>

                            <div class="cert-arrow-vertical"></div>

                            <div class="cert-node cert-node-rect cert-color-deep-blue">
                                <div class="cert-node-title-main">SECOND SURVEILLANCE</div>
                                <div class="cert-node-sub">Before 24 months from Initial Granting of Certification</div>
                            </div>

                            <div class="cert-arrow-vertical"></div>

                            <div class="cert-node cert-node-rect cert-color-deep-blue cert-node-with-side">
                                <div class="cert-node-main">
                                    <div class="cert-node-title-main">RE-CERTIFICATION AUDIT</div>
                                    <div class="cert-node-sub">Before Completion of 3 years from Initial Granting of Certification</div>
                                </div>
                                <div class="cert-arrow-horizontal"></div>
                                <div class="cert-side-panel">
                                    <div class="cert-side-icon"></div>
                                    <div class="cert-side-text-line">3 Year Cycle</div>
                                    <div class="cert-side-text-line">Continues as Organization</div>
                                    <div class="cert-side-text-line">Remains Certified</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="process-card" data-step="02">
                <h2>1. New Inquiry & Application</h2>
                <p>Start the certification process by submitting an inquiry through any available communication channel. We confirm the applicable standard(s) and scope and provide the required application form.</p>
                
                <div class="highlight-box">
                    <p><i class="fa fa-info-circle"></i> <strong>What you need to do:</strong> Complete the audit application form available on our website and submit it along with the required documents.</p>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-arrow-right"></i></div>
                    <div class="content">
                        <p>Submit the completed application form via email or in person</p>
                    </div>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-arrow-right"></i></div>
                    <div class="content">
                        <p>Your application is reviewed to confirm scope and audit requirements</p>
                    </div>
                </div>
            </div>
            
            <div class="process-card" data-step="03">
                <h2>2. Audit Application Review</h2>
                <p>We review the submitted application to confirm your organization’s scope, sites, activities, and requirements for certification.</p>
                
                <div class="timeline">
                    <div class="timeline-item">
                        <span class="timeline-date">Step 1</span>
                        <h4>Information Gathering</h4>
                        <p>We capture key information about your organization, including size, scope, sites, and processes.</p>
                    </div>
                    
                    <div class="timeline-item">
                        <span class="timeline-date">Step 2</span>
                        <h4>Needs Assessment</h4>
                        <p>We review the applicable certification requirements and requested audit scope.</p>
                    </div>
                    
                    <div class="timeline-item">
                        <span class="timeline-date">Step 3</span>
                        <h4>Documentation Review</h4>
                        <p>We review the management system documentation provided to support audit planning.</p>
                    </div>
                </div>
            </div>
            
            <div class="process-card" data-step="04">
                <h2>3. Quotation & Agreement</h2>
                <p>Based on the application details, we prepare a quotation and certification service agreement.</p>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-file-text"></i></div>
                    <div class="content">
                        <p>Receive a quotation aligned to your organization’s size, scope, and complexity</p>
                    </div>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-handshake-o"></i></div>
                    <div class="content">
                        <p>Review and sign the certification service agreement</p>
                    </div>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-credit-card"></i></div>
                    <div class="content">
                        <p>Submit the required application fee</p>
                    </div>
                </div>
                
                <div class="highlight-box">
                    <p><i class="fa fa-lightbulb-o"></i> <strong>Note:</strong> The quotation includes all costs associated with the certification process, including audit days, travel expenses, and certification fees.</p>
                </div>
            </div>
            
            <div class="process-card" data-step="05">
                <h2>4. Contract & Pre-Assessment</h2>
                <p>After reviewing and accepting the quotation, we proceed with contract confirmation and pre-assessment activities to prepare for the certification audit.</p>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-file-contract"></i></div>
                    <div class="content">
                        <p>Sign the certification service agreement to confirm engagement terms</p>
                    </div>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-search"></i></div>
                    <div class="content">
                        <p>Pre-assessment review to analyze inputs and plan the audit</p>
                    </div>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-calendar-check-o"></i></div>
                    <div class="content">
                        <p>Schedule the stage 1 and stage 2 audit dates</p>
                    </div>
                </div>
                
                <div class="highlight-box">
                    <p><i class="fa fa-info-circle"></i> <strong>Pre-Assessment Focus Areas:</strong> Scope, processes, sites, and readiness for the certification audit.</p>
                </div>
            </div>
            
            <div class="process-card" data-step="06">
                <h2>5. Stage 1 Audit (Documentation Review)</h2>
                <p>The first stage focuses on reviewing management system documentation and evaluating readiness for the Stage 2 audit.</p>
                
                <div class="timeline">
                    <div class="timeline-item">
                        <span class="timeline-date">Objective</span>
                        <h4>Documentation Review</h4>
                        <p>Evaluation of your management system documentation against the requirements of the standard</p>
                    </div>
                    
                    <div class="timeline-item">
                        <span class="timeline-date">Activities</span>
                        <h4>On-site Assessment</h4>
                        <p>A brief visit to your premises to understand operations and confirm audit planning</p>
                    </div>
                    
                    <div class="timeline-item">
                        <span class="timeline-date">Outcome</span>
                        <h4>Readiness Evaluation</h4>
                        <p>Confirmation of your organization's readiness for the stage 2 certification audit</p>
                    </div>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-check-square-o"></i></div>
                    <div class="content">
                        <p>Verification of management system documentation</p>
                    </div>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-check-square-o"></i></div>
                    <div class="content">
                        <p>Evaluation of internal audits and management review</p>
                    </div>
                </div>
            </div>
            
            <div class="process-card" data-step="07">
                <h2>6. Stage 2 Audit (Certification Audit)</h2>
                <p>The Stage 2 audit evaluates the implementation and effectiveness of your management system against the requirements of the standard.</p>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-search-plus"></i></div>
                    <div class="content">
                        <p>Comprehensive on-site audit of your management system implementation</p>
                    </div>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-check-circle-o"></i></div>
                    <div class="content">
                        <p>Verification of compliance with all applicable requirements</p>
                    </div>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-file-text-o"></i></div>
                    <div class="content">
                        <p>Documentation of findings and opportunities for improvement</p>
                    </div>
                </div>
                
                <div class="highlight-box">
                    <p><i class="fa fa-info-circle"></i> <strong>Audit Duration:</strong> The length of the stage 2 audit depends on the size and complexity of your organization, typically ranging from 2-5 days.</p>
                </div>
            </div>
            
            <div class="process-card" data-step="08">
                <h2>7. Certification Decision & Issuance</h2>
                <p>After completion of the Stage 2 audit and resolution of any non-conformities, the certification decision is made.</p>
                
                <div class="timeline">
                    <div class="timeline-item">
                        <span class="timeline-date">Step 1</span>
                        <h4>Review of Audit Findings</h4>
                        <p>Our certification committee reviews the audit report and findings.</p>
                    </div>
                    
                    <div class="timeline-item">
                        <span class="timeline-date">Step 2</span>
                        <h4>Certification Decision</h4>
                        <p>Decision to grant, defer, or deny certification.</p>
                    </div>
                    
                    <div class="timeline-item">
                        <span class="timeline-date">Step 3</span>
                        <h4>Certificate Issuance</h4>
                        <p>Issuance of the ISO certificate with a unique certification number.</p>
                    </div>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-certificate"></i></div>
                    <div class="content">
                        <p>Receive your official ISO certification</p>
                    </div>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-check-circle"></i></div>
                    <div class="content">
                        <p>Your organization is now certified and can use the certification marks</p>
                    </div>
                </div>
            </div>
            
            <div class="process-card" data-step="09">
                <h2>8. Surveillance Audits & Maintenance</h2>
                <p>To maintain certification, we conduct scheduled surveillance audits to confirm continued conformity with the standard.</p>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-calendar"></i></div>
                    <div class="content">
                        <p>Annual surveillance audits to verify continued compliance</p>
                    </div>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-refresh"></i></div>
                    <div class="content">
                        <p>Review of ongoing management system performance and improvement activities</p>
                    </div>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-shield"></i></div>
                    <div class="content">
                        <p>Maintenance of certification through continued conformity</p>
                    </div>
                </div>
                
                <div class="highlight-box">
                    <p><i class="fa fa-info-circle"></i> <strong>Recertification:</strong> After three years, a complete recertification audit is required to maintain your certification.</p>
                </div>
            </div>
            
            <div class="process-card" data-step="10">
                <h2>9. Non-Conformities & Corrective Actions</h2>
                <p>If non-conformities are identified during the audit process, corrective actions are required. Evidence of correction and corrective action is reviewed for closure in line with agreed timeframes.</p>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="highlight-box" style="background-color: #fff8f8; border-left-color: #f44336;">
                            <h4><i class="fa fa-exclamation-triangle" style="color: #f44336;"></i> Major Non-Conformities</h4>
                            <p style="color: #f44336;">Require immediate attention and must be addressed before certification can be granted.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="highlight-box" style="background-color: #fff9f0; border-left-color: #ff9800;">
                            <h4><i class="fa fa-exclamation-circle" style="color: #ff9800;"></i> Minor Non-Conformities</h4>
                            <p style="color: #ff9800;">Should be addressed within an agreed timeframe.</p>
                        </div>
                    </div>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-check-square"></i></div>
                    <div class="content">
                        <p>Corrective action responses are reviewed for adequacy and closure</p>
                    </div>
                </div>
                
                <div class="process-feature">
                    <div class="icon"><i class="fa fa-support"></i></div>
                    <div class="content">
                        <p>Follow-up activities may be scheduled where on-site verification is required</p>
                    </div>
                </div>
            </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 layout_padding_2">
                                    <div class="process-card" data-step="11">
                <h2>10. Get Started with Your Certification Journey</h2>
                <p>Begin your path to ISO certification with Varkly Global. Our audit team confirms scope, scheduling, and required documentation for each step of the process.</p>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="process-feature">
                            <div class="icon"><i class="fa fa-phone"></i></div>
                            <div class="content">
                                <h4>Contact Us</h4>
                                <p>Contact our certification team to confirm scope and process requirements</p>
                            </div>
                        </div>
                        
                        <div class="process-feature">
                            <div class="icon"><i class="fa fa-file-text"></i></div>
                            <div class="content">
                                <h4>Submit Application</h4>
                                <p>Complete and submit the certification application form</p>
                            </div>
                        </div>
                        
                        <div class="process-feature">
                            <div class="icon"><i class="fa fa-calendar"></i></div>
                            <div class="content">
                                <h4>Schedule Audit</h4>
                                <p>Confirm audit dates and audit plan</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="highlight-box" style="background: #f0f7ff;">
                            <h4><i class="fa fa-question-circle"></i> Have Questions?</h4>
                            <p>Contact us for questions about scope, scheduling, deliverables, or certification decision timelines.</p>
                            <a href="contactUS.php" class="btn btn-primary mt-3">Contact Us Now</a>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-5">
                    <h3>Ready to Begin Your Certification Journey?</h3>
                    <p class="lead">Contact us to request a quotation and the audit application pack.</p>
                    <a href="contactUS.php" class="btn btn-primary btn-lg mt-3">Request a Quote</a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        // Add smooth scrolling to all links
        $("a").on('click', function(event) {
            if (this.hash !== "") {
                event.preventDefault();
                var hash = this.hash;
                $('html, body').animate({
                    scrollTop: $(hash).offset().top
                }, 800, function(){
                    window.location.hash = hash;
                });
            }
        });
        
        // Animate process cards on scroll
        $(window).on('scroll', function() {
            $('.process-card').each(function() {
                var cardTop = $(this).offset().top;
                var windowHeight = $(window).height();
                var scrollTop = $(window).scrollTop();
                
                if (cardTop < (windowHeight + scrollTop - 100)) {
                    $(this).addClass('animate__animated animate__fadeInUp');
                }
            });
        });
    </script>
</body>
</html>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 layout_padding_2">
                        <div class="full">
                            <h3><b>AUDIT APPLICATION</b></h3>
                        </div>
                        <div class="full">
                            <p>Required organizational details are obtained through the audit application form. This supports understanding of the client’s certification requirements, activities carried out at the client’s organization, and key parameters such as number of employees.</p>
                            <p>Based on the information received, Varkly Global issues a quotation for certification, primarily based on the required man-days for auditing the organization. This information is also used to analyze competence requirements to appoint a competent auditor.</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 layout_padding_2">
                        <div class="full">
                            <h3><b>QUOTATION ISSUANCE</b></h3>
                        </div>
                        <div class="full">
                            <p>Based on the completed questionnaire, the manager reviews the available scopes within Varkly Global and prepares the quotation and registration service agreement. The quotation is then sent to the client organization for acceptance. Quotations are prepared using a uniform policy after confirming the effort required to audit the organization.</p>
                            <p>The quotation indicates the frequency of surveillance visits and the terms and conditions for granting and maintaining certification. The quotation is accompanied by a copy of the certification criteria. In many cases, the quotation activity may be combined with the agreement process to support timely completion, including acceptance of terms and conditions by both the client and Varkly Global.</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 layout_padding_2">
                        <div class="full">
                            <h3><b>CERTIFICATION SERVICE AGREEMENT</b></h3>
                        </div>
                        <div class="full">
                            <p>The client organization submits a copy of the signed agreement along with the application fee. Receipt of the agreement enables registration of the organization as a client. A unique identification number is allotted to every organization upon receipt of the agreement and application fee. Once the application for registration is received and reviewed, it confirms the exact way the client company name and site address will appear, along with the description of scope (products or services) for which registration is sought. The certification audit contract is then prepared and sent to the client.</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 layout_padding_2">
                        <div class="full">
                            <h3><b>CONTRACT</b></h3>
                        </div>
                        <div class="full">
                            <p>After receiving the signed service agreement, Varkly Global’s contract review team reviews it. If any changes are required, the contract is revised and the client is informed. Once accepted, the pre-assessment review is conducted.</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 layout_padding_2">
                        <div class="full">
                            <h3><b>PRE-ASSESSMENT REVIEW</b></h3>
                        </div>
                        <div class="full">
                            <p>Varkly Global carries out a pre-assessment review to analyze and plan the certification activity with respect to the following factors:</p>
                            <p><span class="fa fa-arrow-circle-right"> &nbsp;</span>Auditee organization details (scope, name, address) to ensure clear understanding of requirements between the client and Varkly Global, including audit language requirements.</p>
                            <p><span class="fa fa-arrow-circle-right"> &nbsp;</span>Details of client Management system if previously certified.</p>
                            <p><span class="fa fa-arrow-circle-right"> &nbsp;</span>Analysis of Varkly Global’s capability to provide the requested certification service.</p>
                            <p><span class="fa fa-arrow-circle-right"> &nbsp;</span>Implementation status of the Applicant.</p>
                            <p><span class="fa fa-arrow-circle-right"> &nbsp;</span>Tentative Assessment Plan.</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 layout_padding_2">
                        <div class="full">
                            <h3><b>AUDIT NOTIFICATION WITH ASSIGNMENT OF AUDITOR</b></h3>
                        </div>
                        <div class="full">
                            <p>Varkly Global sends a notification with assignment of auditor(s) to the client for acceptance of planned date(s) and auditor(s), including confirmation of no conflict of interest among the auditors and the auditee organization.</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 layout_padding_2">
                        <div class="full">
                            <h3><b>STAGE I</b></h3>
                        </div>
                        <div class="full">
                            <p>Upon confirmation of the audit schedule by the client (subject to the considerations above), the audit programme is planned for the Stage I audit by the Lead Auditor.</p>
                            <p>Stage I audit: Stage I is carried out by a competent auditor for a specified number of man-day(s) to verify:</p>
                            <p>A. To audit the clients management system documentation.</p>
                            <p>B. To evaluate the client’s location and site-specific conditions and to undertake discussion with personnel to determine preparedness for the Stage II audit.</p>
                            <p>C. To review the client’s understanding of the standard requirements, in particular with respect to identification of key performance or significant aspects, processes, objectives, and operation of the management system.</p>
                            <p>D. To collect necessary information regarding the scope of the management system, processes, and location(s), and related statutory and regulatory aspects and compliance obligations (quality, environmental, legal aspects of the client’s operation, associated risks, etc.).</p>
                            <p>E. To review allocation of resources for the Stage II audit and agree with the client on the Stage II audit arrangements.</p>
                            <p>F. To provide a basis for planning the Stage II audit by gaining sufficient understanding of the client’s management system and site operation in the context of possible significant aspects.</p>
                            <p>G. To evaluate whether internal audit and management review are planned and performed, and whether the level of implementation substantiates readiness for the Stage II audit.</p>
                            <p>H. If multisite same management system centrally governs the activities of all sites.</p>
                            <p>I. If multisite organisation's eligibility for sampling method.</p>
                            <p>J. If multisite audit of top Management, Internal audit and Management Review are covered for central activities and all the sites under scope of certification are planned and performed</p>
                            <p>It is necessary that the Stage I audit be carried out for initial certification at the client’s premises in order to achieve the objectives stated above. Stage I Audit Report: After the Stage I audit, the auditor submits findings and recommendations in a written report.</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 layout_padding_2">
                        <div class="full">
                            <h3><b>STAGE II</b></h3>
                        </div>
                        <div class="full">
                            <p>Stage II audit is planned after written or verbal confirmation from the client on closure of Stage I audit areas of concern (observations). In case of verbal communication, the Certification Manager acknowledges the same in the review report and the Lead Auditor evaluates the actions taken during the Stage II assessment audit. The time interval between Stage I and Stage II depends on the nature of observations and the timeframe required by the client to resolve the identified areas of concern during Stage I.</p>
                            <p>Stage II audit is conducted on-site to evaluate implementation, including effectiveness, of the client’s management system and covers the following as minimum requirements:</p>
                            <p>A. Information and evidence of conformity for all requirements applicable to the management system standard and normative documents.</p>
                            <p>B. Performance monitoring, measuring, reporting, and reviewing against key performance objectives and targets.</p>
                            <p>C. Client’s management system and performance with respect to applicable legal compliance.</p>
                            <p>D. Operational control of the client’s processes.</p>
                            <p>E. Internal auditing covering all sites and management review.</p>
                            <p>F. Management responsibility for the client’s policies.</p>
                            <p>G. Links between normative documents, policy, performance objectives and targets, applicable legal requirements, responsibilities, competence of personnel, operations, procedures, performance data, and internal audit findings and conclusions.</p>
                            <p>H. In case of multi-site locations, Stage II covers the central office as well as all sites under certification.</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 layout_padding_2">
                        <div class="full">
                            <h3><b>TYPE OF NON CONFORMANCE</b></h3>
                        </div>
                        <div class="full">
                            <p>Product, process, and system outputs not meeting planned arrangements are considered non-conformance. Non-conformance is classified as major or minor based on the following criteria.</p>
                            <p><span class="fa fa-arrow-circle-right"> &nbsp;</span>Major and minor non-conformance</p>
                            <p><span class="fa fa-arrow-circle-right"> &nbsp;</span>Opportunities for Improvement</p>
                            <p><span class="fa fa-arrow-circle-right"> &nbsp;</span>If a major finding occurs, management will be notified to determine whether the audit can continue.</p>
                            <p>A. &nbsp;Major Non-conformance</p>
                            <p>The absence or total breakdown of a system to meet committed quality system requirements that could result in:</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>Failure to fulfill one or more requirements of the management system standard</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>Not meeting statutory / regulatory requirements</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>Not taking corrective actions for the previous NCRs</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>Repetitive minor non-conformances of similar nature across the organization/ across the sites sampled.</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>Number of defective samples is more than 50% of total samples size.</p>
                            <p>B. &nbsp;Minor Non-conformance</p>
                            <p>A non-compliance, which is not likely to result in the failure of the quality system or reduce its ability to assure controlled processes or products.</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>Evidence of implementation observed except isolated cases.</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>Defective samples less than 50% of total sample size considered for audit.</p>
                            <p>Response to Findings/Nonconformance</p>
                            <p><span class="fa fa-arrow-circle-right"> &nbsp;</span>Minor Nonconformance Rules -</p>
                            <p> &nbsp;&nbsp;&nbsp;&nbsp;Initial audit - Root-cause analysis and action plan within 2 weeks; closure before granting registration within 90 days from the date of audit.</p>
                            <p> &nbsp;&nbsp;&nbsp;&nbsp;Surveillance - 3 months to respond (root-cause analysis and action plan); closure at the next audit.</p>
                            <p> &nbsp;&nbsp;&nbsp;&nbsp;Renewal - Must be closed before expiry date on certificate.</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 layout_padding_2">
                        <div class="full">
                            <h3><b>FOLLOW-UP AUDIT (IF REQUIRED):</b></h3>
                        </div>
                        <div class="full">
                            <p>(A follow up audit is recommended when on-site verification is required to verify corrective actions for the non-conformances recorded during any base audit.) Purpose to verify the following:</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>Effectiveness of the Corrective action taken for the non-conformances identified during the base assessment.</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>Revision to the system documents, if any.</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 layout_padding_2">
                        <div class="full">
                            <h3><b>MAINTENANCE OF CERTIFICATION</b></h3>
                        </div>
                        <div class="full">
                            <p>The certification is maintained for a period of 3 years under the following conditions:</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>Surveillance audits are conducted as scheduled to ensure continuance of certification and to maintain validity of certificate.</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>The quality system is maintained by the certified client and all the certified non-conformances raised during surveillance are closed <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; to the satisfaction of Varkly Global assessors within the time frame agreed.</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>The internal audit and the management reviews are conducted as scheduled and there are no issues pending.</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>The client shall maintain suitable records of customer complaints and keep the records of investigation and remedial actions taken <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; with respect to such complaints for verification by the Varkly Global assessors.</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>All outstanding dues to Varkly Global are paid.</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 layout_padding_2">
                        <div class="full">
                            <h3><b>CRITERIA FOR SUSPENSION, WITHDRAWAL, CANCELLATION</b></h3>
                        </div>
                        <div class="full">
                            <p>The following is the policy and procedure for suspending, withdrawing, or reducing the scope of certification and the subsequent actions by Varkly Global:</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 layout_padding_2">
                        <div class="full">
                            <h3><b>SUSPENSION</b></h3>
                        </div>
                        <div class="full">
                            <p>The certificate may be suspended for the following reasons:</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>Requested corrective actions are not performed within agreed time limits;</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>Improper use of the certificate of conformity or accreditation mark, e.g. misleading publication or advertisement;</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>The holder of the certificate neglects to inform Varkly Global about matters of vital importance for the certified management system.</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>Failure to settle outstanding dues due to Varkly Global. An official suspension of the certificate will be confirmed in writing to the certificate<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; holder. Varkly Global shall indicate the conditions under which the suspension will be removed (e.g., corrective actions to be taken). The accreditation<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; authority will be informed. At the end of the suspension period, Varkly Global will determine if the indicated conditions for re-issuing the certificate<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; have been fulfilled. On fulfillment, the suspension shall be removed by notifying the certificate holder that the certificate has been <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;reinstated.</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>Under suspension, the client's management system certification is temporarily invalid. Varkly Global has enforceable arrangements <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(F 7.03 Certification Service Agreement Cl.6 Last Para) with its clients to ensure that in case of suspension/Withdrawal the client refrains <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;from further promotion of its certification. Varkly Global shall make the suspended status of the certification publicly available and shall take <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;any other measures it deems appropriate.</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 layout_padding_2">
                        <div class="full">
                            <h3><b>WITHDRAWAL</b></h3>
                        </div>
                        <div class="full">
                            <p>The certificate may be withdrawn in the following cases:</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>If periodical audits reveal nonconformities of serious nature;</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>If the certificate holder fails to comply with the due settlement of his financial obligation despite several reminders with no response <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;from the client;</p>
                            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="fa fa-arrow-circle-right"> &nbsp;</span>If inadequate measures are taken by the certificate holder in case of suspension, and failure to resolve the issues that resulted in <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;the suspension within a time established by Varkly Global, this shall result in withdrawal or reduction of the scope of certification. The suspension <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;shall not exceed 6 months and may result in withdrawal or scope reduction.</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 layout_padding_2">
                        <div class="full">
                            <h3><b>CANCELLATION</b></h3>
                        </div>
                        <div class="full">
                            <p>The certificate will be cancelled if the certificate holder does not wish to prolong the agreement. Varkly Global will withdraw/cancel the certificate by informing the certificate holder in writing.</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12 layout_padding_2">
                        <div class="full">
                            <h3><b>REDUCING SCOPE OF CERTIFICATION</b></h3>
                        </div>
                        <div class="full">
                            <p>If the client requests it, or if during assessment it is found that the client does not have the indicated (scope) activity in existence, the scope will be reduced during any type of assessment.</p>
                            <p>Varkly Global shall reduce the client's scope of certification to exclude parts not meeting the requirements when the client has persistently or seriously failed to meet the certification requirements of those parts of the scope of certification. Any such reduction shall be in line with the requirements of the standard used for certification. Varkly Global’s decision on reducing the scope of certification shall be communicated to the client, in writing, through letter F 7.38.</p>
                            <p>The established criteria for suspension, withdrawal, cancellation and scope reduction shall be followed. Upon request by any party, Varkly Global shall correctly state the certification status of a client's management system as being suspended, withdrawn or reduced.</p>
                            <p>The Certificate will be withdrawn in its entirety if client or in multisite case the central office or any of the sites does not fulfil the necessary provision for the maintenance of the certification.</p>
                        </div>
                    </div>
                </div>
                
            </div>


        </div>
        <!-- end section -->

       
        <?php include './footerSource.php'; ?>
    </body>
</html>
