<?php
// Reusable Footer Component for Varkly Global Website
?>
<!-- Footer Section -->
<footer class="footer-section">
    <div class="footer-container">
        <div class="footer-column footer-brand-col">
            <div class="footer-logo">
                <a href="index.php" aria-label="Varkly Global Home">
                    <img src="imageused/varkley-logo.png" alt="Varkly Global Logo">
                </a>
            </div>
            <p class="company-description">
                Independent conformity assessment and ISO management system certification body committed to impartiality, competence, and global standards.
            </p>
        </div>

        <div class="footer-column">
            <h3 class="column-title">Services</h3>
            <ul>
                <li><a href="aboutISO.php">ISO 9001 (QMS)</a></li>
                <li><a href="aboutISO.php">Quality Audits</a></li>
                <li><a href="certificationProcess.php">Certification Process</a></li>
                <li><a href="validation.php">Certificate Validation</a></li>
                <li><a href="application.php">Apply for Certification</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h3 class="column-title">Quick Links</h3>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="aboutus.php">About Us</a></li>
                <li><a href="Document.php">Downloads</a></li>
                <li><a href="loginSelection.php">Client Portal</a></li>
                <li><a href="contactUS.php">Contact Us</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h3 class="column-title">Contact Info</h3>
            <div class="contact-info">
                <p><strong>Email:</strong> <a href="mailto:varklyglobal@gmail.com">varklyglobal@gmail.com</a></p>
                <p><strong>Phone:</strong> <a href="tel:+918624942427">+91 8624942427</a></p>
                <p><strong>Location:</strong> <span>Pune, Maharashtra, India</span></p>
            </div>
            <div class="social-links" aria-label="Social Media">
                <a href="https://www.linkedin.com" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="LinkedIn" title="LinkedIn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77Z"/></svg>
                </a>
                <a href="https://x.com" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="X (Twitter)" title="X (Twitter)">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
                <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Instagram" title="Instagram">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3Z"/></svg>
                </a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="footer-bottom-content">
            <p>&copy; <?php echo date('Y'); ?> Varkly Global Private Limited. All Rights Reserved.</p>
            <div class="footer-bottom-links">
                <a href="impartiality.php">Impartiality Policy</a>
                <a href="complaintsAppeals.php">Complaints &amp; Appeals</a>
                <a href="policy.php">Policy &amp; Terms</a>
            </div>
        </div>
    </div>
</footer>

