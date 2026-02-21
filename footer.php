<?php
// Reusable Footer Component for Varkly Website
?>
<!-- Footer Section -->
<footer class="footer-section">
    <div class="footer-container">
        <div class="footer-column">
            <h3 class="column-title">Varkly</h3>
            <p class="company-description">Leading the way in quality audits and certification assessments, ensuring excellence and compliance for businesses worldwide.</p>
            <!-- <div class="footer-logo">
                <img src="aitfImages/FINAL LOGO.png" alt="Varkly Logo" style="height: 120px !important; width: 340px !important; max-width: 340px !important; min-width: 340px !important; max-height: 120px !important; object-fit: contain !important;">
            </div> -->
        </div>
        <div class="footer-column">
            <h3 class="column-title">Services</h3>
            <ul>
                <li><a href="aboutISO.php">Quality Audits</a></li>
                <li><a href="aboutISO.php">Certification Assessments</a></li>
                <li><a href="aboutISO.php">ISO Certification</a></li>
                
                
               
            </ul>
        </div>
        <div class="footer-column">
            <h3 class="column-title">Quick Links</h3>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="aboutus.php">About Us</a></li>
                <li><a href="policy.php">Policy</a></li>
                <li><a href="loginSelection.php">Client Portal</a></li>
            </ul>
            <a href="application.php" class="footer-apply-btn" style="display: inline-block; margin-top: 20px; background: linear-gradient(135deg, #FF6B00 0%, #FF8C00 100%); color: #ffffff; padding: 12px 25px; border-radius: 50px; text-decoration: none; font-weight: 600; text-transform: uppercase; font-size: 14px; letter-spacing: 0.5px; box-shadow: 0 4px 15px rgba(255, 107, 0, 0.3); transition: all 0.3s ease; border: none; text-align: center;">
                <i class="fas fa-file-alt" style="margin-right: 8px;"></i> Apply Now
            </a>
            <style>
                .footer-apply-btn:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 6px 20px rgba(255, 107, 0, 0.4);
                }
            </style>
        </div>
        <div class="footer-column">
            <h3 class="column-title">Contact Info</h3>
            <div class="contact-info">
                <p class="contact-row"><strong>Email:</strong> <span class="contact-value"><a class="contact-link" href="mailto:varklyglobal@gmail.com">varklyglobal@gmail.com</a></span></p>
                <p class="contact-row"><strong>Phone:</strong> <span class="contact-value"><a class="contact-link" href="tel:8624942427">8624942427</a></span></p>
                <p class="contact-row contact-address"><strong>Address:</strong> <span class="contact-value address-value">Office No. F, Stilt Floor<br>Building C-3, Suryoday Complex<br>Kalbhornagar, Akurdi, Haveli<br>Pune 411019, Maharashtra, India</span></p>
            </div>
            <div class="social-links">
                <a href="#" class="social-link" aria-label="LinkedIn" title="LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
                <a href="#" class="social-link" aria-label="X" title="X"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i></a>
                <a href="#" class="social-link" aria-label="Instagram" title="Instagram"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="footer-bottom-content">
            <p>&copy; 2026 Varkly Global Private Limited. All Rights Reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms & Conditions</a>
            </div>
        </div>
    </div>
</footer>

<!-- Footer Styles -->
<style>
    .footer-section {
        background: #000000;
        color: #ffffff;
        padding: 80px 0 30px;
        margin-top: 80px;
        position: relative;
    }
    
    .footer-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, #333333, transparent);
    }
    
    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1.5fr;
        gap: 50px;
        align-items: start;
    }
    
    .footer-column h3 {
        color: #ffffff;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 25px;
        font-family: 'Poppins', sans-serif;
        position: relative;
        padding-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .footer-column h3::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, #3b82f6, #60a5fa);
        border-radius: 2px;
    }
    
    .footer-column p {
        color: #b0b0b0;
        line-height: 1.8;
        margin-bottom: 20px;
        font-family: 'Inter', sans-serif;
        font-size: 15px;
    }
    
    /* .footer-logo {
        margin-top: 25px;
        display: inline-block;
        transition: transform 0.3s ease, background 0.3s ease;
    } */
    
    .footer-logo:hover {
        transform: translateY(-2px);
    }
    
    .footer-column ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .footer-column ul li {
        margin-bottom: 15px;
        position: relative;
        padding-left: 20px;
    }
    
    .footer-column ul li::before {
        content: '→';
        position: absolute;
        left: 0;
        top: 0;
        color: #3b82f6;
        font-weight: bold;
        transition: transform 0.3s ease;
    }
    
    .footer-column ul li:hover::before {
        transform: translateX(3px);
    }
    
    .footer-column ul li a {
        color: #b0b0b0;
        text-decoration: none;
        transition: color 0.3s ease;
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        display: block;
    }
    
    .footer-column ul li a:hover {
        color: #3b82f6;
        transform: translateX(5px);
        transition: all 0.3s ease;
    }
    
    .footer-section .contact-info {
        background: rgba(255, 255, 255, 0.03);
        padding: 25px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        margin-bottom: 25px;
    }
    
    .footer-section .contact-info .contact-row {
        margin-bottom: 15px;
        color: #b0b0b0;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 14px;
    }
    
    .footer-section .contact-info strong {
        color: #ffffff;
        font-weight: 600;
        min-width: 72px;
    }

    .footer-section .contact-value {
        flex: 1;
        line-height: 1.6;
        min-width: 0;
        overflow-wrap: anywhere;
        word-break: normal;
    }

    .footer-section .contact-address .contact-value {
        font-size: 13px;
        line-height: 1.55;
    }

    .footer-section .contact-link {
        color: #b0b0b0;
        text-decoration: none;
        transition: color 0.3s ease;
        overflow-wrap: anywhere;
        word-break: normal;
        max-width: 100%;
    }

    .footer-section .contact-link:hover {
        color: #3b82f6;
    }

    .footer-section .address-value {
        display: block;
    }
    
    .footer-section .social-links {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 16px;
    }
    
    .footer-section .social-link {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        color: #b0b0b0;
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 18px;
        font-weight: 500;
    }
    
    .footer-section .social-link:hover {
        color: #ffffff;
        background: #3b82f6;
        border-color: #3b82f6;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
    }
    
    .footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        margin-top: 60px;
        padding-top: 30px;
    }
    
    .footer-bottom-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .footer-bottom p {
        color: #808080;
        margin: 0;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
    }
    
    .footer-bottom-links {
        display: flex;
        gap: 30px;
    }
    
    .footer-bottom-links a {
        color: #808080;
        text-decoration: none;
        transition: color 0.3s ease;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        position: relative;
    }
    
    .footer-bottom-links a::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 1px;
        background: #3b82f6;
        transition: width 0.3s ease;
    }
    
    .footer-bottom-links a:hover {
        color: #3b82f6;
    }
    
    .footer-bottom-links a:hover::after {
        width: 100%;
    }
    
    @media (max-width: 992px) {
        .footer-container {
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
    }
    
    @media (max-width: 768px) {
        .footer-section {
            padding: 60px 0 20px;
        }
        
        .footer-container {
            grid-template-columns: 1fr;
            gap: 35px;
        }
        
        .footer-bottom-content {
            flex-direction: column;
            text-align: center;
        }
        
        .footer-bottom-links {
            justify-content: center;
        }

        .footer-section .contact-info {
            padding: 18px;
        }

        .footer-section .contact-info .contact-row {
            flex-direction: column;
            gap: 6px;
        }

        .footer-section .contact-info strong {
            min-width: 0;
        }
    }
</style>
