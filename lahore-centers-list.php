<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/config/db.php';

// SEO Meta Data
$page_title = "GAMCA Lahore Medical Centers List 2026 | Wafid GAMCA Pakistan";
$meta_description = "Complete list of GAMCA approved medical centers in Lahore for GCC visa medical tests. Book appointments for Saudi Arabia, UAE, Qatar, Kuwait, Oman & Bahrain.";
$meta_keywords = "GAMCA Lahore, GAMCA medical centers Lahore, GCC medical test Lahore, Saudi Arabia medical Lahore, Wafid Lahore centers";
$canonical_url = "https://wafidgamca.pk/gamca-lahore-centres-list.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-5Y3FHSGB3D"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-5Y3FHSGB3D');
</script>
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
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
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
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="100" height="100" patternUnits="userSpaceOnUse"><path d="M 100 0 L 0 0 0 100" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grid)"/></svg>');
            opacity: 0.4;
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
            color: rgba(255,255,255,0.9);
            max-width: 700px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        
        .header-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 14px;
            margin-bottom: 20px;
            border: 1px solid rgba(255,255,255,0.3);
            position: relative;
            z-index: 1;
        }
        
        /* ===== SERVICES INTRO SECTION ===== */
        .services-intro {
            padding: 80px 20px;
            background: #fff;
        }
        
        .services-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .services-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }
        
        .services-content h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #333;
            position: relative;
            padding-bottom: 15px;
        }
        
        .services-content h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--primary-green);
            border-radius: 2px;
        }
        
        .services-content p {
            color: #666;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 25px;
        }
        
        .feature-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .feature-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #333;
            font-weight: 500;
        }
        
        .feature-list i {
            color: var(--primary-green);
            font-size: 18px;
            width: 24px;
        }
        
        .services-images {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .img-card {
            border-radius: 12px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .img-card.main {
            grid-row: span 2;
        }
        
        .img-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .img-card:hover img {
            transform: scale(1.05);
        }
        
        .img-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
            padding: 20px;
            color: #fff;
            font-weight: 600;
        }
        
        /* ===== CENTERS SECTION ===== */
        .centers-section {
            padding: 80px 20px;
            background: #f8f9fa;
        }
        
        .centers-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-tag {
            display: inline-block;
            background: rgba(40, 167, 69, 0.1);
            color: var(--primary-green);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .section-title {
            font-size: 36px;
            font-weight: 700;
            color: #333;
            margin-bottom: 15px;
        }
        
        .section-desc {
            color: #666;
            font-size: 16px;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .search-box {
            position: relative;
            max-width: 500px;
            margin: 30px auto 0;
        }
        
        .search-box input {
            width: 100%;
            padding: 15px 20px 15px 50px;
            border: 2px solid #e0e0e0;
            border-radius: 50px;
            font-size: 15px;
            transition: all 0.3s;
        }
        
        .search-box input:focus {
            outline: none;
            border-color: var(--primary-green);
            box-shadow: 0 0 0 4px rgba(40, 167, 69, 0.1);
        }
        
        .search-box i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }
        
        .centers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 30px;
        }
        
        .center-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.07);
            transition: all 0.3s;
            border: 1px solid #e0e0e0;
        }
        
        .center-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border-color: var(--primary-green);
        }
        
        .center-image {
            height: 200px;
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            position: relative;
            overflow: hidden;
        }
        
        .center-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .center-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--primary-green);
            color: #fff;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .center-content {
            padding: 25px;
        }
        
        .center-name {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            margin-bottom: 18px;
            line-height: 1.4;
        }
        
        .center-info {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            color: #666;
            font-size: 14px;
            line-height: 1.5;
        }
        
        .info-item i {
            color: var(--primary-green);
            width: 20px;
            margin-top: 3px;
        }
        
        .center-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        
        .btn {
            padding: 12px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        
        .btn-outline {
            background: transparent;
            color: var(--primary-green);
            border: 2px solid var(--primary-green);
        }
        
        .btn-outline:hover {
            background: rgba(40, 167, 69, 0.05);
            color: var(--dark-green);
        }
        
        .btn-solid {
            background: var(--primary-green);
            color: #fff;
        }
        
        .btn-solid:hover {
            background: var(--dark-green);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }
        
        /* ===== INFO SECTION ===== */
        .info-section {
            padding: 80px 20px;
            background: #fff;
        }
        
        .info-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }
        
        .info-card {
            padding: 40px 30px;
            border-radius: 16px;
            background: #f8f9fa;
            border: 1px solid #e0e0e0;
            text-align: center;
            transition: all 0.3s;
        }
        
        .info-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border-color: var(--primary-green);
        }
        
        .info-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 32px;
            margin: 0 auto 25px;
            box-shadow: 0 10px 30px rgba(40, 167, 69, 0.3);
        }
        
        .info-card h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #333;
        }
        
        .info-card p {
            color: #666;
            line-height: 1.7;
            font-size: 15px;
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

        
        /* ===== CHAT WIDGET ===== */
        .chat-widget {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }
        
        .chat-btn {
            width: 60px;
            height: 60px;
            background: #25d366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 28px;
            box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            position: relative;
            text-decoration: none;
        }
        
        .chat-btn:hover {
            transform: scale(1.1);
            background: #128c7e;
        }
        
        .chat-tooltip {
            position: absolute;
            right: 70px;
            top: 50%;
            transform: translateY(-50%);
            background: #333;
            color: #fff;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
        }
        
        .chat-btn:hover .chat-tooltip {
            opacity: 1;
            visibility: visible;
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 968px) {
            .services-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .centers-grid {
                grid-template-columns: 1fr;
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
            
            .page-header h1 {
                font-size: 28px;
            }
            
            .services-images {
                grid-template-columns: 1fr;
            }
            
            .img-card.main {
                grid-row: span 1;
            }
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
                        <li><a class="dropdown-item active" href="lahore-centers-list.php">Lahore Centers List</a></li>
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

<!-- ===== PAGE HEADER ===== -->
<section class="page-header">
    <div class="container">
        <div class="header-badge">
            <i class="fas fa-stethoscope"></i> Medical Test Centers
        </div>
        <h1>GAMCA Lahore Medical Center List</h1>
        <p>Explore top GAMCA medical centers in Lahore for your mandatory medical tests. These centers are equipped to provide the necessary examinations for expatriates seeking visas to GCC countries.</p>
    </div>
</section>

<!-- ===== SERVICES INTRO SECTION ===== -->
<section class="services-intro">
    <div class="services-container">
        <div class="services-grid">
            <div class="services-content">
                <h2>GAMCA Medical Appointment Services</h2>
                <p>Looking for GAMCA medical appointment services in Pakistan? GAMCA CENTER offers easy online token booking, test report access, and status checks. Pay the token fee through local banks, Easypaisa, or Jazzcash, and receive your report via WhatsApp or email for a seamless experience.</p>
                
                <ul class="feature-list">
                    <li><i class="fas fa-check-circle"></i> Online token booking system</li>
                    <li><i class="fas fa-check-circle"></i> Test report access online</li>
                    <li><i class="fas fa-check-circle"></i> Status check facility</li>
                    <li><i class="fas fa-check-circle"></i> Multiple payment options (Bank, Easypaisa, Jazzcash)</li>
                    <li><i class="fas fa-check-circle"></i> Reports via WhatsApp & Email</li>
                </ul>
            </div>
            
            <div class="services-images">
                <div class="img-card main">
                    <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=600&h=800&fit=crop" alt="Medical Professional">
                    <div class="img-overlay">Professional Medical Care</div>
                </div>
                <div class="img-card">
                    <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=400&h=300&fit=crop" alt="Doctor">
                </div>
                <div class="img-card">
                    <img src="https://images.unsplash.com/photo-1505751172876-fa1923c5c528?w=400&h=300&fit=crop" alt="Medical Equipment">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== CENTERS SECTION ===== -->
<section class="centers-section">
    <div class="centers-container">
        <div class="section-header">
            <span class="section-tag">Medical Centers</span>
            <h2 class="section-title">Approved GAMCA Centers in Lahore</h2>
            <p class="section-desc">Choose from our network of GCC-approved medical centers in Lahore for your visa medical examination</p>
            
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="centerSearch" placeholder="Search medical centers by name or location...">
            </div>
        </div>
        
        <div class="centers-grid" id="centersGrid">
            <!-- Center 1 -->
            <div class="center-card" data-name="Advanced Medical Diagnostic Center" data-location="Allama Iqbal Town">
                <div class="center-image">
                    <img src="assets/img/amdc-lhr.jpg" alt="Advanced Medical Diagnostic Center">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">Advanced Medical Diagnostic Center</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>0092 306 1104524</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>advancedmedicaldiagnosticcentre@yahoo.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=advanced-medical" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>

            <!-- Center 2 -->
            <div class="center-card" data-name="Bestway Medical Clinic Center" data-location="Johar Town">
                <div class="center-image">
                    <img src="assets/img/bmcc-lhr.jpg" alt="Bestway Medical Clinic">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">Bestway Medical Clinic Center</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>92 42353110777</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>bestwaymedicalclinic@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=bestway-medical" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>

            <!-- Center 3 -->
            <div class="center-card" data-name="Canal View Diagnostic Center" data-location="Muslim Town">
                <div class="center-image">
                    <img src="assets/img/cvdc-lhr.jpg" alt="Canal View Diagnostic Center">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">Canal View Diagnostic Center</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+92 4235863341</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>cvdc.626@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=canal-view" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>

            <!-- Center 4 -->
            <div class="center-card" data-name="National Diagnostic Center" data-location="Johar Town">
                <div class="center-image">
                    <img src="assets/img/ndc-lhr.jpg" alt="National Diagnostic Center">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">National Diagnostic Center</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+92 4235467664</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>info@nationaldiagnostics.net</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=national-diagnostic" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>

            <!-- Center 5 -->
            <div class="center-card" data-name="Paramount Medical Clinic" data-location="Garden Town">
                <div class="center-image">
                    <img src="assets/img/pmc-lhr.jpg" alt="Paramount Medical Clinic">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">Paramount Medical Clinic</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+92 42358612727</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>paramountmedical74@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=paramount-medical" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>

            <!-- Center 6 -->
            <div class="center-card" data-name="Wafi Medical Clinic" data-location="Muslim Town">
                <div class="center-image">
                    <img src="assets/img/wmc-lhr.jpg" alt="Wafi Medical Clinic">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">Wafi Medical Clinic</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+92 4235914481</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>wafimedica@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=wafi-medical" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>

            <!-- Center 7 -->
            <div class="center-card" data-name="Infinity Diagnostic Center" data-location="Johar Town">
                <div class="center-image">
                    <img src="assets/img/idc-lhr.jpg" alt="Infinity Diagnostic Center">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">Infinity Diagnostic Center</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+92 4235956010</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>idc.lhr2021@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=infinity-diagnostic" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>

            <!-- Center 8 -->
            <div class="center-card" data-name="Iqra Medical Complex" data-location="Johar Town">
                <div class="center-image">
                    <img src="assets/img/nsdc-lhr.jpg" alt="Iqra Medical Complex">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">North Star Diagnostics Center</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+92 4235161300</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>northstar.diagnostics@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=iqra-medical" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>

            <!-- Center 9 -->
            <div class="center-card" data-name="Taj Medical Travellers Clinic" data-location="Johar Town">
                <div class="center-image">
                    <img src="assets/img/rdc-lhr.jpg" alt="Taj Medical Travellers Clinic">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">Ridan Diagnostic Center</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+92 4235137267</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>aqtkhans@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=taj-medical" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>
            <!-- Center 10 -->
            <div class="center-card" data-name="Quest Medical Center" data-location="Johar Town">
                <div class="center-image">
                    <img src="assets/img/qmc-lhr.jpg" alt="Quest Medical Center">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">Quest Medical Center</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+92 4235941996</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>questmedica44@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=quest-medical-center" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>
            <!-- Center 11 -->
            <div class="center-card" data-name="Taj Medical Travellers Clinic" data-location="Johar Town">
                <div class="center-image">
                    <img src="assets/img/tmtc-lhr.jpg" alt="Taj Medical Travellers Clinic">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">Taj Medical Travelers Clinic</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+92 4235401681</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>tmtc01@yahoo.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=taj-medical" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>
            <!-- Center 12 -->
            <div class="center-card" data-name="Iqra Medical Complex" data-location="Johar Town">
                <div class="center-image">
                    <img src="assets/img/imc-lhr.jpg" alt="Taj Medical Travellers Clinic">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">Iqra Medical Complex</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+92 4235173800</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>iqraamedicalcomplex@hotmail.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=iqra-medical-complex" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>
            <!-- Center 13 -->
            <div class="center-card" data-name="AL Safa Medical Center" data-location="Johar Town">
                <div class="center-image">
                    <img src="assets/img/asmc-lhr.jpg" alt="AL Safa Medical Center">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">AL Safa Medical Center</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+92 4235454855</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>alsafamedical.info@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=al-safa-medical-center" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>
            <!-- Center 14 -->
            <div class="center-card" data-name="Everest Diagnostic Center" data-location="Johar Town">
                <div class="center-image">
                    <img src="assets/img/Everest-Diagnostic-Center-lhr.jpg" alt="Everest Diagnostic Center">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">Everest Diagnostic Center</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+92 4237870006</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>everestdiagnosticcenter@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=everest-diagnostic-center" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>
            <!-- Center 15 -->
            <div class="center-card" data-name="Medcare Diagnostics" data-location="Johar Town">
                <div class="center-image">
                    <img src="assets/img/Medcare-Diagnostics-Lahore.jpeg" alt="Medcare Diagnostics">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">Medcare Diagnostics</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+92 3006669012</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>saqibhabibjillani@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=medcare-diagnostics" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>
            <!-- Center 16 -->
            <div class="center-card" data-name="CDC Care Diagnostic Center" data-location="Johar Town">
                <div class="center-image">
                    <img src="assets/img/cdc-lhr.webp" alt="CDC Care Diagnostic Center">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">CDC Care Diagnostic Center</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+923001535542</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>cdccarediagnosticcentre@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=cdc-care-diagnostic-center" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>
            <!-- Center 17 -->
            <div class="center-card" data-name="Hum Medical & Diagnostic Center" data-location="Johar Town">
                <div class="center-image">
                    <img src="assets/img/HUM-DC-Lahore.webp" alt="Hum Medical & Diagnostic Center">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">Hum Medical & Diagnostic Center</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+923333557700</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>hummedical@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=hum-medical-&-diagnostic-center" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>
            <!-- Center 18 -->
            <div class="center-card" data-name="IMC Diagnostic Center" data-location="Johar Town">
                <div class="center-image">
                    <img src="assets/img/imcdc-lhr.webp" alt="IMC Diagnostic Center">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">IMC Diagnostic Center</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+92 4235176046</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>imcdc8a@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=taj-medical" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>
            <!-- Center 19 -->
            <div class="center-card" data-name="Opal Diagnostic Centre" data-location="Johar Town">
                <div class="center-image">
                    <img src="assets/img/odc-lhr.webp" alt="Opal Diagnostic Centre">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">Opal Diagnostic Centre</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+92 4235176050</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>Opaldiagnosticcenter@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=taj-medical" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>
            <!-- Center 20 -->
            <div class="center-card" data-name="Atlantic Medical Centre" data-location="Johar Town">
                <div class="center-image">
                    <img src="assets/img/amc-lhr.jpg" alt="Atlantic Medical Centre">
                    <span class="center-badge">GCC Approved</span>
                </div>
                <div class="center-content">
                    <h3 class="center-name">Atlantic Medical Centre</h3>
                    <div class="center-info">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>+92 3215985</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>atlanticmedicalpk@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span>Off Day: Saturday & Sunday</span>
                        </div>
                    </div>
                    <div class="center-actions">
                        <a href="https://wa.me/923344133379" class="btn btn-outline" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                        <a href="booking.php?center=taj-medical" class="btn btn-solid">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== INFO SECTION ===== -->
<section class="info-section">
    <div class="info-container">
        <div class="section-header">
            <span class="section-tag">Why Choose Us</span>
            <h2 class="section-title">Fast & Reliable GAMCA Services</h2>
            <p class="section-desc">Trusted by thousands of expatriates for GCC medical examinations</p>
        </div>
        
        <div class="info-grid">
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>GCC Approved Centers</h3>
                <p>All medical centers listed are officially approved by the Gulf Health Council and authorized to conduct GAMCA medical examinations for Saudi Arabia, UAE, Qatar, Kuwait, Oman, and Bahrain visas.</p>
            </div>
            
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <h3>Quick Processing</h3>
                <p>Get your medical examination done quickly with efficient processing. Most centers offer same-day token booking and report delivery within 24-48 hours via WhatsApp or email.</p>
            </div>
            
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>24/7 Support</h3>
                <p>Our team is available round the clock to assist you with appointment booking, status checks, and any queries regarding your GAMCA medical test requirements.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== FOOTER ===== -->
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
                <a href="mailto:wafidgamaca@gmail.com">wafidgamaca@gmail.com</a>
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
<!-- ===== CHAT WIDGET ===== -->
<div class="chat-widget">
    <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%20about%20GAMCA%20Lahore%20centers" class="chat-btn" target="_blank">
        <i class="fab fa-whatsapp"></i>
        <span class="chat-tooltip">Need Help? Chat with us</span>
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Search functionality
    const searchInput = document.getElementById('centerSearch');
    const centerCards = document.querySelectorAll('.center-card');
    
    searchInput.addEventListener('input', (e) => {
        const searchTerm = e.target.value.toLowerCase();
        
        centerCards.forEach(card => {
            const name = card.getAttribute('data-name').toLowerCase();
            const location = card.getAttribute('data-location').toLowerCase();
            const address = card.querySelector('.fa-map-marker-alt').parentElement.textContent.toLowerCase();
            
            if (name.includes(searchTerm) || location.includes(searchTerm) || address.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
    
    // Animation on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: "0px 0px -50px 0px"
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.center-card, .info-card').forEach((el) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'all 0.6s ease-out';
        observer.observe(el);
    });
</script>

<!-- Schema.org Structured Data -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "ItemList",
    "itemListElement": [
        {
            "@type": "MedicalBusiness",
            "name": "Advanced Medical Diagnostic Center",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "9-B, College Block",
                "addressLocality": "Allama Iqbal Town",
                "addressRegion": "Lahore",
                "addressCountry": "PK"
            },
            "telephone": "+92-306-1104524"
        },
        {
            "@type": "MedicalBusiness",
            "name": "Bestway Medical Clinic Center",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "77-G-2, Phase II, Main Boulevard",
                "addressLocality": "Johar Town",
                "addressRegion": "Lahore",
                "addressCountry": "PK"
            },
            "telephone": "+92-42-353110777"
        }
    ]
}
</script>

</body>
</html>