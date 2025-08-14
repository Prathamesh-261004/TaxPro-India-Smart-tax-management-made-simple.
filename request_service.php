<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$services = $conn->query("SELECT * FROM services");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $service_id = $_POST['service_id'];
    $user_id = $_SESSION['user_id'];

    $conn->query("INSERT INTO requests (user_id, service_id, status) VALUES ($user_id, $service_id, 'Pending')");
    $msg = "Service request submitted successfully.";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Request a Service</title>
</head>
<body style="font-family: Arial; background: #f7f7f7; padding: 50px;">
    <div style="max-width: 500px; margin: auto; background: white; padding: 20px; border-radius: 8px;">
        <h2>Request a Service</h2>
        <?php if (!empty($msg)) echo "<p style='color:green;'>$msg</p>"; ?>
        <form method="post">
            <label>Select Service:</label><br>
            <select name="service_id" required style="width:100%; padding:8px;">
                <?php while($row = $services->fetch_assoc()): ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo $row['service_name']; ?></option>
                <?php endwhile; ?>
            </select><br><br>
            <button type="submit" style="padding:10px 15px; background:#4CAF50; color:white; border:none;">Submit Request</button>
        </form>
        <p><a href="dashboard.php">Back to Dashboard</a></p>
    </div>
</body>
</html>
