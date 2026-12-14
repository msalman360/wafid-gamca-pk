<?php
// Live site par errors screen par na dikhayein (error_log mein jate rahenge)
ini_set('display_errors', '0');
error_reporting(E_ALL);
// NOTE: Homepage par database use nahi hota, is liye config/db.php yahan load nahi kiya.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-5Y3FHSGB3D"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-5Y3FHSGB3D');
    </script>

    <!-- Primary Meta Tags -->
    <title>GAMCA Medical Appointment Pakistan | Wafid Token Booking Online</title>
    <meta name="description" content="Book your Wafid GAMCA medical appointment online in Pakistan. GCC medical token for Saudi Arabia, UAE, Qatar, Kuwait, Oman &amp; Bahrain. Slip on WhatsApp.">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="https://wafidgamca.pk/">
    <link rel="icon" type="image/png" href="assets/img/wafid-gamca-favicon.png">
    <link rel="apple-touch-icon" href="assets/img/logo2.png">
    <meta name="author" content="WafidGamca.pk">

    <!-- Mobile & Theme -->
    <meta name="theme-color" content="#28a745">

    <!-- Open Graph / Facebook / WhatsApp preview -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://wafidgamca.pk/">
    <meta property="og:title" content="GAMCA Medical Appointment Pakistan | Wafid Token Booking Online">
    <meta property="og:description" content="Book your Wafid GAMCA (GCC) medical appointment online from Pakistan. Slip on WhatsApp, usually within 30 minutes.">
    <meta property="og:image" content="https://wafidgamca.pk/assets/img/og-image.jpg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Wafid GAMCA medical appointment booking - WafidGamca.pk">
    <meta property="og:site_name" content="WafidGamca.pk">
    <meta property="og:locale" content="en_PK">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="GAMCA Medical Appointment Pakistan | Wafid Token Booking Online">
    <meta name="twitter:description" content="Book your Wafid GAMCA (GCC) medical appointment online from Pakistan. Slip on WhatsApp.">
    <meta name="twitter:image" content="https://wafidgamca.pk/assets/img/og-image.jpg">

    <!-- Alternate Language -->
    <link rel="alternate" hreflang="en-pk" href="https://wafidgamca.pk/">
    <link rel="alternate" hreflang="x-default" href="https://wafidgamca.pk/">

    <!-- Performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="preload" href="assets/img/banner.webp" as="image" type="image/webp">

    <!-- Fonts & CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Structured data (sirf woh cheezein jo page par sach mein maujood hain) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "ProfessionalService",
          "@id": "https://wafidgamca.pk/#business",
          "name": "WafidGamca.pk",
          "description": "Independent online booking assistance for Wafid GAMCA (GCC) medical appointments in Pakistan. We register your appointment and send your slip on WhatsApp and email.",
          "url": "https://wafidgamca.pk/",
          "logo": "https://wafidgamca.pk/assets/img/logo2.png",
          "image": "https://wafidgamca.pk/assets/img/og-image.jpg",
          "telephone": "+923344133379",
          "email": "info@wafidgamca.pk",
          "priceRange": "Rs 4,500",
          "address": {
            "@type": "PostalAddress",
            "addressLocality": "Lahore",
            "addressRegion": "Punjab",
            "addressCountry": "PK"
          },
          "areaServed": { "@type": "Country", "name": "Pakistan" },
          "openingHoursSpecification": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
            "opens": "09:00",
            "closes": "18:00"
          },
          "sameAs": ["https://wa.me/923344133379"],
          "makesOffer": {
            "@type": "Offer",
            "price": "4500",
            "priceCurrency": "PKR",
            "itemOffered": {
              "@type": "Service",
              "name": "Wafid GAMCA medical appointment booking",
              "description": "Online registration of your GCC medical (Wafid / GAMCA) appointment for Saudi Arabia, UAE, Qatar, Kuwait, Oman and Bahrain."
            }
          }
        },
        {
          "@type": "WebSite",
          "@id": "https://wafidgamca.pk/#website",
          "name": "WafidGamca.pk",
          "url": "https://wafidgamca.pk/",
          "publisher": { "@id": "https://wafidgamca.pk/#business" },
          "inLanguage": "en-PK"
        },
        {
          "@type": "FAQPage",
          "@id": "https://wafidgamca.pk/#faq",
          "mainEntity": [
            {
              "@type": "Question",
              "name": "How do I book a GAMCA medical appointment online in Pakistan?",
              "acceptedAnswer": { "@type": "Answer", "text": "Fill our online form, pay the Rs 4,500 booking fee via JazzCash, Easypaisa or bank transfer and upload the payment screenshot. We register your Wafid appointment and send your slip on WhatsApp and email, usually within 30 minutes during working hours." }
            },
            {
              "@type": "Question",
              "name": "What is the GAMCA token fee?",
              "acceptedAnswer": { "@type": "Answer", "text": "Our booking fee is Rs 4,500. The medical examination fee is paid separately at the medical center on the day of your test." }
            },
            {
              "@type": "Question",
              "name": "What documents do I need for the GAMCA medical test?",
              "acceptedAnswer": { "@type": "Answer", "text": "Original passport (valid for at least 6 months), a passport copy, visa copy or job offer letter, your appointment slip, 4 passport-size photos with white background and your CNIC. Arrive 30 minutes early and fast for 8 hours before the blood test." }
            },
            {
              "@type": "Question",
              "name": "How long is the GAMCA medical report valid?",
              "acceptedAnswer": { "@type": "Answer", "text": "GAMCA medical reports are valid for 90 days. Appointment slips are valid for 21 days from the booking date." }
            },
            {
              "@type": "Question",
              "name": "What happens if I am found medically unfit?",
              "acceptedAnswer": { "@type": "Answer", "text": "If you are declared medically unfit, you cannot proceed with your visa application. Our team can guide you on the next steps." }
            },
            {
              "@type": "Question",
              "name": "Can I reapply if I was previously declared unfit?",
              "acceptedAnswer": { "@type": "Answer", "text": "Reapplication depends on the medical condition and whether it has been resolved. Contact us on WhatsApp for advice on your case." }
            },
            {
              "@type": "Question",
              "name": "Is WafidGamca.pk the official Wafid or GAMCA website?",
              "acceptedAnswer": { "@type": "Answer", "text": "No. WafidGamca.pk is an independent booking-assistance service and is not affiliated with Wafid, the Gulf Health Council or GAMCA. You can also book directly on the official Wafid website." }
            }
          ]
        }
      ]
    }
    </script>
<style>
:root {
            --primary-green: #28a745;
            --dark-green: #1e7e34;
            --sky-blue: #6bb6d6;
            --btn-green: #4cc173;
            --dark-bg: #2e2e2e;
            --gold: #d4af37;
        }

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

/* ===== HERO SECTION ===== */
.hero{
    position:relative;
    background:url('assets/img/banner.webp') center center/cover no-repeat;
    height:500px;
    display:flex;
    align-items:center;
}
.hero-overlay{
    background:rgba(0,0,0,0.75);
    padding:20px;
    border-radius:15px;
    color:#fff;
    max-width:585px;
}
.price-box{
    background:#1fb35b;
    display:inline-block;
    padding:10px 25px;
    font-weight:bold;
    font-size:22px;
    border-radius:5px;
    margin-top:15px;
    margin-left: 150px;
}
.gamca-section {
  padding: 60px 20px;
  background-color: #373737;
}

