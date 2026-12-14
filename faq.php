<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// SEO Meta Data
$page_title = "FAQs | GAMCA Medical Appointment Pakistan - Wafid Medical Help";
$meta_description = "Frequently asked questions about GAMCA/Wafid medical appointments in Pakistan. Find answers about booking, cancellation, medical centers, test results, and more.";
$meta_keywords = "GAMCA FAQ, Wafid questions, medical appointment help, GCC medical FAQ, GAMCA booking questions, medical test Pakistan";
$canonical_url = "https://wafidgamca.pk/faqs.php";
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
        
        /* FAQ Accordion Styles */
        .faq-container { margin-top: 40px; }
        
        .faq-category {
            margin-bottom: 50px;
        }
        
        .faq-category-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark-bg);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--primary-green);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .faq-category-title i {
            color: var(--primary-green);
            font-size: 28px;
        }
        
        .accordion-item {
            border: none;
            margin-bottom: 15px;
            border-radius: 12px !important;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            background: #f8f9fa;
        }
        
        .accordion-button {
            padding: 20px 25px;
            font-size: 17px;
            font-weight: 600;
            color: #333;
            background: #f8f9fa;
            border: none;
            box-shadow: none !important;
        }
        
        .accordion-button:not(.collapsed) {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: #fff;
        }
        
        .accordion-button:not(.collapsed)::after {
            filter: brightness(0) invert(1);
        }
        
        .accordion-button:focus {
            box-shadow: none;
            border-color: transparent;
        }
        
        .accordion-body {
            padding: 25px;
            color: #555;
            font-size: 15px;
            line-height: 1.8;
            background: #fff;
        }
        
        .accordion-body ul {
            padding-left: 20px;
            margin-bottom: 15px;
        }
        
        .accordion-body li {
            margin-bottom: 10px;
            position: relative;
        }
        
        .accordion-body li::marker {
            color: var(--primary-green);
        }
        
        .accordion-body strong {
            color: #333;
        }
        
        .accordion-body a {
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 500;
        }
        
        .accordion-body a:hover {
            text-decoration: underline;
        }
        
        /* Countries Grid */
        .countries-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 12px;
            margin: 20px 0;
        }
        
        .country-tag {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 12px 15px;
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
            color: #333;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
        }
        
        .country-tag:hover {
            border-color: var(--primary-green);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.15);
        }
        
        /* Contact Box */
        .contact-box {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: #fff;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            margin-top: 50px;
        }
        
        .contact-box h3 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .contact-box p {
            font-size: 16px;
            margin-bottom: 25px;
            opacity: 0.95;
        }
        
        .contact-box a {
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            border-bottom: 2px solid rgba(255,255,255,0.5);
            transition: all 0.3s;
        }
        
        .contact-box a:hover {
            border-bottom-color: #fff;
        }
        
        .whatsapp-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #25d366;
            color: #fff !important;
            padding: 15px 35px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            text-decoration: none;
            margin-top: 20px;
            transition: all 0.3s;
            border: none !important;
        }
        
        .whatsapp-btn:hover {
            background: #128c7e;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(37, 211, 102, 0.3);
        }
        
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
            
            .countries-grid {
                grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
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
            
            .countries-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .accordion-button {
                font-size: 15px;
                padding: 15px 20px;
            }
            
            .contact-box {
                padding: 30px 20px;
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
        <h1>Frequently Asked <span>Questions</span></h1>
        <p>Find answers to common questions about GAMCA/Wafid medical appointments</p>
    </div>
</section>

<!-- Content Section -->
<section class="content-section">
    <div class="container-custom">
        
        <div class="faq-container">
            
            <!-- About Program -->
            <div class="faq-category">
                <h2 class="faq-category-title"><i class="fas fa-info-circle"></i> About GAMCA/Wafid Program</h2>
                
                <div class="accordion" id="accordionAbout">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                What is GAMCA/Wafid Program?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionAbout">
                            <div class="accordion-body">
                                <p>Wafid is a program under the umbrella of the Gulf Health Council that enables individuals bound to work or reside in the GCC to book their medical check-up appointments and ensuring that they are fit.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                List of countries under the program
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
                            <div class="accordion-body">
                                <p>The following countries are part of the GAMCA/Wafid medical program:</p>
                                <div class="countries-grid">
                                    <div class="country-tag">Bangladesh</div>
                                    <div class="country-tag">Egypt</div>
                                    <div class="country-tag">India</div>
                                    <div class="country-tag">Ethiopia</div>
                                    <div class="country-tag">Ghana</div>
                                    <div class="country-tag">Indonesia</div>
                                    <div class="country-tag">Jordan</div>
                                    <div class="country-tag">Kenya</div>
                                    <div class="country-tag">Lebanon</div>
                                    <div class="country-tag">Mali</div>
                                    <div class="country-tag">Morocco</div>
                                    <div class="country-tag">Nepal</div>
                                    <div class="country-tag">Nigeria</div>
                                    <div class="country-tag">Pakistan</div>
                                    <div class="country-tag">Philippines</div>
                                    <div class="country-tag">Sri Lanka</div>
                                    <div class="country-tag">Sudan</div>
                                    <div class="country-tag">Tanzania</div>
                                    <div class="country-tag">Thailand</div>
                                    <div class="country-tag">Turkey</div>
                                    <div class="country-tag">Uganda</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Booking -->
            <div class="faq-category">
                <h2 class="faq-category-title"><i class="fas fa-calendar-check"></i> Booking & Appointments</h2>
                
                <div class="accordion" id="accordionBooking">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                How to book an appointment on the website?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionBooking">
                            <div class="accordion-body">
                                <p>To register for the medical test please follow these steps:</p>
                                <ul>
                                    <li>Access the booking link</li>
                                    <li>Press <strong>book an appointment</strong> button</li>
                                    <li>Choose the country, the city and the travelling country (the medical center will be assigned automatically as per the city)</li>
                                    <li>Enter all required information and press submit (please double check all data & info before submitting)</li>
                                    <li>Fill the payment page, please note that the expiry date is year then month (YY MM) and make sure that all credit card details are entered right, press pay button</li>
                                    <li>You get the slip for the medical exam, please visit the medical center at the earliest to do your medical examination</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                How can the applicant generate his slip?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionBooking">
                            <div class="accordion-body">
                                <p>From <strong>print GCC slip</strong> tab, please enter the passport and the nationality then press generate.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive">
                                The applicant can't make the payment - What to do?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionBooking">
                            <div class="accordion-body">
                                <p>Please check the following and make sure that:</p>
                                <ul>
                                    <li>There is no bank issue</li>
                                    <li>All credit card details are correct on the payment confirmation page</li>
                                    <li>Credit card is valid with enough balance</li>
                                    <li>The expire date is entered correctly as year then month (YYMM)</li>
                                    <li>Try to pay again using another card</li>
                                    <li>Check the internet network or try another internet browser</li>
                                </ul>
                                <p><strong>In case the issue persists:</strong> Please send the issue to <a href="mailto:support@wafid.com">support@wafid.com</a> and provide us with passport number and screenshot for the error.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix">
                                How to know the location of the medical centers in every country & city?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionBooking">
                            <div class="accordion-body">
                                <ul>
                                    <li>From <strong>Medical Centers List</strong> Tab, please select the country and the city, all medical centers for the determined city will be displayed.</li>
                                    <li>You can also enter any medical center name, and the medical center details will be displayed.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven">
                                Can the applicant cancel the Slip after generating?
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionBooking">
                            <div class="accordion-body">
                                <p>For any queries regarding slip cancellations, please contact <a href="mailto:gamcacenter0@gmail.com">gamcacenter0@gmail.com</a> or visit our <a href="cancellation-policy.php">cancellation policy page</a>.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Medical Examination -->
            <div class="faq-category">
                <h2 class="faq-category-title"><i class="fas fa-hospital"></i> Medical Examination</h2>
                
                <div class="accordion" id="accordionMedical">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight">
                                How can the applicant check the status after doing the medical examination?
                            </button>
                        </h2>
                        <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionMedical">
                            <div class="accordion-body">
                                <p>From the <strong>check candidate status</strong> tab, enter the passport number and the Nationality or the slip number.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNine">
                                Can the applicant choose specific medical center?
                            </button>
                        </h2>
                        <div id="collapseNine" class="accordion-collapse collapse" data-bs-parent="#accordionMedical">
                            <div class="accordion-body">
                                <p>The applicant <strong>can't choose</strong> the medical center since the medical center is assigned automatically as per the selected city and country.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTen">
                                Can the applicant change the city after generating the slip?
                            </button>
                        </h2>
                        <div id="collapseTen" class="accordion-collapse collapse" data-bs-parent="#accordionMedical">
                            <div class="accordion-body">
                                <p>Change of city is possible after the expiry of the current appointment slip, and the validity of the slip is available on the slip. After that you may generate new slip with desired city.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEleven">
                                Within how many days a result of the medical examination appears?
                            </button>
                        </h2>
                        <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionMedical">
                            <div class="accordion-body">
                                <p>The medical examination result appears within <strong>26 days</strong>.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwelve">
                                From any age, the expatriate can register on the site?
                            </button>
                        </h2>
                        <div id="collapseTwelve" class="accordion-collapse collapse" data-bs-parent="#accordionMedical">
                            <div class="accordion-body">
                                <p>The applicant can book an appointment <strong>from any age</strong>.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThirteen">
                                After generating the slip when should the applicant visit the medical center?
                            </button>
                        </h2>
                        <div id="collapseThirteen" class="accordion-collapse collapse" data-bs-parent="#accordionMedical">
                            <div class="accordion-body">
                                <p>The applicant should visit the medical center at the <strong>earliest</strong>, if possible, visit the medical center directly after generating the slip.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Fees & Payments -->
            <div class="faq-category">
                <h2 class="faq-category-title"><i class="fas fa-dollar-sign"></i> Fees & Payments</h2>
                
                <div class="accordion" id="accordionFees">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFourteen">
                                How much is the medical appointment?
                            </button>
                        </h2>
                        <div id="collapseFourteen" class="accordion-collapse collapse" data-bs-parent="#accordionFees">
                            <div class="accordion-body">
                                <p><strong>$10 per applicant</strong> for an appointment.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFifteen">
                                In case the applicant paid but the slip hasn't been generated
                            </button>
                        </h2>
                        <div id="collapseFifteen" class="accordion-collapse collapse" data-bs-parent="#accordionFees">
                            <div class="accordion-body">
                                <p>Please contact <a href="mailto:gamcacenter0@gmail.com">gamcacenter0@gmail.com</a> and provide the following documents and info:</p>
                                <ul>
                                    <li>Nationality</li>
                                    <li>Date and time of access</li>
                                    <li>Passport number</li>
                                    <li>Name</li>
                                    <li>Credit Card number</li>
                                    <li>Card name owner</li>
                                    <li>E-mail</li>
                                    <li>Copy of the credit card</li>
                                    <li>Bank statement</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSixteen">
                                In case the applicant paid twice and wanted to refund the first amount?
                            </button>
                        </h2>
                        <div id="collapseSixteen" class="accordion-collapse collapse" data-bs-parent="#accordionFees">
                            <div class="accordion-body">
                                <p>Please contact <a href="mailto:gamcacenter0@gmail.com">gamcacenter0@gmail.com</a> with the following details:</p>
                                <ul>
                                    <li>Nationality</li>
                                    <li>Date and time of access</li>
                                    <li>Passport number</li>
                                    <li>Name</li>
                                    <li>Credit Card number</li>
                                    <li>Card name owner</li>
                                    <li>E-mail</li>
                                    <li>Copy of the credit card</li>
                                    <li>Bank statement</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Changes & Updates -->
            <div class="faq-category">
                <h2 class="faq-category-title"><i class="fas fa-edit"></i> Changes & Updates</h2>
                
                <div class="accordion" id="accordionChanges">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeventeen">
                                How can the applicant change the wrong data?
                            </button>
                        </h2>
                        <div id="collapseSeventeen" class="accordion-collapse collapse" data-bs-parent="#accordionChanges">
                            <div class="accordion-body">
                                <p>In case if the applicant entered wrong data like passport number, name, nationality, profession, date of birth, visa number and date, passport expiry date, passport issue date, passport issue place, follow these instructions:</p>
                                <ol>
                                    <li>The applicant should <strong>contact the medical center</strong> and ask them to submit change request as change candidate details or as change Medical exam request</li>
                                    <li>Ask the medical center for the <strong>change request number</strong> and change request submission date</li>
                                    <li>The change request is <strong>for free</strong> and the applicant shouldn't pay any money for it</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEighteen">
                                Can the applicant change the examination Date?
                            </button>
                        </h2>
                        <div id="collapseEighteen" class="accordion-collapse collapse" data-bs-parent="#accordionChanges">
                            <div class="accordion-body">
                                <p><strong>No</strong>, the examination date can't be changed or edited. Examination date is calculated automatically from the day the medical exam is approved.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNineteen">
                                Can the applicant change the expiry date of the report?
                            </button>
                        </h2>
                        <div id="collapseNineteen" class="accordion-collapse collapse" data-bs-parent="#accordionChanges">
                            <div class="accordion-body">
                                <p>The expiry date of the report is calculated from the <strong>modified date</strong> not the examination date.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwenty">
                                Can an applicant book from a different country than his nationality?
                            </button>
                        </h2>
                        <div id="collapseTwenty" class="accordion-collapse collapse" data-bs-parent="#accordionChanges">
                            <div class="accordion-body">
                                <p><strong>Yes</strong>, he can. He should select the country that he wants to do the examination in and select his nationality. For example, if he is Indian but resident in Sudan, he can submit application to medical center in Sudan.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwentyOne">
                                If an Applicant has a valid medical report, when can he rebook?
                            </button>
                        </h2>
                        <div id="collapseTwentyOne" class="accordion-collapse collapse" data-bs-parent="#accordionChanges">
                            <div class="accordion-body">
                                <p>The applicant can rebook another medical appointment <strong>after 2 months</strong>.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Technical Issues -->
            <div class="faq-category">
                <h2 class="faq-category-title"><i class="fas fa-laptop-medical"></i> Technical Issues</h2>
                
                <div class="accordion" id="accordionTech">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwentyTwo">
                                If the system is down or unstable?
                            </button>
                        </h2>
                        <div id="collapseTwentyTwo" class="accordion-collapse collapse" data-bs-parent="#accordionTech">
                            <div class="accordion-body">
                                <ul>
                                    <li>Please try another Browser</li>
                                    <li>Make sure that you have stable internet network</li>
                                    <li>Contact support <a href="mailto:gamcacenter0@gmail.com">gamcacenter0@gmail.com</a>, mention the country and provide screenshot for the error</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwentyThree">
                                In case the applicant faces any technical issues
                            </button>
                        </h2>
                        <div id="collapseTwentyThree" class="accordion-collapse collapse" data-bs-parent="#accordionTech">
                            <div class="accordion-body">
                                <p>Please contact support <a href="mailto:gamcacenter0@gmail.com">gamcacenter0@gmail.com</a> and provide screenshots in the email.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Medical Fitness -->
            <div class="faq-category">
                <h2 class="faq-category-title"><i class="fas fa-heartbeat"></i> Medical Fitness Criteria</h2>
                
                <div class="accordion" id="accordionFitness">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwentyFour">
                                What are the cases that are evaluated as unfit status?
                            </button>
                        </h2>
                        <div id="collapseTwentyFour" class="accordion-collapse collapse" data-bs-parent="#accordionFitness">
                            <div class="accordion-body">
                                <p><strong>Infectious Diseases:</strong></p>
                                <ol>
                                    <li>HIV positive (AIDS)</li>
                                    <li>Hepatitis (B) Surface Antigen Positive</li>
                                    <li>Hepatitis C Antibody – positive</li>
                                    <li>Microfilaria and Malaria</li>
                                    <li>Leprosy</li>
                                    <li>Any abnormal chest X-ray manifestations including, but not limited to:
                                        <ul>
                                            <li>Active or past evidence of TB</li>
                                            <li>Pulmonary fibrosis and pulmonary calcification</li>
                                            <li>Pleural effusion</li>
                                            <li>Lymphadenopathy</li>
                                        </ul>
                                    </li>
                                </ol>
                                
                                <p><strong>Non-infectious diseases:</strong></p>
                                <ol>
                                    <li>Renal failure</li>
                                    <li>Liver failure or hepatic insufficiency</li>
                                    <li>Heart failure</li>
                                    <li>Uncontrolled Hypertension</li>
                                    <li>Uncontrolled diabetes</li>
                                    <li>Different types of cancer</li>
                                    <li>Psychiatric and neurological disorders</li>
                                    <li>Any distortion, amputation or physical disability impeding the applicant's performance</li>
                                    <li>Hemoglobin below 79/100dl</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
        <!-- Contact Box -->
        <div class="contact-box">
            <h3><i class="fas fa-headset"></i> Still Have Questions?</h3>
            <p>If you couldn't find the answer you're looking for, feel free to contact us directly. Our support team is available to help you with any GAMCA/Wafid related queries.</p>
            <p>Email: <a href="mailto:info@wafidgamaca.pk">info@wafidgamaca.pk</a></p>
            <a href="https://wa.me/923344133379?text=Hello%20I%20have%20a%20question%20about%20GAMCA%0AThank%20you" class="whatsapp-btn" target="_blank">
                <i class="fab fa-whatsapp"></i> Chat on WhatsApp
            </a>
        </div>
        
    </div>
</section>

<!-- Floating WhatsApp Chat Button -->
<a href="https://wa.me/923344133379?text=Hello%20I%20have%20a%20question%20about%20GAMCA%0AThank%20you" 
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
                    <a href="faqs.php">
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
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "What is GAMCA/Wafid Program?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Wafid is a program under the umbrella of the Gulf Health Council that enables individuals bound to work or reside in the GCC to book their medical check-up appointments and ensuring that they are fit."
            }
        },
        {
            "@type": "Question",
            "name": "How to book an appointment on the website?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "To register for the medical test: Access the booking link, press book an appointment button, choose country, city and travelling country, enter all required information, fill payment page with credit card details (expiry format: YYMM), and get your medical exam slip."
            }
        },
        {
            "@type": "Question",
            "name": "How much is the medical appointment?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "$10 per applicant for an appointment."
            }
        },
        {
            "@type": "Question",
            "name": "Within how many days a result of the medical examination appears?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "The medical examination result appears within 26 days."
            }
        }
    ]
}
</script>

</body>
</html>