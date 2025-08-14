<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        $msg = "Email already registered.";
    } else {
        $_SESSION['reg_name'] = $name;
        $_SESSION['reg_email'] = $email;
        $_SESSION['reg_password'] = $password;
        header("Location: send_otp.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        padding: 0;
        margin: 0;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .container {
        width: 100%;
        max-width: 400px;
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    h2 {
        color: #2c3e50;
        text-align: center;
        margin-bottom: 25px;
    }
    .error-message {
        color: #e74c3c;
        background: #fadbd8;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
        text-align: center;
        font-size: 14px;
    }
    label {
        display: block;
        margin-bottom: 8px;
        color: #34495e;
        font-weight: 500;
    }
    input {
        width: 100%;
        padding: 12px;
        margin-bottom: 20px;
        border: 1px solid #ddd;
        border-radius: 6px;
        box-sizing: border-box;
        font-size: 14px;
        transition: border 0.3s;
    }
    input:focus {
        border-color: #3498db;
        outline: none;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    }
    button {
        width: 100%;
        padding: 12px;
        background: #3498db;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.3s;
    }
    button:hover {
        background: #2980b9;
    }
    .links {
        display: flex;
        justify-content: space-between;
        margin-top: 15px;
    }
    .links a {
        color: #3498db;
        text-decoration: none;
        font-size: 14px;
        transition: color 0.3s;
    }
    .links a:hover {
        color: #2980b9;
        text-decoration: underline;
    }
</style>
</head>
<body>
    <div class="container">
        <h2>Customer Registration</h2>
        <?php if (!empty($msg)) echo "<div class='error-message'>$msg</div>"; ?>
        <form method="post">
            <label>Name:</label>
            <input type="text" name="name" required>
            
            <label>Email:</label>
            <input type="email" name="email" required>
            
            <label>Password:</label>
            <input type="password" name="password" required>
            
            <button type="submit">Register</button>
            
            <div class="links">
                <a href="admin.php">Admin Login</a>
                <a href="login.php">User Login</a>
            </div>
        </form>
    </div>
    <!-- Floating Back Button -->
<a href="index.php" class="floating-back">🔙</a>

<style>
.floating-back {
    position: fixed;
    bottom: 25px;
    left: 25px;
    background: linear-gradient(45deg, #007bff, #00d4ff);
    color: white;
    padding: 18px;
    border-radius: 50%;
    font-size: 28px;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 15px rgba(0,123,255,0.6), 0 0 30px rgba(0,212,255,0.4);
    animation: float 2.5s ease-in-out infinite, pulse 2s infinite;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    z-index: 9999;
}

.floating-back:hover {
    transform: scale(1.5) rotate(-15deg);
    box-shadow: 0 0 25px rgba(0,123,255,0.8), 0 0 50px rgba(0,212,255,0.6);
}

/* Floating up-down */
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-12px); }
}

/* Pulsating glow */
@keyframes pulse {
    0% { box-shadow: 0 0 15px rgba(0,123,255,0.6), 0 0 30px rgba(0,212,255,0.4); }
    50% { box-shadow: 0 0 25px rgba(0,123,255,0.9), 0 0 50px rgba(0,212,255,0.7); }
    100% { box-shadow: 0 0 15px rgba(0,123,255,0.6), 0 0 30px rgba(0,212,255,0.4); }
}

/* Optional: subtle ripple on click */
.floating-back:active {
    animation: ripple 0.4s;
}

@keyframes ripple {
    0% { transform: scale(1); }
    50% { transform: scale(0.85); }
    100% { transform: scale(1); }
}
</style>

</body>
</html>