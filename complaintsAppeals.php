<!DOCTYPE html>
<html lang="en">
    <head>
        <?php include './headsource.php'; ?>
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
        <h1>Complaints & Appeals</h1>
        
        <!-- Table of Contents -->
        <div class="toc">
            <div class="toc-title">Contents</div>
            <ul class="toc-list">
                <li class="toc-item"><a href="#overview">1. Overview</a></li>
                <li class="toc-item"><a href="#complaint-process">2. Complaint Process</a></li>
                <li class="toc-item"><a href="#appeals-process">3. Appeals Process</a></li>
                <li class="toc-item"><a href="#confidentiality">4. Confidentiality</a></li>
                <li class="toc-item"><a href="#independency">5. Independency</a></li>
            </ul>
        </div>
        
        <!-- Overview Section -->
        <section id="overview" class="content-section">
            <h2>Overview</h2>
            <p>Complaints and appeals are managed as formal processes, ensuring fair, consistent, and timely handling. Each case is reviewed in a professional and objective manner, with outcomes communicated transparently.</p>
            
            <div class="info-box">
                <div class="info-box-title">Key Features</div>
                <ul class="feature-list">
                    <li class="feature-item">Consistent handling of complaints</li>
                    <li class="feature-item">Clear and transparent appeals route</li>
                    <li class="feature-item">Complaint response within 48 hours</li>
                    <li class="feature-item">Appeal decision within 60 days</li>
                    <li class="feature-item">Impartial review by the Technical Committee</li>
                </ul>
            </div>
        </section>
        
        <!-- Complaint Process Section -->
        <section id="complaint-process" class="content-section">
            <h2>Complaint Process</h2>
            
            <div class="process-section">
                <div class="process-step">
                    <div class="step-number">1.</div>
                    <div class="step-title">Submission</div>
                    <div class="step-description">
                        <p>Complaints may be submitted either verbally or in writing. Upon receipt, the Technical Committee formally acknowledges the complaint and initiates the review process.</p>
                        
                        <h4>Submission Methods</h4>
                        <ul class="feature-list">
                            <li class="feature-item">Verbal complaints accepted</li>
                            <li class="feature-item">Written complaints recommended</li>
                            <li class="feature-item">Complaint form available for download</li>
                        </ul>
                    </div>
                </div>
                
                <div class="process-step">
                    <div class="step-number">2.</div>
                    <div class="step-title">Analysis & Response</div>
                    <div class="step-description">
                        <p>We review the details and provide a written response, typically within 48 hours of receipt.</p>
                        
                        <h4>Response Timeline</h4>
                        <ul class="timeline-list">
                            <li class="timeline-item">
                                <span class="timeline-date">0-24 hours:</span>
                                Receipt acknowledged
                            </li>
                            <li class="timeline-item">
                                <span class="timeline-date">24-48 hours:</span>
                                Detailed response issued
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="process-step">
                    <div class="step-number">3.</div>
                    <div class="step-title">Resolution</div>
                    <div class="step-description">
                        <p>The organization works toward a fair and objective resolution and implements corrective actions when required, providing updates at appropriate stages of the process.</p>
                        
                        <h4>Resolution Actions</h4>
                        <ul class="feature-list">
                            <li class="feature-item">Corrective actions initiated where applicable</li>
                            <li class="feature-item">Status updates provided</li>
                            <li class="feature-item">Follow-up verification performed</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="content-grid">
                <div class="content-card">
                    <h3>Impartial Handling</h3>
                    <p>If a complaint cannot be resolved at the initial level, it is escalated to the Stakeholder Committee to ensure impartial handling and appropriate action.</p>
                </div>
                
                <div class="content-card">
                    <h3>Thorough Investigation</h3>
                    <p>For written complaints related to certified management systems, Varkly Global conducts an investigation to identify the underlying cause and determine appropriate action.</p>
                </div>
            </div>
        </section>
        
        <!-- Appeals Process Section -->
        <section id="appeals-process" class="content-section">
            <h2>Appeals Process</h2>
            
            <div class="process-section">
                <div class="process-step">
                    <div class="step-number">1.</div>
                    <div class="step-title">Submission of Appeal</div>
                    <div class="step-description">
                        <p>Submit the appeal in writing and include the relevant supporting documents along with the specific decision being appealed.</p>
                        
                        <h4>Required Documentation</h4>
                        <ul class="feature-list">
                            <li class="feature-item">Written appeal statement</li>
                            <li class="feature-item">Supporting documents and evidence</li>
                            <li class="feature-item">Clear reference to the decision being appealed</li>
                        </ul>
                    </div>
                </div>
                
                <div class="process-step">
                    <div class="step-number">2.</div>
                    <div class="step-title">Review by Technical Committee</div>
                    <div class="step-description">
                        <p>Our Technical Committee reviews the submitted documentation and evidence related to the appeal.</p>
                        
                        <div class="highlight-box">
                            <p><strong>Note:</strong> The Technical Committee reviews all appeals impartially.</p>
                        </div>
                    </div>
                </div>
                
                <div class="process-step">
                    <div class="step-number">3.</div>
                    <div class="step-title">Decision & Communication</div>
                    <div class="step-description">
                        <p>A written response is issued within 60 days, describing the outcome and any actions to be taken.</p>
                        
                        <h4>Decision Timeline</h4>
                        <ul class="timeline-list">
                            <li class="timeline-item">
                                <span class="timeline-date">Day 1-30:</span>
                                Review period
                            </li>
                            <li class="timeline-item">
                                <span class="timeline-date">Day 31-60:</span>
                                Decision finalization and communication
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Confidentiality Section -->
        <section id="confidentiality" class="content-section">
            <h2>Confidentiality</h2>
            
            <p>Confidentiality is maintained through signed commitments by personnel and procedures that require controlled distribution of records and secure, lockable storage for archiving.</p>
            
            <p>In addition to restricting circulation of auditee and certification unit documents, Varkly Global maintains confidentiality of information arising from any contact, visit, or audit. This information will not be disclosed to any third party except with the customer’s prior written consent or when required by the accreditation authority.</p>
            
            <div class="content-grid">
                <div class="content-card">
                    <h3>Personnel Commitments</h3>
                    <ul>
                        <li>Signed confidentiality agreements</li>
                        <li>Periodic confidentiality training</li>
                        <li>Strict access-control protocols</li>
                        <li>Secure document-handling procedures</li>
                    </ul>
                </div>
                
                <div class="content-card">
                    <h3>Information Protection</h3>
                    <ul>
                        <li>Controlled document distribution</li>
                        <li>Secure archiving facilities</li>
                        <li>Limited-circulation policies</li>
                        <li>Restrictions on third-party disclosure</li>
                    </ul>
                </div>
            </div>
        </section>
        
        <!-- Independency Section -->
        <section id="independency" class="content-section">
            <h2>Independency</h2>
            
            <p>Varkly Global does not outsource certification activities and remains fully responsible for decisions relating to granting, maintaining, extending, reducing, suspending, and withdrawing certifications.</p>
            
            <p>Varkly Global activities are not marketed or offered in any way that links them with organizations providing management system consultancy. The certification body takes action to correct inappropriate claims by any consultancy organization stating or implying that certification would be simpler, easier, faster, or less expensive if taken by Varkly Global. Varkly Global does not recognize any consultancy organization or consultant that makes such claims, including claims that certification would be simpler, easier, faster, or less expensive if a specified consultancy organization were used.</p>
            
            <div class="highlight-box">
                <p><strong>Independence Commitment:</strong> We maintain independence from consultancy organizations to ensure impartial certification decisions.</p>
            </div>
        </section>
        
        <!-- Contact Section -->
        <section class="content-section">
            <h2>Contact Information</h2>
            <p>For questions about complaints, appeals, or any certification-related concerns, please contact our team.</p>
            
            <div class="highlight-box">
                <p><strong>Need to file a complaint or appeal?</strong></p>
                <p>Download the appropriate forms and submit them to our team for prompt attention.</p>
                <p><a href="text/complaint_form.DOC" class="btn btn-primary">Download Complaint Form</a></p>
                <p><a href="#" class="btn btn-primary">Download Appeal Form</a></p>
            </div>
        </section>
        
        <!-- References -->
        <section class="content-section">
            <h2>References</h2>
            <ul class="feature-list">
                <li class="feature-item">ISO/IEC 17021-1:2015 - Conformity assessment</li>
                <li class="feature-item">Varkly Global Certification Service Agreement</li>
                <li class="feature-item">Technical Committee Operating Procedures</li>
            </ul>
        </section>
    </div>
