<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function sendEmail($to, $toName, $subject, $body, $altBody = '') {
    $mail = new PHPMailer(true);
    $success = false;
    $error = '';

    try {
        // Server settings for Gmail
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'pathanakil0415@gmail.com'; // Your Gmail address
        $mail->Password = 'dldy yaiz okma mlye'; // Replace with your Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Sender and recipients
        $mail->setFrom('pathanakil0415@gmail.com', 'Smart Bazar Admin');
        $mail->addAddress($to, $toName);
        $mail->addBCC('pathanakil0415@gmail.com'); // Admin notification

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->AltBody = $altBody ?: strip_tags($body); // Fallback for non-HTML clients

        $mail->send();
        $success = true;
    } catch (Exception $e) {
        $error = "Email not sent: {$mail->ErrorInfo}";
        error_log($error);
    }

    return ['success' => $success, 'error' => $error];
}