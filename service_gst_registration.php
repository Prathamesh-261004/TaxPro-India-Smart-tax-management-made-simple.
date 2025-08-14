<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$service = $conn->query("SELECT * FROM services WHERE page_link='service_gst_registration.php'")->fetch_assoc();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO gst_registration_requests 
        (user_id, service_id, business_name, owner_name, email, mobile, business_turnover, gst_state, gst_category, gst_fee, remarks) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissssddsss",
        $_SESSION['user_id'], $service['id'],
        $_POST['business_name'], $_POST['owner_name'], $_POST['email'], $_POST['mobile'],
        $_POST['business_turnover'], $_POST['gst_state'], $_POST['gst_category'], $_POST['gst_fee'],
        $_POST['remarks']
    );
    $stmt->execute();
    $msg = "✅ GST Registration request submitted successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo $service['name']; ?></title>
<script>
function calculateGSTFee() {
    let turnover = parseFloat(document.getElementById('business_turnover').value) || 0;
    let fee = turnover * 0.01; // 1% of turnover
    document.getElementById('gst_fee').value = fee.toFixed(2);
}
</script>
<style>
body { 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
    padding: 30px; 
    background: #f8f9fa; 
    color: #333;
    line-height: 1.6;
}
h2 {
    color: #2c3e50;
    margin-bottom: 15px;
}
p {
    margin-bottom: 25px;
    color: #555;
}
form { 
    background: white; 
    padding: 30px; 
    border-radius: 10px; 
    max-width: 600px;
    margin: 0 auto;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}
.form-group {
    margin-bottom: 20px;
}
label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #495057;
}
input, textarea, select { 
    width: 100%; 
    padding: 12px; 
    margin: 5px 0 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
    font-size: 16px;
    transition: border-color 0.3s;
}
input:focus, textarea:focus, select:focus {
    border-color: #4285f4;
    outline: none;
    box-shadow: 0 0 0 2px rgba(66, 133, 244, 0.2);
}
button { 
    padding: 12px 24px; 
    background: #4285f4; 
    color: white; 
    border: none; 
    border-radius: 4px;
    cursor: pointer; 
    font-size: 16px;
    font-weight: 500;
    transition: background-color 0.3s;
    width: 100%;
}
button:hover {
    background: #3367d6;
}
.msg-success {
    color: #28a745;
    background: #e8f5e9;
    padding: 12px;
    border-radius: 4px;
    margin-bottom: 20px;
    border-left: 4px solid #28a745;
}
#gst_fee {
    background-color: #f8f9fa;
    color: #495057;
}
</style>
</head>
<body>
<h2><?php echo $service['name']; ?></h2>
<p><?php echo $service['description']; ?></p>
<?php if ($msg) echo "<div class='msg-success'>$msg</div>"; ?>
<form method="POST">
    <div class="form-group">
        <label for="business_name">Business Name</label>
        <input type="text" id="business_name" name="business_name" placeholder="Enter your business name" required>
    </div>
    
    <div class="form-group">
        <label for="owner_name">Owner Name</label>
        <input type="text" id="owner_name" name="owner_name" placeholder="Enter owner's name" required>
    </div>
    
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email address" required>
    </div>
    
    <div class="form-group">
        <label for="mobile">Mobile</label>
        <input type="text" id="mobile" name="mobile" placeholder="Enter mobile number" required>
    </div>
    
    <div class="form-group">
        <label for="business_turnover">Business Turnover (₹)</label>
        <input type="number" step="0.01" id="business_turnover" name="business_turnover" 
               placeholder="Enter annual turnover" oninput="calculateGSTFee()" required>
    </div>
    
    <div class="form-group">
        <label for="gst_state">State</label>
        <select id="gst_state" name="gst_state" required>
            <option value="">Select your state</option>
            <option>Delhi</option>
            <option>Maharashtra</option>
            <option>Karnataka</option>
            <option>Tamil Nadu</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="gst_category">GST Category</label>
        <select id="gst_category" name="gst_category" required>
            <option value="">Select GST category</option>
            <option>Regular</option>
            <option>Composition</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="gst_fee">GST Registration Fee (₹)</label>
        <input type="number" step="0.01" id="gst_fee" name="gst_fee" placeholder="Fee will be calculated automatically" readonly>
    </div>
    
    <div class="form-group">
        <label for="remarks">Additional Remarks</label>
        <textarea id="remarks" name="remarks" placeholder="Any additional information" rows="4"></textarea>
    </div>
    
    <button type="submit">Submit Application</button>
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