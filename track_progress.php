<?php
session_start();
require 'db_connect.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

// Fetch all service requests for this user
$sql = "SELECT service_name, request_date, status FROM service_requests WHERE user_id = $user_id ORDER BY request_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>Track Service Progress - TaxPro India</title>
<style>
body { font-family: Arial, sans-serif; background:#f6f9fc; margin:0; padding:20px; }
h2 { color:#2c3e50; text-align:center; }
table { border-collapse: collapse; width: 100%; margin-top:20px; background:#fff; box-shadow:0 0 10px rgba(0,0,0,0.1);}
th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align:left; }
th { background:#3498db; color:white; }
.status { padding:5px 10px; border-radius:5px; color:white; font-weight:bold; }
.status.Pending { background:#f39c12; }
.status.InProgress { background:#2980b9; }
.status.Completed { background:#27ae60; }
</style>
</head>
<body>
<h2>📊 Track Your Service Progress</h2>
<table>
<tr>
    <th>Service Name</th>
    <th>Requested On</th>
    <th>Status</th>
</tr>
<?php if ($result->num_rows > 0): 
    while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($row['service_name']) ?></td>
    <td><?= date("d M Y", strtotime($row['request_date'])) ?></td>
    <td><span class="status <?= str_replace(' ','',$row['status']) ?>"><?= $row['status'] ?></span></td>
</tr>
<?php endwhile; else: ?>
<tr><td colspan="3" style="text-align:center;">No services requested yet.</td></tr>
<?php endif; ?>
</table>
</body>
</html>
