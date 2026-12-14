<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/config/db.php';

// SEO Meta Data
$page_title = "GAMCA Medical | GCC Approved Medical Centers Association Pakistan 2026";
$meta_description = "GAMCA Medical is the Gulf Approved Medical Centers Association required medical test for all GCC visa applicants. Book your GAMCA medical appointment online for Saudi Arabia, UAE, Qatar, Bahrain, Kuwait, Oman.";
$meta_keywords = "GAMCA medical, GCC medical test, Saudi Arabia medical, UAE medical, Qatar medical, GAMCA appointment, Wafid medical, Gulf medical test, GAMCA Pakistan";
$canonical_url = "https://wafidgamca.pk/gamca-medical.php";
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
    <meta property="og:image" content="https://wafidgamca.pk/assets/img/gamca-medical-og.jpg">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo $canonical_url; ?>">
    <meta property="twitter:title" content="<?php echo $page_title; ?>">
    <meta property="twitter:description" content="<?php echo $meta_description; ?>">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #28a745;
            --dark-green: #1e7e34;
            --light-green: #34ce57;
            --sky-blue: #6bb6d6;
            --btn-green: #4cc173;
            --dark-bg: #2e2e2e;
            --gold: #d4af37;
            --gradient-dark: linear-gradient(135deg, #1a1a1a 0%, #2c2c2c 100%);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Outfit', 'Poppins', sans-serif;
            background: #f8f9fa;
            overflow-x: hidden;
            line-height: 1.6;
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
        
        /* ===== HERO SECTION ===== */
        .hero-section {
            background: var(--gradient-dark);
            padding: 100px 20px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('assets/img/medical-pattern.png') repeat;
            opacity: 0.05;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }
        
        .hero-badge {
            display: inline-block;
            background: rgba(255,255,255,0.1);
            color: var(--btn-green);
            padding: 8px 20px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .hero-section h1 {
            font-size: 48px;
            font-weight: 800;
            color: #fff;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .hero-section h1 span {
            color: var(--btn-green);
        }
        
        .hero-subtitle {
            font-size: 20px;
            color: #ccc;
            max-width: 800px;
            margin: 0 auto 40px;
        }
        
        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-hero-primary {
            background: var(--primary-green);
            color: #fff;
            padding: 16px 40px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            border: 2px solid var(--primary-green);
        }
        
        .btn-hero-primary:hover {
            background: transparent;
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(40, 167, 69, 0.3);
        }
        
        .btn-hero-secondary {
            background: transparent;
            color: #fff;
            padding: 16px 40px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            border: 2px solid rgba(255,255,255,0.3);
        }
        
        .btn-hero-secondary:hover {
            background: #fff;
            color: #333;
            transform: translateY(-3px);
        }
        
        /* ===== ABOUT SECTION ===== */
        .about-section {
            padding: 80px 20px;
            background: #fff;
        }
        
        .container-custom {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-header h5 {
            color: var(--primary-green);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .section-header h2 {
            font-size: 42px;
            font-weight: 700;
            color: #333;
            margin-bottom: 20px;
        }
        
        .section-header p {
            color: #666;
            max-width: 700px;
            margin: 0 auto;
            font-size: 18px;
        }
        
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }
        
        .about-text h3 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #333;
        }
        
        .about-text p {
            color: #666;
            margin-bottom: 20px;
            font-size: 16px;
            line-height: 1.8;
        }
        
        .about-features {
            list-style: none;
            margin-top: 30px;
        }
        
        .about-features li {
            padding: 12px 0;
            display: flex;
            align-items: center;
            gap: 15px;
            color: #333;
            font-weight: 500;
            border-bottom: 1px solid #eee;
        }
        
        .about-features li i {
            color: var(--primary-green);
            font-size: 20px;
        }
        
        .about-image {
            position: relative;
        }
        
        .about-image img {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }
        
        .experience-badge {
            position: absolute;
            bottom: -20px;
            left: -20px;
            background: var(--primary-green);
            color: #fff;
            padding: 25px 35px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(40, 167, 69, 0.3);
        }
        
        .experience-badge h4 {
            font-size: 42px;
            font-weight: 800;
            margin: 0;
        }
        
        .experience-badge p {
            margin: 0;
            font-size: 14px;
            opacity: 0.9;
        }
        
        /* ===== PROCESS SECTION ===== */
        .process-section {
            padding: 100px 20px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        
        .process-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .process-card {
            background: #fff;
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            position: relative;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        
        .process-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.12);
        }
        
        .process-number {
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 50px;
            background: var(--primary-green);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 20px;
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        
        .process-icon {
            width: 80px;
            height: 80px;
            background: rgba(40, 167, 69, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 20px auto;
            font-size: 32px;
            color: var(--primary-green);
        }
        
        .process-card h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #333;
        }
        
        .process-card p {
            color: #666;
            font-size: 15px;
            line-height: 1.6;
        }
        
        /* ===== REQUIREMENTS SECTION ===== */
        .requirements-section {
            padding: 100px 20px;
            background: #fff;
        }
        
        .requirements-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .requirement-card {
            background: #f8f9fa;
            border-radius: 20px;
            padding: 40px;
            border-left: 5px solid var(--primary-green);
            transition: all 0.3s;
        }
        
        .requirement-card:hover {
            transform: translateX(10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }
        
        .requirement-card h3 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .requirement-card h3 i {
            color: var(--primary-green);
        }
        
        .requirement-card ul {
            list-style: none;
        }
        
        .requirement-card ul li {
            padding: 10px 0;
            color: #555;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        
        .requirement-card ul li i {
            color: var(--primary-green);
            margin-top: 5px;
        }
        
        /* ===== CTA SECTION ===== */
        .cta-section {
            padding: 100px 20px;
            background: var(--gradient-dark);
            position: relative;
            overflow: hidden;
            text-align: center;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('assets/img/pattern.png') repeat;
            opacity: 0.05;
        }
        
        .cta-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .cta-section h2 {
            font-size: 42px;
            font-weight: 800;
            color: #fff;
            margin-bottom: 20px;
        }
        
        .cta-section p {
            color: #ccc;
            font-size: 18px;
            margin-bottom: 40px;
        }
        
        .btn-cta {
            background: var(--primary-green);
            color: #fff;
            padding: 18px 50px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 18px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            border: 2px solid var(--primary-green);
        }
        
        .btn-cta:hover {
            background: transparent;
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(40, 167, 69, 0.4);
        }
        
        /* Countries Section Styling */
.countries-section {
    padding: 80px 20px;
    background: linear-gradient(135deg, #1a1a1a 0%, #2c2c2c 100%);
    color: #fff;
}

.section-header {
    text-align: center;
    margin-bottom: 60px;
}

.section-header h5 {
    color: #4cc173;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 3px;
    margin-bottom: 15px;
    font-weight: 600;
}

.section-header h2 {
    font-size: 42px;
    font-weight: 800;
    margin-bottom: 15px;
    color: #fff;
}

.section-header p {
    color: #aaa;
    font-size: 18px;
}

/* Countries Grid - 3 columns layout */
.countries-grid {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

/* Country Item Card */
.country-item {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.4s ease;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.country-item:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.4);
}

.country-image {
    width: 100%;
    height: 220px;
    overflow: hidden;
    position: relative;
}

.country-image::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 50%;
    background: linear-gradient(to top, rgba(0,0,0,0.4), transparent);
}

.country-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.country-item:hover .country-image img {
    transform: scale(1.1);
}

.country-info {
    padding: 25px;
    text-align: center;
    background: #fff;
}

.country-info h4 {
    color: #333;
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 8px;
}

.country-info p {
    color: #666;
    font-size: 14px;
    margin-bottom: 15px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.country-btn {
    display: inline-block;
    background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
    color: #fff;
    padding: 12px 30px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.country-btn:hover {
    background: transparent;
    color: #28a745;
    border-color: #28a745;
    transform: scale(1.05);
}

/* Responsive Design */
@media (max-width: 992px) {
    .countries-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
    }
    
    .section-header h2 {
        font-size: 32px;
    }
}

@media (max-width: 576px) {
    .countries-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .section-header h2 {
        font-size: 28px;
    }
    
    .country-image {
        height: 180px;
    }
}
        
        /* ===== FAQ SECTION ===== */
        .faq-section {
            padding: 100px 20px;
            background: #fff;
        }
        
        .faq-container {
            max-width: 900px;
            margin: 0 auto;
        }
        
        .faq-item {
            background: #f8f9fa;
            border-radius: 12px;
            margin-bottom: 15px;
            overflow: hidden;
            border: 1px solid #e0e0e0;
        }
        
        .faq-question {
            width: 100%;
            padding: 25px 30px;
            background: none;
            border: none;
            text-align: left;
            font-size: 18px;
            font-weight: 600;
            color: #333;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s;
        }
        
        .faq-question:hover {
            background: #fff;
        }
        
        .faq-question i {
            color: var(--primary-green);
            transition: transform 0.3s;
        }
        
        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }
        
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        
        .faq-item.active .faq-answer {
            max-height: 500px;
        }
        
        .faq-answer-content {
            padding: 0 30px 25px;
            color: #666;
            line-height: 1.8;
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
    </style>
</head>
<body>

<!-- ===== TOP STRIP ===== -->
<div class="top-strip">
    <div class="top-strip-container">
        <a href="booking.php" class="top-strip-btn btn-book">
            <i class="fas fa-calendar-check"></i> Book Appointment
        </a>
        <a href="https://wa.me/923224564484" class="top-strip-btn btn-whatsapp" target="_blank">
            <i class="fab fa-whatsapp"></i> Appointment On WhatsApp
        </a>
        <a href="#" class="top-strip-btn btn-cancel">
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
                <li class="nav-item"><a class="nav-link active" href="gamca_medical.php">GAMCA Medical</a></li>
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

<!-- ===== HERO SECTION ===== -->
<section class="hero-section">
    <div class="hero-content" data-aos="fade-up">
        <div class="hero-badge">
            <i class="fas fa-certificate"></i> Official GAMCA Authorized Center
        </div>
        <h1>GAMCA Medical <span>Appointment</span></h1>
        <p class="hero-subtitle">
            Gulf Approved Medical Centers Association (GAMCA) required medical test for all GCC visa applicants. 
            Book your medical test online for Saudi Arabia, UAE, Qatar, Bahrain, Kuwait & Oman.
        </p>
        <div class="hero-buttons">
            <a href="booking.php" class="btn-hero-primary">
                <i class="fas fa-calendar-check"></i> Book Now - Rs 4,500/-
            </a>
            <a href="https://wa.me/923224564484" class="btn-hero-secondary" target="_blank">
                <i class="fab fa-whatsapp"></i> WhatsApp Inquiry
            </a>
        </div>
    </div>
</section>

<!-- ===== ABOUT SECTION ===== -->
<section class="about-section">
    <div class="container-custom">
        <div class="section-header" data-aos="fade-up">
            <h5>About GAMCA</h5>
            <h2>What is GAMCA Medical Test?</h2>
            <p>Understanding the GAMCA medical examination process for GCC countries</p>
        </div>
        
        <div class="about-content">
            <div class="about-text" data-aos="fade-right">
                <h3>Gulf Approved Medical Centers Association</h3>
                <p>
                    <strong>GAMCA Medical</strong> is the Gulf Approved Medical Centers Association required medical test 
                    for all GCC visa applicants. This medical screening ensures that visa holders meet health standards 
                    set by Gulf countries like Saudi Arabia, UAE, Qatar, Bahrain, Kuwait, and Oman.
                </p>
                <p>
                    Passing the GAMCA medical test is mandatory to complete your visa process smoothly and avoid delays. 
                    Choosing an approved GAMCA medical center guarantees international recognition of your medical report 
                    across GCC countries.
                </p>
                <p>
                    These centers follow strict guidelines for accurate health screening including blood tests, chest X-rays, 
                    and infectious disease checks required for immigration clearance.
                </p>
                
                <ul class="about-features">
                    <li><i class="fas fa-check-circle"></i> Approved by all GCC countries</li>
                    <li><i class="fas fa-check-circle"></i> International recognition of medical reports</li>
                    <li><i class="fas fa-check-circle"></i> Strict health screening standards</li>
                    <li><i class="fas fa-check-circle"></i> Fast online appointment booking</li>
                    <li><i class="fas fa-check-circle"></i> Results within 24-48 hours</li>
                </ul>
            </div>
            
            <div class="about-image" data-aos="fade-left">
                <img src="assets/img/gamca-medical.jpg" alt="GAMCA Medical Test Pakistan" loading="lazy">
                <div class="experience-badge">
                    <h4>10+</h4>
                    <p>Years Experience</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== PROCESS SECTION ===== -->
<section class="process-section">
    <div class="section-header" data-aos="fade-up">
        <h5>How It Works</h5>
        <h2>Simple 4-Step Process</h2>
        <p>Getting your GAMCA medical appointment is quick and easy</p>
    </div>
    
    <div class="process-grid">
        <div class="process-card" data-aos="fade-up" data-aos-delay="0">
            <div class="process-number">1</div>
            <div class="process-icon">
                <i class="fas fa-edit"></i>
            </div>
            <h3>Fill Form</h3>
            <p>Complete the online GAMCA medical appointment form with your correct personal and passport information.</p>
        </div>
        
        <div class="process-card" data-aos="fade-up" data-aos-delay="100">
            <div class="process-number">2</div>
            <div class="process-icon">
                <i class="fas fa-credit-card"></i>
            </div>
            <h3>Make Payment</h3>
            <p>Pay the token fee of Rs 4,500/- through JazzCash, Bank Transfer, or other available payment methods.</p>
        </div>
        
        <div class="process-card" data-aos="fade-up" data-aos-delay="200">
            <div class="process-number">3</div>
            <div class="process-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <h3>Get Appointment</h3>
            <p>Receive your GAMCA/WAFID appointment slip within 30 minutes via email and WhatsApp.</p>
        </div>
        
        <div class="process-card" data-aos="fade-up" data-aos-delay="300">
            <div class="process-icon">
                <i class="fas fa-hospital"></i>
            </div>
            <h3>Visit Center</h3>
            <p>Visit the assigned medical center on your appointment date with your passport and slip.</p>
        </div>
    </div>
</section>

<!-- ===== REQUIREMENTS SECTION ===== -->
<section class="requirements-section">
    <div class="section-header" data-aos="fade-up">
        <h5>Requirements</h5>
        <h2>Medical Test Requirements</h2>
        <p>What to expect during your GAMCA medical examination</p>
    </div>
    
    <div class="requirements-grid">
        <div class="requirement-card" data-aos="fade-up">
            <h3><i class="fas fa-vial"></i> Blood Tests</h3>
            <ul>
                <li><i class="fas fa-check"></i> HIV/AIDS screening</li>
                <li><i class="fas fa-check"></i> Hepatitis B & C tests</li>
                <li><i class="fas fa-check"></i> Syphilis (VDRL) test</li>
                <li><i class="fas fa-check"></i> Malaria and Microfilaria</li>
                <li><i class="fas fa-check"></i> Complete blood count</li>
                <li><i class="fas fa-check"></i> Blood sugar and cholesterol</li>
            </ul>
        </div>
        
        <div class="requirement-card" data-aos="fade-up" data-aos-delay="100">
            <h3><i class="fas fa-x-ray"></i> X-Ray & Physical</h3>
            <ul>
                <li><i class="fas fa-check"></i> Chest X-ray for tuberculosis</li>
                <li><i class="fas fa-check"></i> Physical examination</li>
                <li><i class="fas fa-check"></i> Vision test</li>
                <li><i class="fas fa-check"></i> Blood pressure check</li>
                <li><i class="fas fa-check"></i> Heart examination</li>
                <li><i class="fas fa-check"></i> General fitness assessment</li>
            </ul>
        </div>
        
        <div class="requirement-card" data-aos="fade-up" data-aos-delay="200">
            <h3><i class="fas fa-file-medical"></i> Documents Required</h3>
            <ul>
                <li><i class="fas fa-check"></i> Original Passport</li>
                <li><i class="fas fa-check"></i> Passport copy (2 sets)</li>
                <li><i class="fas fa-check"></i> CNIC copy</li>
                <li><i class="fas fa-check"></i> 4 Passport size photos</li>
                <li><i class="fas fa-check"></i> GAMCA appointment slip</li>
                <li><i class="fas fa-check"></i> Visa copy (if available)</li>
            </ul>
        </div>
        
        <div class="requirement-card" data-aos="fade-up" data-aos-delay="300">
            <h3><i class="fas fa-ban"></i> Disqualifying Conditions</h3>
            <ul>
                <li><i class="fas fa-times"></i> HIV/AIDS positive</li>
                <li><i class="fas fa-times"></i> Active tuberculosis</li>
                <li><i class="fas fa-times"></i> Hepatitis B surface antigen</li>
                <li><i class="fas fa-times"></i> Hepatitis C antibody</li>
                <li><i class="fas fa-times"></i> Leprosy or syphilis</li>
                <li><i class="fas fa-times"></i> Severe chronic diseases</li>
            </ul>
        </div>
    </div>
</section>

<!-- ===== CTA SECTION ===== -->
<section class="cta-section">
    <div class="cta-content" data-aos="zoom-in">
        <h2>Ready to Book Your GAMCA Medical?</h2>
        <p>
            Don't wait until the last minute. Book your GAMCA medical appointment today and get your 
            token slip within 30 minutes. Our team is available 24/7 to assist you.
        </p>
        <a href="booking.php" class="btn-cta">
            <i class="fas fa-calendar-check"></i> Book Appointment Now
        </a>
    </div>
</section>

<!-- ===== COUNTRIES SECTION ===== -->
<section class="countries-section">
    <div class="section-header" data-aos="fade-up">
        <h5>GCC Countries</h5>
        <h2>We Serve All GCC Countries</h2>
        <p>GAMCA medical test valid for all Gulf countries</p>
    </div>
    
    <div class="countries-grid">
        <!-- Row 1 -->
        <div class="country-item" data-aos="fade-up" data-aos-delay="0">
            <div class="country-image">
                <img src="assets/img/Saudia Arabia.jpg" alt="Saudi Arabia" loading="lazy">
            </div>
            <div class="country-info">
                <h4>Saudi Arabia</h4>
                <p>Wafid Medical</p>
                <a href="booking.php" class="country-btn">Book Now</a>
            </div>
        </div>
        
        <div class="country-item" data-aos="fade-up" data-aos-delay="100">
            <div class="country-image">
                <img src="assets/img/uae-dubai.jpg" alt="UAE" loading="lazy">
            </div>
            <div class="country-info">
                <h4>UAE / Dubai</h4>
                <p>GAMCA Medical</p>
                <a href="booking.php" class="country-btn">Book Now</a>
            </div>
        </div>
        
        <div class="country-item" data-aos="fade-up" data-aos-delay="200">
            <div class="country-image">
                <img src="assets/img/qatar.jpg" alt="Qatar" loading="lazy">
            </div>
            <div class="country-info">
                <h4>Qatar</h4>
                <p>GAMCA Medical</p>
                <a href="booking.php" class="country-btn">Book Now</a>
            </div>
        </div>
        
        <!-- Row 2 -->
        <div class="country-item" data-aos="fade-up" data-aos-delay="300">
            <div class="country-image">
                <img src="assets/img/bahrain.jpg" alt="Bahrain" loading="lazy">
            </div>
            <div class="country-info">
                <h4>Bahrain</h4>
                <p>GAMCA Medical</p>
                <a href="booking.php" class="country-btn">Book Now</a>
            </div>
        </div>
        
        <div class="country-item" data-aos="fade-up" data-aos-delay="400">
            <div class="country-image">
                <img src="assets/img/kuwait.jpg" alt="Kuwait" loading="lazy">
            </div>
            <div class="country-info">
                <h4>Kuwait</h4>
                <p>GAMCA Medical</p>
                <a href="booking.php" class="country-btn">Book Now</a>
            </div>
        </div>
        
        <div class="country-item" data-aos="fade-up" data-aos-delay="500">
            <div class="country-image">
                <img src="assets/img/Oman.png" alt="Oman" loading="lazy">
            </div>
            <div class="country-info">
                <h4>Oman</h4>
                <p>GAMCA Medical</p>
                <a href="booking.php" class="country-btn">Book Now</a>
            </div>
        </div>
    </div>
</section>

<!-- ===== FAQ SECTION ===== -->
<section class="faq-section">
    <div class="section-header" data-aos="fade-up">
        <h5>FAQ</h5>
        <h2>Frequently Asked Questions</h2>
        <p>Common questions about GAMCA medical test</p>
    </div>
    
    <div class="faq-container">
        <div class="faq-item active">
            <button class="faq-question">
                What is GAMCA medical test?
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    GAMCA (Gulf Approved Medical Centers Association) medical test is a mandatory health screening 
                    required for all visa applicants to GCC countries. It includes blood tests, X-rays, and physical 
                    examinations to ensure applicants meet health standards set by Gulf countries.
                </div>
            </div>
        </div>
        
        <div class="faq-item">
            <button class="faq-question">
                How long is GAMCA medical valid?
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    GAMCA medical reports are typically valid for 90 days (3 months) from the date of issue. 
                    However, some countries may have different validity periods. It's recommended to check with 
                    your specific embassy or sponsor for exact requirements.
                </div>
            </div>
        </div>
        
        <div class="faq-item">
            <button class="faq-question">
                What is the fee for GAMCA medical?
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    The GAMCA medical token fee is Rs 4,500/-. This includes the appointment booking and processing fee. 
                    The actual medical test fee at the center is separate and varies by center (approximately Rs 5,000-8,000).
                </div>
            </div>
        </div>
        
        <div class="faq-item">
            <button class="faq-question">
                How long does it take to get results?
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    Medical test results are typically available within 24-48 hours after completing the examination 
                    at the GAMCA center. You can check your results online using your passport number on the official 
                    GAMCA or Wafid website.
                </div>
            </div>
        </div>
        
        <div class="faq-item">
            <button class="faq-question">
                Can I book GAMCA medical online?
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    Yes! You can book your GAMCA medical appointment online through our website wafidgamca.pk. 
                    Simply fill out the form, make the payment, and receive your appointment slip within 30 minutes 
                    via email and WhatsApp.
                </div>
            </div>
        </div>
        
        <div class="faq-item">
            <button class="faq-question">
                What if I fail the GAMCA medical test?
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    If you are declared medically unfit, you cannot proceed with your visa application. Depending 
                    on the condition, you may be able to reapply after treatment or after a specified period. 
                    Contact our team for guidance on specific medical conditions.
                </div>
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
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    // Initialize AOS Animation
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });
    
    // FAQ Accordion
    document.querySelectorAll('.faq-question').forEach(button => {
        button.addEventListener('click', () => {
            const faqItem = button.parentElement;
            
            // Close all other items
            document.querySelectorAll('.faq-item').forEach(item => {
                if (item !== faqItem) {
                    item.classList.remove('active');
                }
            });
            
            // Toggle current item
            faqItem.classList.toggle('active');
        });
    });
</script>

<!-- Schema.org Structured Data -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "MedicalWebPage",
    "name": "GAMCA Medical - Wafid GAMCA Pakistan",
    "url": "https://wafidgamca.pk/gamca_medical.php",
    "description": "GAMCA Medical is the Gulf Approved Medical Centers Association required medical test for all GCC visa applicants.",
    "mainEntity": {
        "@type": "MedicalProcedure",
        "name": "GAMCA Medical Examination",
        "procedureType": "Medical screening for GCC visa",
        "followup": "Results within 24-48 hours",
        "preparation": [
            "Original Passport",
            "Passport photos",
            "CNIC copy",
            "Fasting for blood tests"
        ]
    }
}
</script>

</body>
</html>