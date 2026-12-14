<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/config/db.php';

// SEO Meta Data
$page_title = "Contact Us | Wafid GAMCA Pakistan - Medical Appointment Assistance";
$meta_description = "Contact Wafid GAMCA Pakistan for medical appointment assistance. Email: wafidgamaca@gmail.com, Phone: +92 339 2024786. Available 24/7 for GCC medical bookings.";
$meta_keywords = "contact GAMCA Pakistan, Wafid contact, GAMCA medical help, GCC medical appointment contact, Saudi Arabia medical contact";
$canonical_url = "https://wafidgamca.pk/contact-us.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="assets/img/wafid-gamca-favicon.png">
    
    <!-- SEO Meta Tags -->
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="<?php echo $meta_description; ?>">
    <meta name="keywords" content="<?php echo $meta_keywords; ?>">
    <meta name="author" content="Wafid GAMCA Pakistan">
    <meta name="robots" content="index, follow">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?php echo $canonical_url; ?>">
    
    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $canonical_url; ?>">
    <meta property="og:title" content="<?php echo $page_title; ?>">
    <meta property="og:description" content="<?php echo $meta_description; ?>">
    <meta property="og:image" content="https://wafidgamca.pk/assets/img/og-image.jpg">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo $canonical_url; ?>">
    <meta property="twitter:title" content="<?php echo $page_title; ?>">
    <meta property="twitter:description" content="<?php echo $meta_description; ?>">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS -->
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
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Outfit', 'Poppins', sans-serif;
            background: #f5f5f5;
            overflow-x: hidden;
        }
        
        /* ===== TOP STRIP ===== */
        .top-strip {
            background: #f2f2f2;
            padding: 12px 0;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .top-strip-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .top-strip-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 25px;
            border-radius: 6px;
            color: #fff;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .top-strip-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            color: #fff;
        }
        
        .btn-book { background: #6bb6d6; }
        .btn-book:hover { background: #5aa5c5; }
        .btn-whatsapp { background: #4cc173; }
        .btn-whatsapp:hover { background: #3cb062; }
        .btn-cancel { background: #6bb6d6; }
        .btn-cancel:hover { background: #5aa5c5; }
        
        /* ===== NAVBAR ===== */
        .navbar-custom {
            background: var(--dark-bg);
            padding: 10px 0;
        }
        
        .navbar-custom .nav-link {
            color: #fff !important;
            margin: 0 15px;
            font-weight: 500;
            position: relative;
            transition: color 0.3s;
        }
        
        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: var(--btn-green) !important;
        }
        
        .navbar-custom .nav-link.active::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -5px;
            width: 100%;
            height: 3px;
            background: var(--btn-green);
            border-radius: 2px;
        }
        
        /* ===== PAGE HEADER ===== */
        .page-header {
            background: linear-gradient(135deg, #2c2c2c 0%, #1a1a1a 100%);
            padding: 80px 20px;
            text-align: center;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        
        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('assets/img/pattern.png') repeat;
            opacity: 0.1;
        }
        
        .page-header h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }
        
        .page-header p {
            font-size: 18px;
            color: #ccc;
            max-width: 600px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        
        /* ===== CONTACT SECTION ===== */
        .contact-section {
            padding: 80px 20px;
            background: #fff;
        }
        
        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: start;
        }
        
        /* Left Side - Contact Info Cards */
        .contact-info-side h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 30px;
            color: #333;
            position: relative;
            padding-bottom: 15px;
        }
        
        .contact-info-side h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--primary-green);
            border-radius: 2px;
        }
        
        .contact-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 25px;
            border-left: 4px solid var(--primary-green);
            transition: all 0.3s ease;
        }
        
        .contact-card:hover {
            transform: translateX(10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .contact-card-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            color: #fff;
            font-size: 24px;
        }
        
        .contact-card h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #333;
        }
        
        .contact-card p, .contact-card a {
            color: #666;
            text-decoration: none;
            line-height: 1.8;
            display: block;
            margin-bottom: 5px;
            transition: color 0.3s;
        }
        
        .contact-card a:hover {
            color: var(--primary-green);
        }
        
        .phone-list a {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }
        
        /* Right Side - Contact Form */
        .contact-form-side {
            background: #fff;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            border: 1px solid #e0e0e0;
        }
        
        .contact-form-side h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #333;
        }
        
        .contact-form-side p {
            color: #666;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
            font-family: inherit;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary-green);
            box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
        }
        
        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .submit-btn {
            background: var(--primary-green);
            color: #fff;
            padding: 15px 40px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .submit-btn:hover {
            background: var(--dark-green);
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(40, 167, 69, 0.3);
        }
        
        /* ===== MAP SECTION ===== */
        .map-section {
            padding: 0;
            background: #f5f5f5;
        }
        
        .map-container {
            width: 100%;
            height: 450px;
            position: relative;
        }
        
        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
            filter: grayscale(20%);
        }
        
        /* ===== SOCIAL SECTION ===== */
        .social-section {
            padding: 60px 20px;
            background: linear-gradient(135deg, #2c2c2c 0%, #1a1a1a 100%);
            text-align: center;
            color: #fff;
        }
        
        .social-section h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .social-section p {
            color: #ccc;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .social-link {
            width: 60px;
            height: 60px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 24px;
            text-decoration: none;
            transition: all 0.3s;
            border: 2px solid transparent;
        }
        
        .social-link:hover {
            background: var(--primary-green);
            transform: translateY(-5px);
            border-color: #fff;
            color: #fff;
        }
        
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

        /* Logo Section */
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

        /* Links Section */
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

        /* Contact Section */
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

        /* About Section */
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

        /* Copyright Bar */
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

        /* Responsive Design */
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

        /* Animations */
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

        .footer-section {
            animation: fadeInUp 0.6s ease forwards;
            opacity: 0;
        }

        .footer-section:nth-child(1) { animation-delay: 0.1s; }
        .footer-section:nth-child(2) { animation-delay: 0.2s; }
        .footer-section:nth-child(3) { animation-delay: 0.3s; }
        .footer-section:nth-child(4) { animation-delay: 0.4s; }

        /* Subtle glow animation for logo */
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
            .cancellation-form { padding: 30px 20px; }
            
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
            
            .whatsapp-float:hover .whatsapp-float-text {
                display: flex;
                position: absolute;
                right: 60px;
                background: #25d366;
                padding: 8px 15px;
                border-radius: 20px;
                white-space: nowrap;
            }
        }
        /* ===== RESPONSIVE ===== */
        @media (max-width: 968px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
            
            .page-header h1 {
                font-size: 32px;
            }
        }
        
        @media (max-width: 768px) {
            .top-strip-container {
                flex-direction: column;
                gap: 10px;
            }
            
            .top-strip-btn {
                width: 100%;
                justify-content: center;
            }
            
            .contact-form-side {
                padding: 25px;
            }
        }
        
        /* Success Message */
        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid var(--primary-green);
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #dc3545;
        }
    </style>
