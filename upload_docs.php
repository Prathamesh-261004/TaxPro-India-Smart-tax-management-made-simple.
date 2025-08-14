<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['document'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $category = $conn->real_escape_string($_POST['category']);
    $file = $_FILES['document'];

    $allowed = ['pdf','jpg','jpeg','png','doc','docx','xls','xlsx'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        $msg = "❌ Invalid file type!";
    } elseif ($file['size'] > 5*1024*1024) { // 5 MB limit
        $msg = "❌ File too large! Max 5MB.";
    } else {
        $filename = time() . "_" . basename($file['name']);
        $target = "uploads/" . $filename;
        if (!is_dir("uploads")) mkdir("uploads");
        if (move_uploaded_file($file['tmp_name'], $target)) {
            $stmt = $conn->prepare("INSERT INTO documents (user_id, title, category, file_path, uploaded_at) VALUES (?,?,?,?,NOW())");
            $stmt->bind_param("isss", $_SESSION['user_id'], $title, $category, $filename);
            if($stmt->execute()){
                $msg = "✅ Document uploaded successfully!";
            } else {
                $msg = "❌ Database insert failed: ".$conn->error;
            }
        } else {
            $msg = "❌ Upload failed.";
        }
    }
}
?><!DOCTYPE html>
<html>
<head>
<title>Upload Documents</title>
<style>
body { 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
    padding: 30px; 
    background: #f8f9fa; 
    color: #343a40;
}
h2 {
    color: #2c3e50;
    margin-bottom: 20px;
}
form { 
    background: #fff; 
    padding: 30px; 
    border-radius: 12px; 
    max-width: 500px; 
    margin: 0 auto;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}
label {
    display: block;
    margin: 15px 0 5px;
    font-weight: 500;
    color: #495057;
}
input, select { 
    padding: 12px; 
    margin: 5px 0 15px; 
    width: 100%; 
    border: 1px solid #ced4da;
    border-radius: 6px;
    font-size: 16px;
    box-sizing: border-box;
    transition: border-color 0.3s;
}
input:focus, select:focus {
    border-color: #80bdff;
    outline: none;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}
button { 
    background: #28a745; 
    color: white; 
    padding: 12px 20px; 
    border: none; 
    border-radius: 6px;
    cursor: pointer; 
    font-size: 16px;
    font-weight: 600;
    width: 100%;
    margin-top: 10px;
    transition: background-color 0.3s;
}
button:hover {
    background: #218838;
}
.error-message {
    color: #dc3545;
    background: #f8d7da;
    padding: 10px 15px;
    border-radius: 6px;
    margin-bottom: 20px;
    border: 1px solid #f5c6cb;
}
</style>
</head>
<body>
<h2>📤 Upload Financial Document</h2>
<?php if(!empty($msg)): ?>
    <div class="error-message"><?php echo $msg; ?></div>
<?php endif; ?>
<form method="POST" enctype="multipart/form-data">
    <label for="title">Document Title:</label>
    <input type="text" id="title" name="title" required placeholder="Enter document title">
    
    <label for="category">Category:</label>
    <select id="category" name="category" required>
        <option value="" disabled selected>Select a category</option>
        <option value="Income">Income</option>
        <option value="Expense">Expense</option>
        <option value="Investment">Investment</option>
        <option value="Other">Other</option>
    </select>
    
    <label for="document">Select File:</label>
    <input type="file" id="document" name="document" required>
    
    <button type="submit">Upload Document</button>
</form>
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