<!-- Footer Styles -->
<style>
    footer.footer-section {
        background: linear-gradient(180deg, #070b16 0%, #0b1220 100%) !important;
        color: #e2e8f0 !important;
        padding: 64px 0 26px !important;
        margin-top: 0 !important;
        position: relative;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    footer.footer-section .footer-container {
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 24px;
        display: grid;
        grid-template-columns: 1.55fr 1fr 0.9fr 1.35fr;
        gap: 42px;
        align-items: start;
    }

    footer.footer-section .footer-logo {
        display: inline-block;
        background: #ffffff;
        padding: 6px 8px;
        border-radius: 10px;
        margin-bottom: 18px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.28);
        transition: transform 0.25s ease;
    }

    footer.footer-section .footer-logo:hover {
        transform: translateY(-2px);
    }

    footer.footer-section .footer-logo img {
        height: 68px !important;
        width: auto !important;
        max-width: none !important;
        max-height: 68px !important;
        display: block !important;
        object-fit: contain !important;
    }

    footer.footer-section .footer-column h3.column-title {
        color: #ffffff !important;
        font-size: 15px !important;
        font-weight: 700 !important;
        margin: 0 0 20px 0 !important;
        padding: 0 0 10px 0 !important;
        position: relative;
        text-transform: uppercase;
        letter-spacing: 0.9px;
        font-family: 'Inter', sans-serif !important;
    }

    footer.footer-section .footer-column h3.column-title::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 42px;
        height: 2.5px;
        background: linear-gradient(90deg, #FF6B00, #FF8C00);
        border-radius: 2px;
    }

    footer.footer-section .company-description {
        color: #94a3b8 !important;
        line-height: 1.7;
        margin: 0;
        font-size: 14.5px;
        max-width: 340px;
    }

    footer.footer-section .footer-column ul {
        list-style: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    footer.footer-section .footer-column ul li {
        margin-bottom: 11px;
        position: relative;
        padding-left: 16px;
        list-style: none !important;
    }

    footer.footer-section .footer-column ul li::before {
        content: '›';
        position: absolute;
        left: 0;
        top: -1px;
        color: #FF6B00;
        font-size: 17px;
        line-height: 1.3;
        font-weight: 700;
        transition: transform 0.2s ease;
    }

    footer.footer-section .footer-column ul li:hover::before {
        transform: translateX(3px);
    }

    footer.footer-section .footer-column ul li a {
        color: #cbd5e1 !important;
        text-decoration: none !important;
        transition: color 0.2s ease, transform 0.2s ease;
        font-size: 14.5px;
        line-height: 1.5;
        display: inline-block;
    }

    footer.footer-section .footer-column ul li a:hover {
        color: #FF8C00 !important;
        transform: translateX(3px);
    }

    footer.footer-section .contact-info {
        background: rgba(255, 255, 255, 0.03);
        padding: 18px 20px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.09);
        margin-bottom: 18px;
    }

    footer.footer-section .contact-info p {
        margin: 0 0 11px 0;
        color: #cbd5e1 !important;
        display: flex;
        align-items: baseline;
        gap: 10px;
        font-size: 14px;
        line-height: 1.5;
    }

    footer.footer-section .contact-info p:last-child {
        margin-bottom: 0;
    }

    footer.footer-section .contact-info strong {
        color: #ffffff;
        font-weight: 600;
        min-width: 68px;
        flex-shrink: 0;
    }

    footer.footer-section .contact-info a {
        color: #cbd5e1 !important;
        text-decoration: none !important;
        word-break: break-word;
        transition: color 0.2s ease;
    }

    footer.footer-section .contact-info a:hover {
        color: #FF8C00 !important;
    }

    footer.footer-section .social-links {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    footer.footer-section .social-link {
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 50%;
        color: #cbd5e1 !important;
        text-decoration: none !important;
        transition: all 0.25s ease;
    }

    footer.footer-section .social-link:hover {
        color: #ffffff !important;
        background: #FF6B00;
        border-color: #FF6B00;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(255, 107, 0, 0.35);
    }

    footer.footer-section .footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        margin-top: 44px;
        padding-top: 22px;
    }

    footer.footer-section .footer-bottom-content {
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    footer.footer-section .footer-bottom p {
        color: #94a3b8 !important;
        margin: 0;
        font-size: 13.5px;
    }

    footer.footer-section .footer-bottom-links {
        display: flex;
        flex-wrap: wrap;
        gap: 24px;
    }

    footer.footer-section .footer-bottom-links a {
        color: #94a3b8 !important;
        text-decoration: none !important;
        font-size: 13.5px;
        transition: color 0.2s ease;
    }

    footer.footer-section .footer-bottom-links a:hover {
        color: #FF8C00 !important;
    }

    @media (max-width: 992px) {
        footer.footer-section .footer-container {
            grid-template-columns: 1fr 1fr;
            gap: 32px;
        }
    }

    @media (max-width: 640px) {
        footer.footer-section {
            padding: 48px 0 22px !important;
        }

        footer.footer-section .footer-container {
            grid-template-columns: 1fr;
            gap: 28px;
            padding: 0 18px;
        }

        footer.footer-section .footer-bottom-content {
            flex-direction: column;
            text-align: center;
            padding: 0 18px;
        }

        footer.footer-section .footer-bottom-links {
            justify-content: center;
            gap: 16px;
        }
    }
</style>
