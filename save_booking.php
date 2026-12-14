<?php
declare(strict_types=1);

// NOTE: strict_types ki wajah se ini_set() ko STRING value chahiye ('0' / '1'), int nahi.
// Live site par errors screen par na dikhayein; woh error_log file mein jate rahenge.
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/config/db.php';

/* ==============================
   CSRF Protection
================================= */

/* ==============================
   Token Generator
================================= */
function generateToken(int $length = 8): string {
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $token = '';
    for ($i = 0; $i < $length; $i++) {
        $token .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $token;
}

/* ==============================
   Collect Data from Form
================================= */

// Location
$country_id      = $_POST['country_id'] ?? null;
$city_id         = $_POST['city_id'] ?? null;
$travel_country  = trim($_POST['travel_country'] ?? '');
$allowed_travel  = ['Bahrain', 'Kuwait', 'Oman/Muscat', 'Saudi Arabia', 'UAE/Dubai', 'Qatar', 'Yemen'];
if (!in_array($travel_country, $allowed_travel, true)) {
    $travel_country = null;
}

// Personal Info
$first_name      = trim($_POST['first_name'] ?? '');
$last_name       = trim($_POST['last_name'] ?? '');
$full_name       = trim($first_name . ' ' . $last_name);
$dob             = ($_POST['dob'] ?? '') !== '' ? $_POST['dob'] : null;
$nationality     = preg_match('/^\d+$/', (string)($_POST['nationality'] ?? '')) ? (int)$_POST['nationality'] : null;
$gender          = $_POST['gender'] ?? null;
$marital_status  = $_POST['marital_status'] ?? null;
if (!in_array($marital_status, ['single', 'married', 'divorced', 'widowed'], true)) {
    $marital_status = null;
}

// Passport
$passport_no          = strtoupper(trim($_POST['passport_no'] ?? ''));
$passport_confirm     = strtoupper(trim($_POST['passport_confirm'] ?? ''));
$passport_issue_date  = $_POST['passport_issue_date'] ?? '';
$passport_issue_date  = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$passport_issue_date) ? $passport_issue_date : null;
$passport_expiry      = $_POST['passport_expiry'] ?? '';
// Sirf sahi YYYY-MM-DD date save karein, warna NULL
$passport_expiry      = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$passport_expiry) ? $passport_expiry : null;
$passport_issue_place = substr(trim($_POST['passport_issue_place'] ?? ''), 0, 100);
$visa_type            = $_POST['visa_type'] ?? null;
if (!in_array($visa_type, ['work', 'family', 'visit', 'business'], true)) {
    $visa_type = null;
}

// Contact
$email    = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$mobile   = trim($_POST['mobile'] ?? '');
$cnic     = trim($_POST['cnic'] ?? '');
$whatsapp = trim($_POST['whatsapp'] ?? '');

// Position
$position       = $_POST['position'] ?? null;
if (!in_array($position, ['labor', 'driver', 'engineer', 'doctor', 'nurse', 'teacher', 'other'], true)) {
    $position = null;
}
$position_other = isset($_POST['position_other']) ? 1 : 0;

// Payment
$payment_method  = trim($_POST['payment_method'] ?? '');
$payment_ref     = trim($_POST['transaction_id'] ?? ''); // Using transaction_id as payment_ref

/* ==============================
   Validation
================================= */
$errors = [];

if (!$country_id) $errors[] = "Country required";
if (!$city_id) $errors[] = "City required";
if (!$first_name) $errors[] = "First name required";
if (!$last_name) $errors[] = "Last name required";
if (!$passport_no) $errors[] = "Passport number required";
if ($passport_no !== $passport_confirm) $errors[] = "Passport numbers don't match";
if (!$email) $errors[] = "Email required";
if (!$mobile) $errors[] = "Mobile required";
if (!$payment_method) $errors[] = "Payment method required";

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header('Location: booking.php?error=validation');
    exit;
}

/* ==============================
   File Upload
================================= */
$attachment_path = null;

if (!empty($_FILES['payment_screenshot']['name'])) {
    $allowed = ['jpg','jpeg','png','gif'];
    $ext = strtolower(pathinfo($_FILES['payment_screenshot']['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed, true)) {
        header('Location: booking.php?error=invalid_file');
        exit;
    }

    // Unique filename taake do log ek hi second mein upload karein to file overwrite na ho
    $filename = 'payment_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $uploadDir = __DIR__ . '/uploads/payments/';

    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    if (move_uploaded_file($_FILES['payment_screenshot']['tmp_name'], $uploadDir . $filename)) {
        $attachment_path = 'uploads/payments/' . $filename;
    }
}

/* ==============================
   Get City Name
================================= */
$city_name = '';
$cityStmt = $pdo->prepare("SELECT name FROM cities WHERE id = ?");
$cityStmt->execute([$city_id]);
$cityRow = $cityStmt->fetch();
if ($cityRow) $city_name = $cityRow['name'];

/* ==============================
   Insert to Database
================================= */
try {
    $pdo->beginTransaction();

    $token = generateToken();

    $stmt = $pdo->prepare("
        INSERT INTO bookings
        (token, full_name, first_name, last_name, passport_no, passport_issue_date, passport_expiry, passport_issue_place, visa_type,
         cnic, dob, gender, marital_status, nationality_id, position, position_other,
         email, mobile, whatsapp, country_id, city_id, city, travel_country, preferred_date,
         payment_method, payment_ref, attachment_path, status, created_at)
        VALUES
        (:token, :full_name, :first_name, :last_name, :passport_no, :passport_issue_date, :passport_expiry, :passport_issue_place, :visa_type,
         :cnic, :dob, :gender, :marital_status, :nationality_id, :position, :position_other,
         :email, :mobile, :whatsapp, :country_id, :city_id, :city, :travel_country, :preferred_date,
         :payment_method, :payment_ref, :attachment_path, 'pending', NOW())
    ");

    $stmt->execute([
        ':token'          => $token,
        ':full_name'      => $full_name,
        ':first_name'     => $first_name,
        ':last_name'      => $last_name,
        ':passport_no'    => $passport_no,
        ':passport_issue_date'  => $passport_issue_date,
        ':passport_expiry'      => $passport_expiry,
        ':passport_issue_place' => $passport_issue_place !== '' ? $passport_issue_place : null,
        ':visa_type'            => $visa_type,
        ':cnic'           => $cnic,
        ':dob'            => $dob,
        ':gender'         => $gender,
        ':marital_status' => $marital_status,
        ':nationality_id' => $nationality,
        ':position'       => $position,
        ':position_other' => $position_other,
        ':email'          => $email,
        ':mobile'         => $mobile,
        ':whatsapp'       => $whatsapp,
        ':country_id'     => $country_id,
        ':city_id'        => $city_id,
        ':city'           => $city_name,
        ':travel_country' => $travel_country,
        ':preferred_date' => null,
        ':payment_method' => $payment_method,
        ':payment_ref'    => $payment_ref,
        ':attachment_path'=> $attachment_path
    ]);

    $pdo->commit();

    header('Location: thankyou.php?token=' . urlencode($token));
    exit;

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('save_booking error: ' . $e->getMessage());
    header('Location: booking.php?error=database');
    exit;
}