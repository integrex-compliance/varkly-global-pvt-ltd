<!DOCTYPE html>
<html lang="en">
<head>
    <?php include './headsource.php'; ?>
    <title>Frequently Asked Questions - Varkly Global</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --accent-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --dark-bg: #1a1f2e;
            --card-bg: rgba(255, 255, 255, 0.12);
            --card-hover: rgba(255, 255, 255, 0.18);
            --text-primary: #ffffff;
            --text-secondary: #e2e8f0;
            --text-muted: #a0aec0;
            --accent-color: #4299e1;
            --accent-hover: #3182ce;
            --border-color: rgba(255, 255, 255, 0.15);
            --transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            --shadow-sm: 0 2px 10px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 20px rgba(0, 0, 0, 0.15);
            --shadow-lg: 0 8px 30px rgba(0, 0, 0, 0.25);
            --shadow-xl: 0 15px 50px rgba(0, 0, 0, 0.3);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--dark-bg);
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(66, 153, 225, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 50%, rgba(49, 130, 206, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 50% 100%, rgba(118, 75, 162, 0.08) 0%, transparent 50%);
            pointer-events: none;
            z-index: 1;
        }

        .faq-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 100px 20px 80px;
            position: relative;
            z-index: 2;
        }

        .page-header {
            text-align: center;
            margin-bottom: 60px;
            animation: fadeInDown 0.8s ease;
        }

        .page-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -1px;
        }

        .page-subtitle {
            color: var(--text-muted);
            font-size: 1.2rem;
            font-weight: 400;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Search Section */
        .search-section {
            margin-bottom: 50px;
            animation: fadeInUp 0.8s ease 0.2s both;
        }

        .search-container {
            max-width: 600px;
            margin: 0 auto;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 18px 60px 18px 25px;
            background: var(--card-bg);
            border: 2px solid var(--border-color);
            border-radius: 50px;
            color: var(--text-primary);
            font-size: 16px;
            font-weight: 500;
            transition: var(--transition);
            backdrop-filter: blur(10px);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--accent-color);
            background: var(--card-hover);
            box-shadow: 0 0 0 4px rgba(66, 153, 225, 0.15);
        }

        .search-input::placeholder {
            color: var(--text-muted);
        }

        .search-icon {
            position: absolute;
            right: 25px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent-color);
            font-size: 18px;
            pointer-events: none;
        }

        .search-results {
            margin-top: 15px;
            text-align: center;
            color: var(--text-muted);
            font-size: 14px;
            min-height: 20px;
        }

        .no-results {
            color: #f87171;
        }

        /* Category Pills */
        .category-pills {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 40px;
            animation: fadeInUp 0.8s ease 0.4s both;
        }

        .category-pill {
            padding: 10px 20px;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 25px;
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: var(--transition);
            backdrop-filter: blur(10px);
            cursor: pointer;
        }

        .category-pill:hover,
        .category-pill.active {
            background: var(--accent-color);
            color: white;
            border-color: var(--accent-color);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* FAQ Sections */
        .faq-section {
            margin-bottom: 50px;
            animation: fadeInUp 0.8s ease 0.6s both;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 30px;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border-color);
            margin-left: 20px;
        }

        .section-title i {
            font-size: 1.5rem;
            color: var(--accent-color);
            background: var(--card-bg);
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-color);
        }

        .faq-item {
            background: var(--card-bg);
            border-radius: 16px;
            margin-bottom: 20px;
            overflow: hidden;
            border: 1px solid var(--border-color);
            transition: var(--transition);
            backdrop-filter: blur(10px);
            position: relative;
        }

        .faq-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--accent-gradient);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .faq-item:hover {
            background: var(--card-hover);
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(66, 153, 225, 0.3);
        }

        .faq-item:hover::before {
            opacity: 1;
        }

        .faq-item.active {
            background: var(--card-hover);
            border-color: var(--accent-color);
        }

        .faq-item.active::before {
            opacity: 1;
        }

        .faq-question {
            padding: 25px 30px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            font-size: 1.1rem;
            transition: var(--transition);
            line-height: 1.5;
        }

        .faq-question:hover {
            color: var(--accent-color);
        }

        .faq-icon {
            transition: transform 0.4s ease;
            color: var(--accent-color);
            font-size: 1.2rem;
            flex-shrink: 0;
            margin-left: 20px;
        }

        .faq-item.active .faq-icon {
            transform: rotate(180deg);
        }

        .faq-answer {
            padding: 0 30px;
            max-height: 0;
            overflow: hidden;
            transition: all 0.4s ease;
            color: var(--text-muted);
            line-height: 1.8;
            font-size: 1rem;
        }

        .faq-item.active .faq-answer {
            padding: 0 30px 25px 30px;
            max-height: 1500px;
        }

        .faq-answer p {
            margin-bottom: 12px;
        }

        .faq-answer p:last-child {
            margin-bottom: 0;
        }

        .faq-answer ul, .faq-answer ol {
            padding-left: 22px;
            margin: 10px 0 14px;
        }

        .faq-answer li {
            margin-bottom: 8px;
            line-height: 1.6;
        }

        .faq-answer strong {
            color: #ffffff;
        }

        .highlight {
            background: rgba(66, 153, 225, 0.2);
            padding: 2px 4px;
            border-radius: 4px;
            color: var(--accent-color);
        }

        /* Back to Home */
        .back-to-home {
            text-align: center;
            margin-top: 60px;
            animation: fadeInUp 0.8s ease 0.8s both;
        }

        .back-to-home a {
            color: var(--text-primary);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 15px 30px;
            background: var(--card-bg);
            border: 2px solid var(--border-color);
            border-radius: 12px;
            transition: var(--transition);
            backdrop-filter: blur(10px);
            font-size: 16px;
        }

        .back-to-home a:hover {
            background: var(--accent-color);
            color: var(--dark-bg);
            border-color: var(--accent-color);
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        /* Animations */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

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

        /* Responsive */
        @media (max-width: 768px) {
            .faq-container {
                padding: 80px 15px 60px;
            }
            
            .page-title {
                font-size: 2.5rem;
            }
            
            .page-subtitle {
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 1.5rem;
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .section-title::after {
                display: none;
            }
            
            .section-title i {
                width: 45px;
                height: 45px;
            }
            
            .faq-question {
                padding: 20px 25px;
                font-size: 1rem;
            }
            
            .search-input {
                padding: 15px 50px 15px 20px;
                font-size: 15px;
            }
        }

        /* Footer specific styles for FAQ page */
        .footer-box {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
            color: #ffffff !important;
            position: relative !important;
            overflow: hidden !important;
            padding: 60px 0 0 !important;
            font-family: 'Inter', sans-serif !important;
        }

        .footer_blog {
            background: transparent !important;
            padding: 0 !important;
            height: 100% !important;
            transition: all 0.3s ease !important;
            margin-bottom: 30px !important;
        }

        .footer_blog h3 {
            color: white !important;
            font-size: 18px !important;
            font-weight: 600 !important;
            margin: 0 0 25px 0 !important;
            padding: 0 0 10px 0 !important;
            position: relative !important;
            text-transform: uppercase !important;
            letter-spacing: 1px !important;
            font-family: 'Inter', sans-serif !important;
            border: none !important;
        }

        .footer_blog h3::after {
            content: '' !important;
            position: absolute !important;
            left: 0 !important;
            bottom: 0 !important;
            width: 40px !important;
            height: 2px !important;
            background: #3b82f6 !important;
        }

        .footer-links {
            list-style: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .footer-links li {
            margin-bottom: 12px !important;
        }

        .footer-links a {
            color: #94a3b8 !important;
            text-decoration: none !important;
            transition: all 0.3s ease !important;
            display: block !important;
            padding: 4px 0 !important;
            position: relative !important;
            font-size: 14px !important;
        }

        .footer-links a:hover {
            color: #ffffff !important;
            transform: translateX(5px) !important;
        }

        .social-links {
            display: flex !important;
            gap: 15px !important;
            margin-top: 20px !important;
        }

        .social-link {
            display: flex !important;
            align-items: center !important;
            color: #cbd5e1 !important;
            text-decoration: none !important;
            transition: all 0.3s ease !important;
            margin-bottom: 12px !important;
        }

        .social-link i {
            color: #3b82f6 !important;
            margin-right: 12px !important;
            font-size: 18px !important;
            transition: all 0.3s ease !important;
        }

        .social-link:hover {
            background: transparent !important;
            transform: translateX(5px) !important;
        }

        .footer-bottom {
            background: rgba(0, 0, 0, 0.3) !important;
            padding: 20px 0 !important;
            margin-top: 50px !important;
            font-size: 14px !important;
            color: #94a3b8 !important;
            border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
            text-align: center !important;
        }

        .crp {
            color: #94a3b8 !important;
            font-size: 0.9rem !important;
            margin: 0 !important;
            text-align: center !important;
            font-weight: 400 !important;
            line-height: 1.7 !important;
            font-family: 'Inter', sans-serif !important;
        }

        #scroll-to-top {
            position: fixed !important;
            bottom: 30px !important;
            right: 30px !important;
            width: 50px !important;
            height: 50px !important;
            background: #3b82f6 !important;
            color: white !important;
            border-radius: 50% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-decoration: none !important;
            opacity: 0 !important;
            visibility: hidden !important;
            transition: all 0.3s ease !important;
            z-index: 999 !important;
            box-shadow: 0 5px 20px rgba(59, 130, 246, 0.3) !important;
            border: none !important;
            cursor: pointer !important;
        }

        #scroll-to-top.show {
            opacity: 1 !important;
            visibility: visible !important;
        }

        #scroll-to-top:hover {
            background: #2563eb !important;
            transform: translateY(-5px) !important;
        }
    </style>
