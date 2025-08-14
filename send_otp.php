<?php
session_start();
require 'db.php';
require 'vendor/autoload.php'; // PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!isset($_SESSION['reg_email'])) {
    header("Location: register.php");
    exit();
}

$email = $_SESSION['reg_email'];
$otp = rand(100000, 999999);
$_SESSION['otp'] = $otp;
$otp_expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

$conn->query("DELETE FROM users WHERE email='$email' AND verified=0");

$conn->query("INSERT INTO users (name, email, password, otp, otp_expiry) 
VALUES ('{$_SESSION['reg_name']}', '$email', '{$_SESSION['reg_password']}', '$otp', '$otp_expiry')");

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // Change if needed
    $mail->SMTPAuth = true;
   $mail->Username   = 'your-email@gmail.com'; // Your Gmail
$mail->Password   = 'your-app-password';  // App password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('your-email@gmail.com', 'CA Portal');
    $mail->addAddress($email);
    $mail->Subject = "Your OTP Code";
    $mail->Body = "Your OTP code is: $otp (valid for 10 minutes)";
    $mail->send();

    header("Location: verify_otp.php");
    exit();
} catch (Exception $e) {
    echo "OTP could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
