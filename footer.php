<?php
// Reusable Footer Component for Varkly Website
?>
<!-- Footer Section -->
<footer class="footer-section">
    <div class="footer-container">
        <!-- Column 1: Brand & Social -->
        <div class="footer-column footer-brand-col">
            <h3 class="column-title">Varkly Global</h3>
            <p class="company-description">
                Independent Conformity Assessment &amp; Certification Body delivering competent, impartial audits and internationally recognized ISO certifications.
            </p>
            <div class="footer-social-links">
                <a href="#" class="social-link" aria-label="LinkedIn" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="#" class="social-link" aria-label="X" title="X"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="#" class="social-link" aria-label="Instagram" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
            </div>
        </div>

        <!-- Column 2: ISO Standards -->
        <div class="footer-column">
            <h3 class="column-title">ISO Standards</h3>
            <ul class="footer-nav-list">
                <li><a href="aboutISO.php">ISO 9001 (Quality)</a></li>
                <li><a href="aboutISO.php">ISO 14001 (Environment)</a></li>
                <li><a href="aboutISO.php">ISO 45001 (Health &amp; Safety)</a></li>
                <li><a href="aboutISO.php">Conformity Assessment</a></li>
                <li><a href="faq.php">Frequently Asked Questions (FAQ)</a></li>
            </ul>
        </div>

        <!-- Column 3: Quick Links -->
        <div class="footer-column">
            <h3 class="column-title">Quick Links</h3>
            <ul class="footer-nav-list">
                <li><a href="index.php">Home</a></li>
                <li><a href="aboutus.php">About Us</a></li>
                <li><a href="certificationProcess.php">Certification Roadmap</a></li>
                <li><a href="validation.php">Certificate Validation</a></li>
                <li><a href="complaintsAppeals.php">Complaints &amp; Appeals</a></li>
            </ul>
        </div>

        <!-- Column 4: Contact & Action -->
        <div class="footer-column footer-contact-col">
            <h3 class="column-title">Contact Info</h3>
            <div class="footer-contact-list">
                <div class="footer-contact-item">
                    <i class="fas fa-envelope footer-contact-icon"></i>
                    <a href="mailto:varklyglobal@gmail.com" class="footer-contact-text nowrap-email">varklyglobal@gmail.com</a>
                </div>
                <div class="footer-contact-item">
                    <i class="fas fa-phone footer-contact-icon"></i>
                    <a href="tel:8624942427" class="footer-contact-text">+91 8624942427</a>
                </div>
                <div class="footer-contact-item">
                    <i class="fas fa-location-dot footer-contact-icon"></i>
                    <span class="footer-contact-text">Office No.C3, Bldg – F, Suryoday Complex, Kalbhornagar, Chinchwad, Pune – 411019, MH, India</span>
                </div>
            </div>
            <a href="application.php" class="footer-apply-btn">
                <i class="fas fa-file-signature"></i> Apply for Certification
            </a>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="footer-bottom-content">
            <p>&copy; <?php echo date('Y'); ?> Varkly Global Private Limited. All Rights Reserved.</p>
            <div class="footer-bottom-links">
                <a href="policy.php">Privacy Policy</a>
                <a href="policy.php">Terms &amp; Conditions</a>
            </div>
        </div>
    </div>
</footer>