</head>
<body>
    <?php include './headerSource.php'; ?>
    <div class="faq-container">
        <div class="page-header">
            <h1 class="page-title">Frequently Asked Questions</h1>
            <p class="page-subtitle">Find answers to common questions about ISO certification and services</p>
        </div>

        <!-- Search Section -->
        <div class="search-section">
            <div class="search-container">
                <input type="text" class="search-input" id="searchInput" placeholder="Search for questions...">
                <i class="fas fa-search search-icon"></i>
            </div>
            <div class="search-results" id="searchResults"></div>
        </div>

        <!-- Category Pills -->
        <div class="category-pills">
            <button class="category-pill active" data-category="all">All Categories</button>
            <button class="category-pill" data-category="iso">ISO Certification</button>
            <button class="category-pill" data-category="certification">Certification Process</button>
            <button class="category-pill" data-category="audit">Audit & Assessment</button>
            <button class="category-pill" data-category="general">General</button>
        </div>

        <!-- ISO Certification FAQs -->
        <div class="faq-section" data-section="iso">
            <h2 class="section-title">
                <i class="fas fa-globe"></i>
                ISO Certification
            </h2>
            
            <div class="faq-item" data-category="iso">
                <div class="faq-question">
                    <span>What is ISO and what is ISO certification?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p><strong>ISO</strong> stands for the <strong>International Organization for Standardization</strong>, an independent, non-governmental international organization that develops worldwide standards for quality, safety, security, and efficiency across businesses and industries.</p>
                    <p><strong>ISO certification</strong> is an official seal of approval from an accredited third-party certification body certifying that an organization conforms to one of the published international ISO standards (such as ISO 9001, ISO 14001, or ISO 27001). It validates that your management systems and operational workflows adhere to globally recognized benchmarks, giving customers and business partners confidence in your reliability.</p>
                </div>
            </div>

            <div class="faq-item" data-category="iso">
                <div class="faq-question">
                    <span>What are the key benefits of getting ISO certified?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Achieving ISO certification provides tangible strategic, operational, and commercial advantages:</p>
                    <ul>
                        <li><strong>Enhanced Credibility & Brand Trust:</strong> Builds international reputation, instilling strong confidence among clients, partners, and financial institutions.</li>
                        <li><strong>Eligibility for Tenders & Corporate Bids:</strong> Enables eligibility for government contracts, global supply chains, and tenders that strictly mandate ISO compliance.</li>
                        <li><strong>Operational Efficiency & Cost Reduction:</strong> Identifies bottlenecks, streamlines workflows, eliminates process redundancies, and reduces operational waste and error rates.</li>
                        <li><strong>Improved Customer Satisfaction:</strong> Establishes consistent quality benchmarks, resulting in fewer customer complaints and higher client retention.</li>
                        <li><strong>Proactive Risk Management:</strong> Helps organizations systematically detect, evaluate, and mitigate regulatory, legal, and operational risks.</li>
                        <li><strong>Global Market Access:</strong> Breaks geographical barriers, facilitating trade with international clients who require standardized quality protocols.</li>
                    </ul>
                </div>
            </div>

            <div class="faq-item" data-category="iso">
                <div class="faq-question">
                    <span>How much does it cost to get an ISO certificate?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>The cost of obtaining an ISO certificate is not a flat or fixed fee. Instead, it is calculated transparently based on key factors specific to your organization:</p>
                    <ul>
                        <li><strong>Organization Size & Headcount:</strong> The total number of employees, working shifts, and personnel involved in the certified processes.</li>
                        <li><strong>Scope of Certification:</strong> The breadth of services, product categories, business units, and operational functions included under the certificate.</li>
                        <li><strong>Number of Sites / Locations:</strong> Whether the certification covers a single facility or multi-site branch locations requiring separate audits.</li>
                        <li><strong>Complexity of Operations & Risk Category:</strong> High-risk or heavily regulated industries (such as healthcare, aerospace, food, or chemical sectors) require specialized audit days compared to standard office services.</li>
                        <li><strong>Selected ISO Standard(s):</strong> Single standard certification (e.g., ISO 9001) versus an Integrated Management System (IMS combining ISO 9001, ISO 14001, and ISO 45001).</li>
                        <li><strong>Accreditation & Audit Mandays:</strong> The number of auditor days required by international accreditation bodies (such as IAF members) to conduct Stage 1, Stage 2, and annual surveillance audits.</li>
                    </ul>
                    <p>Contact our team today to get a customized, transparent quotation tailored precisely to your organization's scope and size.</p>
                </div>
            </div>

            <div class="faq-item" data-category="iso">
                <div class="faq-question">
                    <span>Which ISO standards are most popular and which one is right for my business?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>The choice of ISO standard depends on your industry, operational requirements, and organizational goals:</p>
                    <ul>
                        <li><strong>ISO 9001 (Quality Management System - QMS):</strong> The world's most widely adopted standard across all sectors to ensure consistent service and product quality.</li>
                        <li><strong>ISO 14001 (Environmental Management System - EMS):</strong> For companies aiming to minimize their environmental footprint, reduce waste, and comply with environmental laws.</li>
                        <li><strong>ISO 45001 (Occupational Health & Safety - OHSMS):</strong> Focuses on workplace safety, minimizing workplace injury risks, and safeguarding employee health.</li>
                        <li><strong>ISO 27001 (Information Security Management System - ISMS):</strong> Essential for IT, fintech, SaaS, BPOs, and organizations handling sensitive proprietary or client data.</li>
                        <li><strong>ISO 22000 (Food Safety Management System - FSMS):</strong> Designed for organizations throughout the food manufacturing, processing, packaging, and distribution chain.</li>
                    </ul>
                    <p>Our advisors can evaluate your business operations and recommend the ideal certification roadmap.</p>
                </div>
            </div>

            <div class="faq-item" data-category="iso">
                <div class="faq-question">
                    <span>Who is eligible to apply for ISO certification?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Any organization, regardless of its size, age, industry, or turnover, is eligible to apply for ISO certification. Startups, micro and small enterprises (MSMEs), mid-sized companies, non-profit institutions, and multinational corporations are all eligible.</p>
                    <p>The primary prerequisite is that your organization must establish documented operational procedures, implement standard management practices according to the chosen standard, and maintain demonstrable records of active operations.</p>
                </div>
            </div>

            <div class="faq-item" data-category="iso">
                <div class="faq-question">
                    <span>Can we get certified for multiple ISO standards together (Integrated Management System - IMS)?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p><strong>Yes, absolutely.</strong> Organizations commonly implement an <strong>Integrated Management System (IMS)</strong> that combines two or more standards—most frequently ISO 9001 (Quality), ISO 14001 (Environment), and ISO 45001 (Occupational Health & Safety).</p>
                    <p>Because modern ISO standards are structured under the universal Annex SL framework, they share identical core clauses (such as Leadership, Planning, Support, and Continual Improvement). Integrating them reduces duplicate paperwork, allows combined audits, lowers auditor mandays, and significantly cuts certification costs.</p>
                </div>
            </div>
        </div>

        <!-- Certification Process FAQs -->
        <div class="faq-section" data-section="certification">
            <h2 class="section-title">
                <i class="fas fa-certificate"></i>
                Certification Process
            </h2>
            
            <div class="faq-item" data-category="certification">
                <div class="faq-question">
                    <span>What is the complete step-by-step process for obtaining ISO certification?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>The ISO certification journey follows a structured 7-step process:</p>
                    <ol>
                        <li><strong>Application & Scope Definition:</strong> Submit company details, specify the certification scope, and receive a formal quotation.</li>
                        <li><strong>Gap Analysis:</strong> Compare your existing operating procedures against the clauses and requirements of the target standard.</li>
                        <li><strong>Documentation & Implementation:</strong> Formulate quality policies, standard operating procedures (SOPs), manuals, and embed them into daily operations.</li>
                        <li><strong>Internal Audit & Management Review:</strong> Conduct an internal audit to detect any compliance gaps and review system performance with leadership.</li>
                        <li><strong>Stage 1 Audit (Readiness & Documentation Review):</strong> External auditor reviews your documentation, readiness, and scope applicability.</li>
                        <li><strong>Stage 2 Audit (On-Site Certification Assessment):</strong> Auditor assesses actual implementation, staff awareness, and operational compliance.</li>
                        <li><strong>Certificate Issuance & Annual Surveillance:</strong> Upon recommendation and verification of any necessary corrective actions, the official ISO certificate is granted.</li>
                    </ol>
                </div>
            </div>

            <div class="faq-item" data-category="certification">
                <div class="faq-question">
                    <span>How long does the ISO certification process typically take?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>The complete ISO certification lifecycle typically takes between <strong>30 to 90 days</strong>, depending on:</p>
                    <ul>
                        <li>Your organization’s readiness and maturity of existing processes.</li>
                        <li>Total workforce size and the number of operational sites to be audited.</li>
                        <li>The complexity of products, services, and regulatory requirements.</li>
                        <li>How promptly internal corrective actions are resolved following internal and Stage 1 audits.</li>
                    </ul>
                    <p>For businesses with existing structured documentation, accelerated audit schedules can be arranged.</p>
                </div>
            </div>

            <div class="faq-item" data-category="certification">
                <div class="faq-question">
                    <span>Which documents and records are required for ISO certification?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>While modern ISO standards emphasize practical implementation over paperwork, core required documentation includes:</p>
                    <ul>
                        <li>Company incorporation / registration proof, business profile, and organizational chart.</li>
                        <li>Quality / Environmental / Information Security Policy and measurable objectives.</li>
                        <li>Certification Scope document detailing business activities and site boundaries.</li>
                        <li>Standard Operating Procedures (SOPs), work instructions, process flowcharts, and risk assessment registers.</li>
                        <li>Internal audit reports, non-conformity corrective action records, and Management Review Meeting (MRM) minutes.</li>
                        <li>Statutory, regulatory, and legal compliance licenses and certificates relevant to your business sector.</li>
                    </ul>
                </div>
            </div>

            <div class="faq-item" data-category="certification">
                <div class="faq-question">
                    <span>What is the difference between Stage 1 and Stage 2 certification audits?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p><strong>Stage 1 Audit (Readiness Review):</strong> The auditor examines your management system documentation, verifies your certification scope, checks internal audit & MRM records, and confirms whether your organization is prepared for the main audit.</p>
                    <p><strong>Stage 2 Audit (Certification Assessment):</strong> The auditor evaluates practical implementation on-site (or remotely, where allowed), interviews staff, samples records, and inspects operational processes to verify full conformance to the ISO standard.</p>
                </div>
            </div>
        </div>

        <!-- Audit & Compliance FAQs -->
        <div class="faq-section" data-section="audit">
            <h2 class="section-title">
                <i class="fas fa-clipboard-check"></i>
                Audit & Assessment
            </h2>
            
            <div class="faq-item" data-category="audit">
                <div class="faq-question">
                    <span>How should an organization prepare for an ISO audit?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Preparing for an audit ensures a smooth evaluation process:</p>
                    <ul>
                        <li>Review all standard operating procedures and verify that records are up to date.</li>
                        <li>Ensure at least one full cycle of internal audits and a Management Review Meeting (MRM) have been executed.</li>
                        <li>Brief team members and process owners about the audit schedule, objectives, and standard requirements.</li>
                        <li>Arrange a quiet workspace and appoint guides / process coordinators for the audit team.</li>
                    </ul>
                </div>
            </div>

            <div class="faq-item" data-category="audit">
                <div class="faq-question">
                    <span>What happens if non-conformities (NCs) are found during an ISO audit?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Non-conformities (NCs) are deviations where a practice does not fully meet standard clauses or your own internal procedures. Finding an NC is standard in audits and is treated as an avenue for continuous improvement:</p>
                    <ul>
                        <li><strong>Minor Non-Conformity:</strong> A slight inconsistency that does not cause systemic failure. You are typically given 30 to 60 days to submit a Root Cause Analysis and Corrective Action Plan (CAP) along with proof of correction.</li>
                        <li><strong>Major Non-Conformity:</strong> An absence or total breakdown of a mandatory requirement. The auditor provides guidance, and a follow-up assessment is scheduled after corrective measures are implemented.</li>
                    </ul>
                    <p>Upon verification and approval of corrective actions by the lead auditor, your recommendation for certificate issuance proceeds smoothly.</p>
                </div>
            </div>

            <div class="faq-item" data-category="audit">
                <div class="faq-question">
                    <span>How often are surveillance audits conducted?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Surveillance audits are conducted annually during the 3-year certification cycle:</p>
                    <ul>
                        <li><strong>Surveillance 1:</strong> Conducted within 12 months of initial certification.</li>
                        <li><strong>Surveillance 2:</strong> Conducted within 24 months of initial certification.</li>
                        <li><strong>Recertification:</strong> Conducted prior to the 3-year certificate expiry to renew the certificate.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- General FAQs -->
        <div class="faq-section" data-section="general">
            <h2 class="section-title">
                <i class="fas fa-info-circle"></i>
                General Information
            </h2>
            
            <div class="faq-item" data-category="general">
                <div class="faq-question">
                    <span>Can our company use the ISO logo and certification mark after certification?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Yes, once your organization is successfully certified, you will receive accredited certification marks along with comprehensive Logo Usage Guidelines:</p>
                    <ul>
                        <li><strong>Permitted Uses:</strong> You can prominently display the certification mark on your official website, marketing brochures, company stationery, email footers, letterheads, social media, and exhibition booths.</li>
                        <li><strong>Important Restriction:</strong> Under international accreditation rules, ISO certification marks cannot be stamped directly onto physical retail products or packaging in a manner that implies the product itself has been lab-tested or certified. Instead, statements such as <em>"Manufactured under an ISO 9001 certified quality management system"</em> may be used.</li>
                    </ul>
                </div>
            </div>

            <div class="faq-item" data-category="general">
                <div class="faq-question">
                    <span>What is the validity period of an ISO certificate?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>An ISO certificate is valid for <strong>3 years</strong> from the date of issue, provided the organization successfully clears mandatory annual surveillance audits in Year 1 and Year 2. A recertification audit is conducted at the end of the 3-year cycle to issue a renewed certificate.</p>
                </div>
            </div>

            <div class="faq-item" data-category="general">
                <div class="faq-question">
                    <span>How do I update company details or extend the scope of our ISO certificate?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>If your company changes its legal name, office address, or wishes to expand its certified business scope to cover new products or services, you can submit an Information Updation / Scope Extension request. Our technical team reviews the modifications and conducts a scope extension audit (often aligned with your next scheduled surveillance audit) to issue an updated certificate.</p>
                </div>
            </div>
        </div>

        <div class="back-to-home">
            <a href="index.php">
                <i class="fas fa-arrow-left"></i>
                Back to Home
            </a>
        </div>
    </div>

    <?php include './footerSource.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const faqItems = document.querySelectorAll('.faq-item');
            const searchInput = document.getElementById('searchInput');
            const searchResults = document.getElementById('searchResults');
            const categoryPills = document.querySelectorAll('.category-pill');
            const faqSections = document.querySelectorAll('.faq-section');
            
            // FAQ Accordion functionality
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                
                question.addEventListener('click', () => {
                    // Close other items
                    faqItems.forEach(otherItem => {
                        if (otherItem !== item && otherItem.classList.contains('active')) {
                            otherItem.classList.remove('active');
                        }
                    });
                    
                    // Toggle current item
                    item.classList.toggle('active');
                });
            });
            
            // Category filtering
            categoryPills.forEach(pill => {
                pill.addEventListener('click', () => {
                    // Update active pill
                    categoryPills.forEach(p => p.classList.remove('active'));
                    pill.classList.add('active');
                    
                    const category = pill.dataset.category;
                    filterByCategory(category);
                });
            });
            
            function filterByCategory(category) {
                let visibleCount = 0;
                
                faqSections.forEach(section => {
                    const sectionItems = section.querySelectorAll('.faq-item');
                    let sectionHasVisibleItems = false;
                    
                    sectionItems.forEach(item => {
                        const itemCategory = item.dataset.category;
                        if (category === 'all' || itemCategory === category) {
                            item.style.display = 'block';
                            sectionHasVisibleItems = true;
                            visibleCount++;
                        } else {
                            item.style.display = 'none';
                        }
                    });
                    
                    // Show/hide section based on whether it has visible items
                    section.style.display = sectionHasVisibleItems ? 'block' : 'none';
                });
                
                // Update search results
                if (category === 'all') {
                    searchResults.textContent = '';
                } else {
                    searchResults.textContent = `Showing ${visibleCount} questions in ${getCategoryName(category)}`;
                    searchResults.classList.remove('no-results');
                }
            }
            
            // Search functionality
            let searchTimeout;
            searchInput.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                const searchTerm = e.target.value.toLowerCase().trim();
                
                searchTimeout = setTimeout(() => {
                    performSearch(searchTerm);
                }, 300);
            });
            
            // Clear search when clicking on category pills
            categoryPills.forEach(pill => {
                pill.addEventListener('click', () => {
                    searchInput.value = '';
                    faqItems.forEach(item => {
                        const questionSpan = item.querySelector('.faq-question span');
                        if (questionSpan && questionSpan.hasAttribute('data-original')) {
                            questionSpan.innerHTML = questionSpan.getAttribute('data-original');
                        }
                    });
                });
            });
            
            function performSearch(searchTerm) {
                if (!searchTerm) {
                    // Reset to show all items
                    faqItems.forEach(item => {
                        item.style.display = 'block';
                        removeHighlight(item);
                    });
                    faqSections.forEach(section => {
                        section.style.display = 'block';
                    });
                    searchResults.textContent = '';
                    return;
                }
                
                let matchCount = 0;
                const sectionsToShow = new Set();
                const searchTerms = searchTerm.split(' ').filter(t => t.trim().length > 0);
                
                faqItems.forEach(item => {
                    const questionSpan = item.querySelector('.faq-question span');
                    if (!questionSpan.hasAttribute('data-original')) {
                        questionSpan.setAttribute('data-original', questionSpan.textContent);
                    }
                    const originalQuestion = questionSpan.getAttribute('data-original');
                    const questionText = originalQuestion.toLowerCase();
                    const answerText = item.querySelector('.faq-answer').textContent.toLowerCase();
                    
                    const isMatch = searchTerms.some(term => questionText.includes(term) || answerText.includes(term));
                    
                    if (isMatch) {
                        item.style.display = 'block';
                        highlightText(item, searchTerms);
                        matchCount++;
                        sectionsToShow.add(item.closest('.faq-section'));
                    } else {
                        item.style.display = 'none';
                        removeHighlight(item);
                    }
                });
                
                // Show only sections with matching items
                faqSections.forEach(section => {
                    if (sectionsToShow.has(section)) {
                        section.style.display = 'block';
                    } else {
                        section.style.display = 'none';
                    }
                });
                
                // Update search results
                if (matchCount > 0) {
                    searchResults.textContent = `Found ${matchCount} question${matchCount !== 1 ? 's' : ''} matching "${searchTerm}"`;
                    searchResults.classList.remove('no-results');
                } else {
                    searchResults.textContent = `No questions found matching "${searchTerm}"`;
                    searchResults.classList.add('no-results');
                }
            }
            
            function highlightText(item, searchTerms) {
                const questionSpan = item.querySelector('.faq-question span');
                if (!questionSpan.hasAttribute('data-original')) {
                    questionSpan.setAttribute('data-original', questionSpan.textContent);
                }
                let highlightedQuestion = questionSpan.getAttribute('data-original');
                
                searchTerms.forEach(term => {
                    if (term.length > 2) {
                        const escapedTerm = term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                        const regex = new RegExp(`(${escapedTerm})`, 'gi');
                        highlightedQuestion = highlightedQuestion.replace(regex, '<span class="highlight">$1</span>');
                    }
                });
                questionSpan.innerHTML = highlightedQuestion;
            }
            
            function removeHighlight(item) {
                const questionSpan = item.querySelector('.faq-question span');
                if (questionSpan && questionSpan.hasAttribute('data-original')) {
                    questionSpan.innerHTML = questionSpan.getAttribute('data-original');
                }
            }
            
            function getCategoryName(category) {
                const names = {
                    'certification': 'Certification Process',
                    'iso': 'ISO Certification',
                    'audit': 'Audit & Compliance',
                    'general': 'General Information'
                };
                return names[category] || category;
            }
            
            // Initialize with "All Categories" selected
            filterByCategory('all');
        });
    </script>
</body>
</html>
