<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Generate CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// SEO Meta Data
$page_title = "GAMCA Cancellation Policy 2026 | Cancel Medical Appointment Pakistan";
$meta_description = "Easy GAMCA/Wafid medical appointment cancellation policy for Pakistan. Cancel your GCC medical appointment online. Full refund policy for cancellation requests.";
$meta_keywords = "GAMCA cancellation, Wafid cancellation, medical appointment cancel, GCC medical cancellation, GAMCA refund policy";
$canonical_url = "https://wafidgamca.pk/cancellation-policy.php";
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
        .policy-card p { color: #555; margin-bottom: 15px; font-size: 16px; line-height: 1.8; }
        .policy-card strong { color: #333; }
        
        /* Cancellation Form Styles */
        .cancellation-form { background: #fff; border-radius: 20px; padding: 50px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); margin: 40px 0; border: 2px solid #e9ecef; }
        .form-header { text-align: center; margin-bottom: 40px; }
        .form-header h2 { color: #333; font-weight: 700; font-size: 32px; margin-bottom: 10px; }
        .form-header p { color: #666; font-size: 16px; }
        
        .form-group { margin-bottom: 25px; }
        .form-label { font-weight: 600; color: #333; margin-bottom: 8px; display: block; font-size: 15px; }
        .form-label span { color: #dc3545; }
        
        .form-control { 
            border: 2px solid #e9ecef; 
            border-radius: 10px; 
            padding: 14px 18px; 
            font-size: 15px; 
            transition: all 0.3s;
            font-family: 'Outfit', sans-serif;
        }
        .form-control:focus { 
            border-color: var(--primary-green); 
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25); 
        }
        
        .form-select { 
            border: 2px solid #e9ecef; 
            border-radius: 10px; 
            padding: 14px 18px; 
            font-size: 15px; 
            height: auto;
            font-family: 'Outfit', sans-serif;
        }
        
        textarea.form-control { resize: vertical; min-height: 120px; }
        
        .file-upload { 
            position: relative; 
            display: inline-block; 
            width: 100%; 
        }
        .file-upload input[type="file"] { 
            position: absolute; 
            left: 0; 
            top: 0; 
            opacity: 0; 
            cursor: pointer; 
            width: 100%; 
            height: 100%; 
        }
        .file-upload-label { 
            display: block; 
            padding: 15px; 
            border: 2px dashed #ced4da; 
            border-radius: 10px; 
            text-align: center; 
            color: #6c757d; 
            transition: all 0.3s; 
            cursor: pointer;
        }
        .file-upload:hover .file-upload-label { 
            border-color: var(--primary-green); 
            color: var(--primary-green); 
        }
        
        .submit-btn { 
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%); 
            color: #fff; 
            border: none; 
            padding: 16px 45px; 
            border-radius: 50px; 
            font-size: 18px; 
            font-weight: 600; 
            cursor: pointer; 
            transition: all 0.3s; 
            display: inline-flex; 
            align-items: center; 
            gap: 10px;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }
        .submit-btn:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4); 
            color: #fff;
        }
        
        .alert { border-radius: 10px; padding: 15px 20px; margin-bottom: 25px; border: none; }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid var(--primary-green); }
        .alert-danger { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        
        .highlight-box { background: linear-gradient(135deg, rgba(40,167,69,0.1) 0%, rgba(40,167,69,0.05) 100%); border: 2px solid var(--primary-green); border-radius: 12px; padding: 30px; margin: 30px 0; text-align: center; }
        .highlight-box h3 { color: var(--primary-green); font-weight: 700; margin-bottom: 15px; }
        
        .cities-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin: 30px 0; }
        .city-tag { background: #fff; padding: 15px 20px; border-radius: 8px; text-align: center; font-weight: 600; color: #333; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border: 2px solid #e0e0e0; transition: all 0.3s; }
        .city-tag:hover { border-color: var(--primary-green); transform: translateY(-3px); }
        
        .whatsapp-cta { background: #25d366; color: #fff; padding: 20px 40px; border-radius: 50px; text-decoration: none; display: inline-flex; align-items: center; gap: 15px; font-weight: 700; font-size: 18px; margin-top: 20px; transition: all 0.3s; }
        .whatsapp-cta:hover { background: #128c7e; color: #fff; transform: translateY(-3px); box-shadow: 0 10px 30px rgba(37, 211, 102, 0.3); }
        
        /* Steps */
        .steps-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin: 40px 0; }
        .step-card { background: #fff; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.08); position: relative; padding-top: 50px; }
        .step-number { position: absolute; top: -20px; left: 50%; transform: translateX(-50%); width: 50px; height: 50px; background: var(--primary-green); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 20px; }
        .step-card h4 { font-size: 20px; font-weight: 700; margin-bottom: 10px; color: #333; }
        .step-card p { color: #666; font-size: 15px; }
        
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
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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
        <h1>GAMCA <span>Cancellation</span> Policy</h1>
        <p>Easy and transparent cancellation process for your GAMCA/Wafid medical appointments</p>
    </div>
</section>

<!-- Content Section -->
<section class="content-section">
    <div class="container-custom">
        
        <div class="policy-card">
            <h2><i class="fas fa-headset"></i> GAMCA Cancellation Support</h2>
            <p>Whether you booked from <strong>Pakistan</strong> or <strong>overseas</strong>, our platform makes GAMCA/Wafid appointment cancellations <strong>easy and transparent</strong>.</p>
            
            <p>We understand that plans can change unexpectedly. That's why we offer a hassle-free cancellation policy that allows you to cancel your medical appointment and request a refund according to our terms.</p>
        </div>
        
        <!-- Cancellation Form -->
        <div class="cancellation-form" id="cancellationForm">
            <div class="form-header">
                <h2><i class="fas fa-file-alt" style="color: var(--primary-green);"></i> Cancellation Request Form</h2>
                <p>Fill in your details below to request appointment cancellation</p>
            </div>
            
            <?php if (isset($_SESSION['form_message'])): ?>
                <div class="alert alert-<?php echo $_SESSION['form_status']; ?>">
                    <i class="fas fa-<?php echo $_SESSION['form_status'] == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                    <?php echo $_SESSION['form_message']; unset($_SESSION['form_message']); unset($_SESSION['form_status']); ?>
                </div>
            <?php endif; ?>
            
            <form action="process_cancellation.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Full Name <span>*</span></label>
                            <input type="text" name="full_name" class="form-control" placeholder="Enter your full name" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Passport Number <span>*</span></label>
                            <input type="text" name="passport_no" class="form-control" placeholder="e.g., AB123456" pattern="[A-Z0-9]{6,9}" title="6-9 characters, uppercase letters and numbers only" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Appointment Reference Number <span>*</span></label>
                            <input type="text" name="appointment_ref" class="form-control" placeholder="e.g., GAMCA-2026-XXXXX" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Mobile Number <span>*</span></label>
                            <input type="tel" name="mobile" class="form-control" placeholder="e.g., 03001234567" pattern="[0-9]{11}" title="11 digit mobile number" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="your@email.com">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">City <span>*</span></label>
                            <select name="city" class="form-select" required>
                                <option value="">Select City</option>
                                <option value="Karachi">Karachi</option>
                                <option value="Lahore">Lahore</option>
                                <option value="Islamabad">Islamabad</option>
                                <option value="Rawalpindi">Rawalpindi</option>
                                <option value="Peshawar">Peshawar</option>
                                <option value="Multan">Multan</option>
                                <option value="Gujranwala">Gujranwala</option>
                                <option value="Faisalabad">Faisalabad</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">GCC Country <span>*</span></label>
                    <select name="gcc_country" class="form-select" required>
                        <option value="">Select Country</option>
                        <option value="Saudi Arabia">Saudi Arabia</option>
                        <option value="UAE">UAE</option>
                        <option value="Oman">Oman</option>
                        <option value="Qatar">Qatar</option>
                        <option value="Bahrain">Bahrain</option>
                        <option value="Kuwait">Kuwait</option>
                        <option value="Yemen">Yemen</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Reason for Cancellation <span>*</span></label>
                    <select name="cancellation_reason" class="form-select" required>
                        <option value="">Select Reason</option>
                        <option value="Change of plans">Change of plans</option>
                        <option value="Visa rejected">Visa rejected</option>
                        <option value="Medical issues">Medical issues</option>
                        <option value="Found another center">Found another center</option>
                        <option value="Financial reasons">Financial reasons</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Additional Details</label>
                    <textarea name="details" class="form-control" placeholder="Please provide any additional information about your cancellation request..."></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Upload Appointment Slip <span>*</span></label>
                    <div class="file-upload">
                        <input type="file" name="appointment_slip" id="fileInput" accept=".jpg,.jpeg,.png,.pdf">
                        <label for="fileInput" class="file-upload-label">
                            <i class="fas fa-cloud-upload-alt fa-2x" style="color: var(--primary-green); margin-bottom: 10px;"></i><br>
                            <span id="fileLabel">Click to upload or drag and drop</span><br>
                            <small>Supported: JPG, PNG, PDF (Max 5MB)</small>
                        </label>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="terms" id="terms" required style="border: 2px solid #ced4da;">
                        <label class="form-check-label" for="terms" style="font-size: 14px; color: #555;">
                            I confirm that all information provided is accurate and I agree to the <a href="#" style="color: var(--primary-green);">cancellation policy</a> <span>*</span>
                        </label>
                    </div>
                </div>
                
                <div class="text-center">
                    <button type="submit" name="submit_cancellation" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> Submit Cancellation Request
                    </button>
                </div>
            </form>
        </div>
        
        <div class="highlight-box">
            <h3><i class="fas fa-map-marker-alt"></i> Nationwide Coverage</h3>
            <p>We support users across <strong>all major cities in Pakistan</strong>:</p>
        </div>
        
        <div class="cities-grid">
            <div class="city-tag"><i class="fas fa-city" style="color: var(--primary-green); margin-right: 8px;"></i>Karachi</div>
            <div class="city-tag"><i class="fas fa-city" style="color: var(--primary-green); margin-right: 8px;"></i>Lahore</div>
            <div class="city-tag"><i class="fas fa-city" style="color: var(--primary-green); margin-right: 8px;"></i>Islamabad</div>
            <div class="city-tag"><i class="fas fa-city" style="color: var(--primary-green); margin-right: 8px;"></i>Rawalpindi</div>
            <div class="city-tag"><i class="fas fa-city" style="color: var(--primary-green); margin-right: 8px;"></i>Peshawar</div>
            <div class="city-tag"><i class="fas fa-city" style="color: var(--primary-green); margin-right: 8px;"></i>Multan</div>
            <div class="city-tag"><i class="fas fa-city" style="color: var(--primary-green); margin-right: 8px;"></i>Gujranwala</div>
            <div class="city-tag"><i class="fas fa-city" style="color: var(--primary-green); margin-right: 8px;"></i>Faisalabad</div>
        </div>
        
        <p style="text-align: center; color: #666; margin: 20px 0;">And others across <strong>Punjab (PB), Sindh (SD), KPK, AJK, and GB</strong>.</p>
        
        <div class="policy-card">
            <h2><i class="fas fa-globe"></i> GCC Countries Coverage</h2>
            <p>For travelers to <strong>Saudi Arabia, UAE, Oman, Qatar, Bahrain, Kuwait, or Yemen</strong>, ensure your medical slip is current before requesting cancellation.</p>
            <p>Each GCC country has specific validity periods for medical reports. Make sure to check your destination country's requirements before canceling your appointment.</p>
        </div>
        
        <div class="policy-card">
            <h2><i class="fas fa-list-ol"></i> Cancellation Process</h2>
            <div class="steps-container">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h4>Fill Form</h4>
                    <p>Complete the cancellation form with accurate details</p>
                </div>
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h4>Submit Request</h4>
                    <p>Our team will review your cancellation request</p>
                </div>
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h4>Verification</h4>
                    <p>We'll verify your booking and eligibility</p>
                </div>
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h4>Refund Process</h4>
                    <p>Refund processed within 5-7 business days</p>
                </div>
            </div>
        </div>
        
        <div class="policy-card" style="background: linear-gradient(135deg, #fff9f9 0%, #fff 100%); border-left-color: #dc3545;">
            <h2 style="color: #dc3545;"><i class="fas fa-exclamation-triangle"></i> Refund Policy</h2>
            <p><strong>Cancellation within 24 hours:</strong> Full refund minus processing fee (Rs 500)</p>
            <p><strong>Cancellation after 24 hours:</strong> 50% refund of token fee</p>
            <p><strong>No-show without cancellation:</strong> No refund applicable</p>
            <p><strong>Medical center already visited:</strong> No refund applicable</p>
        </div>
        
        <div style="text-align: center; padding: 40px 0;">
            <h3 style="margin-bottom: 20px; color: #333;">Need Help with Cancellation?</h3>
            <p style="color: #666; margin-bottom: 30px;">Contact us via WhatsApp for instant support</p>
            <a href="https://wa.me/923344133379" class="whatsapp-cta" target="_blank">
                <i class="fab fa-whatsapp fa-2x"></i>
                <span>WhatsApp: +92 334 4133379</span>
            </a>
        </div>
        
    </div>
</section>

<!-- Floating WhatsApp Chat Button -->
<a href="https://wa.me/923344133379?text=Hello%20I%20need%20help%20with%20GAMCA%20cancellation%0AThank%20you" 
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

<script>
    // File upload preview
    document.getElementById('fileInput').addEventListener('change', function(e) {
        const fileName = e.target.files[0] ? e.target.files[0].name : 'Click to upload or drag and drop';
        document.getElementById('fileLabel').textContent = fileName;
    });
</script>

</body>
</html>