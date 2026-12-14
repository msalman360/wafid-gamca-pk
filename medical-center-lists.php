<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/config/db.php';

// SEO Meta Data
$page_title = "GAMCA Medical Center Lists 2026 | Approved Centers in Pakistan";
$meta_description = "Complete list of GAMCA approved medical centers in Pakistan 2026. Find centers in Karachi, Lahore, Islamabad, Rawalpindi, Multan, Gujranwala, Peshawar with addresses and contact info.";
$meta_keywords = "GAMCA medical centers, GAMCA approved centers Pakistan, medical center list, Karachi GAMCA center, Lahore GAMCA center, Islamabad medical center";
$canonical_url = "https://wafidgamca.pk/medical-center-lists.php";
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
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #28a745;
            --dark-green: #1e7e34;
            --sky-blue: #6bb6d6;
            --btn-green: #4cc173;
            --dark-bg: #2e2e2e;
            --card-bg: #3a3a3a;
            --gold: #d4af37;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Outfit', sans-serif; background: var(--card-bg); line-height: 1.6; }
        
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
        .page-header { background: var(--card-bg); padding: 60px 20px 40px; text-align: center; color: #fff; }
        .page-header h1 { font-size: 42px; font-weight: 800; margin-bottom: 15px; color: #fff; }
        .page-header p { font-size: 20px; color: #ccc; font-weight: 600; }
        
        /* Centers Section - Dark Background */
        .centers-section { padding: 40px 20px 80px; background: var(--card-bg); }
        .container-custom { max-width: 1400px; margin: 0 auto; }
        
        /* Center Cards Grid */
        .centers-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr)); 
            gap: 30px; 
        }
        
        .center-card { 
            background: #fff; 
            border-radius: 25px; 
            padding: 35px 30px; 
            text-align: center; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }
        
        .center-card:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 20px 50px rgba(0,0,0,0.3); 
        }
        
        /* Circular Image */
        .center-image { 
            width: 200px; 
            height: 200px; 
            margin: 0 auto 25px; 
            border-radius: 50%; 
            overflow: hidden; 
            border: 3px solid #8e44ad; 
            position: relative;
        }
        
        .center-image img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            transition: transform 0.5s; 
        }
        
        .center-card:hover .center-image img { 
            transform: scale(1.1); 
        }
        
        /* City Name */
        .center-card h3 { 
            font-size: 24px; 
            font-weight: 700; 
            margin-bottom: 8px; 
            color: #333; 
        }
        
        /* Center Name */
        .center-name { 
            font-size: 16px; 
            font-weight: 600; 
            color: #555; 
            margin-bottom: 12px; 
        }
        
        /* Address */
        .center-address { 
            font-size: 13px; 
            font-weight: 600; 
            color: #333; 
            margin-bottom: 25px; 
            line-height: 1.5; 
            padding: 0 10px;
        }
        
        /* Book Appointment Button */
        .btn-book-dark { 
            background: #3a3a3a; 
            color: #fff; 
            padding: 14px 30px; 
            border-radius: 30px; 
            text-decoration: none; 
            display: block; 
            font-weight: 600; 
            font-size: 15px;
            margin-bottom: 12px; 
            transition: all 0.3s; 
            border: none;
        }
        
        .btn-book-dark:hover { 
            background: #2a2a2a; 
            color: #fff; 
            transform: translateY(-2px); 
        }
        
        /* WhatsApp Button */
        .btn-whatsapp-card { 
            background: var(--btn-green); 
            color: #fff; 
            padding: 12px 20px; 
            border-radius: 30px; 
            text-decoration: none; 
            display: flex; 
            align-items: center; 
            justify-content: flex-start;
            gap: 12px; 
            font-weight: 600; 
            transition: all 0.3s; 
            position: relative;
            overflow: hidden;
        }
        
        .btn-whatsapp-card:hover { 
            background: #3cb062; 
            color: #fff; 
            transform: translateY(-2px); 
        }
        
        .btn-whatsapp-card img { 
            width: 40px; 
            height: 40px; 
            border-radius: 50%; 
        }
        
        .whatsapp-text { 
            text-align: left; 
            line-height: 1.3; 
        }
        
        .whatsapp-text small { 
            display: block; 
            font-size: 11px; 
            opacity: 0.9; 
        }
        
        .whatsapp-text small span { 
            background: rgba(255,255,255,0.3); 
            padding: 2px 6px; 
            border-radius: 4px; 
            font-size: 9px; 
            margin-left: 5px;
        }
        
        .whatsapp-text .chat-text { 
            font-size: 14px; 
            font-weight: 700; 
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

/* Animation */
@keyframes floatIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Pulse animation for attention */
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
    0% {
        transform: scale(1);
        opacity: 0.3;
    }
    50% {
        transform: scale(1.2);
        opacity: 0;
    }
    100% {
        transform: scale(1);
        opacity: 0.3;
    }
}

