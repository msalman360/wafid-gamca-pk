<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="assets/img/wafid-gamca-favicon.png">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<meta charset="UTF-8">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>GAMCA Gujranwala Centers List | WafidGamaca.pk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
    font-family: 'Outfit', sans-serif;
    background: #f8f9fa;
    color: #333;
    overflow-x: hidden;
}

/* Top Strip */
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
    transition: all 0.3s; 
}
.top-strip-btn:hover { 
    transform: translateY(-2px); 
    box-shadow: 0 4px 12px rgba(0,0,0,0.2); 
    color: #fff; 
}
.btn-book { background: #6bb6d6; } 
.btn-whatsapp { background: #4cc173; } 
.btn-cancel { background: #6bb6d6; }

/* Navbar */
.navbar-custom { 
    background: var(--dark-bg); 
    padding: 10px 0; 
}
.navbar-custom .nav-link { 
    color: #fff !important; 
    margin: 0 15px; 
    font-weight: 500; 
    position: relative; 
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

/* Page Header */
.page-header {
    background: linear-gradient(135deg, #2c2c2c 0%, #1a1a1a 100%);
    color: white;
    padding: 60px 0;
    position: relative;
    overflow: hidden;
}

.page-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 600px;
    height: 600px;
    background: rgba(107, 182, 214, 0.1);
    border-radius: 50%;
}

.page-header-content {
    position: relative;
    z-index: 1;
    text-align: center;
}

.page-header h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.page-header p {
    font-size: 1.1rem;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
}

/* Stats Bar */
.stats-bar {
    display: flex;
    justify-content: center;
    gap: 3rem;
    margin-top: 2rem;
    flex-wrap: wrap;
}

.stat {
    text-align: center;
    background: rgba(255,255,255,0.1);
    padding: 1rem 2rem;
    border-radius: 12px;
    backdrop-filter: blur(10px);
}

.stat-number {
    font-family: 'Outfit', sans-serif;
    font-size: 2rem;
    font-weight: 700;
    color: #6bb6d6;
    display: block;
}

.stat-label {
    font-size: 0.875rem;
    opacity: 0.8;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

/* Search Section */
.search-section {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin: -30px auto 3rem;
    position: relative;
    z-index: 10;
    max-width: 800px;
    border: 1px solid #e2e8f0;
}

.search-box {
    position: relative;
}

.search-input {
    width: 100%;
    padding: 1.25rem 1.5rem 1.25rem 3.5rem;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 1rem;
    font-family: 'Outfit', sans-serif;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.search-input:focus {
    outline: none;
    border-color: #6bb6d6;
    box-shadow: 0 0 0 3px rgba(107, 182, 214, 0.1);
}

.search-icon {
    position: absolute;
    left: 1.25rem;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
}

/* Centers Grid */
.centers-section {
    padding: 40px 0 80px;
    background: #f8f9fa;
}

.section-title {
    font-family: 'Outfit', sans-serif;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 2.5rem;
    text-align: center;
    color: #2c2c2c;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
}

.centers-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 1.5rem;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.center-card {
    background: white;
    border-radius: 16px;
    padding: 1.75rem;
    border: 1px solid #e2e8f0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
}

.center-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #6bb6d6, #4cc173);
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.center-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
}

.center-card:hover::before {
    transform: scaleX(1);
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1.25rem;
}

.center-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #e0f2fe 0%, #dbeafe 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6bb6d6;
    font-size: 1.5rem;
}

.badge-status {
    background: rgba(76, 193, 115, 0.1);
    color: #4cc173;
    padding: 0.375rem 0.875rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.center-name {
    font-family: 'Outfit', sans-serif;
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
    color: #2c2c2c;
}

.address {
    color: #64748b;
    font-size: 0.9375rem;
    line-height: 1.6;
    display: flex;
    gap: 0.75rem;
    align-items: flex-start;
}

.address-icon {
    flex-shrink: 0;
    margin-top: 0.25rem;
    color: #6bb6d6;
}

.card-actions {
    margin-top: 1.5rem;
    display: flex;
    gap: 0.75rem;
}

.btn-card {
    flex: 1;
    padding: 0.75rem 1rem;
    border-radius: 8px;
    border: none;
    font-family: 'Outfit', sans-serif;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 0.875rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    text-decoration: none;
}

.btn-primary-card {
    background: #3a3a3a;
    color: white;
}

.btn-primary-card:hover {
    background: #1a1a1a;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    color: white;
}

.btn-secondary-card {
    background: #f8f9fa;
    color: #3a3a3a;
    border: 1px solid #e2e8f0;
}

.btn-secondary-card:hover {
    background: #e2e8f0;
    color: #1a1a1a;
}

/* Info Section */
.info-section {
    background: linear-gradient(135deg, #2c2c2c 0%, #1a1a1a 100%);
    padding: 60px 20px;
    color: white;
    margin-top: 4rem;
}

.info-grid {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.info-item {
    display: flex;
    gap: 1rem;
    align-items: flex-start;
}

.info-icon {
    width: 48px;
    height: 48px;
    background: rgba(255,255,255,0.1);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1.25rem;
}

.info-content h3 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.125rem;
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.info-content p {
    opacity: 0.8;
    font-size: 0.9375rem;
    line-height: 1.5;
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

/* Responsive */
@media (max-width: 968px) {
    .footer-container {
        grid-template-columns: 1fr 1fr;
        gap: 40px 30px;
    }
    .footer-logo-section {
        grid-column: 1 / -1;
        margin-bottom: 20px;
    }
}

@media (max-width: 768px) {
    .centers-grid {
        grid-template-columns: 1fr;
    }
    .stats-bar {
        gap: 1rem;
    }
    .page-header h1 {
        font-size: 1.75rem;
    }
    .footer-container {
        grid-template-columns: 1fr;
        gap: 35px;
        padding: 0 25px;
    }
}

@media (max-width: 600px) {
    .top-strip a {
        display: block;
        width: 90%;
        margin: 5px auto;
    }
    .page-header {
        padding: 40px 0;
    }
    .search-section {
        margin: -20px 15px 2rem;
        padding: 1.5rem;
    }
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.center-card {
    animation: fadeIn 0.5s ease forwards;
}

.center-card:nth-child(1) { animation-delay: 0.1s; }
.center-card:nth-child(2) { animation-delay: 0.2s; }
.center-card:nth-child(3) { animation-delay: 0.3s; }
.center-card:nth-child(4) { animation-delay: 0.4s; }
.center-card:nth-child(5) { animation-delay: 0.5s; }
.center-card:nth-child(6) { animation-delay: 0.6s; }
.center-card:nth-child(7) { animation-delay: 0.7s; }
.center-card:nth-child(8) { animation-delay: 0.8s; }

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
</style>
</head>
<body>

<!-- Top Strip -->
<div class="top-strip">
    <div class="top-strip-container">
        <a href="booking.php" class="top-strip-btn btn-book"><i class="fas fa-calendar-check"></i> Book Appointment</a>
        <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="top-strip-btn btn-whatsapp" target="_blank"><i class="fab fa-whatsapp"></i> Appointment On WhatsApp</a>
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
                        <li><a class="dropdown-item active" href="gujranwala-centers-list.php">Gujranwala Centers List</a></li>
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
        <div class="page-header-content">
            <h1>GAMCA Medical Centers in Gujranwala</h1>
            <p>Authorized medical examination centers for GCC visa applicants. Book your medical tests online and receive reports via WhatsApp or email.</p>
            
            <div class="stats-bar">
                <div class="stat">
                    <span class="stat-number">8</span>
                    <span class="stat-label">Centers</span>
                </div>
                <div class="stat">
                    <span class="stat-number">6</span>
                    <span class="stat-label">GCC Countries</span>
                </div>
                <div class="stat">
                    <span class="stat-number">24h</span>
                    <span class="stat-label">Report Time</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Search Section -->
<div class="container">
    <div class="search-section">
        <div class="search-box">
            <span class="search-icon"><i class="fas fa-search"></i></span>
            <input type="text" class="search-input" placeholder="Search by area, road name, or landmark..." id="searchInput">
        </div>
    </div>
</div>

<!-- Centers Grid -->
<section class="centers-section">
    <div class="container-fluid">
        <h2 class="section-title">
            <i class="fas fa-map-marker-alt" style="color: #6bb6d6;"></i>
            Medical Centers Directory
        </h2>

        <div class="centers-grid" id="centersGrid">
            <!-- Cards populated by JavaScript -->
        </div>
    </div>
</section>

<!-- Info Section -->
<section class="info-section">
    <div class="info-grid">
        <div class="info-item">
            <div class="info-icon">💳</div>
            <div class="info-content">
                <h3>Easy Payments</h3>
                <p>Pay via bank transfer, Easypaisa, or Jazzcash for your medical token fees.</p>
            </div>
        </div>
        <div class="info-item">
            <div class="info-icon">📱</div>
            <div class="info-content">
                <h3>Digital Reports</h3>
                <p>Receive your medical test reports directly on WhatsApp or email.</p>
            </div>
        </div>
        <div class="info-item">
            <div class="info-icon">✅</div>
            <div class="info-content">
                <h3>Online Booking</h3>
                <p>Book your appointment online and check status anytime, anywhere.</p>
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
                <a href="tel:+923392024786">+923344133379</a>
                <a href="tel:+923204994990">+923244163162</a>
            </div>
        </div>

        <!-- About Section -->
        <div class="footer-section">
            <h3>About Us</h3>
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
<script>
const centers = [
    {
        id: 1,
        name: "Al Falaq Diagnostic Center",
        address: "10-DC Road, Gujranwala, Pakistan",
        phone: "+05 53254671",
        email: "info@alfalaqdiagnostic.com",
        offday: "Saturday & Sunday"
    },
    {
        id: 2,
        name: "Alaq Medical & Diagnostic",
        address: "Opp Need Store & Christian Graveyard Gujranwala, Pakistan",
        phone: "+92 553251447",
        email: "alaqmd7@gmail.com",
        offday: "Saturday & Sunday"
    },
    {
        id: 3,
        name: "Arsh Diagnostic Center",
        address: "Pepli Chowk, Kangni Wala Main Road, Opp. Sanitary Market, Gujranwala, Pakistan",
        phone: "+92 554551413",
        email: "arshdiagnostic@hotmail.com",
        offday: "Saturday & Sunday"
    },
    {
        id: 4,
        name: "Citi Care Diagnostic Center",
        address: "28 – DC Road, Lalazar Colony, Gujranwala, Pakistan",
        phone: "+92 553732800",
        email: "citicarediagnostic@gmail.com",
        offday: "Saturday & Sunday"
    },
    {
        id: 5,
        name: "Health Care Diagnostic Center",
        address: "Main Sialkot Bypass Road, Opp Royal Garden Hotel, Gujranwala, Pakistan",
        phone: "+92 553893940",
        email: "hcdc_2003@hotmail.com",
        offday: "Saturday & Sunday"
    },
    {
        id: 6,
        name: "Misbah Diagnostic Center",
        address: "Zia Plaza,Opposite GTS Bus Stand, GT Road, Gujranwala",
        phone: "+92 55 32 52 100",
        email: "admin@misbahdiagnostic.net.pk",
        offday: "Saturday & Sunday"
    },
    {
        id: 7,
        name: "Pacific Diagnostic Center",
        address: "Main Sialkot bypass road, opposite Garden Town, Gujranwala",
        phone: "+92 553893611",
        email: "pacificdiag@gmail.com",
        offday: "Saturday & Sunday"
    },
    {
        id: 8,
        name: "Royal Diagnostic Center",
        address: "H.No. 202, Sui Gas Road, Near Regional Sui Gas Office, Gujranwala, Pakistan",
        phone: "+92 553891500",
        email: "info@royaldiagnostic.com",
        offday: "Saturday & Sunday"
    },
    {
        id: 9,
        name: "Care Pro Diagnostic Center",
        address: "King Mall St, Judicial Housing Colony Gujranwala",
        phone: "+29 23004722882",
        email: "careprodiagnosticcentre@yahoo.com",
        offday: "Saturday & Sunday"
    },
    {
        id: 10,
        name: "EZCare Medical Center",
        address: "Allah Bakhsh Colony, Gujranwala",
        phone: "+92 554557475",
        email: "Ezcaremedicalcenter@gmail.com",
        offday: "Saturday & Sunday"
    }
];

function renderCenters(centersToRender) {
    const grid = document.getElementById('centersGrid');
    grid.innerHTML = centersToRender.map(center => `
        <div class="center-card" onclick="viewDetails(${center.id})">
            <div class="card-header">
                <div class="center-icon"><i class="fas fa-hospital"></i></div>
                <span class="badge-status">Active</span>
            </div>
            <h3 class="center-name">${center.name}</h3>
            <div class="address">
                <span class="address-icon"><i class="fas fa-map-marker-alt"></i></span>
                <span>${center.address}</span>
            </div>
            <div class="address">
                <span class="address-icon"><i class="fas fa-phone-alt"></i></span>
                <span>${center.phone}</span>
            </div>
            <div class="address">
                <span class="address-icon"><i class="fa fa-envelope"></i></span>
                <span>${center.email}</span>
            </div>
            <div class="address">
                <span class="address-icon"><i class="fa-solid fa-clock"></i></span>
                <span>${center.offday}</span>
            </div>
            
            <div class="card-actions">
                <button class="btn-card btn-primary-card" onclick="event.stopPropagation(); getDirections('${center.address}')">
                    <i class="fas fa-directions"></i>
                    <span>Directions</span>
                </button>
                <button class="btn-card btn-secondary-card" onclick="event.stopPropagation(); copyAddress('${center.address}')">
                    <i class="fas fa-copy"></i>
                    <span>Copy</span>
                </button>
            </div>
        </div>
    `).join('');
}

function viewDetails(id) {
    const center = centers.find(c => c.id === id);
    alert(`Center: ${center.name}\n\nAddress: ${center.address}\n\nCall to book appointment or visit during working hours (9 AM - 5 PM).`);
}

function getDirections(address) {
    const url = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(address)}`;
    window.open(url, '_blank');
}

function copyAddress(address) {
    navigator.clipboard.writeText(address).then(() => {
        alert('Address copied to clipboard!');
    }).catch(() => {
        alert('Failed to copy address');
    });
}

// Search functionality
document.getElementById('searchInput').addEventListener('input', (e) => {
    const query = e.target.value.toLowerCase();
    const filtered = centers.filter(center => 
        center.name.toLowerCase().includes(query) ||
        center.address.toLowerCase().includes(query) ||
        center.area.toLowerCase().includes(query) ||
        center.landmark.toLowerCase().includes(query)
    );
    renderCenters(filtered);
});

// Initial render
renderCenters(centers);
</script>

</body>
</html>