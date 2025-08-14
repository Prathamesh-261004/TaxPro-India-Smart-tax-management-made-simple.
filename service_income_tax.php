<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$service = $conn->query("SELECT * FROM services WHERE page_link='service_income_tax.php'")->fetch_assoc();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO income_tax_requests 
        (user_id, service_id, full_name, pan_number, email, mobile, annual_income, deductions, taxable_income, tax_payable, remarks) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissssdddss",
        $_SESSION['user_id'], $service['id'],
        $_POST['full_name'], $_POST['pan_number'], $_POST['email'], $_POST['mobile'],
        $_POST['annual_income'], $_POST['deductions'], $_POST['taxable_income'], $_POST['tax_payable'],
        $_POST['remarks']
    );
    $stmt->execute();
    $msg = "✅ Your Income Tax Filing request has been submitted!";
}
?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo $service['name']; ?></title>
<script>
function calculateTaxable() {
    let income = parseFloat(document.getElementById('annual_income').value) || 0;
    let deductions = parseFloat(document.getElementById('deductions').value) || 0;
    let taxable = income - deductions;
    document.getElementById('taxable_income').value = taxable.toFixed(2);

    let tax = 0;
    if (taxable > 250000) {
        tax = (taxable - 250000) * 0.05; // simple slab example
    }
    document.getElementById('tax_payable').value = tax.toFixed(2);
}
</script>
<style>
body {
    font-family: 'Segoe UI', Roboto, sans-serif;
    padding: 30px;
    background: #f8f9fa;
    line-height: 1.6;
    color: #333;
}

h2 {
    color: #2c3e50;
    margin-bottom: 15px;
    border-bottom: 2px solid #3498db;
    padding-bottom: 10px;
}

p {
    margin-bottom: 20px;
    color: #7f8c8d;
}

form {
    background: white;
    padding: 30px;
    border-radius: 10px;
    max-width: 600px;
    margin: 0 auto;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

input, textarea {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
    font-size: 16px;
    transition: border 0.3s;
}

input:focus, textarea:focus {
    border-color: #3498db;
    outline: none;
    box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
}

input[readonly] {
    background-color: #f8f9fa;
    color: #666;
}

button {
    padding: 12px 20px;
    background: #3498db;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 500;
    margin-top: 10px;
    transition: background 0.3s;
    width: 100%;
}

button:hover {
    background: #2980b9;
}

.msg-success {
    color: #27ae60;
    background-color: #e8f8f0;
    padding: 10px 15px;
    border-radius: 4px;
    margin-bottom: 20px;
    border-left: 4px solid #27ae60;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #2c3e50;
}
</style>
</head>
<body>
<h2><?php echo $service['name']; ?></h2>
<p><?php echo $service['description']; ?></p>
<?php if ($msg) echo "<div class='msg-success'>$msg</div>"; ?>
<form method="POST">
    <div class="form-group">
        <label for="full_name">Full Name</label>
        <input type="text" name="full_name" id="full_name" placeholder="Enter your full name" required>
    </div>
    
    <div class="form-group">
        <label for="pan_number">PAN Number</label>
        <input type="text" name="pan_number" id="pan_number" placeholder="Enter PAN number" required>
    </div>
    
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" placeholder="Enter your email" required>
    </div>
    
    <div class="form-group">
        <label for="mobile">Mobile</label>
        <input type="text" name="mobile" id="mobile" placeholder="Enter mobile number" required>
    </div>
    
    <div class="form-group">
        <label for="annual_income">Annual Income (₹)</label>
        <input type="number" step="0.01" id="annual_income" name="annual_income" placeholder="Enter annual income" oninput="calculateTaxable()" required>
    </div>
    
    <div class="form-group">
        <label for="deductions">Deductions (₹)</label>
        <input type="number" step="0.01" id="deductions" name="deductions" placeholder="Enter deductions" oninput="calculateTaxable()" required>
    </div>
    
    <div class="form-group">
        <label for="taxable_income">Taxable Income (₹)</label>
        <input type="number" step="0.01" id="taxable_income" name="taxable_income" placeholder="Taxable income" readonly>
    </div>
    
    <div class="form-group">
        <label for="tax_payable">Tax Payable (₹)</label>
        <input type="number" step="0.01" id="tax_payable" name="tax_payable" placeholder="Tax payable" readonly>
    </div>
    
    <div class="form-group">
        <label for="remarks">Additional Remarks</label>
        <textarea name="remarks" id="remarks" placeholder="Enter any additional information" rows="4"></textarea>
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