</body>
</html>
<?php exit; ?>
                    <p>We follow a structured approach to ensure all complaints are handled fairly and efficiently</p>
                </div>
                
                <div class="row">
                    <div class="col-lg-6">
                        <div class="process-step">
                            <div class="step-number">1</div>
                            <div class="process-content">
                                <h4>Submission</h4>
                                <p>Complaints can be submitted verbally or in writing. Our Technical Committee will acknowledge receipt and begin the review process.</p>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-number">2</div>
                            <div class="process-content">
                                <h4>Analysis & Response</h4>
                                <p>We conduct a thorough analysis and provide a detailed response, typically within 48 hours of receipt.</p>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-number">3</div>
                            <div class="process-content">
                                <h4>Resolution</h4>
                                <p>We work towards a fair resolution, implementing corrective actions when necessary, with regular updates throughout the process.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="card-style">
                            <i class="fas fa-comment-dots"></i>
                            <h3 class="mb-4" style="color: var(--primary-color);">Submit a Complaint</h3>
                            <p>In the event of a complaint received against Varkly Global, our Technical Committee will perform a thorough analysis and respond to the complainant, outlining how we will address the issue.</p>
                            <p>We implement appropriate corrective actions within two months, which are approved by the approval committee and communicated to all relevant parties to prevent recurrence.</p>
                            <div class="mt-4">
                                <a href="text/complaint_form.DOC" class="btn-download">
                                    <i class="fas fa-download mr-2"></i> Download Complaint Form
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-5">
                    <div class="col-md-6 mb-4">
                        <div class="card-style h-100">
                            <i class="fas fa-shield-alt"></i>
                            <h4>Impartial Handling</h4>
                            <p>If a complaint cannot be resolved by Varkly Global, it is escalated to the Stakeholder Committee, which ensures impartial handling and appropriate action.</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card-style h-100">
                            <i class="fas fa-search"></i>
                            <h4>Thorough Investigation</h4>
                            <p>For written complaints regarding certified management systems, Varkly Global is committed to conducting a comprehensive investigation to identify and address the root cause.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Appeals Process -->
        <div class="section margin-top_50" style="background-color: #f9fbfe;">
            <div class="container">
                <div class="section-title">
                    <h2>Appeals <span>Process</span></h2>
                    <p>We ensure a fair and transparent appeals process for all certification decisions</p>
                </div>
                
                <div class="row align-items-center">
                    <div class="col-lg-6 order-lg-2 pl-lg-5">
                        <div class="process-step">
                            <div class="step-number">1</div>
                            <div class="process-content">
                                <h4>Submission of Appeal</h4>
                                <p>Submit your appeal in writing, including all relevant documentation and the specific decision you wish to appeal.</p>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-number">2</div>
                            <div class="process-content">
                                <h4>Review by Technical Committee</h4>
                                <p>Our Technical Committee conducts a thorough review of all documentation and evidence related to the appeal.</p>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-number">3</div>
                            <div class="process-content">
                                <h4>Decision & Communication</h4>
                                <p>You will receive a written response within 60 days, detailing our findings and any actions to be taken.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6 order-lg-1">
                        <div class="img-container">
                            <img src="images/appeals-process.jpg" alt="Appeals Process" class="img-fluid" onerror="this.src='https://img.freepik.com/free-vector/appeals-process-concept-illustration_114360-2832.jpg?w=740&t=st=1678901456~exp=1678902056~hmac=...';">
                        </div>
                    </div>
                </div>
                
                <div class="row mt-5">
                    <div class="col-md-12">
                        <div class="card-style">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h3 class="mb-3" style="color: var(--primary-color);">Need to File an Appeal?</h3>
                                    <p class="mb-0">If you wish to appeal a decision made by Varkly Global regarding certification, please ensure you provide all relevant documentation to support your case. Our Technical Committee will review your appeal thoroughly and respond within the stipulated timeframe.</p>
                                </div>
                                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                                    <a href="#" class="btn-download">
                                        <i class="fas fa-file-alt mr-2"></i> Download Appeal Form
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <!-- Confidentiality Section -->
        <div class="section margin-top_50" style="background-color: #f8fafd;">
            <div class="container">
                <div class="section-title text-left text-md-center">
                    <h2><span>Confidentiality</span></h2>
                    <p>Ensuring the highest level of information security and privacy</p>
                </div>
                
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="card-style">
                            <div class="row align-items-center">
                                <div class="col-lg-4 text-center mb-4 mb-lg-0">
                                    <i class="fas fa-lock" style="font-size: 80px; background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                                </div>
                                <div class="col-lg-8">
                                    <div class="process-step">
                                        <div class="process-content">
                                            <p>Confidentiality is committed and facilitated through signed commitments by personnel and procedures requiring limited controlled distribution of records and properly lockable facilities for archiving.</p>
                                            <p class="mb-0">In addition to the restriction of the circulation of documents of the auditee and the certifying unit, Varkly Global is committed to maintaining confidentiality of information arising from any contact, visit or audit. This information will not be disclosed to any third party except with the customer's prior written consent or when required by the accreditation authority.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <!-- Independency Section -->
        <div class="section margin-top_50">
            <div class="container">
                <div class="section-title text-left text-md-center">
                    <h2><span>Independency</span></h2>
                    <p></p>
                </div>
                
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="card-style">
                            <div class="row align-items-center">
                                <div class="col-lg-8 order-lg-1 order-2">
                                    <div class="process-step">
                                        <div class="process-content">
                                            <p>Varkly Global operates independently and does not outsource certification decision activities. The organization maintains full authority and responsibility for decisions concerning the granting, maintenance, extension, reduction, suspension, and withdrawal of certifications.</p>
                                            <p class="mb-0">Varkly Global ensures that its certification services are presented independently and are not linked, promoted, or packaged together with the services of management system consultancy organizations.

The certification body actively responds to and seeks to correct any false or misleading statements made by consultancy firms that suggest certification through Varkly Global would be easier, faster, simpler, or less costly.

Varkly Global neither recommends nor formally recognizes any consultancy organization or individual consultant that implies certification success or advantage is connected to using a specific consultancy provider.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 text-center mb-4 mb-lg-0 order-lg-2 order-1">
                                    <i class="fas fa-balance-scale" style="font-size: 80px; background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <?php include './footer.php'; ?>
    </body>
</html>