<!-- Footer Styles -->
<style>
    .footer-section {
        background: #060913;
        color: #ffffff;
        padding: 72px 0 28px;
        margin-top: 0;
        position: relative;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }

    .footer-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(255, 107, 0, 0.4), transparent);
    }

    .footer-container {
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 24px;
        display: grid;
        grid-template-columns: 1.35fr 1fr 1fr 1.55fr;
        gap: 38px;
        align-items: start;
    }

    .footer-column h3.column-title {
        color: #ffffff;
        font-size: 16px;
        font-weight: 750;
        margin-bottom: 22px;
        font-family: 'Inter', 'Poppins', sans-serif;
        position: relative;
        padding-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }

    .footer-column h3.column-title::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 36px;
        height: 3px;
        background: linear-gradient(90deg, #FF6B00, #FFA800);
        border-radius: 2px;
    }

    .footer-column p.company-description {
        color: #94a3b8;
        line-height: 1.7;
        margin-bottom: 20px;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
    }

    /* Navigation Lists (Cols 2 & 3) */
    .footer-nav-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-nav-list li {
        margin-bottom: 12px;
    }

    .footer-nav-list li a {
        color: #94a3b8;
        text-decoration: none;
        font-family: 'Inter', sans-serif;
        font-size: 14.5px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.25s ease;
    }

    .footer-nav-list li a::before {
        content: '›';
        color: #FF6B00;
        font-size: 18px;
        font-weight: 700;
        line-height: 1;
        transition: transform 0.25s ease;
    }

    .footer-nav-list li a:hover {
        color: #ffffff;
        transform: translateX(4px);
    }

    .footer-nav-list li a:hover::before {
        transform: translateX(2px);
        color: #FFA800;
    }

    /* Contact List (Col 4) */
    .footer-contact-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-bottom: 22px;
    }

    .footer-contact-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 14px;
        color: #94a3b8;
        line-height: 1.55;
    }

    .footer-contact-icon {
        color: #FF6B00;
        font-size: 15px;
        margin-top: 3px;
        flex-shrink: 0;
        width: 18px;
        text-align: center;
    }

    .footer-contact-text {
        color: #cbd5e1;
        text-decoration: none;
        transition: color 0.25s ease;
    }

    .nowrap-email {
        white-space: nowrap;
        font-weight: 500;
    }

    .footer-contact-text:hover {
        color: #FF8C00;
    }

    /* Apply Button in Col 4 */
    .footer-apply-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        background: linear-gradient(135deg, #FF6B00 0%, #FF8C00 100%);
        color: #ffffff !important;
        padding: 12px 22px;
        border-radius: 50px;
        font-size: 13.5px;
        font-weight: 700;
        letter-spacing: 0.3px;
        text-decoration: none;
        box-shadow: 0 4px 18px rgba(255, 107, 0, 0.35);
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.15);
        width: 100%;
        max-width: 270px;
        text-align: center;
    }

    .footer-apply-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(255, 107, 0, 0.55);
        background: linear-gradient(135deg, #FF7A1A 0%, #FF991A 100%);
    }

    /* Social Links in Col 1 */
    .footer-social-links {
        display: flex;
        gap: 10px;
        margin-top: 18px;
    }

    .footer-social-links .social-link {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 50%;
        color: #94a3b8;
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 15px;
    }

    .footer-social-links .social-link:hover {
        color: #ffffff;
        background: linear-gradient(135deg, #FF6B00, #FF8C00);
        border-color: #FF6B00;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(255, 107, 0, 0.4);
    }

    /* Footer Bottom */
    .footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        margin-top: 50px;
        padding-top: 24px;
    }

    .footer-bottom-content {
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .footer-bottom p {
        color: #64748b;
        margin: 0;
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
    }

    .footer-bottom-links {
        display: flex;
        gap: 24px;
    }

    .footer-bottom-links a {
        color: #64748b;
        text-decoration: none;
        transition: color 0.25s ease;
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
        position: relative;
    }

    .footer-bottom-links a::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 1px;
        background: #FF6B00;
        transition: width 0.25s ease;
    }

    .footer-bottom-links a:hover {
        color: #FF8C00;
    }

    .footer-bottom-links a:hover::after {
        width: 100%;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .footer-container {
            grid-template-columns: 1fr 1fr;
            gap: 36px;
        }
    }

    @media (max-width: 600px) {
        .footer-section {
            padding: 50px 0 24px;
        }

        .footer-container {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .footer-bottom-content {
            flex-direction: column;
            text-align: center;
        }

        .footer-bottom-links {
            justify-content: center;
        }

        .footer-apply-btn {
            max-width: 100%;
        }
    }
</style>
