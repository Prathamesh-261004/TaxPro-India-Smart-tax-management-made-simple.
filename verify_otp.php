<?php
session_start();
require 'db.php';

if (!isset($_SESSION['reg_email'])) {
    header("Location: register.php");
    exit();
}

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_SESSION['reg_email']);
    $otp   = trim($_POST['otp']);

    // Prepared statement
    $stmt = $conn->prepare("SELECT otp, otp_expiry FROM users WHERE email = ? AND verified = 0");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if ($row['otp'] === $otp && strtotime($row['otp_expiry']) > time()) {
            $update = $conn->prepare("UPDATE users SET verified=1, otp=NULL, otp_expiry=NULL WHERE email=?");
            $update->bind_param("s", $email);
            $update->execute();

            session_destroy();
            echo "<p style='color:green;'>OTP verified! You can now <a href='login.php'>Login</a>.</p>";
            exit();
        } else {
            $msg = "Invalid or expired OTP.";
        }
    } else {
        $msg = "Invalid request. Please register again.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Verify OTP</title>
</head>
<body style="font-family: Arial; background: #f7f7f7; padding: 50px;">
    <div style="max-width: 400px; margin: auto; background: white; padding: 20px; border-radius: 8px;">
        <h2>Verify OTP</h2>
        <?php if (!empty($msg)) echo "<p style='color:red;'>$msg</p>"; ?>
        <form method="post">
            <label>Enter OTP:</label><br>
            <input type="text" name="otp" required style="width:100%; padding:8px;"><br><br>
            <button type="submit" style="padding:10px 15px; background:#2196F3; color:white; border:none;">Verify</button>
        </form>
    </div>
</body>
</html>
