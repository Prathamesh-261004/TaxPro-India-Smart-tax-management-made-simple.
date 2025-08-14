<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$service = $conn->query("SELECT * FROM services WHERE page_link='service_company_incorporation.php'")->fetch_assoc();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO company_incorporation_requests 
        (user_id, service_id, company_name, director_name, email, mobile, capital, incorporation_fee, total_cost, remarks) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissssddds",
        $_SESSION['user_id'], $service['id'],
        $_POST['company_name'], $_POST['director_name'], $_POST['email'], $_POST['mobile'],
        $_POST['capital'], $_POST['incorporation_fee'], $_POST['total_cost'], $_POST['remarks']
    );
    $stmt->execute();
    $msg = "✅ Company Incorporation request submitted successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo $service['name']; ?></title>
<script>
function calculateTotalCost() {
    let capital = parseFloat(document.getElementById('capital').value) || 0;
    let fee = 5000; // Fixed incorporation fee
    document.getElementById('incorporation_fee').value = fee.toFixed(2);
    document.getElementById('total_cost').value = (capital + fee).toFixed(2);
}
</script>
<style>
:root {
    --primary-color: #4361ee;
    --secondary-color: #3f37c9;
    --accent-color: #4cc9f0;
    --light-color: #f8f9fa;
    --dark-color: #212529;
    --success-color: #4bb543;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 0;
    margin: 0;
    background: var(--light-color);
    color: var(--dark-color);
    line-height: 1.6;
}

.container {
    max-width: 600px;
    margin: 40px auto;
    padding: 0 20px;
}

.header {
    text-align: center;
    margin-bottom: 30px;
}

.header h2 {
    color: var(--primary-color);
    margin-bottom: 10px;
}

.header p {
    color: #666;
}

.alert {
    padding: 15px;
    background: #d4edda;
    color: var(--success-color);
    border-radius: 4px;
    margin-bottom: 20px;
    border: 1px solid #c3e6cb;
}

.form-card {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #555;
}

.form-control {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 16px;
    transition: border-color 0.3s;
}

.form-control:focus {
    border-color: var(--accent-color);
    outline: none;
    box-shadow: 0 0 0 2px rgba(76, 201, 240, 0.2);
}

.form-control[readonly] {
    background-color: #f5f5f5;
    cursor: not-allowed;
}

.btn {
    display: inline-block;
    padding: 12px 24px;
    background: var(--primary-color);
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 500;
    transition: background 0.3s, transform 0.2s;
    width: 100%;
}

.btn:hover {
    background: var(--secondary-color);
    transform: translateY(-2px);
}

.btn:active {
    transform: translateY(0);
}

@media (max-width: 768px) {
    .container {
        margin: 20px auto;
    }
    
    .form-card {
        padding: 20px;
    }
}
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2><?php echo $service['name']; ?></h2>
        <p><?php echo $service['description']; ?></p>
    </div>
    
    <?php if ($msg) echo "<div class='alert'>$msg</div>"; ?>
    
    <div class="form-card">
        <form method="POST">
            <div class="form-group">
                <label for="company_name">Company Name</label>
                <input type="text" class="form-control" id="company_name" name="company_name" placeholder="Enter company name" required>
            </div>
            
            <div class="form-group">
                <label for="director_name">Director Name</label>
                <input type="text" class="form-control" id="director_name" name="director_name" placeholder="Enter director name" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter email address" required>
            </div>
            
            <div class="form-group">
                <label for="mobile">Mobile</label>
                <input type="text" class="form-control" id="mobile" name="mobile" placeholder="Enter mobile number" required>
            </div>
            
            <div class="form-group">
                <label for="capital">Capital Amount</label>
                <input type="number" step="0.01" class="form-control" id="capital" name="capital" placeholder="Enter capital amount" oninput="calculateTotalCost()" required>
            </div>
            
            <div class="form-group">
                <label for="incorporation_fee">Incorporation Fee</label>
                <input type="number" step="0.01" class="form-control" id="incorporation_fee" name="incorporation_fee" placeholder="Incorporation fee" readonly>
            </div>
            
            <div class="form-group">
                <label for="total_cost">Total Cost</label>
                <input type="number" step="0.01" class="form-control" id="total_cost" name="total_cost" placeholder="Total cost" readonly>
            </div>
            
            <div class="form-group">
                <label for="remarks">Additional Remarks</label>
                <textarea class="form-control" id="remarks" name="remarks" rows="3" placeholder="Enter any additional remarks"></textarea>
            </div>
            
            <button type="submit" class="btn">Submit Application</button>
        </form>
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