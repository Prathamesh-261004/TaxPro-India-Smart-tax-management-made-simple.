<?php
session_start();

// Fixed admin credentials
$admin_username = "admin";
$admin_password = "12345"; // Change to your desired password

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $msg = "❌ Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
:root {
    --primary: #4361ee;
    --primary-dark: #3a0ca3;
    --error: #ef233c;
    --light: #f8f9fa;
    --dark: #212529;
    --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    --transition: all 0.3s ease;
}

body {
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    color: var(--dark);
}

.login-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
    max-width: 400px;
    padding: 0 20px;
}

form {
    background: white;
    padding: 2.5rem;
    border-radius: 16px;
    box-shadow: var(--shadow);
    width: 100%;
    box-sizing: border-box;
    transition: var(--transition);
}

form:hover {
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    transform: translateY(-2px);
}

h2 {
    color: var(--primary);
    text-align: center;
    margin-bottom: 1.5rem;
    font-weight: 600;
    font-size: 1.8rem;
}

.input-group {
    margin-bottom: 1.25rem;
    position: relative;
}

.input-group input {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 1rem;
    transition: var(--transition);
}

.input-group input:focus {
    border-color: var(--primary);
    outline: none;
    box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
}

.input-group label {
    position: absolute;
    left: 16px;
    top: 12px;
    color: #6c757d;
    transition: var(--transition);
    pointer-events: none;
    background: white;
    padding: 0 4px;
}

.input-group input:focus + label,
.input-group input:not(:placeholder-shown) + label {
    top: -10px;
    font-size: 0.8rem;
    color: var(--primary);
}

button {
    width: 100%;
    padding: 14px;
    background: var(--primary);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    margin-top: 0.5rem;
}

button:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
}

button:active {
    transform: translateY(0);
}

.msg {
    color: var(--error);
    text-align: center;
    margin-bottom: 1.25rem;
    padding: 10px;
    background: rgba(239, 35, 60, 0.1);
    border-radius: 6px;
    font-size: 0.9rem;
}

/* Floating Back Button */
.floating-back {
    position: fixed;
    bottom: 25px;
    left: 25px;
    background: linear-gradient(45deg, var(--primary), #4895ef);
    color: white;
    width: 56px;
    height: 56px;
    border-radius: 50%;
    font-size: 24px;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: var(--shadow);
    transition: var(--transition);
    z-index: 100;
}

.floating-back:hover {
    transform: scale(1.1) rotate(-15deg);
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    background: linear-gradient(45deg, var(--primary-dark), var(--primary));
}

/* Animation */
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.floating-back {
    animation: float 3s ease-in-out infinite;
}

/* Responsive adjustments */
@media (max-width: 480px) {
    form {
        padding: 1.5rem;
    }
    
    .floating-back {
        width: 48px;
        height: 48px;
        font-size: 20px;
        bottom: 15px;
        left: 15px;
    }
}
</style>
</head>
<body>
<div class="login-container">
    <form method="POST">
        <h2>Admin Login</h2>
        <?php if ($msg) echo "<p class='msg'>$msg</p>"; ?>
        
        <div class="input-group">
            <input type="text" name="username" id="username" placeholder=" " required>
            <label for="username">Username</label>
        </div>
        
        <div class="input-group">
            <input type="password" name="password" id="password" placeholder=" " required>
            <label for="password">Password</label>
        </div>
        
        <button type="submit">Login</button>
    </form>
</div>

<!-- Floating Back Button -->
<a href="index.php" class="floating-back">🔙</a>

</body>
</html>