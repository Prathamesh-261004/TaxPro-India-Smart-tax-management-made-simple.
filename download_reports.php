<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

// Fetch user info
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $email);
$stmt->fetch();
$stmt->close();

// Handle download of report file or service info
if (isset($_GET['download'])) {
    $type = $_GET['download_type']; // income_tax, gst, company
    $id = intval($_GET['download']);
    
    $content = "User: $name\nEmail: $email\nUser ID: $user_id\n\n";

    if ($type === "income_tax") {
        $stmt = $conn->prepare("SELECT * FROM income_tax_requests WHERE id=? AND user_id=?");
    } elseif ($type === "gst") {
        $stmt = $conn->prepare("SELECT * FROM gst_registration_requests WHERE id=? AND user_id=?");
    } elseif ($type === "company") {
        $stmt = $conn->prepare("SELECT * FROM company_incorporation_requests WHERE id=? AND user_id=?");
    }
    if (isset($stmt)) {
        $stmt->bind_param("ii", $id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            foreach ($row as $key => $value) {
                $content .= ucfirst(str_replace("_"," ",$key)) . ": " . $value . "\n";
            }
            $filename = $type."_".$id."_details.txt";
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="'.$filename.'"');
            header('Content-Length: '.strlen($content));
            echo $content;
            exit;
        } else {
            die("Request not found.");
        }
    }
}

// Fetch reports
$dir = "user_reports/$user_id/";
$reports = is_dir($dir) ? array_diff(scandir($dir), ['.', '..']) : [];

// Fetch services
$income_tax_requests = $conn->query("SELECT * FROM income_tax_requests WHERE user_id = $user_id ORDER BY created_at DESC");
$gst_requests = $conn->query("SELECT * FROM gst_registration_requests WHERE user_id = $user_id ORDER BY created_at DESC");
$company_requests = $conn->query("SELECT * FROM company_incorporation_requests WHERE user_id = $user_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard - TaxPro India</title>
<style>
body { margin:0; font-family: 'Segoe UI', Arial; background:#eef2f7; color:#333; }
.container { max-width:1200px; margin:auto; padding:20px; }
h2 { text-align:center; margin-bottom:30px; color:#007bff; }
h3 { margin-bottom:15px; color:#444; }
.user-info { background:#fff; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); margin-bottom:25px; }
.user-info p { margin:8px 0; font-size:1rem; }
.card { background:#fff; border-radius:10px; padding:15px; box-shadow:0 5px 15px rgba(0,0,0,0.08); margin-bottom:20px; transition:transform 0.3s, box-shadow 0.3s; }
.card:hover { transform:translateY(-5px); box-shadow:0 10px 25px rgba(0,0,0,0.15); }
.card h4 { color:#007bff; margin-bottom:10px; font-size:1.2rem; }
.report-card { display:flex; justify-content:space-between; align-items:center; padding:10px; border-bottom:1px solid #ddd; flex-wrap:wrap; }
.report-card:last-child { border-bottom:none; }
a.download { background:#28a745; color:#fff; padding:6px 12px; border-radius:6px; text-decoration:none; transition:0.3s; }
a.download:hover { background:#218838; transform:translateY(-2px); box-shadow:0 4px 8px rgba(0,0,0,0.2); }
.floating-back { position: fixed; bottom:25px; left:25px; background: linear-gradient(45deg,#007bff,#00d4ff); color:white; padding:18px; border-radius:50%; font-size:28px; text-decoration:none; display:flex; align-items:center; justify-content:center; box-shadow:0 0 15px rgba(0,123,255,0.6),0 0 30px rgba(0,212,255,0.4); animation: float 2.5s ease-in-out infinite,pulse 2s infinite; transition: transform 0.3s ease, box-shadow 0.3s ease; z-index:9999; }
.floating-back:hover { transform: scale(1.5) rotate(-15deg); box-shadow:0 0 25px rgba(0,123,255,0.8),0 0 50px rgba(0,212,255,0.6); }
@keyframes float { 0%,100%{transform:translateY(0);}50%{transform:translateY(-12px);} }
@keyframes pulse {0%{box-shadow:0 0 15px rgba(0,123,255,0.6),0 0 30px rgba(0,212,255,0.4);}50%{box-shadow:0 0 25px rgba(0,123,255,0.9),0 0 50px rgba(0,212,255,0.7);}100%{box-shadow:0 0 15px rgba(0,123,255,0.6),0 0 30px rgba(0,212,255,0.4);}}
@media (max-width:768px){ .user-info,.card{padding:15px;} h2{font-size:1.6rem;} h3{font-size:1.1rem;} }
@media (max-width:480px){ .report-card{flex-direction:column; align-items:flex-start;} a.download{margin-top:5px;} }
</style>
</head>
<body>
<div class="container">
<h2>📂 Your Dashboard & Reports</h2>

<div class="user-info">
<p><strong>Name:</strong> <?= htmlspecialchars($name) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
<p><strong>User ID:</strong> <?= $user_id ?></p>
</div>

<!-- Uploaded Reports -->
<div class="card">
<h4>📄 Uploaded Reports</h4>
<?php if($reports): ?>
<?php foreach($reports as $r): ?>
<div class="report-card">
<span><?= htmlspecialchars($r) ?></span>
<a class="download" href="?file=<?= urlencode($r) ?>">⬇️ Download</a>
</div>
<?php endforeach; ?>
<?php else: ?><p>No reports uploaded yet.</p><?php endif; ?>
</div>

<!-- Income Tax Requests -->
<div class="card">
<h4>🛠 Income Tax Filing Requests</h4>
<?php if($income_tax_requests->num_rows>0): ?>
<?php while($r = $income_tax_requests->fetch_assoc()): ?>
<div class="report-card">
<span><strong>ID:</strong> <?= $r['id'] ?> | <strong>Name:</strong> <?= $r['full_name'] ?> | <strong>PAN:</strong> <?= $r['pan_number'] ?></span>
<a class="download" href="?download=<?= $r['id'] ?>&download_type=income_tax">⬇️ Download</a>
</div>
<?php endwhile; ?>
<?php else: ?><p>No Income Tax requests found.</p><?php endif; ?>
</div>

<!-- GST Requests -->
<div class="card">
<h4>🛠 GST Registration Requests</h4>
<?php if($gst_requests->num_rows>0): ?>
<?php while($r = $gst_requests->fetch_assoc()): ?>
<div class="report-card">
<span><strong>ID:</strong> <?= $r['id'] ?> | <strong>Business:</strong> <?= $r['business_name'] ?> | <strong>Owner:</strong> <?= $r['owner_name'] ?></span>
<a class="download" href="?download=<?= $r['id'] ?>&download_type=gst">⬇️ Download</a>
</div>
<?php endwhile; ?>
<?php else: ?><p>No GST requests found.</p><?php endif; ?>
</div>

<!-- Company Requests -->
<div class="card">
<h4>🛠 Company Incorporation Requests</h4>
<?php if($company_requests->num_rows>0): ?>
<?php while($r = $company_requests->fetch_assoc()): ?>
<div class="report-card">
<span><strong>ID:</strong> <?= $r['id'] ?> | <strong>Company:</strong> <?= $r['company_name'] ?> | <strong>Director:</strong> <?= $r['director_name'] ?></span>
<a class="download" href="?download=<?= $r['id'] ?>&download_type=company">⬇️ Download</a>
</div>
<?php endwhile; ?>
<?php else: ?><p>No Company Incorporation requests found.</p><?php endif; ?>
</div>

</div>
<a href="index.php" class="floating-back">🔙</a>
</body>
</html>
