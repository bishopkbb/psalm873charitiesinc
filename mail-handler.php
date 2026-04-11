<?php
session_start();
if (empty($_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    http_response_code(403);
    exit('Invalid request');
}

require __DIR__ . '/vendor/autoload.php';

// mail-handler.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer (adjust path if using manual install)
require 'vendor/autoload.php'; // Composer
// OR: require 'phpmailer/src/Exception.php'; require 'phpmailer/src/PHPMailer.php'; require 'phpmailer/src/SMTP.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

// Sanitize and collect form data
$name = htmlspecialchars(trim($_POST['name'] ?? ''));
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
$subject = htmlspecialchars(trim($_POST['subject'] ?? 'New Form Submission'));
$message = htmlspecialchars(trim($_POST['message'] ?? ''));
$form_type = htmlspecialchars(trim($_POST['form_type'] ?? 'General Inquiry')); // Hidden field to identify form

// Validate required fields
if (empty($name) || empty($email) || empty($message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

// Initialize PHPMailer
$mail = new PHPMailer(true);

try {
    // === SMTP Configuration (RECOMMENDED for reliable delivery) ===
    $mail->isSMTP();
    $mail->Host       = 'smtp.www.psalm873charitiesinc.org'; // Replace with your SMTP host
    $mail->SMTPAuth   = true;
    $mail->Username   = 'noreply@psalm837charities.org'; // SMTP username
    $mail->Password   = 'your_smtp_password'; // SMTP password or app password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // or ENCRYPTION_SMTPS for port 465
    $mail->Port       = 587; // 587 for TLS, 465 for SSL
    
    // === Email Settings ===
    $mail->setFrom('noreply@psalm837charities.org', 'Psalm 873 Charities Website');
    $mail->addAddress('info@psalm837charities.org', 'Charity Inbox'); // Primary recipient
    $mail->addReplyTo($email, $name); // Reply directly to submitter
    
    // Optional: CC/BCC for backup
    // $mail->addCC('backup@psalm837charities.org');
    // $mail->addBCC('admin@psalm837charities.org');
    
    // === Email Content ===
    $mail->isHTML(true);
    $mail->Subject = "[$form_type] $subject";
    $mail->Body    = "
    <html>
    <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
        <h2 style='color: #0C2244;'>New Form Submission</h2>
        <p><strong>Form Type:</strong> $form_type</p>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> <a href='mailto:$email'>$email</a></p>
        <p><strong>Phone:</strong> " . ($phone ?: 'Not provided') . "</p>
        <p><strong>Subject:</strong> $subject</p>
        <hr>
        <p><strong>Message:</strong></p>
        <p>" . nl2br($message) . "</p>
        <hr>
        <small style='color: #757277;'>Submitted from: " . $_SERVER['HTTP_REFERER'] . "<br>
        IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'Unknown') . "<br>
        Date: " . date('F j, Y, g:i a') . "</small>
    </body>
    </html>
    ";
    $mail->AltBody = "New Form Submission\n\nForm Type: $form_type\nName: $name\nEmail: $email\nPhone: $phone\nSubject: $subject\n\nMessage:\n$message\n\nSubmitted from: " . ($_SERVER['HTTP_REFERER'] ?? 'Unknown') . "\nIP: " . ($_SERVER['REMOTE_ADDR'] ?? 'Unknown') . "\nDate: " . date('F j, Y, g:i a');
    
    // === Send Email ===
    $mail->send();
    
    // Success response
    echo json_encode(['success' => true, 'message' => 'Thank you! Your message has been sent.']);
    
} catch (Exception $e) {
    // Log error (create logs folder with write permissions)
    error_log("PHPMailer Error: {$mail->ErrorInfo}");
    
    // Generic error response (don't expose details to user)
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Sorry, there was an error sending your message. Please try again later.']);
}
?>