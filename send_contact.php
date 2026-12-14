<?php
session_start();
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($message)) {
        header('Location: contact-us.php?error=missing_fields');
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: contact-us.php?error=invalid_email');
        exit;
    }
    
    try {
        // Save to database
        $stmt = $pdo->prepare("
            INSERT INTO contact_messages (name, email, phone, subject, message, created_at, status) 
            VALUES (?, ?, ?, ?, ?, NOW(), 'new')
        ");
        
        $stmt->execute([$name, $email, $phone, $subject, $message]);
        
        // Send email notification (optional)
        $to = "wafidgamaca@gmail.com";
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        $emailBody = "
            <h2>New Contact Message</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Subject:</strong> $subject</p>
            <p><strong>Message:</strong><br>$message</p>
        ";
        
        mail($to, "New Contact Form Submission - $subject", $emailBody, $headers);
        
        header('Location: contact.php?success=1');
        exit;
        
    } catch (Exception $e) {
        error_log("Contact Form Error: " . $e->getMessage());
        header('Location: contact-us.php?error=database');
        exit;
    }
} else {
    header('Location: contact-us.php');
    exit;
}
?>