.container {
  max-width: 1200px;
  margin: auto;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
  gap: 30px;
  align-items: stretch; /* ADD THIS */
}


.card {
  background: #e9e9e9;
  border-radius: 12px;
  padding: 35px 25px;
  text-align: center;

  display: flex;
  flex-direction: column;
  height: 100%;
}

.logos {
  display: flex;
  justify-content: space-between;
  margin-bottom: 15px;
}

.logos img {
  width: 80px;
}

.card h2 {
  margin: 10px 0;
  font-size: 28px;
  font-weight: 700;
}

.card h3 {
  margin: 10px 0;
  font-size: 20px;
  font-weight: 700;
}

.card p {
  font-size: 16px;
  margin: 15px 0 25px;
}

.card .btn-group {
  margin-top: auto;
}

.btn-group {
  display: flex;
  justify-content: center;
  gap: 15px;
  flex-wrap: wrap;
}


.btn {
  padding: 12px 22px;
  border-radius: 8px;
  text-decoration: none;
  font-size: 15px;
  display: inline-block;
}

.btn.dark {
  background: #3a3a3a;
  color: #fff;
}

.btn.green {
  background: #28a745;
  color: #fff;
}

.btn.light {
  border: 2px solid #3a3a3a;
  color: #3a3a3a;
  background: transparent;
}
.services {
  padding: 70px 20px;
  background: linear-gradient(to right, #2c2c2c, #000);
  color: #fff;
  font-family: Arial, sans-serif;
}

.services-header {
  text-align: center;
  margin-bottom: 40px;
}

.services-header h5 {
  letter-spacing: 2px;
  font-size: 14px;
}

.services-header h2 {
  font-size: 36px;
  margin: 10px 0;
}

.services-grid {
  max-width: 1200px;
  margin: auto;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(480px, 1fr));
  gap: 25px;
}

/* CARD */
.service-card {
  background: #e9e9e9;
  color: #333;
  padding: 25px;
  border-radius: 12px;

  display: flex;
  flex-direction: column;
  height: 100%;
}

.card-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 15px;
}

.service-card p {
  margin-bottom: 25px;
}

/* PUSH BUTTONS TO BOTTOM */
.btn-row {
  margin-top: auto;
  display: flex;
  gap: 15px;
}

/* FULL WIDTH SINGLE BUTTON */
.btn-row.single {
  display: block;
}

.btn {
  padding: 14px;
  text-align: center;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
}

.btn.dark {
  background: #3a3a3a;
  color: #fff;
}

.btn.light {
  border: 2px solid #3a3a3a;
  color: #3a3a3a;
}

.btn.full {
  width: 100%;
  display: block;
}

/* TAGS */
.tag {
  font-size: 11px;
  padding: 4px 10px;
  border-radius: 4px;
  color: #fff;
}

.tag.green {
  background: #28a745;
}

.tag.black {
  background: #000;
}

.heading3{
    font-size: 1.45em;
    font-family: 'Outfit', sans-serif;
}
.heading4{
    font-size: 1.35em;
    font-family: 'Outfit', sans-serif;
}
.country-section {
  padding: 70px 20px;
  background: linear-gradient(to right, #2c2c2c, #000);
  font-family: Arial, sans-serif;
}

/* HEADER */
.country-header {
  text-align: center;
  color: #fff;
  max-width: 900px;
  margin: auto;
  margin-bottom: 40px;
}

.country-header h2 {
  font-size: 34px;
  margin-bottom: 15px;
}

/* GRID */
.country-grid {
  max-width: 1200px;
  margin: auto;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 25px;
}

/* CARD */
.country-card {
  background: #e9e9e9;
  padding: 18px;
  border-radius: 14px;
  text-align: center;

  display: flex;
  flex-direction: column;
}

.country-card h3 {
  margin-bottom: 12px;
}

/* FLAG IMAGE */
.country-card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
  border-radius: 6px;
  margin-bottom: 18px;
}

/* BUTTONS */
.btn {
  text-decoration: none;
  padding: 14px;
  border-radius: 30px;
  font-weight: 600;
  margin-bottom: 12px;
}

.btn.dark {
  background: #3a3a3a;
  color: #fff;
}

/* WHATSAPP BUTTON */
.btn.whatsapp {
  background: #2db742;
  color: #fff;
  margin-top: auto;
   text-decoration: none;
}
.cardheading{
    font-size: 26px;
    font-weight: 700;
    font-family: 'Outfit', sans-serif;
}