/* Mobile Responsive */
@media (max-width: 768px) {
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
        display: none; /* Hide text on mobile, show only icon */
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
        
        @media (max-width: 768px) {
            .top-strip-container { flex-direction: column; }
            .top-strip-btn { width: 100%; justify-content: center; }
            .page-header h1 { font-size: 28px; }
            .centers-grid { grid-template-columns: 1fr; }
            .center-image { width: 160px; height: 160px; }
        }
    </style>
</head>
<body>

<!-- Top Strip -->
<div class="top-strip">
    <div class="top-strip-container">
        <a href="booking.php" class="top-strip-btn btn-book"><i class="fas fa-calendar-check"></i> Book Appointment</a>
        <a href="https://wa.me/923224564484" class="top-strip-btn btn-whatsapp" target="_blank"><i class="fab fa-whatsapp"></i> Appointment On WhatsApp</a>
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
        <h1>Gamca Medical Center lists</h1>
        <p>GAMCA medical centers in pakistan</p>
    </div>
</section>

<!-- Centers Section -->
<section class="centers-section">
    <div class="container-custom">
        
        <div class="centers-grid">
            
            <!-- Islamabad -->
            <div class="center-card">
                <div class="center-image">
                    <img src="assets/img/Islamabad.jpg" alt="Islamabad - Faisal Mosque">
                </div>
                <h3>Islamabad</h3>
                <div class="center-name">Shifa International</div>
                <div class="center-address">Address: Sector H-8/4 Islamabad PAKISTAN</div>
                <a href="booking.php?city=islamabad" class="btn-book-dark">Book Appointment</a>
                <a href="https://wa.me/923344133379" class="btn-whatsapp-card" target="_blank">
                    <img src="assets/img/whatsappicon.png" alt="WhatsApp">
                    <div class="whatsapp-text">
                        <small>Gamca Medical Center <span>Online</span></small>
                        <div class="chat-text">Chat with us</div>
                    </div>
                </a>
            </div>
            
            <!-- Lahore -->
            <div class="center-card">
                <div class="center-image">
                    <img src="assets/img/Lahore.jpg" alt="Lahore - Minar-e-Pakistan">
                </div>
                <h3>Lahore</h3>
                <div class="center-name">Infinity Diagnostic Center</div>
                <div class="center-address">Address: 81-R/1 Johar Town, Lahore Pakistan.</div>
                <a href="booking.php?city=lahore" class="btn-book-dark">Book Appointment</a>
                <a href="https://wa.me/923344133379" class="btn-whatsapp-card" target="_blank">
                    <img src="assets/img/whatsappicon.png" alt="WhatsApp">
                    <div class="whatsapp-text">
                        <small>Gamca Medical Center <span>Online</span></small>
                        <div class="chat-text">Chat with us</div>
                    </div>
                </a>
            </div>
            
            <!-- Karachi -->
            <div class="center-card">
                <div class="center-image">
                    <img src="assets/img/karachi.jpg" alt="Karachi - Mazar-e-Quaid">
                </div>
                <h3>Karachi</h3>
                <div class="center-name">Al-Raed Medical Diagnostic Center</div>
                <div class="center-address">Address: H.No. 17-D, Block 6, P.E.C.H.S, Shahrah-e-Faisal, Karachi – Pakistan.</div>
                <a href="booking.php?city=karachi" class="btn-book-dark">Book Appointment</a>
                <a href="https://wa.me/923344133379" class="btn-whatsapp-card" target="_blank">
                    <img src="assets/img/whatsappicon.png" alt="WhatsApp">
                    <div class="whatsapp-text">
                        <small>Gamca Medical Center <span>Online</span></small>
                        <div class="chat-text">Chat with us</div>
                    </div>
                </a>
            </div>
            
            <!-- Rawalpindi -->
            <div class="center-card">
                <div class="center-image">
                    <img src="assets/img/rawalpindi.webp" alt="Rawalpindi">
                </div>
                <h3>Rawalpindi</h3>
                <div class="center-name">Gulf Medical Centre</div>
                <div class="center-address">Address: Service Road West Shakrial Rawalpindi Pakistan</div>
                <a href="booking.php?city=rawalpindi" class="btn-book-dark">Book Appointment</a>
                <a href="https://wa.me/923344133379" class="btn-whatsapp-card" target="_blank">
                    <img src="assets/img/whatsappicon.png" alt="WhatsApp">
                    <div class="whatsapp-text">
                        <small>Gamca Medical Center <span>Online</span></small>
                        <div class="chat-text">Chat with us</div>
                    </div>
                </a>
            </div>
            
            <!-- Gujranwala -->
            <div class="center-card">
                <div class="center-image">
                    <img src="assets/img/Gujranwala" alt="Gujranwala">
                </div>
                <h3>Gujranwala</h3>
                <div class="center-name">Al Falaq Diagnostic Centre</div>
                <div class="center-address">Address: 10-DC Road, Gujranwala – Pakistan</div>
                <a href="booking.php?city=gujranwala" class="btn-book-dark">Book Appointment</a>
                <a href="https://wa.me/923344133379" class="btn-whatsapp-card" target="_blank">
                    <img src="assets/img/whatsappicon.png" alt="WhatsApp">
                    <div class="whatsapp-text">
                        <small>Gamca Medical Center <span>Online</span></small>
                        <div class="chat-text">Chat with us</div>
                    </div>
                </a>
            </div>
            
            <!-- Multan -->
            <div class="center-card">
                <div class="center-image">
                    <img src="assets/img/Multan.webp" alt="Multan - Shah Rukn-e-Alam">
                </div>
                <h3>Multan</h3>
                <div class="center-name">Horizon Medical Laboratory</div>
                <div class="center-address">Address: # 335/ XXII, Khanewal Road, Multan – Pakistan.</div>
                <a href="booking.php?city=multan" class="btn-book-dark">Book Appointment</a>
                <a href="https://wa.me/923344133379" class="btn-whatsapp-card" target="_blank">
                    <img src="assets/img/whatsappicon.png" alt="WhatsApp">
                    <div class="whatsapp-text">
                        <small>Gamca Medical Center <span>Online</span></small>
                        <div class="chat-text">Chat with us</div>
                    </div>
                </a>
            </div>
            
            <!-- Peshawar -->
            <div class="center-card">
                <div class="center-image">
                    <img src="assets/img/Peshawar.webp" alt="Peshawar - Bab-e-Khyber">
                </div>
                <h3>Peshawar</h3>
                <div class="center-name">Amal Medical Center</div>
                <div class="center-address">Address: Opp Hujra Achini payan, Ring Road, Peshawar Pakistan</div>
                <a href="booking.php?city=peshawar" class="btn-book-dark">Book Appointment</a>
                <a href="https://wa.me/923344133379" class="btn-whatsapp-card" target="_blank">
                    <img src="assets/img/whatsappicon.png" alt="WhatsApp">
                    <div class="whatsapp-text">
                        <small>Gamca Medical Center <span>Online</span></small>
                        <div class="chat-text">Chat with us</div>
                    </div>
                </a>
            </div>
            
            <!-- Sialkot -->
            <div class="center-card">
                <div class="center-image">
                    <img src="assets/img/sialkot.webp" alt="Sialkot">
                </div>
                <h3>Sialkot</h3>
                <div class="center-name">Nova Diagnostic Centre</div>
                <div class="center-address">Address: Main Road, Sialkot – Pakistan</div>
                <a href="booking.php?city=sialkot" class="btn-book-dark">Book Appointment</a>
                <a href="https://wa.me/923344133379" class="btn-whatsapp-card" target="_blank">
                    <img src="assets/img/whatsappicon.png" alt="WhatsApp">
                    <div class="whatsapp-text">
                        <small>Gamca Medical Center <span>Online</span></small>
                        <div class="chat-text">Chat with us</div>
                    </div>
                </a>
            </div>
            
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
                        <a href="#">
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
                        <a href="#">
                            <span class="check-icon">✓</span>
                            Contact
                        </a>
                    </li>
                    <li>
                        <a href="#">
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
    
<!-- Floating WhatsApp Chat Button -->
<a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" 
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
    

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>