</head>
<body>

<!-- ===== TOP STRIP ===== -->
<div class="top-strip">
    <div class="top-strip-container">
        <a href="booking.php" class="top-strip-btn btn-book">
            <i class="fas fa-calendar-check"></i> Book Appointment
        </a>
        <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="top-strip-btn btn-whatsapp" target="_blank">
            <i class="fab fa-whatsapp"></i> Appointment On WhatsApp
        </a>
        <a href="cancellation-policy.php" class="top-strip-btn btn-cancel">
            <i class="fas fa-times-circle"></i> GCC Slip Cancellation
        </a>
    </div>
</div>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="/">
            <img src="assets/img/logo2.png" height="50" alt="Wafid GAMCA Pakistan" loading="lazy">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="gamca_medical.php">GAMCA Medical</a></li>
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
                    <a class="nav-link dropdown-toggle active" href="#" data-bs-toggle="dropdown">Medical Centers Lists</a>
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
                <li class="nav-item"><a class="nav-link active" href="contact.php">Contact us</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- ===== PAGE HEADER ===== -->
<section class="page-header">
    <div class="container">
        <h1><i class="fas fa-headset"></i> Contact Us</h1>
        <p>Have A Question? Contact Us! We're here to help you with your GAMCA medical appointment needs.</p>
    </div>
</section>

