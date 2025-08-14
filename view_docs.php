<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$query = "SELECT * FROM documents WHERE user_id={$_SESSION['user_id']} AND (title LIKE '%$search%' OR category LIKE '%$search%') ORDER BY uploaded_at DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html>
<head>
<title>View Documents</title>
<style>
body { font-family: Arial; padding: 20px; background: #f4f4f4; }
table { border-collapse: collapse; width: 100%; background: #fff; }
th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
input { padding: 8px; width: 300px; }
</style>
</head>
<body>
<h2>📂 My Documents</h2>
<form method="GET">
    <input type="text" name="search" placeholder="Search by title/category..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>
<br>
<table>
<tr>
    <th>Title</th>
    <th>Category</th>
    <th>Uploaded At</th>
    <th>File</th>
</tr>
<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['category']; ?></td>
    <td><?php echo $row['uploaded_at']; ?></td>
    <td><a href="uploads/<?php echo $row['file_path']; ?>" target="_blank">📄 View</a></td>
</tr>
<?php } ?>
</table>
</body>
</html>
