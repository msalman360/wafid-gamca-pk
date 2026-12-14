<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// SEO Meta Data
$page_title = "Privacy Policy | Wafid GAMCA Pakistan - Data Protection";
$meta_description = "Read our privacy policy to understand how Wafid GAMCA Pakistan collects, uses, and protects your personal data when booking GCC medical appointments.";
$meta_keywords = "privacy policy, GAMCA privacy, data protection, personal information, cookie policy, Wafid privacy";
$canonical_url = "https://wafidgamca.pk/privacy-policy.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="assets/img/wafid-gamca-favicon.png">
    
    <!-- SEO -->
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="<?php echo $meta_description; ?>">
    <meta name="keywords" content="<?php echo $meta_keywords; ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo $canonical_url; ?>">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo $page_title; ?>">
    <meta property="og:description" content="<?php echo $meta_description; ?>">
    <meta property="og:url" content="<?php echo $canonical_url; ?>">
    
    <!-- Fonts & CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #28a745;
            --dark-green: #1e7e34;
            --sky-blue: #6bb6d6;
            --btn-green: #4cc173;
            --dark-bg: #2e2e2e;
            --gold: #d4af37;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Outfit', sans-serif; background: #f8f9fa; line-height: 1.6; }
        
        /* Top Strip */
        .top-strip { background: #f2f2f2; padding: 12px 0; text-align: center; position: sticky; top: 0; z-index: 1030; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .top-strip-container { display: flex; justify-content: center; align-items: center; gap: 15px; flex-wrap: wrap; max-width: 1200px; margin: 0 auto; padding: 0 15px; }
        .top-strip-btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 25px; border-radius: 6px; color: #fff; font-weight: 600; font-size: 14px; text-decoration: none; transition: all 0.3s; }
        .top-strip-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.2); color: #fff; }
        .btn-book { background: #6bb6d6; } .btn-whatsapp { background: #4cc173; } .btn-cancel { background: #6bb6d6; }
        
        /* Navbar */
        .navbar-custom { background: var(--dark-bg); padding: 10px 0; }
        .navbar-custom .nav-link { color: #fff !important; margin: 0 15px; font-weight: 500; position: relative; }
        .navbar-custom .nav-link:hover, .navbar-custom .nav-link.active { color: var(--btn-green) !important; }
        .navbar-custom .nav-link.active::after { content: ""; position: absolute; left: 0; bottom: -5px; width: 100%; height: 3px; background: var(--btn-green); border-radius: 2px; }
        
        /* Page Header */
        .page-header { background: linear-gradient(135deg, #1a1a1a 0%, #2c2c2c 100%); padding: 80px 20px; text-align: center; color: #fff; }
        .page-header h1 { font-size: 42px; font-weight: 800; margin-bottom: 15px; }
        .page-header h1 span { color: var(--btn-green); }
        .page-header p { font-size: 18px; color: #ccc; max-width: 700px; margin: 0 auto; }
        
        /* Content Section */
        .content-section { padding: 80px 20px; background: #fff; }
        .container-custom { max-width: 1000px; margin: 0 auto; }
        
        .policy-card { background: #f8f9fa; border-radius: 15px; padding: 40px; margin-bottom: 30px; border-left: 5px solid var(--primary-green); box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        .policy-card h2 { font-size: 28px; font-weight: 700; margin-bottom: 20px; color: #333; display: flex; align-items: center; gap: 15px; }
        .policy-card h2 i { color: var(--primary-green); }
        .policy-card h3 { font-size: 22px; font-weight: 600; margin-top: 30px; margin-bottom: 15px; color: var(--dark-bg); display: flex; align-items: center; gap: 10px; }
        .policy-card h3 i { color: var(--primary-green); font-size: 20px; }
        .policy-card p { color: #555; margin-bottom: 15px; font-size: 16px; line-height: 1.8; }
        .policy-card strong { color: #333; }
        .policy-card a { color: var(--primary-green); text-decoration: none; font-weight: 500; }
        .policy-card a:hover { text-decoration: underline; }
        .policy-card ul { margin-bottom: 20px; padding-left: 25px; }
        .policy-card li { color: #555; line-height: 1.8; margin-bottom: 10px; font-size: 16px; }
        
        .highlight-box { background: linear-gradient(135deg, rgba(40,167,69,0.1) 0%, rgba(40,167,69,0.05) 100%); border: 2px solid var(--primary-green); border-radius: 12px; padding: 30px; margin: 30px 0; text-align: center; }
        .highlight-box h3 { color: var(--primary-green); font-weight: 700; margin-bottom: 15px; }
        .highlight-box p { margin-bottom: 0; }
        
        .last-updated { display: inline-block; background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%); color: #fff; padding: 10px 25px; border-radius: 50px; font-weight: 600; font-size: 14px; margin-bottom: 30px; }
        
        /* ===== FLOATING WHATSAPP BUTTON ===== */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #25d366;
            color: #fff;
            padding: 12px 20px 12px 12px;
            border-radius: 50px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);
            z-index: 9999;
            transition: all 0.3s ease;
            animation: floatIn 0.5s ease;
        }

        .whatsapp-float:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.5);
            color: #fff;
            text-decoration: none;
        }

        .whatsapp-float-icon {
            width: 45px;
            height: 45px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #25d366;
        }

        .whatsapp-float-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .whatsapp-float-text span {
            font-weight: 600;
            font-size: 14px;
        }

        .whatsapp-float-text small {
            font-size: 11px;
            opacity: 0.9;
            color: #e8f5e9;
        }

        @keyframes floatIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .whatsapp-float-icon::after {
            content: '';
            position: absolute;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #25d366;
            opacity: 0.3;
            animation: pulse 2s infinite;
            z-index: -1;
        }

        @keyframes pulse {
            0% { transform: scale(1); opacity: 0.3; }
            50% { transform: scale(1.2); opacity: 0; }
            100% { transform: scale(1); opacity: 0.3; }
        }
        
        /* Footer */
        .footer {
            background-color: #3a3a3a;
            color: #ffffff;
            padding: 60px 0 0 0;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 40px;
            display: grid;
            grid-template-columns: 1.2fr 1fr 1fr 1.2fr;
            gap: 40px;
            align-items: start;
        }

        .footer-logo-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .logo-wrapper {
            width: 120px;
            height: 120px;
            margin-bottom: 20px;
            position: relative;
            filter: drop-shadow(0 4px 15px rgba(0,0,0,0.3));
            transition: transform 0.3s ease;
        }

        .logo-wrapper:hover {
            transform: scale(1.05);
        }

        .logo-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }

        .footer-tagline {
            font-size: 20px;
            font-weight: 600;
            color: #ffffff;
            line-height: 1.4;
            margin-top: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .footer-section h3 {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 25px;
            color: #ffffff;
            letter-spacing: 0.5px;
            position: relative;
            display: inline-block;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 40px;
            height: 3px;
            background: linear-gradient(90deg, #d4af37, transparent);
            border-radius: 2px;
        }

        .footer-links {
            list-style: none;
            margin-top: 15px;
        }

        .footer-links li {
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-links a {
            color: #ffffff;
            text-decoration: none;
            font-size: 15px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 0;
        }

        .footer-links a:hover {
            color: #d4af37;
            transform: translateX(8px);
        }

        .check-icon {
            color: #5dade2;
            font-size: 16px;
            font-weight: bold;
            transition: transform 0.3s ease;
        }

        .footer-links a:hover .check-icon {
            transform: scale(1.2);
            color: #d4af37;
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 15px;
        }

        .contact-info a,
        .contact-info span {
            color: #ffffff;
            text-decoration: none;
            font-size: 15px;
            transition: all 0.3s ease;
            word-break: break-all;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .contact-info a::before {
            content: '•';
            color: #d4af37;
            font-size: 20px;
            line-height: 0;
        }

        .contact-info a:hover {
            color: #d4af37;
            transform: translateX(5px);
        }

        .about-text {
            font-size: 15px;
            line-height: 1.8;
            color: #e0e0e0;
            text-align: left;
            margin-top: 15px;
        }

        .about-text strong {
            color: #ffffff;
            font-weight: 600;
        }

        .copyright-bar {
            background-color: #2a2a2a;
            text-align: center;
            padding: 25px;
            margin-top: 50px;
            border-top: 1px solid #4a4a4a;
            position: relative;
            overflow: hidden;
        }

        .copyright-bar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, #d4af37, transparent);
        }

        .copyright-text {
            color: #ffffff;
            font-size: 14px;
            letter-spacing: 1px;
            position: relative;
            z-index: 1;
        }

        @media (max-width: 968px) {
            .footer-container {
                grid-template-columns: 1fr 1fr;
                gap: 40px 30px;
            }
            .footer-logo-section {
                grid-column: 1 / -1;
                margin-bottom: 20px;
            }
            .logo-wrapper {
                width: 140px;
                height: 140px;
            }
        }

        @media (max-width: 600px) {
            .footer-container {
                grid-template-columns: 1fr;
                gap: 35px;
                padding: 0 25px;
            }
            .footer-section h3 {
                margin-bottom: 20px;
            }
            .footer {
                padding: 40px 0 0 0;
            }
            .copyright-bar {
                margin-top: 35px;
                padding: 20px;
            }
            .footer-tagline {
                font-size: 18px;
            }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .footer-section {
            animation: fadeInUp 0.6s ease forwards;
            opacity: 0;
        }

        .footer-section:nth-child(1) { animation-delay: 0.1s; }
        .footer-section:nth-child(2) { animation-delay: 0.2s; }
        .footer-section:nth-child(3) { animation-delay: 0.3s; }
        .footer-section:nth-child(4) { animation-delay: 0.4s; }

        @keyframes glow {
            0%, 100% { filter: drop-shadow(0 4px 15px rgba(0,0,0,0.3)); }
            50% { filter: drop-shadow(0 4px 25px rgba(212, 175, 55, 0.2)); }
        }

        .logo-wrapper {
            animation: glow 3s ease-in-out infinite;
        }
        
        @media (max-width: 768px) {
            .top-strip-container { flex-direction: column; }
            .top-strip-btn { width: 100%; justify-content: center; }
            .page-header h1 { font-size: 28px; }
            .policy-card { padding: 25px; }
            
            .whatsapp-float {
                bottom: 20px;
                right: 20px;
                padding: 10px 15px 10px 10px;
            }
            
            .whatsapp-float-icon {
                width: 40px;
                height: 40px;
                font-size: 20px;
            }
            
            .whatsapp-float-text {
                display: none;
            }
        }
    </style>
</head>
<body>

<!-- Top Strip -->
<div class="top-strip">
    <div class="top-strip-container">
        <a href="booking.php" class="top-strip-btn btn-book"><i class="fas fa-calendar-check"></i> Book Appointment</a>
        <a href="https://wa.me/923344133379" class="top-strip-btn btn-whatsapp" target="_blank"><i class="fab fa-whatsapp"></i> Appointment On WhatsApp</a>
        <a href="cancellation-policy.php" class="top-strip-btn btn-cancel"><i class="fas fa-times-circle"></i> GCC Slip Cancellation</a>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="/"><img src="assets/img/logo2.png" height="50" alt="Wafid GAMCA Pakistan"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Medical Examinations</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="booking.php">Book Your Appointment</a></li>
                        <li><a class="dropdown-item" href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you">Appointment Slips</a></li>
                        <li><a class="dropdown-item" href="cancellation-policy.php">GAMCA Appointment Cancellation</a></li>
                        <li><a class="dropdown-item" href="gamca-medical-report.php">GAMCA Medical Report</a></li>
                        <li><a class="dropdown-item" href="medical-center-lists.php">Medical Center Lists 2026</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Medical Centers Lists</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="gujranwala-centers-list.php">Gujranwala Centers List</a></li>
                        <li><a class="dropdown-item" href="islamabad-centers-list.php">Islamabad Centers List</a></li>
                        <li><a class="dropdown-item" href="karachi-centers-list.php">Karachi Centers List</a></li>
                        <li><a class="dropdown-item" href="lahore-centers-list.php">Lahore Centers List</a></li>
                        <li><a class="dropdown-item" href="multan-center-lists.php">Multan Centers List</a></li>
                        <li><a class="dropdown-item" href="peshawar-center-lists.php">Peshawar Centers List</a></li>
                        <li><a class="dropdown-item" href="rawalpindi-center-lists.php">Rawalpindi Centers List</a></li>
                        <li><a class="dropdown-item" href="sialkot-center-lists.php">Sialkot Centers List</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact us</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1><span>Privacy</span> Policy</h1>
        <p>Your privacy is important to us. Learn how we collect, use, and protect your personal information.</p>
    </div>
</section>

<!-- Content Section -->
<section class="content-section">
    <div class="container-custom">
        
        <div class="text-center">
            <div class="last-updated">
                <i class="fas fa-calendar"></i> Last Updated: February 2026
            </div>
        </div>
        
        <div class="policy-card">
            <h2><i class="fas fa-shield-alt"></i> Privacy Policy for GAMCA Medical Appointments</h2>
            
            <div class="highlight-box">
                <p><strong>Who we are:</strong> Our website address is: <a href="https://wafidgamca.pk">https://wafidgamca.pk</a>. We are an authorized GAMCA medical appointment service provider in Pakistan.</p>
            </div>
            
            <h3><i class="fas fa-comments"></i> Comments</h3>
            <p>When visitors leave comments on the site we collect the data shown in the comments form, and also the visitor's IP address and browser user agent string to help spam detection.</p>
            <p>An anonymized string created from your email address (also called a hash) may be provided to the Gravatar service to see if you are using it. The Gravatar service privacy policy is available here: <a href="https://automattic.com/privacy/" target="_blank">https://automattic.com/privacy/</a>. After approval of your comment, your profile picture is visible to the public in the context of your comment.</p>
            
            <h3><i class="fas fa-images"></i> Media</h3>
            <p>If you upload images to the website, you should avoid uploading images with embedded location data (EXIF GPS) included. Visitors to the website can download and extract any location data from images on the website.</p>
            
            <h3><i class="fas fa-cookie-bite"></i> Cookies</h3>
            <p>If you leave a comment on our site you may opt-in to saving your name, email address and website in cookies. These are for your convenience so that you do not have to fill in your details again when you leave another comment. These cookies will last for one year.</p>
            <p>If you visit our login page, we will set a temporary cookie to determine if your browser accepts cookies. This cookie contains no personal data and is discarded when you close your browser.</p>
            <p>When you log in, we will also set up several cookies to save your login information and your screen display choices. Login cookies last for two days, and screen options cookies last for a year. If you select "Remember Me", your login will persist for two weeks. If you log out of your account, the login cookies will be removed.</p>
            <p>If you edit or publish an article, an additional cookie will be saved in your browser. This cookie includes no personal data and simply indicates the post ID of the article you just edited. It expires after 1 day.</p>
            
            <h3><i class="fas fa-code"></i> Embedded content from other websites</h3>
            <p>Articles on this site may include embedded content (e.g. videos, images, articles, etc.). Embedded content from other websites behaves in the exact same way as if the visitor has visited the other website.</p>
            <p>These websites may collect data about you, use cookies, embed additional third-party tracking, and monitor your interaction with that embedded content, including tracking your interaction with the embedded content if you have an account and are logged in to that website.</p>
            
            <h3><i class="fas fa-share-alt"></i> Who we share your data with</h3>
            <p>If you request a password reset, your IP address will be included in the reset email.</p>
            
            <h3><i class="fas fa-database"></i> How long we retain your data</h3>
            <p>If you leave a comment, the comment and its metadata are retained indefinitely. This is so we can recognize and approve any follow-up comments automatically instead of holding them in a moderation queue.</p>
            <p>For users that register on our website (if any), we also store the personal information they provide in their user profile. All users can see, edit, or delete their personal information at any time (except they cannot change their username). Website administrators can also see and edit that information.</p>
            
            <h3><i class="fas fa-user-shield"></i> What rights you have over your data</h3>
            <p>If you have an account on this site, or have left comments, you can request to receive an exported file of the personal data we hold about you, including any data you have provided to us. You can also request that we erase any personal data we hold about you. This does not include any data we are obliged to keep for administrative, legal, or security purposes.</p>
            
            <h3><i class="fas fa-globe"></i> Where your data is sent</h3>
            <p>Visitor comments may be checked through an automated spam detection service.</p>
            
            <div class="highlight-box" style="margin-top: 40px;">
                <h3><i class="fas fa-envelope"></i> Contact Us</h3>
                <p>If you have any questions about this Privacy Policy, please contact us at <a href="mailto:info@wafidgamca.pk">info@wafidgamca.pk</a> or call us at <a href="tel:+923344133379">+92 324 4163162</a>.</p>
            </div>
        </div>
        
    </div>
</section>

<!-- Floating WhatsApp Chat Button -->
<a href="https://wa.me/923344133379?text=Hello%20I%20need%20help%20with%20privacy%20inquiry%0AThank%20you" 
   class="whatsapp-float" 
   target="_blank">
    <div class="whatsapp-float-icon">
        <i class="fab fa-whatsapp"></i>
    </div>
    <div class="whatsapp-float-text">
        <span>Chat with us</span>
        <small>Online</small>
    </div>
</a>

<!-- Footer -->
<footer class="footer">
    <div class="footer-container">
        <!-- Logo Section -->
        <div class="footer-section footer-logo-section">
            <div class="logo-wrapper">
                <img src="assets/img/logo2.png" alt="GAMCA Medical Center Logo">
            </div>
            <h2 class="footer-tagline">Need Gamca Online<br>Test Appointment?</h2>
        </div>

        <!-- Links Section -->
        <div class="footer-section">
            <h3>Links</h3>
            <ul class="footer-links">
                <li>
                    <a href="medical-center-lists.php">
                        <span class="check-icon">✓</span>
                        Medical Center List
                    </a>
                </li>
                <li>
                    <a href="faq.php">
                        <span class="check-icon">✓</span>
                        FAQ's
                    </a>
                </li>
                <li>
                    <a href="contact.php">
                        <span class="check-icon">✓</span>
                        Contact
                    </a>
                </li>
                <li>
                    <a href="privacy-policy.php">
                        <span class="check-icon">✓</span>
                        Privacy Policy
                    </a>
                </li>
            </ul>
        </div>

        <!-- Contact Section -->
        <div class="footer-section">
            <h3>Contact us</h3>
            <div class="contact-info">
                <a href="mailto:info@wafidgamaca.pk">info@wafidgamaca.pk</a>
                <a href="tel:+923344133379">+92 334 4133379</a>
                <a href="tel:+923244163162">+92 324 4163162</a>
            </div>
        </div>

        <!-- About/Description Section -->
        <div class="footer-section">
            <h3>About us</h3>
            <p class="about-text">
                <strong>WafidGamaca.pk</strong> is the authorized center for expat health check-ups. Get your medical slip easily for Saudi, Bahrain, Kuwait, Oman, and the UAE. 
                Contact us for a smooth experience.
            </p>
        </div>
    </div>

    <div class="copyright-bar">
        <p class="copyright-text">Copyright 2026 © GAMCA MEDICAL CENTER</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Schema.org Structured Data -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "Privacy Policy - Wafid GAMCA Pakistan",
    "url": "https://wafidgamca.pk/privacy-policy.php",
    "description": "Privacy policy for Wafid GAMCA Pakistan medical appointment services"
}
</script>

</body>
</html>