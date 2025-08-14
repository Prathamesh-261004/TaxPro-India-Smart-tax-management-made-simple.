<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);

    // Profile picture upload
    if (!empty($_FILES['profile_pic']['name'])) {
        $pic_name = time() . "_" . basename($_FILES['profile_pic']['name']);
        if (!is_dir("profiles")) mkdir("profiles", 0777, true);
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], "profiles/$pic_name");
        
        // Update name, email & profile pic
        $conn->query("UPDATE users SET name='$name', email='$email', profile_pic='$pic_name' WHERE id=$user_id");
    } else {
        // Update name & email only
        $conn->query("UPDATE users SET name='$name', email='$email' WHERE id=$user_id");
    }

    // Update password if provided
    if (!empty($_POST['password'])) {
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password='$pass' WHERE id=$user_id");
    }

    $msg = "✅ Profile updated successfully!";
}

// Fetch user data
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
<style>
    :root {
        --primary-color: #4361ee;
        --primary-hover: #3a56d4;
        --background-color: #f8f9fa;
        --card-color: #ffffff;
        --text-color: #2b2d42;
        --border-color: #e9ecef;
        --success-color: #4bb543;
    }
    
    body { 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        background: var(--background-color); 
        padding: 20px; 
        display: flex; 
        justify-content: center;
        min-height: 100vh;
        margin: 0;
        color: var(--text-color);
    }
    
    .profile-container {
        background: var(--card-color);
        padding: 2.5rem;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        width: 100%;
        max-width: 450px;
        text-align: center;
        align-self: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .profile-container:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }
    
    h2 { 
        color: var(--primary-color); 
        margin-bottom: 1.5rem;
        font-size: 1.8rem;
    }
    
    .msg { 
        color: var(--success-color); 
        font-weight: 600;
        padding: 0.75rem;
        background-color: rgba(75, 181, 67, 0.1);
        border-radius: 8px;
        margin-bottom: 1.5rem;
        display: inline-block;
    }
    
    img {
        border-radius: 50%;
        width: 140px;
        height: 140px;
        object-fit: cover;
        margin: 0 auto 1.5rem;
        border: 4px solid var(--primary-color);
        box-shadow: 0 5px 15px rgba(67, 97, 238, 0.2);
        transition: transform 0.3s ease;
    }
    
    img:hover {
        transform: scale(1.05);
    }
    
    form { 
        text-align: left; 
        margin-top: 1.5rem;
    }
    
    label { 
        font-weight: 600; 
        margin-top: 1rem; 
        display: block;
        color: var(--text-color);
        font-size: 0.95rem;
    }
    
    input {
        width: 100%;
        padding: 0.75rem;
        margin-top: 0.5rem;
        margin-bottom: 1rem;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 1rem;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }
    
    input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
    }
    
    .password-container {
        position: relative;
        width: 100%;
    }
    
    .toggle-btn {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: none;
        cursor: pointer;
        font-size: 1.1rem;
        color: #6c757d;
        padding: 0 0.5rem;
    }
    
    button[type="submit"] {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 0.85rem;
        width: 100%;
        border-radius: 8px;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 600;
        margin-top: 1rem;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }
    
    button[type="submit"]:hover {
        background: var(--primary-hover);
    }
    
    button[type="submit"]:active {
        transform: scale(0.98);
    }
    
    @media (max-width: 480px) {
        .profile-container {
            padding: 1.5rem;
            border-radius: 12px;
        }
        
        h2 {
            font-size: 1.5rem;
        }
    }
</style>
</head>
<body>

<div class="profile-container">
    <h2>👤 My Profile</h2>
    <?php if ($msg) echo "<p class='msg'>$msg</p>"; ?>
    <img src="profiles/<?php echo $user['profile_pic'] ?: 'default.png'; ?>" alt="Profile Picture">
    <form method="POST" enctype="multipart/form-data">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
        
        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        
        <label>Profile Picture:</label>
        <input type="file" name="profile_pic" accept="image/*">
        
        <label for="password">Change Password:</label>
        <div class="password-container">
            <input type="password" id="password" name="password" placeholder="Leave blank to keep same">
            <button type="button" class="toggle-btn" id="toggleBtn" onclick="togglePassword()">👁</button>
        </div>
        
        <button type="submit">Update Profile</button>
    </form>
</div>

<script>
function togglePassword() {
    const pass = document.getElementById("password");
    const toggleBtn = document.getElementById("toggleBtn");
    if (pass.type === "password") {
        pass.type = "text";
        toggleBtn.textContent = "🚫";
    } else {
        pass.type = "password";
        toggleBtn.textContent = "👁";
    }
}
</script>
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