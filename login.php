<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email' AND verified=1");
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $msg = "Incorrect password.";
        }
    } else {
        $msg = "Account not found or not verified.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        margin: 0;
        padding: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    
    .login-container {
        width: 380px;
        background: white;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }
    
    .login-container:hover {
        transform: translateY(-5px);
    }
    
    h2 {
        color: #2c3e50;
        text-align: center;
        margin-bottom: 30px;
        font-weight: 600;
    }
    
    .error-message {
        color: #e74c3c;
        background: #fde8e8;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 14px;
        text-align: center;
    }
    
    form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    label {
        color: #34495e;
        font-weight: 500;
        font-size: 14px;
    }
    
    input {
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 15px;
        transition: border 0.3s ease;
    }
    
    input:focus {
        outline: none;
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    }
    
    button {
        background: #3498db;
        color: white;
        border: none;
        padding: 14px;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    
    button:hover {
        background: #2980b9;
    }
    
    .footer-links {
        margin-top: 20px;
        text-align: center;
        font-size: 14px;
        color: #7f8c8d;
    }
    
    .footer-links a {
        color: #3498db;
        text-decoration: none;
    }
    
    .footer-links a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
    <div class="login-container">
        <h2>Customer Login</h2>
        <?php if (!empty($msg)) echo "<div class='error-message'>$msg</div>"; ?>
        <form method="post">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required placeholder="Enter your email">
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Enter your password">
            </div>
            
            <button type="submit">Login</button>
        </form>
        
        <div class="footer-links">
           <a href="register.php">Create account</a>
        </div>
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