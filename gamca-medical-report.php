<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// SEO Meta Data
$page_title = "GAMCA Medical Report 2026 | Check GCC Medical Test Status Online";
$meta_description = "Complete guide to GAMCA medical report 2026. Check your GCC medical test status online for Saudi Arabia, UAE, Qatar, Oman, Bahrain, Kuwait. Wafid medical report explained.";
$meta_keywords = "GAMCA medical report, Wafid medical report, GCC medical status, Saudi Arabia medical report, check medical report online, GAMCA test results";
$canonical_url = "https://wafidgamca.pk/gamca-medical-report.php";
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
        
        .top-strip { background: #f2f2f2; padding: 12px 0; text-align: center; position: sticky; top: 0; z-index: 1030; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .top-strip-container { display: flex; justify-content: center; align-items: center; gap: 15px; flex-wrap: wrap; max-width: 1200px; margin: 0 auto; padding: 0 15px; }
        .top-strip-btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 25px; border-radius: 6px; color: #fff; font-weight: 600; font-size: 14px; text-decoration: none; transition: all 0.3s; }
        .top-strip-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.2); color: #fff; }
        .btn-book { background: #6bb6d6; } .btn-whatsapp { background: #4cc173; } .btn-cancel { background: #6bb6d6; }
        
        .navbar-custom { background: var(--dark-bg); padding: 10px 0; }
        .navbar-custom .nav-link { color: #fff !important; margin: 0 15px; font-weight: 500; position: relative; }
        .navbar-custom .nav-link:hover, .navbar-custom .nav-link.active { color: var(--btn-green) !important; }
        .navbar-custom .nav-link.active::after { content: ""; position: absolute; left: 0; bottom: -5px; width: 100%; height: 3px; background: var(--btn-green); border-radius: 2px; }
        
        .page-header { background: linear-gradient(135deg, #1a1a1a 0%, #2c2c2c 100%); padding: 80px 20px; text-align: center; color: #fff; }
        .page-header h1 { font-size: 42px; font-weight: 800; margin-bottom: 15px; }
        .page-header h1 span { color: var(--btn-green); }
        .page-header p { font-size: 18px; color: #ccc; max-width: 800px; margin: 0 auto; }
        
        .content-section { padding: 80px 20px; background: #fff; }
        .container-custom { max-width: 1000px; margin: 0 auto; }
        
        .content-block { margin-bottom: 50px; }
        .content-block h2 { font-size: 32px; font-weight: 700; margin-bottom: 25px; color: #333; display: flex; align-items: center; gap: 15px; }
        .content-block h2 i { color: var(--primary-green); }
        .content-block p { color: #555; margin-bottom: 20px; font-size: 17px; line-height: 1.9; }
        .content-block strong { color: #333; }
        
        .highlight-text { background: linear-gradient(120deg, rgba(40,167,69,0.1) 0%, rgba(40,167,69,0.05) 100%); padding: 5px 10px; border-radius: 5px; font-weight: 600; color: var(--dark-green); }
        
        .info-card { background: #f8f9fa; border-radius: 15px; padding: 35px; margin: 30px 0; border-left: 5px solid var(--primary-green); }
        .info-card h3 { font-size: 24px; font-weight: 700; margin-bottom: 20px; color: #333; }
        
        .feature-list { list-style: none; margin: 25px 0; }
        .feature-list li { padding: 15px 0; padding-left: 40px; position: relative; color: #444; font-size: 16px; border-bottom: 1px solid #eee; }
        .feature-list li:last-child { border-bottom: none; }
        .feature-list li i { position: absolute; left: 0; top: 15px; color: var(--primary-green); font-size: 20px; }
        
        .check-status-box { background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%); color: #fff; padding: 50px; border-radius: 20px; text-align: center; margin: 50px 0; }
        .check-status-box h3 { font-size: 28px; font-weight: 700; margin-bottom: 15px; }
        .check-status-box p { margin-bottom: 25px; opacity: 0.9; }
        .btn-check { background: #fff; color: var(--primary-green); padding: 15px 40px; border-radius: 50px; font-weight: 700; text-decoration: none; display: inline-block; transition: all 0.3s; }
        .btn-check:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        
        .report-timeline { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 40px 0; }
        .timeline-item { background: #fff; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-top: 4px solid var(--primary-green); }
        .timeline-item i { font-size: 40px; color: var(--primary-green); margin-bottom: 15px; }
        .timeline-item h4 { font-size: 18px; font-weight: 700; margin-bottom: 10px; color: #333; }
        .timeline-item p { color: #666; font-size: 14px; }
        
        .appeal-box { background: #fff3cd; border: 2px solid #ffc107; border-radius: 12px; padding: 30px; margin: 30px 0; }
        .appeal-box h4 { color: #856404; font-weight: 700; margin-bottom: 15px; display: flex; align-items: center; gap: 10px; }
        .appeal-box h4 i { color: #ffc107; }
        .appeal-box p { color: #856404; margin-bottom: 0; }
        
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
            .content-block h2 { font-size: 24px; }
            .check-status-box { padding: 30px 20px; }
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
                    <a class="nav-link dropdown-toggle active" href="#" data-bs-toggle="dropdown">Medical Examinations</a>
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
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact us</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>GAMCA Medical <span>Report</span> 2026</h1>
        <p>Complete guide to GCC medical test, status check, and understanding your Wafid medical report for Saudi Arabia, UAE, Qatar, Oman, Bahrain, and Kuwait</p>
    </div>
</section>

<!-- Content Section -->
<section class="content-section">
    <div class="container-custom">
        
        <div class="content-block">
            <p>When planning to work in a GCC country such as <strong>Saudi Arabia, Qatar, Oman, Bahrain, UAE, or Kuwait</strong>, one of the first requirements is a <span class="highlight-text">GAMCA medical report</span>. This report certifies that an expatriate worker is medically fit and free from infectious or chronic diseases that could affect public health. Without this report, no work visa application for GCC employment can move forward.</p>
            
            <p>The GAMCA medical report, also known as the <strong>Wafid medical report</strong>, is issued after a mandatory health screening conducted at approved GAMCA (Gulf Approved Medical Centers Association) clinics. This document is proof of your medical fitness and is directly linked to your passport and visa application. Every expatriate traveling for employment in GCC states must go through this process before departure, making it one of the most crucial steps in securing overseas employment.</p>
        </div>
        
        <div class="info-card">
            <h3><i class="fas fa-shield-alt" style="color: var(--primary-green);"></i> Why GAMCA Medical Report is Important</h3>
            <p>The medical report is not just a formality. It serves as an official assurance to GCC governments that workers entering their countries are free of communicable diseases such as:</p>
            <ul class="feature-list">
                <li><i class="fas fa-virus"></i> HIV/AIDS</li>
                <li><i class="fas fa-virus"></i> Hepatitis B & C</li>
                <li><i class="fas fa-lungs"></i> Tuberculosis (TB)</li>
                <li><i class="fas fa-disease"></i> Syphilis and other infectious diseases</li>
                <li><i class="fas fa-heartbeat"></i> Chronic illnesses that might limit work ability</li>
            </ul>
            <p>Employers rely on the GAMCA report to finalize contracts, and immigration authorities use it as part of the visa approval process.</p>
        </div>
        
        <div class="content-block">
            <h2><i class="fas fa-clipboard-list"></i> Understanding Your Medical Report</h2>
            <p>Being declared unfit can be stressful, but there are procedures in place to handle such cases. If you disagree with the findings, you may file an appeal and request a re-examination. In some cases, medical reports may reflect temporary health issues such as infections that can be treated. Once resolved, candidates are often eligible for a retest. However, some conditions like chronic communicable diseases might permanently prevent approval.</p>
        </div>
        
        <div class="report-timeline">
            <div class="timeline-item">
                <i class="fas fa-calendar-plus"></i>
                <h4>Book Appointment</h4>
                <p>Schedule online or via WhatsApp</p>
            </div>
            <div class="timeline-item">
                <i class="fas fa-hospital"></i>
                <h4>Medical Test</h4>
                <p>Visit approved GAMCA center</p>
            </div>
            <div class="timeline-item">
                <i class="fas fa-flask"></i>
                <h4>Lab Processing</h4>
                <p>Blood tests & X-ray analysis</p>
            </div>
            <div class="timeline-item">
                <i class="fas fa-file-medical-alt"></i>
                <h4>Report Issued</h4>
                <p>Online within 24-48 hours</p>
            </div>
        </div>
        
        <div class="content-block">
            <h2><i class="fas fa-laptop-medical"></i> 2026 Digital-First Process</h2>
            <p>With every passing year, GCC health authorities update medical guidelines to match global health standards. In <strong>2026</strong>, the process remains digital-first, with online registration mandatory through the <strong>Wafid portal</strong>. Many countries have also streamlined report delivery, ensuring that results are directly uploaded and accessible online without requiring multiple visits to medical centers.</p>
        </div>
        
        <div class="appeal-box">
            <h4><i class="fas fa-exclamation-circle"></i> Medical Unfit - What to Do?</h4>
            <p>If declared medically unfit, you have the right to appeal within 30 days. Contact our support team for guidance on the appeal process and re-examination procedures.</p>
        </div>
        
        <div class="check-status-box">
            <h3><i class="fas fa-search"></i> Check Your Medical Report Status</h3>
            <p>Enter your passport number to check your GAMCA/Wafid medical report status online</p>
            <a href="https://wafid.com/appointment-status/" target="_blank" class="btn-check"><i class="fas fa-external-link-alt"></i> Check Status on Wafid</a>
        </div>
        
        <div class="content-block">
            <h2><i class="fas fa-lightbulb"></i> Final Thoughts</h2>
            <p>The <strong>GAMCA medical report</strong> is a vital document for anyone seeking employment in the GCC region. It ensures that the workforce entering the Gulf is healthy, protecting both workers and the wider community. By understanding the process, from online registration to medical tests, report collection, and appeals, you can approach your employment journey with confidence and clarity.</p>
        </div>
        
    </div>
</section>

<!-- Footer -->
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

</body>
</html>