<!-- ===== CONTACT SECTION ===== -->
<section class="contact-section">
    <div class="contact-container">
        <div class="contact-grid">
            
            <!-- Left Side - Contact Information -->
            <div class="contact-info-side">
                <h2>Get In Touch</h2>
                
                <!-- Email Card -->
                <div class="contact-card">
                    <div class="contact-card-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3>Email Us</h3>
                    <a href="mailto:wafidgamaca@gmail.com">wafidgamaca@gmail.com</a>
                    <a href="mailto:info@wafidgamca.pk">info@wafidgamca.pk</a>
                </div>
                
                <!-- Address Card -->
                <div class="contact-card">
                    <div class="contact-card-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3>Visit Us</h3>
                    <p>
                        <strong>Wafid GAMCA Pakistan</strong><br>
                        857 R1 Johar Town - Lahore, Pakistan<br>
                        Serving all major cities:<br>
                        Islamabad | Karachi | Lahore<br>
                        Multan | Gujranwala | Peshawar
                    </p>
                </div>
                
                <!-- Phone Card -->
                <div class="contact-card">
                    <div class="contact-card-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h3>Call Us</h3>
                    <div class="phone-list">
                        <a href="tel:+923344133379">+92 334 4133379</a>
                        <a href="tel:+923244163162">+92 324 4163162</a>
                    </div>
                </div>
                
                <!-- Working Hours -->
                <div class="contact-card">
                    <div class="contact-card-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Working Hours</h3>
                    <p>
                        <strong>Monday - Saturday:</strong> 9:00 AM - 9:00 PM<br>
                        <strong>Sunday:</strong> 10:00 AM - 6:00 PM<br>
                        <span style="color: var(--primary-green); font-weight: 600;">24/7 Online Support Available</span>
                    </p>
                </div>
            </div>
            
            <!-- Right Side - Contact Form -->
            <div class="contact-form-side">
                <h2>Send Message</h2>
                <p>Fill out the form below and we'll get back to you as soon as possible.</p>
                
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert-success">
                        <i class="fas fa-check-circle"></i> Thank you! Your message has been sent successfully.
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert-error">
                        <i class="fas fa-exclamation-circle"></i> Something went wrong. Please try again.
                    </div>
                <?php endif; ?>
                
                <form action="send_contact.php" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required placeholder="Enter your full name">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required placeholder="Enter your email">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required placeholder="+92 3XX XXXXXXX">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <select id="subject" name="subject" required>
                            <option value="">Select a subject</option>
                            <option value="booking">Book Appointment</option>
                            <option value="status">Check Status</option>
                            <option value="cancellation">Slip Cancellation</option>
                            <option value="general">General Inquiry</option>
                            <option value="complaint">Complaint</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" required placeholder="How can we help you?"></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- ===== MAP SECTION ===== -->
<section class="map-section">
    <div class="map-container">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3403.436132456349!2d74.27593019999999!3d31.457186799999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3919017b280e03b7%3A0x6df01dc15ada5980!2s857%2C%20Block%20R1%20Block%20R%201%20Phase%202%20Johar%20Town%2C%20Lahore%2C%2054782%2C%20Pakistan!5e0!3m2!1sen!2s!4v1772052223429!5m2!1sen!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</section>

<!-- ===== SOCIAL SECTION ===== -->
<section class="social-section">
    <div class="container">
        <h2>Connect With Us</h2>
        <p>Follow us on social media for latest updates, news and offers about GAMCA medical appointments.</p>
        
        <div class="social-links">
            <a href="https://wa.me/923224564484" class="social-link" target="_blank" title="WhatsApp">
                <i class="fab fa-whatsapp"></i>
            </a>
            <a href="#" class="social-link" target="_blank" title="Facebook">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="social-link" target="_blank" title="Instagram">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="#" class="social-link" target="_blank" title="Twitter">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="#" class="social-link" target="_blank" title="YouTube">
                <i class="fab fa-youtube"></i>
            </a>
        </div>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="footer">
        <div class="footer-container">
            <!-- Logo Section -->
            <div class="footer-section footer-logo-section">
                <div class="logo-wrapper">
                    <!-- Option 1: Use your uploaded image directly -->
                    <img src="assets/img/logo2.png" alt="GAMCA Medical Center Logo">
                    
                    <!-- Option 2: Use a high-quality GAMCA logo from search results -->
                    <!-- <img src="https://kimi-web-img.moonshot.cn/img/content.jdmagicbox.com/274d1e86e8e94aa2cc76b8381bdddd040848a600.jpg" alt="GAMCA Medical Center Logo"> -->
                    
                    <!-- Option 3: Use placeholder until you add your own -->
                    <!-- <img src="logo.png" alt="GAMCA Medical Center Logo"> -->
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
                    <a href="mailto:info@gamacacenter.pk">info@wafidgamaca.pk</a>
                    <a href="tel:+923392024786">+923344133379</a>
                    <a href="tel:+923204994990">+923244163162</a>
                    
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
    "@type": "ContactPage",
    "name": "Contact Wafid GAMCA Pakistan",
    "url": "https://wafidgamca.pk/contact-us.php",
    "mainEntity": {
        "@type": "MedicalBusiness",
        "name": "Wafid GAMCA Pakistan",
        "telephone": "+92-339-2024786",
        "email": "wafidgamaca@gmail.com",
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "PK",
            "addressLocality": "Lahore"
        },
        "openingHours": "Mo-Sa 09:00-21:00, Su 10:00-18:00"
    }
}
</script>

</body>
</html>