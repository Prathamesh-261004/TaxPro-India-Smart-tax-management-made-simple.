<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn->query("UPDATE notifications SET is_read=1 WHERE user_id={$_SESSION['user_id']}");

$result = $conn->query("SELECT * FROM notifications WHERE user_id={$_SESSION['user_id']} ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Notifications</title>
<style>
body { font-family: Arial; padding: 20px; background: #f4f4f4; }
div.note { background: #fff; margin-bottom: 10px; padding: 15px; border-left: 5px solid #007bff; }
small { color: gray; }
</style>
</head>
<body>
<h2>🔔 Notifications</h2>
<?php while($row = $result->fetch_assoc()) { ?>
<div class="note">
    <p><?php echo $row['message']; ?></p>
    <small><?php echo $row['created_at']; ?></small>
</div>
<?php } ?>
</body>
</html>