.center-section {
  padding: 80px 20px;
  background: linear-gradient(to right, #2c2c2c, #000);
  font-family: Arial, sans-serif;
}

/* HEADER */
.center-header {
  text-align: center;
  color: #fff;
  margin-bottom: 50px;
}

.center-header span {
  color: #cfcfcf;
  font-size: 14px;
}

.center-header h2 {
  font-size: 32px;
}

/* GRID */
.center-grid {
  max-width: 1200px;
  margin: auto;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 30px;
}

/* CARD */
.center-card {
  background: #efefef;
  padding: 30px 20px;
  border-radius: 20px;
  text-align: center;

  display: flex;
  flex-direction: column;
  align-items: center;
}

/* CIRCLE IMAGE */
.img-wrap {
  width: 130px;
  height: 130px;
  padding: 4px;
  border-radius: 50%;
  background: linear-gradient(45deg, purple, orange);
  margin-bottom: 15px;
}

.img-wrap img {
  width: 100%;
  height: 100%;
  border-radius: 50%;
  border: 4px solid #fff;
  object-fit: cover;
}

/* TEXT */
.center-card h3 {
  margin: 10px 0 5px;
}

.center-card p {
  font-weight: 600;
  margin-bottom: 20px;
}

/* BUTTON */
.btn {
  width: 100%;
  text-decoration: none;
  padding: 14px;
  border-radius: 30px;
  font-weight: 600;
  margin-bottom: 12px;
}

.btn.dark {
  background: #3a3a3a;
  color: #fff;
}

/* WHATSAPP BUTTON */
.btn.whatsapp {
  background: #2db742;
  color: #fff;
   text-decoration: none;

  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;

  margin-top: auto;
}

.btn.whatsapp img {
  width: 50px;
}

/* ONLINE BADGE */
.btn.whatsapp small span {
  background: #ffffff40;
  padding: 2px 6px;
  border-radius: 6px;
  font-size: 10px;
}
.chat{
    padding-right: 100px;
}
.center-headings{
    font-size: 18px;
    font-weight: 600;
    font-family: 'Outfit', sans-serif;
}
.center-paragraph{
    font-size: 17px;
    font-weight: 600;
    font-family: 'Outfit', sans-serif;
}
.btn.whatsapp1 img {
  width: 50px;
  height: 50px;
}

/* ===== MOBILE RESPONSIVE FIXES FOR WHITE SPACE ===== */

@media (max-width: 768px) {
    /* Prevent horizontal overflow */
    body, html {
        overflow-x: hidden;
        width: 100%;
        max-width: 100%;
    }

    /* Fix hero section */
    .hero {
        height: auto;
        min-height: 400px;
        width: 100%;
    }

    .hero-overlay {
        max-width: 63%;
        width: 95%;
        margin: 0 auto;
        padding: 20px;
        box-sizing: border-box;
    }

    /* Fix gamca section grid */
    .gamca-section .container {
        grid-template-columns: 1fr;
        width: 100%;
        padding: 0 10px;
    }

    .card {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    /* Fix services grid */
    .services-grid {
        grid-template-columns: 1fr;
        width: 100%;
        padding: 0 10px;
    }

    .service-card {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    /* Fix country grid */
    .country-grid {
        grid-template-columns: 1fr;
        width: 100%;
        padding: 0 10px;
    }

    .country-card {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    /* Fix center grid */
    .center-grid {
        grid-template-columns: 1fr;
        width: 100%;
        padding: 0 10px;
    }

    .center-card {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    /* Fix button groups */
    .btn-group {
        flex-direction: column;
        width: 100%;
    }

    .btn-group .btn {
        width: 100%;
        margin: 5px 0;
    }



    /* Fix images */
    img {
        max-width: 100%;
        height: auto;
    }

    .img {
        width: 60px;

    }
    .img-fluid{
        max-width: 80%;
    }



    .heading3{
        font-size: 0.9em;
        font-family: 'Outfit', sans-serif;
    }
    .heading4{
        font-size: 0.9em;
        font-family: 'Outfit', sans-serif;
    }



    /* Fix top strip */
    .top-strip a {
        display: block;
        width: 90%;
        margin: 5px auto;
    }
}

@media (max-width: 576px) {
    .hero-overlay h1 {
        font-size: 20px;
    }

    .hero-overlay .hero-kicker {
        font-size: 14px;
    }

    .price-box {
        font-size: 16px;
        padding: 8px 15px;
    }

    .card h2 {
        font-size: 22px;
    }

    .card h3 {
        font-size: 18px;
    }

    .services-header h2 {
        font-size: 24px;
    }

    .country-header h2 {
        font-size: 24px;
    }

    .center-header h2 {
        font-size: 24px;
    }
}

/* Fix for navbar */
@media (max-width: 991px) {
    .navbar-collapse {
        background: #2e2e2e;
        padding: 15px;
        width: 100%;
    }
}

/* Fix modal on mobile */
@media (max-width: 768px) {
    .modal-dialog {
        max-width: 100%;
        margin: 10px;
    }

    .modal-xl {
        max-width: 100% !important;
    }
}

/* Hero kicker line (pehle h4 tha) */
.hero-kicker {
  font-size: 1.5rem;
  font-weight: 500;
  margin-bottom: 0;
}

/* Review call-to-action */
.review-section {
  background: #000;
  color: #fff;
  padding: 70px 5%;
}

.review-cta {
  max-width: 700px;
  margin: auto;
  text-align: center;
}

.review-cta img {
  width: 110px;
  margin-bottom: 15px;
}

.review-cta h2 {
  font-family: 'Outfit', sans-serif;
  font-size: 30px;
  margin-bottom: 10px;
}

.review-cta p {
  color: #cfcfcf;
}

.review-btn {
  display: inline-block;
  background: #1a73e8;
  padding: 10px 18px;
  border-radius: 30px;
  color: #fff;
  text-decoration: none;
  margin-top: 10px;
}

.process-section {
  background: #3a3a3a;
  padding: 70px 20px;
  text-align: center;
  color: #fff;
}

/* CARDS */
.process-cards {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 25px;
  max-width: 1200px;
  margin: auto;
  margin-bottom: 60px;
}

.process-card {
  background: #fff;
  color: #000;
  padding: 35px 25px;
  border-radius: 25px;
  transition: 0.3s;
  box-shadow: 0 0 0 6px #e6e6e6 inset;
}

.process-card:hover {
  transform: translateY(-8px);
}

.process-card .icons {
  width: 70px;
  height: 70px;
  border: 2px solid #000;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: auto auto 15px;
  font-size: 28px;
}

.process-card h3 {
  margin-bottom: 10px;
  font-size: 20px;
  font-weight: 700;
}

.process-card p {
  font-size: 14px;
  line-height: 1.6;
}

/* TEXT CONTENT */

.guide-content h4 {
  font-weight: 600;
  margin-bottom: 15px;
}

.guide-content h2 {
  font-size: 34px;
  font-weight: 800;
  margin-bottom: 20px;
}

.guide-content p {
  max-width: 900px;
  margin: auto;
  line-height: 1.8;
  font-size: 16px;
}

/* RESPONSIVE */

@media (max-width: 992px) {
  .process-cards {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 600px) {
  .process-cards {
    grid-template-columns: 1fr;
  }

  .guide-content h2 {
    font-size: 24px;
  }
}

.medical-section{
  background:#3a3a3a;
  padding:80px 20px;
  color:#fff;
}

.medical-grid{
  max-width:1200px;
  margin:auto;
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:60px;
  align-items:center;
}

/* IMAGE HOVER PARALLAX */
.medical-img{
  width:100%;
  border-radius:18px;
  transition:.5s;
}
.medical-img:hover{
  transform:scale(1.05) rotate(-1deg);
}

/* ACCORDION */
.premium-accordion .acc-item{
  background:rgba(255,255,255,0.9);
  border-radius:14px;
  margin-bottom:15px;
  overflow:hidden;
  transition:.4s;
  border:2px solid transparent;
}

.premium-accordion .acc-item.active{
  border:2px solid transparent;
  background:
    linear-gradient(#fff,#fff) padding-box,
    linear-gradient(45deg,#00c853,#69f0ae) border-box;
  box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

/* BUTTON */
.premium-accordion button{
  width:100%;
  padding:18px 20px;
  border:none;
  background:none;
  font-weight:600;
  font-size:16px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  cursor:pointer;
}

/* ICON */
.icon{
  width:26px;
  height:26px;
  border-radius:50%;
  background:#00c853;
  position:relative;
  transition:.4s;
}

.icons{
  width:26px;
  height:26px;
  border-radius:50%;
  background:#fdfdfd;
  position:relative;
  transition:.4s;
}

.icon::before,
.icon::after{
  content:"";
  position:absolute;
  background:#fff;
  top:50%;
  left:50%;
  transform:translate(-50%,-50%);
  transition:.4s;
}

.icon::before{
  width:12px;
  height:2px;
}

.icon::after{
  width:2px;
  height:12px;
}

.acc-item.active .icon{
  transform:rotate(180deg);
  background:#000;
}

.acc-item.active .icon::after{
  opacity:0;
}

/* CONTENT ANIMATION */
.content{
  max-height:0;
  overflow:hidden;
  padding:0 20px;
  font-size:14px;
  line-height:1.6;
  transition:max-height .5s ease;
  color: darkcyan;
}

.acc-item.active .content{
  max-height:200px;
  padding-bottom:18px;
}

/* SCROLL REVEAL */
.reveal-left,
.reveal-right{
  opacity:0;
  transform:translateY(40px);
  transition:1s;
}

.reveal-left.active,
.reveal-right.active{
  opacity:1;
  transform:translateY(0);
}

/* RESPONSIVE */
@media(max-width:992px){
  .medical-grid{
    grid-template-columns:1fr;
  }
}


.faq-book{
  background:#2f2f2f;
  padding:80px 20px;


}

.faq-container{
  max-width:1200px;
  margin:auto;
  background:#fff;
  border-radius:18px;
  padding:50px;
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:60px;
}

/* LEFT */
.faq-left h2{
  font-size:32px;
  margin-bottom:15px;
  font-family: 'Outfit', sans-serif;
}

.faq-left h2 span{
  font-weight:700;
  font-family: 'Outfit', sans-serif;
}

.faq-left p{
  color:#555;
  line-height:1.7;
  font-family: 'Outfit', sans-serif;
}

.faq-left h3{
  margin-top:25px;
  font-family: 'Outfit', sans-serif;
}

.why-list{
  list-style:none;
  padding:0;
}

.why-list li{
  margin-bottom:12px;
  padding-left:28px;
  position:relative;
}

.why-list li::before{
  content:"";
  width:10px;
  height:10px;
  background:#c59d5f;
  border-radius:50%;
  position:absolute;
  left:0;
  top:7px;
}

/* FAQ RIGHT */
.faq-item{
  background:#3a3a3a;
  border-radius:12px;
  margin-bottom:15px;
  overflow:hidden;

}

.faq-item h3{
  margin:0;
  font-size:16px;
}

.faq-item button{
  width:100%;
  background:none;
  border:none;
  color:#fff;
  padding:18px;
  text-align:left;
  font-size:16px;
  cursor:pointer;
  position:relative;
}

.faq-item button::before{
  content:"›";
  margin-right:10px;
  color:#c59d5f;
}

.faq-content{
  max-height:0;
  overflow:hidden;
  background:#fff;
  color:#333;
  transition:.4s;
  padding:0 18px;
  font-family: 'Outfit', sans-serif;
}

.faq-item.active .faq-content{
  max-height:400px;
  padding:15px 18px;
}

/* RESPONSIVE */
@media(max-width:992px){
  .faq-container{
    grid-template-columns:1fr;
    padding:30px;
  }
}

.gamca{
  padding:70px 20px;
  color:#fff;
  text-align:center;
  background:#2f2f2f;
}

.wrap{
  max-width:1200px;
  margin:auto;
}

.gamca h5{
  color:#dcdcdc;
  font-weight:500;
  margin-bottom:10px;
  font-family: 'Outfit', sans-serif;
}

.gamca h2{
  font-size:34px;
  margin-bottom:15px;
  font-family: 'Outfit', sans-serif;
}

.desc{
  max-width:850px;
  margin:auto;
  color:#cfcfcf;
  line-height:1.6;
}

/* Disclaimer strip */
.disclaimer-strip{
  background:#262626;
  color:#cfcfcf;
  padding:25px 20px;
  font-size:14px;
  line-height:1.7;
  text-align:center;
  border-top:1px solid #444;
}

.disclaimer-strip a{
  color:#8fd3a8;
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
</style>
</head>
<body>

<!-- Top Strip -->
<div class="top-strip">
    <div class="top-strip-container">
        <a href="booking.php" class="top-strip-btn btn-book"><i class="fas fa-calendar-check"></i> Book Appointment</a>
        <a href="https://wa.me/923344133379" class="top-strip-btn btn-whatsapp" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Appointment On WhatsApp</a>
        <a href="cancellation-policy.php" class="top-strip-btn btn-cancel"><i class="fas fa-times-circle"></i> GCC Slip Cancellation</a>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="/"><img src="assets/img/logo2.png" height="50" alt="WafidGamca.pk logo"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Open menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="/" aria-current="page">Home</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Medical Examinations</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="booking.php">Book Your Appointment</a></li>
                        <li><a class="dropdown-item" href="https://wa.me/923344133379">Appointment Slips</a></li>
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

<main>

<!-- ===== HERO SECTION ===== -->
<section class="hero">
<div class="container">
    <div class="row">
        <div class="col-lg-7 ms-auto">
            <div class="hero-overlay">
                <p class="hero-kicker">Book Your Wafid and GAMCA Medical Appointment Token Slip.</p>

                <h1 class="fw-bold mt-3">
                    Wafid GAMCA Medical Appointment Pakistan - Online Token Booking
                </h1>

                <p class="mt-3">
                    Fill Your Form | Pay Fee | Get Your Appointment | Check Medical Status and Report Online
                </p>

                <div class="price-box">
                    Token Fee Rs: 4,500/-
                </div>
            </div>
        </div>
    </div>
</div>
</section>

<section class="image-section">
    <div class="container text-center my-5">
        <img src="assets/img/banner2.webp" alt="GCC medical test booking from Pakistan" class="img-fluid">
    </div>
</section>

<section class="gamca-section">
  <div class="container">

    <!-- LEFT CARD -->
    <div class="card">
      <div class="logos">
        <img src="assets/img/logo2.png" alt="WafidGamca.pk logo" loading="lazy">
        <img src="assets/img/wafidofficial.png" alt="Wafid GCC medical" loading="lazy">
      </div>

      <h2>Wafid GAMCA Appointment Booking</h2>
      <h3>Book Your Appointment Now</h3>
      <p>Dubai | Saudi Arabia | Bahrain | Oman | Qatar | Yemen | Kuwait</p>

      <div class="btn-group">
        <a href="booking.php" class="btn dark">Book An Appointment</a>
        <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="btn green">Appointment On WhatsApp</a>
      </div>
    </div>

    <!-- RIGHT CARD -->
    <div class="card">
      <div class="logos">
        <img src="assets/img/logo2.png" alt="WafidGamca.pk logo" loading="lazy">
        <img src="assets/img/wafidofficial.png" alt="Wafid GCC medical" loading="lazy">
      </div>

      <h2>Medical Centers</h2>
      <h3>Get Appointment Slip</h3>

      <p>Already booked? Get your appointment slip on WhatsApp, or find a GAMCA approved medical center in your city.</p>

      <div class="btn-group">
        <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="btn dark">Appointment Slips</a>
        <a href="medical-center-lists.php" class="btn light">Medical Centers List</a>
      </div>
    </div>

  </div>
</section>

<section class="services">
  <div class="services-header">
    <h5>OTHER SERVICES</h5>
    <h2>Choose Your Appointment</h2>
    <p>We handle the GCC medical test booking so you can focus on travel.</p>
  </div>

  <div class="services-grid">

    <!-- CARD 1 -->
    <div class="service-card">
      <div class="card-top">
        <div class="logo-box">
          <img src="assets/img/wafid-logo.png" alt="Wafid GCC medical test" width="100" height="50" loading="lazy">
        </div>
        <h3 class="heading3">Wafid (GAMCA) Medical</h3>
        <span class="tag green">MOST POPULAR</span>
      </div>

      <p>
        Medical slip booking for GCC countries. The nearest approved medical
        center is assigned based on your city.
      </p>

      <div class="btn-row">
        <a href="booking.php" class="btn dark">Book Now</a>
        <a href="https://wa.me/923344133379?text=Hello%20I%20need%20to%20check%20status" class="btn light">Check Status</a>
      </div>
    </div>

    <!-- CARD 2 -->
    <div class="service-card">
      <div class="card-top">
        <div class="logo-box">
          <img src="assets/img/navttc-logo.png" alt="NAVTTC Takamol skill test" width="50" height="50" loading="lazy">
        </div>
        <h3 class="heading4">NAVTTC / Takamol Appointment</h3>
        <span class="tag black">SAUDI VISA</span>
      </div>

      <p>
        Mandatory Skills Verification Program (SVP) test booking for technical
        trades going to Saudi Arabia.
      </p>

      <div class="btn-row single">
        <a href="https://navttcappointmentservice.pk/takamol-online-appointment-form/" class="btn dark full" rel="noopener">Book Skill Test</a>
      </div>
    </div>

    <!-- CARD 3 -->
    <div class="service-card">
      <div class="card-top">
        <div class="logo-box">
          <img src="assets/img/tasheer-logo.png" alt="Tasheer Saudi visa center appointment" width="100" height="50" loading="lazy">
        </div>
        <h3 class="heading3">Tasheer Appointment</h3>
        <span class="tag black">VISA CENTER</span>
      </div>

      <p>
        Biometric enrollment and document submission appointments for Saudi Visa
        Centers (Tasheer / VFS).
      </p>

      <div class="btn-row single">
        <a href="https://wa.me/923344133379?text=Hello%20I%20need%20a%20Tasheer%20appointment" class="btn dark full">Book Tasheer</a>
      </div>
    </div>

    <!-- CARD 4 -->
    <div class="service-card">
      <div class="card-top">
        <div class="logo-box">
          <img src="assets/img/soft-skill-logo.png" alt="Soft skill certificates for Gulf jobs" width="100" height="100" loading="lazy">
        </div>
        <h3 class="heading3">Soft Skill Certificates</h3>
        <span class="tag green">CAREER</span>
      </div>

      <p>
        Enhance your CV with verifiable soft skill certifications tailored for
        the Gulf job market.
      </p>

      <div class="btn-row single">
        <a href="https://wa.me/923344133379?text=Hello%20I%20need%20a%20soft%20skill%20certificate" class="btn dark full">Apply For Certificate</a>
      </div>
    </div>

  </div>
</section>

<section class="country-section">

  <div class="country-header">
    <h2>GAMCA Medical Appointment for GCC Countries</h2>
    <p>
      Need a Wafid GAMCA medical appointment in Pakistan? WafidGamca.pk books your GCC medical
      token online, sends your appointment slip on WhatsApp and email, and helps you check your
      medical status and report by passport number.
    </p>
  </div>

  <div class="country-grid">

    <div class="country-card">
      <h3 class="cardheading">Saudi Arabia</h3>
      <img src="assets/img/Saudia Arabia.jpg" alt="Saudi Arabia GAMCA medical test from Pakistan" loading="lazy">
      <a href="booking.php" class="btn dark">Book Appointment</a>
      <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="btn whatsapp"><span>Chat with us</span></a>
    </div>

    <div class="country-card">
      <h3 class="cardheading">UAE/DUBAI</h3>
      <img src="assets/img/uae-dubai.jpg" alt="UAE Dubai GAMCA medical test from Pakistan" loading="lazy">
      <a href="booking.php" class="btn dark">Book Appointment</a>
      <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="btn whatsapp"><span>Chat with us</span></a>
    </div>

    <div class="country-card">
      <h3 class="cardheading">Bahrain</h3>
      <img src="assets/img/bahrain.jpg" alt="Bahrain GAMCA medical test from Pakistan" loading="lazy">
      <a href="booking.php" class="btn dark">Book Appointment</a>
      <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="btn whatsapp"><span>Chat with us</span></a>
    </div>

    <div class="country-card">
      <h3 class="cardheading">Oman</h3>
      <img src="assets/img/Oman.png" alt="Oman GAMCA medical test from Pakistan" loading="lazy">
      <a href="booking.php" class="btn dark">Book Appointment</a>
      <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="btn whatsapp"><span>Chat with us</span></a>
    </div>

    <div class="country-card">
      <h3 class="cardheading">Kuwait</h3>
      <img src="assets/img/kuwait.jpg" alt="Kuwait GAMCA medical test from Pakistan" loading="lazy">
      <a href="booking.php" class="btn dark">Book Appointment</a>
      <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="btn whatsapp"><span>Chat with us</span></a>
    </div>

    <div class="country-card">
      <h3 class="cardheading">Qatar</h3>
      <img src="assets/img/qatar.jpg" alt="Qatar GAMCA medical test from Pakistan" loading="lazy">
      <a href="booking.php" class="btn dark">Book Appointment</a>
      <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="btn whatsapp"><span>Chat with us</span></a>
    </div>

  </div>

</section>

<section class="center-section">

  <div class="center-header">
    <span>Our Center Lists</span>
    <h2>GAMCA Medical Centers in Pakistan</h2>
  </div>

  <div class="center-grid">

    <!-- CARD 1 -->
    <div class="center-card">
      <div class="img-wrap">
        <img src="assets/img/Islamabad.jpg" alt="GAMCA medical center Islamabad" loading="lazy">
      </div>
      <h3 class="center-headings"><a href="islamabad-centers-list.php" class="text-reset text-decoration-none">Islamabad</a></h3>
      <p class="center-paragraph">Shifa International</p>
      <a href="booking.php" class="btn dark">Book Appointment</a>
      <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="btn whatsapp">
        <img src="assets/img/whatsappicon.png" alt="WhatsApp">
        <div>
          <small>WafidGamca.pk Support <span>Online</span></small>
          <div class="chat">Chat with us</div>
        </div>
      </a>
    </div>

    <!-- CARD 2 -->
    <div class="center-card">
      <div class="img-wrap">
        <img src="assets/img/Lahore.jpg" alt="GAMCA medical center Lahore" loading="lazy">
      </div>
      <h3 class="center-headings"><a href="lahore-centers-list.php" class="text-reset text-decoration-none">Lahore</a></h3>
      <p class="center-paragraph">Infinity Diagnostic Center</p>
      <a href="booking.php" class="btn dark">Book Appointment</a>
      <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="btn whatsapp">
        <img src="assets/img/whatsappicon.png" alt="WhatsApp">
        <div>
          <small>WafidGamca.pk Support <span>Online</span></small>
          <div class="chat">Chat with us</div>
        </div>
      </a>
    </div>

    <!-- CARD 3 -->
    <div class="center-card">
      <div class="img-wrap">
        <img src="assets/img/karachi.jpg" alt="GAMCA medical center Karachi" loading="lazy">
      </div>
      <h3 class="center-headings"><a href="karachi-centers-list.php" class="text-reset text-decoration-none">Karachi</a></h3>
      <p class="center-paragraph">Al-Raed Medical Diagnostic Center</p>
      <a href="booking.php" class="btn dark">Book Appointment</a>
      <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="btn whatsapp">
        <img src="assets/img/whatsappicon.png" alt="WhatsApp">
        <div>
          <small>WafidGamca.pk Support <span>Online</span></small>
          <div class="chat">Chat with us</div>
        </div>
      </a>
    </div>

    <!-- CARD 4 -->
    <div class="center-card">
      <div class="img-wrap">
        <img src="assets/img/rawalpindi.webp" alt="GAMCA medical center Rawalpindi" loading="lazy">
      </div>
      <h3 class="center-headings"><a href="rawalpindi-center-lists.php" class="text-reset text-decoration-none">Rawalpindi</a></h3>
      <p class="center-paragraph">Gulf Medical Centre</p>
      <a href="booking.php" class="btn dark">Book Appointment</a>
      <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="btn whatsapp">
        <img src="assets/img/whatsappicon.png" alt="WhatsApp">
        <div>
          <small>WafidGamca.pk Support <span>Online</span></small>
          <div class="chat">Chat with us</div>
        </div>
      </a>
    </div>

    <!-- CARD 5 -->
    <div class="center-card">
      <div class="img-wrap">
        <!-- TODO: file ka asal naam/extension check karein (pehle extension missing tha) -->
        <img src="assets/img/Gujranwala" alt="GAMCA medical center Gujranwala" loading="lazy">
      </div>
      <h3 class="center-headings"><a href="gujranwala-centers-list.php" class="text-reset text-decoration-none">Gujranwala</a></h3>
      <p class="center-paragraph">Al Falaq Diagnostic Centre</p>
      <a href="booking.php" class="btn dark">Book Appointment</a>
      <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="btn whatsapp">
        <img src="assets/img/whatsappicon.png" alt="WhatsApp">
        <div>
          <small>WafidGamca.pk Support <span>Online</span></small>
          <div class="chat">Chat with us</div>
        </div>
      </a>
    </div>

    <!-- CARD 6 -->
    <div class="center-card">
      <div class="img-wrap">
        <img src="assets/img/Multan.webp" alt="GAMCA medical center Multan" loading="lazy">
      </div>
      <h3 class="center-headings"><a href="multan-center-lists.php" class="text-reset text-decoration-none">Multan</a></h3>
      <p class="center-paragraph">Horizon Medical Laboratory</p>
      <a href="booking.php" class="btn dark">Book Appointment</a>
      <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="btn whatsapp">
        <img src="assets/img/whatsappicon.png" alt="WhatsApp">
        <div>
          <small>WafidGamca.pk Support <span>Online</span></small>
          <div class="chat">Chat with us</div>
        </div>
      </a>
    </div>

    <!-- CARD 7 -->
    <div class="center-card">
      <div class="img-wrap">
        <img src="assets/img/Peshawar.webp" alt="GAMCA medical center Peshawar" loading="lazy">
      </div>
      <h3 class="center-headings"><a href="peshawar-center-lists.php" class="text-reset text-decoration-none">Peshawar</a></h3>
      <p class="center-paragraph">Amal Medical Center</p>
      <a href="booking.php" class="btn dark">Book Appointment</a>
      <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="btn whatsapp">
        <img src="assets/img/whatsappicon.png" alt="WhatsApp">
        <div>
          <small>WafidGamca.pk Support <span>Online</span></small>
          <div class="chat">Chat with us</div>
        </div>
      </a>
    </div>

    <!-- CARD 8 -->
    <div class="center-card">
      <div class="img-wrap">
        <img src="assets/img/sialkot.webp" alt="GAMCA medical center Sialkot" loading="lazy">
      </div>
      <h3 class="center-headings"><a href="sialkot-center-lists.php" class="text-reset text-decoration-none">Sialkot</a></h3>
      <p class="center-paragraph">Nova Diagnostic Centre</p>
      <a href="booking.php" class="btn dark">Book Appointment</a>
      <a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you" class="btn whatsapp">
        <img src="assets/img/whatsappicon.png" alt="WhatsApp">
        <div>
          <small>WafidGamca.pk Support <span>Online</span></small>
          <div class="chat">Chat with us</div>
        </div>
      </a>
    </div>

  </div>
</section>

<!-- Reviews: sirf asal Google reviews ki taraf link (fake reviews hata diye) -->
<section class="review-section">
  <div class="review-cta">
    <img src="assets/img/logo2.png" alt="WafidGamca.pk logo" loading="lazy">
    <h2>Booked With Us? Share Your Experience</h2>
    <p>Your honest review helps other travellers find a reliable GAMCA booking service.</p>
    <!-- TODO: yahan client ke Google Business Profile ka "write a review" link lagayein -->
    <a href="#" class="review-btn" rel="noopener">Review us on Google</a>
  </div>
</section>

<section class="process-section">

  <h2 class="mb-5">How to Book a GAMCA Medical Appointment Online</h2>

  <div class="process-cards">

    <div class="process-card">
      <div class="icons"><i class="fa-regular fa-file-lines"></i></div>
      <h3>Fill Form</h3>
      <p>Fill out the GAMCA medical appointment form with your correct passport and contact details.</p>
    </div>

    <div class="process-card">
      <div class="icons"><i class="fa-solid fa-hand-holding-dollar"></i></div>
      <h3>Make Payment</h3>
      <p>Pay the Rs 4,500 fee via JazzCash, Easypaisa or bank transfer and upload the payment screenshot.</p>
    </div>

    <div class="process-card">
      <div class="icons"><i class="fa-regular fa-calendar-check"></i></div>
      <h3>Get Appointment</h3>
      <p>After receiving payment, we complete the GAMCA/Wafid registration, usually within 30 minutes.</p>
    </div>

    <div class="process-card">
      <div class="icons"><i class="fa-solid fa-download"></i></div>
      <h3>Download Slip</h3>
      <p>We send your slip in PDF format via email and WhatsApp so you can download it easily.</p>
    </div>

  </div>

  <div class="guide-content">
    <h4>Infectious and Non-Infectious Diseases Guidelines</h4>

    <h2>Comprehensive Guide to GAMCA Medical Criteria</h2>

    <p>
      Understanding the medical fitness requirements for GAMCA/Wafid is essential for anyone
      planning to work or travel to GCC countries. Below are the common reasons a candidate is
      declared medically unfit, covering both infectious and non-infectious diseases.
    </p>
  </div>

</section>

<section class="medical-section">

  <div class="medical-grid">

    <!-- LEFT -->
    <div class="reveal-left">
      <h2>Infectious Diseases Disqualifications</h2>

      <div class="accordion premium-accordion">

        <div class="acc-item active">
          <button type="button">
            HIV Positive (AIDS)
            <span class="icon"></span>
          </button>
          <div class="content">
            Candidates diagnosed with HIV are deemed unfit.
          </div>
        </div>

        <div class="acc-item">
          <button type="button">
            Hepatitis B Surface Antigen Positive
            <span class="icon"></span>
          </button>
          <div class="content">Presence of this antigen indicates an active infection.</div>
        </div>

        <div class="acc-item">
          <button type="button">
            Hepatitis C Antibody Positive
            <span class="icon"></span>
          </button>
          <div class="content">Detected antibodies suggest a past or current hepatitis C infection.</div>
        </div>

        <div class="acc-item">
          <button type="button">
            Microfilaria and Malaria Infections
            <span class="icon"></span>
          </button>
          <div class="content">A positive blood test for malaria or microfilaria leads to an unfit result.</div>
        </div>

        <div class="acc-item">
          <button type="button">
            Leprosy Diagnosis
            <span class="icon"></span>
          </button>
          <div class="content">Any signs of leprosy are grounds for disqualification.</div>
        </div>

        <div class="acc-item">
          <button type="button">
            Abnormal Chest X-ray Findings
            <span class="icon"></span>
          </button>
          <div class="content">Indicative of tuberculosis or other serious lung conditions.</div>
        </div>

      </div>
    </div>

    <!-- RIGHT IMAGE -->
    <div class="reveal-right">
      <img src="assets/img/viral-intricacies.jpg" class="medical-img" alt="GAMCA medical infectious disease test requirements" loading="lazy">
    </div>

  </div>

</section>

<!-- SECOND ROW -->
<section class="medical-section">

  <div class="medical-grid">

    <!-- IMAGE -->
    <div class="reveal-right">
      <img src="assets/img/world-diabetes-day.jpg" class="medical-img" alt="GAMCA medical non-infectious disease test requirements" loading="lazy">
    </div>

    <div class="reveal-left">
      <h2>Non-Infectious Diseases Disqualifications</h2>

      <div class="accordion premium-accordion">

        <div class="acc-item active">
          <button type="button">
            Renal Failure or Kidney Dysfunction
            <span class="icon"></span>
          </button>
          <div class="content">
            Candidates with severe kidney issues are considered unfit.
          </div>
        </div>

        <div class="acc-item">
          <button type="button">
            Liver Failure or Hepatic Insufficiency
            <span class="icon"></span>
          </button>
          <div class="content">Conditions affecting liver functionality are disqualifying factors.</div>
        </div>

        <div class="acc-item">
          <button type="button">
            Uncontrolled Diabetes or Hypertension
            <span class="icon"></span>
          </button>
          <div class="content">If these conditions are poorly managed, applicants may be disqualified.</div>
        </div>

        <div class="acc-item">
          <button type="button">
            Heart Failure and Related Disorders
            <span class="icon"></span>
          </button>
          <div class="content">Includes various heart diseases and conditions.</div>
        </div>

        <div class="acc-item">
          <button type="button">
            Different Types of Cancers
            <span class="icon"></span>
          </button>
          <div class="content">Malignant growths or tumors lead to disqualification.</div>
        </div>

        <div class="acc-item">
          <button type="button">
            Physical Disabilities or Amputations Affecting Performance
            <span class="icon"></span>
          </button>
          <div class="content">Any condition significantly impacting job performance may result in unfitness.</div>
        </div>

      </div>
    </div>

  </div>

</section>

<section class="gamca">
  <div class="wrap">
    <h5>Important Reasons to Avoid Your Application</h5>
    <h2>When Not to Apply for a GAMCA Medical Token</h2>
    <p class="desc">
      Knowing when not to apply for a GAMCA medical token is crucial to avoid unnecessary delays and complications.
      Here are the primary reasons to delay or avoid your application:
    </p>
  </div>
</section>

<section class="medical-section">

  <div class="medical-grid">

    <!-- LEFT -->
    <div class="reveal-left">

      <div class="accordion premium-accordion">

        <div class="acc-item active">
          <button type="button">
            Passport Expiry
            <span class="icon"></span>
          </button>
          <div class="content">
            If your passport is set to expire in less than 7 months and 21 days, refrain from applying.
          </div>
        </div>

        <div class="acc-item">
          <button type="button">
            Valid Previous Medical Report
            <span class="icon"></span>
          </button>
          <div class="content">If your previous medical report is still valid, you cannot issue a new token.</div>
        </div>

        <div class="acc-item">
          <button type="button">
            Existing Appointment
            <span class="icon"></span>
          </button>
          <div class="content">You cannot book another appointment until the current slip expires.</div>
        </div>

        <div class="acc-item">
          <button type="button">
            Slip Expiry
            <span class="icon"></span>
          </button>
          <div class="content">Appointment slips are valid for 21 days. New slips cannot be issued within this timeframe.</div>
        </div>

        <div class="acc-item">
          <button type="button">
            Change of City or Country
            <span class="icon"></span>
          </button>
          <div class="content">Changes in location are only allowed after the existing slip expires.</div>
        </div>

        <div class="acc-item">
          <button type="button">
            Reapplication Restrictions
            <span class="icon"></span>
          </button>
          <div class="content">Applying with the same details before the current slip’s expiry is not permitted.</div>
        </div>

      </div>
    </div>

    <!-- RIGHT IMAGE -->
    <div class="reveal-right">
      <img src="assets/img/prevent-against-infection.jpg" class="medical-img" alt="When to avoid a GAMCA medical application" loading="lazy">
    </div>

  </div>

</section>

<section class="faq-book">
  <div class="faq-container">

    <!-- LEFT CONTENT -->
    <div class="faq-left">

      <h2>Book an Appointment with <span>WafidGamca.pk</span></h2>

      <p>
        At <b>WafidGamca.pk</b>, we make the GAMCA appointment process simple. Whether you need help
        getting a token, guidance on medical requirements, or help understanding the criteria,
        our team is here to support you.
      </p>

      <h3>Why Choose WafidGamca.pk?</h3>

      <ul class="why-list">
        <li>Expert Guidance: We help you understand the medical standards.</li>
        <li>Reliable Assistance: From document preparation to booking.</li>
        <li>Up-to-Date Information about GAMCA/Wafid medical criteria.</li>
      </ul>

    </div>

    <!-- RIGHT FAQ (ye sawal wohi hain jo FAQPage schema mein hain) -->
    <div id="faq" class="faq-right">
      <h2 class="visually-hidden">Frequently Asked Questions</h2>

      <div class="faq-item active">
        <h3><button type="button">How do I book a GAMCA medical appointment online in Pakistan?</button></h3>
        <div class="faq-content">
          Fill our online form, pay the Rs 4,500 booking fee via JazzCash, Easypaisa or bank transfer and upload the payment screenshot. We register your Wafid appointment and send your slip on WhatsApp and email, usually within 30 minutes during working hours.
        </div>
      </div>

      <div class="faq-item">
        <h3><button type="button">What is the GAMCA token fee?</button></h3>
        <div class="faq-content">
          Our booking fee is Rs 4,500. The medical examination fee is paid separately at the medical center on the day of your test.
        </div>
      </div>

      <div class="faq-item">
        <h3><button type="button">What documents do I need for the GAMCA medical test?</button></h3>
        <div class="faq-content">
          Original passport (valid for at least 6 months), a passport copy, visa copy or job offer letter, your appointment slip, 4 passport-size photos with white background and your CNIC. Arrive 30 minutes early and fast for 8 hours before the blood test.
        </div>
      </div>

      <div class="faq-item">
        <h3><button type="button">How long is the GAMCA medical report valid?</button></h3>
        <div class="faq-content">
          GAMCA medical reports are valid for 90 days. Appointment slips are valid for 21 days from the booking date.
        </div>
      </div>

      <div class="faq-item">
        <h3><button type="button">What happens if I am found medically unfit?</button></h3>
        <div class="faq-content">
          If you are declared medically unfit, you cannot proceed with your visa application. Our team can guide you on the next steps.
        </div>
      </div>

      <div class="faq-item">
        <h3><button type="button">Can I reapply if I was previously declared unfit?</button></h3>
        <div class="faq-content">
          Reapplication depends on the medical condition and whether it has been resolved. Contact us on WhatsApp for advice on your case.
        </div>
      </div>

      <div class="faq-item">
        <h3><button type="button">Is WafidGamca.pk the official Wafid or GAMCA website?</button></h3>
        <div class="faq-content">
          No. WafidGamca.pk is an independent booking-assistance service and is not affiliated with Wafid, the Gulf Health Council or GAMCA. You can also book directly on the official Wafid website.
        </div>
      </div>

    </div>

  </div>
</section>

</main>

<!-- Disclaimer (trust + Google policies ke liye zaroori) -->
<section class="disclaimer-strip">
  <div class="wrap">
    <p class="mb-0">
      <strong>Disclaimer:</strong> WafidGamca.pk is an independent appointment-assistance service. We are not
      affiliated with, endorsed by, or part of Wafid, the Gulf Health Council (GHC), GAMCA or any government body.
      Our Rs 4,500 fee covers our booking service. You can also book directly on the official Wafid website at
      <a href="https://wafid.com" target="_blank" rel="noopener nofollow">wafid.com</a>.
    </p>
  </div>
</section>

<footer class="footer">
    <div class="footer-container">
        <!-- Logo Section -->
        <div class="footer-section footer-logo-section">
            <div class="logo-wrapper">
                <img src="assets/img/logo2.png" alt="WafidGamca.pk logo" loading="lazy">
            </div>
            <p class="footer-tagline">Wafid GAMCA Pakistan<br>Online Medical Appointment</p>
        </div>

        <!-- Quick Links Section -->
        <div class="footer-section">
            <h3>Quick Links</h3>
            <ul class="footer-links">
                <li><a href="booking.php"><span class="check-icon">✓</span> Book GAMCA Medical Appointment Online</a></li>
                <li><a href="medical-center-lists.php"><span class="check-icon">✓</span> GAMCA Medical Center List Pakistan</a></li>
                <li><a href="gamca-medical-report.php"><span class="check-icon">✓</span> Check Wafid Medical Report Online</a></li>
                <li><a href="cancellation-policy.php"><span class="check-icon">✓</span> GAMCA Appointment Cancellation</a></li>
                <li><a href="faq.php"><span class="check-icon">✓</span> FAQ's</a></li>
                <li><a href="contact.php"><span class="check-icon">✓</span> Contact</a></li>
                <li><a href="privacy-policy.php"><span class="check-icon">✓</span> Privacy Policy</a></li>
            </ul>
        </div>

        <!-- City Links Section -->
        <div class="footer-section">
            <h3>GAMCA Medical Centers</h3>
            <ul class="footer-links">
                <li><a href="lahore-centers-list.php"><span class="check-icon">✓</span> GAMCA Medical Lahore</a></li>
                <li><a href="karachi-centers-list.php"><span class="check-icon">✓</span> GAMCA Medical Karachi</a></li>
                <li><a href="islamabad-centers-list.php"><span class="check-icon">✓</span> GAMCA Medical Islamabad</a></li>
                <li><a href="rawalpindi-center-lists.php"><span class="check-icon">✓</span> GAMCA Medical Rawalpindi</a></li>
                <li><a href="multan-center-lists.php"><span class="check-icon">✓</span> GAMCA Medical Multan</a></li>
                <li><a href="peshawar-center-lists.php"><span class="check-icon">✓</span> GAMCA Medical Peshawar</a></li>
                <li><a href="sialkot-center-lists.php"><span class="check-icon">✓</span> GAMCA Medical Sialkot</a></li>
                <li><a href="gujranwala-centers-list.php"><span class="check-icon">✓</span> GAMCA Medical Gujranwala</a></li>
            </ul>
        </div>

        <!-- About & Contact Section -->
        <div class="footer-section">
            <h3>About WafidGamca.pk</h3>
            <p class="about-text">
                <strong>WafidGamca.pk</strong> is an independent Wafid GAMCA appointment booking service in Pakistan. We book GCC medical test appointments for Saudi Arabia, UAE, Qatar, Kuwait, Oman and Bahrain and send your slip on WhatsApp, usually within 30 minutes.
            </p>

            <h3 style="margin-top: 25px;">Contact us</h3>
            <div class="contact-info">
                <a href="mailto:info@wafidgamca.pk">info@wafidgamca.pk</a>
                <a href="tel:+923344133379">+92 334 4133379</a>
                <a href="tel:+923244163162">+92 324 4163162</a>
            </div>
        </div>
    </div>

    <div class="copyright-bar">
        <p class="copyright-text">Copyright © <?php echo date('Y'); ?> WafidGamca.pk - Wafid GAMCA Medical Appointment Booking, Pakistan</p>
    </div>
</footer>

<!-- Floating WhatsApp Chat Button -->
<a href="https://wa.me/923344133379?text=Hello%20I%20need%20information%0AThank%20you"
   class="whatsapp-float"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat with us on WhatsApp">
    <div class="whatsapp-float-icon">
        <i class="fab fa-whatsapp"></i>
    </div>
    <div class="whatsapp-float-text">
        <span>Chat with us</span>
        <small>Online</small>
    </div>
</a>

<!-- Sirf Bootstrap 5 (jQuery, Bootstrap 4, Select2, Flatpickr hata diye - is page par use nahi ho rahe the aur conflict kar rahe the) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>

<script>
// ACCORDION (ONLY ONE OPEN)
document.querySelectorAll(".premium-accordion button").forEach(btn=>{
  btn.addEventListener("click",()=>{
    const item = btn.parentElement;
    document.querySelectorAll(".premium-accordion .acc-item").forEach(i=>{
      if(i !== item) i.classList.remove("active");
    });
    item.classList.toggle("active");
  });
});

// SCROLL REVEAL (page load par bhi chalta hai taake upar wala content chhupa na rahe)
const reveals = document.querySelectorAll(".reveal-left, .reveal-right");
function revealOnScroll(){
  reveals.forEach(el=>{
    const top = el.getBoundingClientRect().top;
    if(top < window.innerHeight - 100){
      el.classList.add("active");
    }
  });
}
window.addEventListener("scroll", revealOnScroll, { passive: true });
window.addEventListener("load", revealOnScroll);

// FAQ (button ab <h3> ke andar hai, is liye .faq-item closest se dhoondte hain)
document.querySelectorAll(".faq-item button").forEach(btn=>{
  btn.addEventListener("click",()=>{
    const item = btn.closest(".faq-item");
    document.querySelectorAll(".faq-item").forEach(i=>{
      if(i !== item) i.classList.remove("active");
    });
    item.classList.toggle("active");
  });
});
</script>

</body>
</html>