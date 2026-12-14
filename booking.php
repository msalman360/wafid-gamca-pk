<?php
// Live site par errors screen par na dikhayein (error_log mein jate rahenge)
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL);

// Session start kiye baghair CSRF token save nahi hota tha
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/db.php';

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

$countries = $pdo->query("SELECT id, name FROM countries ORDER BY name")->fetchAll();
$gcc_countries = ['Bahrain', 'Kuwait', 'Oman/Muscat', 'Saudi Arabia', 'UAE/Dubai', 'Qatar', 'Yemen'];
// Fetch cities with country info for filtering
$cities = $pdo->query("SELECT c.id, c.name, c.country_id, co.name as country_name
                       FROM cities c
                       JOIN countries co ON c.country_id = co.id
                       WHERE c.status = 'active'
                       ORDER BY c.name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-5Y3FHSGB3D"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-5Y3FHSGB3D');
    </script>

    <!-- SEO -->
    <title>Book GAMCA Medical Appointment Online | Wafid Token Form Pakistan</title>
    <meta name="description" content="Fill the online form to book your Wafid GAMCA medical appointment in Pakistan. Pay Rs 4,500 via JazzCash, Easypaisa or bank and get your slip on WhatsApp.">
    <meta name="robots" content="index, follow">
    <!-- ?city= / ?center= wale purane URLs ko isi ek page par jorta hai -->
    <link rel="canonical" href="https://wafidgamca.pk/booking.php">
    <link rel="icon" type="image/png" href="assets/img/wafid-gamca-favicon.png">

    <!-- Open Graph / WhatsApp preview -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://wafidgamca.pk/booking.php">
    <meta property="og:title" content="Book GAMCA Medical Appointment Online | WafidGamca.pk">
    <meta property="og:description" content="Online form for Wafid GAMCA (GCC) medical appointment booking in Pakistan. Slip on WhatsApp.">
    <meta property="og:image" content="https://wafidgamca.pk/assets/img/og-image.jpg">
    <meta property="og:site_name" content="WafidGamca.pk">

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://wafidgamca.pk/" },
        { "@type": "ListItem", "position": 2, "name": "Book GAMCA Medical Appointment", "item": "https://wafidgamca.pk/booking.php" }
      ]
    }
    </script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-green: #28a745;
            --dark-green: #1e7e34;
            --gold: #d4af37;
            --header-bg: #f8f9fa;
        }

        body {
            background-color: #f4f4f4;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .official-header {
            background: white;
            padding: 20px 0;
            border-bottom: 3px solid var(--primary-green);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .logo-container {
            width: 80px;
            height: 80px;
            margin: 0 auto;
        }

        .logo-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .official-title {
            background: #6c757d;
            color: white;
            padding: 5px 15px;
            font-weight: bold;
            font-size: 14px;
            letter-spacing: 1px;
            display: inline-block;
            margin-bottom: 10px;
        }

        .org-title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin: 5px 0;
        }

        .org-subtitle {
            color: #666;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .step-indicator {
            background: white;
            padding: 15px;
            margin: 20px 0;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .step-text {
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .progress {
            height: 10px;
            background-color: #e9ecef;
            border-radius: 5px;
        }

        .progress-bar {
            background-color: var(--primary-green);
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .form-section-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-green);
        }

        .form-label {
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }

        .form-label .required {
            color: #dc3545;
        }

        .form-control, .form-select {
            border: 1px solid #ced4da;
            border-radius: 4px;
            padding: 10px 12px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }

        .info-text {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }

        .verification-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }

        .verification-box p {
            margin-bottom: 10px;
            font-size: 14px;
        }

        .verification-box .urdu-text {
            font-family: 'Jameel Noori Nastaleeq', 'Noto Nastaliq Urdu', serif;
            font-size: 16px;
            direction: rtl;
        }

        .btn-next {
            background-color: #007bff;
            border: none;
            padding: 12px 40px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-next:hover {
            background-color: #0056b3;
        }

        .btn-prev {
            background-color: #6c757d;
            border: none;
            padding: 12px 40px;
            font-weight: 600;
            margin-right: 10px;
        }

        .btn-submit {
            background-color: #007bff;
            border: none;
            padding: 12px 40px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .payment-section {
            background: #fff3cd;
            border: 2px solid #ffc107;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .payment-title {
            color: #856404;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .payment-methods {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .payment-method {
            border: 2px solid #ddd;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            flex: 1;
            min-width: 200px;
            background: white;
        }

        .payment-method.active {
            border-color: var(--primary-green);
            background: #f8fff9;
        }

        .qr-code {
            width: 120px;
            height: 120px;
            margin: 0 auto 10px;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #666;
        }

        .account-details {
            text-align: left;
            font-size: 14px;
        }

        .account-details p {
            margin-bottom: 5px;
        }

        .important-note {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            font-weight: 600;
            color: #856404;
        }

        .terms-section {
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }

        .footer-text {
            font-size: 13px;
            color: #666;
            line-height: 1.6;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
        }

        .step-content {
            display: none;
        }

        .step-content.active {
            display: block;
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .upload-area {
            border: 2px dashed #ced4da;
            border-radius: 8px;
            padding: 40px;
            text-align: center;
            background: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s;
        }

        .upload-area:hover {
            border-color: var(--primary-green);
            background: #f0f9f2;
        }

        .upload-area i {
            font-size: 48px;
            color: #adb5bd;
            margin-bottom: 10px;
        }

        .hidden {
            display: none !important;
        }

        .disclaimer-note {
            font-size: 13px;
            color: #666;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<!-- Header -->
<header class="official-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-2 text-center">
                <div class="logo-container">
                    <a href="/"><img src="assets/img/logo2.png" alt="WafidGamca.pk logo - back to home"></a>
                </div>
            </div>
            <div class="col-md-8 text-center">
                <div class="official-title">WAFIDGAMCA.PK &middot; ONLINE BOOKING SERVICE</div>
                <h1 class="org-title">Book GAMCA Medical Appointment Online</h1>
                <p class="org-subtitle">Wafid (GCC) medical test booking for Saudi Arabia, UAE, Qatar, Kuwait, Oman &amp; Bahrain</p>
                <p class="org-subtitle">Fill the form &middot; Pay the fee &middot; Get your slip on WhatsApp</p>
            </div>
            <div class="col-md-2"></div>
        </div>
    </div>
</header>

<main class="container mb-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Book Appointment</li>
        </ol>
    </nav>

    <!-- Step Indicator -->
    <div class="step-indicator">
        <div class="step-text">Step <span id="currentStepNum">1</span> of 2</div>
        <div class="progress">
            <div class="progress-bar" id="progressBar" role="progressbar" style="width: 50%"></div>
        </div>
    </div>

    <form id="bookingForm" action="save_booking.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

        <!-- STEP 1: Personal & Travel Information -->
        <div id="step1" class="step-content active">
            <div class="form-container">
                <h2 class="form-section-title">GAMCA Medical Appointment Form</h2>
                <p class="text-muted mb-4">Enter the candidate's details exactly as they appear in the passport.</p>

                <h3 class="h5 mb-3 fw-bold">Location:</h3>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label" for="countryId">Country <span class="required">*</span></label>
                        <select name="country_id" id="countryId" class="form-select" required>
                            <option value="">Select your Country</option>
                            <?php foreach ($countries as $c): ?>
                                <option value="<?php echo (int)$c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="citySelect">City <span class="required">*</span></label>
                        <select name="city_id" id="citySelect" class="form-select" required>
                            <option value="">Select your City</option>
                            <?php foreach ($cities as $city): ?>
                                <option value="<?php echo (int)$city['id']; ?>" data-country="<?php echo (int)$city['country_id']; ?>">
                                    <?php echo htmlspecialchars($city['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="travelCountry">Country Travelling To <span class="required">*</span></label>
                        <select name="travel_country" id="travelCountry" class="form-select" required>
                            <option value="">Select GCC Country</option>
                            <?php foreach ($gcc_countries as $gcc): ?>
                                <option value="<?php echo htmlspecialchars($gcc); ?>"><?php echo htmlspecialchars($gcc); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <h3 class="h5 mb-3 fw-bold">Candidate's Passport Information:</h3>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="firstName">First Name <span class="required">*</span></label>
                        <input type="text" name="first_name" id="firstName" class="form-control" placeholder="First Name" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="lastName">Last Name <span class="required">*</span></label>
                        <input type="text" name="last_name" id="lastName" class="form-control" placeholder="Last Name" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="dob">Date of Birth <span class="required">*</span></label>
                        <input type="date" name="dob" id="dob" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="nationality">Nationality <span class="required">*</span></label>
                        <select name="nationality" id="nationality" class="form-select" required>
                            <option value="">Select Country</option>
                            <?php foreach ($countries as $c): ?>
                                <option value="<?php echo (int)$c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="gender">Gender <span class="required">*</span></label>
                        <select name="gender" id="gender" class="form-select" required>
                            <option value="">--------</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="maritalStatus">Marital Status <span class="required">*</span></label>
                        <select name="marital_status" id="maritalStatus" class="form-select" required>
                            <option value="">--------</option>
                            <option value="single">Single</option>
                            <option value="married">Married</option>
                            <option value="divorced">Divorced</option>
                            <option value="widowed">Widowed</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="passportNo">Passport number <span class="required">*</span></label>
                        <input type="text" name="passport_no" id="passportNo" class="form-control" maxlength="9" required>
                        <div class="info-text">Maximum 9 characters.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="passportConfirm">Confirm Passport <span class="required">*</span></label>
                        <input type="text" name="passport_confirm" id="passportConfirm" class="form-control" maxlength="9" required>
                        <div class="info-text">Maximum 9 characters.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="passportIssue">Passport Issue Date <span class="required">*</span></label>
                        <input type="date" name="passport_issue_date" id="passportIssue" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="passportExpiry">Passport Expiry Date <span class="required">*</span></label>
                        <input type="date" name="passport_expiry" id="passportExpiry" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="passportPlace">Passport Issue Place <span class="required">*</span></label>
                        <input type="text" name="passport_issue_place" id="passportPlace" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="visaType">Select Visa <span class="required">*</span></label>
                        <select name="visa_type" id="visaType" class="form-select" required>
                            <option value="">Select Visa Type</option>
                            <option value="work">Work Visa</option>
                            <option value="family">Family Visa</option>
                            <option value="visit">Visit Visa</option>
                            <option value="business">Business Visa</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="email">Email ID <span class="required">*</span></label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="your@email.com" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="mobile">Phone / Mobile № (+923xxxxxxxxx) <span class="required">*</span></label>
                        <input type="tel" name="mobile" id="mobile" class="form-control" placeholder="+923xxxxxxxxx" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="cnic">National CNIC № <span class="required">*</span></label>
                        <input type="text" name="cnic" id="cnic" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="position">Position Applied For <span class="required">*</span></label>
                        <select name="position" id="position" class="form-select" required>
                            <option value="">--------</option>
                            <option value="labor">Labor</option>
                            <option value="driver">Driver</option>
                            <option value="engineer">Engineer</option>
                            <option value="doctor">Doctor</option>
                            <option value="nurse">Nurse</option>
                            <option value="teacher">Teacher</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="position_other" value="1" id="positionOther">
                            <label class="form-check-label" for="positionOther">Other</label>
                        </div>
                    </div>
                </div>

                <div class="verification-box mt-4">
                    <p class="urdu-text" dir="rtl">
                        مہربانی کرکے دوبارہ چیک کریں کہ اس فارم میں دی گئی معلومات مکمل اور درست ہیں؟
                    </p>
                    <p class="mb-0">
                        Kindly recheck that the information given in this form is true, complete and accurate.
                    </p>
                </div>

                <div class="text-end mt-4">
                    <button type="button" class="btn btn-primary btn-next" onclick="goToStep(2)">
                        Next <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- STEP 2: Payment Information -->
        <div id="step2" class="step-content">
            <div class="form-container">
                <h2 class="form-section-title text-center">GAMCA Medical Appointment Booking Fee = Rs 4,500/-</h2>

                <div class="alert alert-info text-center" role="alert">
                    <strong>Rs 4,500 is the WafidGamca.pk booking service fee.</strong>
                    The medical examination fee is paid separately at the medical center.
                </div>

                <h3 class="h5 mb-3 fw-bold">Account Details</h3>

                <div class="payment-methods">

                    <div class="payment-method">
                        <div class="qr-code">
                            <img src="assets/img/Ahsan_Farooq_Jazzcash.jpeg" alt="JazzCash QR code" style="width:120px;">
                        </div>
                        <div class="account-details">
                            <p><strong>Account Name:</strong></p>
                            <p>JAZZCASH</p>
                            <p><strong>Account Title:</strong></p>
                            <p>Ahsan Farooq</p>
                            <p><strong>Jazzcash Account No:</strong></p>
                            <p>
                                03234898191
                                <button type="button" class="btn btn-sm btn-outline-secondary ms-2" onclick="copyToClipboard('03234898191')">Copy</button>
                            </p>
                        </div>
                    </div>

                    <div class="payment-method">
                        <div class="qr-code"></div>
                        <div class="account-details">
                            <p><strong>Account Name:</strong></p>
                            <p>EASYPAISA</p>
                            <p><strong>Account Title:</strong></p>
                            <p>Ahsan Farooq</p>
                            <p><strong>EASYPAISA Account No:</strong></p>
                            <p>
                                03234898191
                                <button type="button" class="btn btn-sm btn-outline-secondary ms-2" onclick="copyToClipboard('03234898191')">Copy</button>
                            </p>
                        </div>
                    </div>

                    <div class="payment-method">
                        <div class="qr-code">
                            <img src="assets/img/Ahsan_Farooq_Alied_Bank.jpeg" alt="Allied Bank QR code" style="width:120px;">
                        </div>
                        <div class="account-details">
                            <p><strong>Account Name:</strong></p>
                            <p>Allied Bank</p>
                            <p><strong>Account Title:</strong></p>
                            <p>Ahsan Farooq</p>
                            <p><strong>Account Number:</strong></p>
                            <p>
                                0020044992740011
                                <!-- FIX: pehle Copy button ek doosra number (1530499891008913) copy kar raha tha -->
                                <button type="button" class="btn btn-sm btn-outline-secondary ms-2" onclick="copyToClipboard('0020044992740011')">Copy</button>
                            </p>
                            <p><strong>IBAN Number:</strong></p>
                            <p>
                                PK50ABPA0020044992740011
                                <button type="button" class="btn btn-sm btn-outline-secondary ms-2" onclick="copyToClipboard('PK50ABPA0020044992740011')">Copy</button>
                            </p>
                        </div>
                    </div>

                </div>

                <div class="important-note">
                    <strong>Important:</strong><br>
                    Pay the total amount of Rs 4,500 to one of the accounts above, then upload the payment screenshot below.
                </div>

                <h3 class="h5 mb-3 fw-bold">Payment Verification</h3>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="payPassport">Passport No. <span class="required">*</span></label>
                        <input type="text" name="payment_passport_no" id="payPassport" class="form-control" maxlength="9" required>
                        <div class="info-text">Maximum 9 characters.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="payPhone">Phone/Mobile <span class="required">*</span></label>
                        <input type="tel" name="payment_phone" id="payPhone" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="paymentMethod">Payment Method <span class="required">*</span></label>
                        <select name="payment_method" id="paymentMethod" class="form-select" required>
                            <option value="">Select Payment Method</option>
                            <option value="jazzcash">JazzCash</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="easypaisa">Easypaisa</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="transactionId">Bank Account No/ Deposit slip No/ Trx. ID No <span class="required">*</span></label>
                        <input type="text" name="transaction_id" id="transactionId" class="form-control" required>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="form-label" for="paymentScreenshot">Upload Payment Screenshot <span class="required">*</span></label>
                    <div class="upload-area" onclick="document.getElementById('paymentScreenshot').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p class="mb-1">Click here to upload your screenshot</p>
                        <p class="text-primary mb-0">Browse</p>
                        <input type="file" name="payment_screenshot" id="paymentScreenshot" class="hidden" accept="image/*" required onchange="handleFileSelect(this)">
                    </div>
                    <div id="fileName" class="mt-2 text-success fw-bold"></div>
                </div>

                <div class="terms-section mt-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="terms" id="termsCheck" required>
                        <label class="form-check-label" for="termsCheck">
                            I have read and agree to the <a href="cancellation-policy.php" target="_blank">Cancellation Policy</a> &amp; <a href="privacy-policy.php" target="_blank">Privacy Policy</a>
                        </label>
                    </div>
                </div>

                <div class="footer-text">
                    <p>
                        WafidGamca.pk helps you book your GAMCA (Wafid) medical appointment online from anywhere in Pakistan,
                        including Lahore, Karachi, Islamabad, Rawalpindi, Peshawar, Multan, Gujranwala, Sialkot and Faisalabad.
                        Pay by bank transfer, Easypaisa or JazzCash and receive your appointment slip on WhatsApp and email,
                        ready to print for your medical test before travelling to Saudi Arabia, UAE, Qatar, Kuwait, Oman or Bahrain.
                    </p>
                    <p class="mb-0">
                        WafidGamca.pk is an independent booking-assistance service and is not affiliated with Wafid,
                        the Gulf Health Council or GAMCA. You can also book directly at
                        <a href="https://wafid.com" target="_blank" rel="noopener nofollow">wafid.com</a>.
                    </p>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-secondary btn-prev" onclick="goToStep(1)">
                        <i class="fas fa-arrow-left me-2"></i> Previous
                    </button>
                    <button type="submit" class="btn btn-primary btn-submit">
                        Submit Form <i class="fas fa-check ms-2"></i>
                    </button>
                </div>
            </div>
        </div>

    </form>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
<script>
    function goToStep(step) {
        // Step 1 se aage jaane se pehle us ke required fields check karein.
        // Warna submit par browser chhupi hui (step 1) field ki wajah se chup chaap form rok deta tha.
        if (step === 2) {
            const fields = document.querySelectorAll('#step1 input, #step1 select');
            for (const f of fields) {
                if (!f.checkValidity()) {
                    f.reportValidity();
                    return;
                }
            }
            const passport = document.getElementById('passportNo').value.trim().toUpperCase();
            const confirmPassport = document.getElementById('passportConfirm').value.trim().toUpperCase();
            if (passport !== confirmPassport) {
                alert('Passport numbers do not match!');
                document.getElementById('passportConfirm').focus();
                return;
            }
            // Payment section mein passport/phone pehle se bhar dein
            const payPassport = document.getElementById('payPassport');
            const payPhone = document.getElementById('payPhone');
            if (!payPassport.value) payPassport.value = passport;
            if (!payPhone.value) payPhone.value = document.getElementById('mobile').value;
        }

        document.querySelectorAll('.step-content').forEach(el => el.classList.remove('active'));
        document.getElementById('step' + step).classList.add('active');

        const progressBar = document.getElementById('progressBar');
        const stepNum = document.getElementById('currentStepNum');
        progressBar.style.width = step === 1 ? '50%' : '100%';
        stepNum.textContent = String(step);

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            alert('Copied: ' + text);
        });
    }

    function handleFileSelect(input) {
        const fileName = document.getElementById('fileName');
        if (input.files && input.files[0]) {
            fileName.textContent = 'Selected: ' + input.files[0].name;
        }
    }

    // Final check on submit
    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        const passport = document.getElementById('passportNo').value.trim().toUpperCase();
        const confirmPassport = document.getElementById('passportConfirm').value.trim().toUpperCase();
        if (passport !== confirmPassport) {
            e.preventDefault();
            goToStep(1);
            alert('Passport numbers do not match!');
        }
    });
</script>

</body>
</html>