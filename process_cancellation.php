<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database connection
require_once 'config/db.php'; // Aapka database connection file

if (isset($_POST['submit_cancellation'])) {
    
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['form_message'] = "Invalid request. Please try again.";
        $_SESSION['form_status'] = "danger";
        header("Location: cancellation-policy.php");
        exit();
    }
    
    // Sanitize inputs
    $full_name = htmlspecialchars(trim($_POST['full_name']));
    $passport_no = strtoupper(htmlspecialchars(trim($_POST['passport_no'])));
    $appointment_ref = htmlspecialchars(trim($_POST['appointment_ref']));
    $mobile = htmlspecialchars(trim($_POST['mobile']));
    $email = htmlspecialchars(trim($_POST['email']));
    $city = htmlspecialchars($_POST['city']);
    $gcc_country = htmlspecialchars($_POST['gcc_country']);
    $cancellation_reason = htmlspecialchars($_POST['cancellation_reason']);
    $details = htmlspecialchars(trim($_POST['details']));
    
    // Validation
    $errors = [];
    
    if (empty($full_name) || strlen($full_name) < 3) {
        $errors[] = "Full name is required (min 3 characters)";
    }
    
    if (empty($passport_no) || !preg_match('/^[A-Z0-9]{6,9}$/', $passport_no)) {
        $errors[] = "Valid passport number is required (6-9 characters)";
    }
    
    if (empty($appointment_ref)) {
        $errors[] = "Appointment reference is required";
    }
    
    if (empty($mobile) || !preg_match('/^[0-9]{11}$/', $mobile)) {
        $errors[] = "Valid 11-digit mobile number is required";
    }
    
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    // File upload handling
    $file_path = null;
    if (isset($_FILES['appointment_slip']) && $_FILES['appointment_slip']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        $filename = $_FILES['appointment_slip']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($filetype), $allowed)) {
            if ($_FILES['appointment_slip']['size'] <= 5242880) { // 5MB max
                $new_filename = 'cancellation_' . time() . '_' . $passport_no . '.' . $filetype;
                $upload_path = 'uploads/cancellations/' . $new_filename;
                
                if (!is_dir('uploads/cancellations/')) {
                    mkdir('uploads/cancellations/', 0777, true);
                }
                
                if (move_uploaded_file($_FILES['appointment_slip']['tmp_name'], $upload_path)) {
                    $file_path = $upload_path;
                } else {
                    $errors[] = "File upload failed. Please try again.";
                }
            } else {
                $errors[] = "File size must be less than 5MB";
            }
        } else {
            $errors[] = "Only JPG, PNG, and PDF files are allowed";
        }
    }
    
    // If errors exist
    if (!empty($errors)) {
        $_SESSION['form_message'] = implode("<br>", $errors);
        $_SESSION['form_status'] = "danger";
        header("Location: cancellation-policy.php");
        exit();
    }
    
    // Database insertion
    try {
        $stmt = $pdo->prepare("INSERT INTO cancellation_requests 
            (full_name, passport_no, appointment_ref, mobile, email, city, gcc_country, 
             cancellation_reason, details, file_path, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
        
        $stmt->execute([
            $full_name, $passport_no, $appointment_ref, $mobile, $email, 
            $city, $gcc_country, $cancellation_reason, $details, $file_path
        ]);
        
        // Send email notification (optional)
        $to = "wafidgamaca@gmail.com";
        $subject = "New Cancellation Request - " . $appointment_ref;
        $message = "New cancellation request received:\n\n";
        $message .= "Name: $full_name\n";
        $message .= "Passport: $passport_no\n";
        $message .= "Reference: $appointment_ref\n";
        $message .= "Mobile: $mobile\n";
        $message .= "Reason: $cancellation_reason\n";
        
        mail($to, $subject, $message);
        
        $_SESSION['form_message'] = "Cancellation request submitted successfully! We will contact you within 24 hours.";
        $_SESSION['form_status'] = "success";
        
    } catch (PDOException $e) {
        $_SESSION['form_message'] = "Error submitting request. Please try again later.";
        $_SESSION['form_status'] = "danger";
    }
    
    header("Location: cancellation-policy.php");
    exit();
}
?>