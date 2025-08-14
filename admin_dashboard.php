<?php
session_start();
require 'db.php'; // Database connection

// Protect admin page
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// Fetch all users
$users = $conn->query("SELECT id, name, email, profile_pic, created_at FROM users ORDER BY created_at DESC");

// Income Tax Filing requests
$income_tax_requests = $conn->query("
    SELECT itr.id, u.name AS user_name, itr.full_name, itr.pan_number, itr.email, itr.mobile, itr.annual_income, itr.deductions, itr.taxable_income, itr.tax_payable, itr.remarks, itr.created_at
    FROM income_tax_requests itr
    LEFT JOIN users u ON itr.user_id = u.id
    ORDER BY itr.created_at DESC
    LIMIT 10
");

// GST Registration requests
$gst_requests = $conn->query("
    SELECT gstr.id, u.name AS user_name, gstr.business_name, gstr.owner_name, gstr.email, gstr.mobile, gstr.business_turnover, gstr.gst_state, gstr.gst_category, gstr.gst_fee, gstr.remarks, gstr.created_at
    FROM gst_registration_requests gstr
    LEFT JOIN users u ON gstr.user_id = u.id
    ORDER BY gstr.created_at DESC
    LIMIT 10
");

// Company Incorporation requests
$company_requests = $conn->query("
    SELECT cir.id, u.name AS user_name, cir.company_name, cir.director_name, cir.email, cir.mobile, cir.capital, cir.incorporation_fee, cir.total_cost, cir.remarks, cir.created_at
    FROM company_incorporation_requests cir
    LEFT JOIN users u ON cir.user_id = u.id
    ORDER BY cir.created_at DESC
    LIMIT 10
");

// Fetch recent uploaded documents
$docs = $conn->query("
    SELECT d.id, u.name AS user_name, d.file_path, d.uploaded_at
    FROM documents d
    JOIN users u ON d.user_id = u.id
    ORDER BY d.uploaded_at DESC
    LIMIT 10
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CA Portal</title>
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --accent: #4895ef;
            --danger: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --success: #4cc9f0;
            --border-radius: 8px;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            color: var(--dark);
            line-height: 1.6;
            padding: 20px;
            max-width: 1600px;
            margin: 0 auto;
        }
        
        h1 { 
            color: var(--primary);
            margin-bottom: 25px;
            font-weight: 700;
            font-size: 2.2rem;
            border-bottom: 2px solid var(--accent);
            padding-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        h2 { 
            margin-top: 40px;
            color: var(--secondary);
            font-weight: 600;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .welcome-container {
            background: white;
            padding: 15px 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            margin-bottom: 40px;
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }
        
        th { 
            background: var(--primary);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        
        tr:hover {
            background-color: rgba(72, 149, 239, 0.05);
        }
        
        tr:nth-child(even) { 
            background-color: #f8f9fa;
        }
        
        a.logout {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 8px 16px;
            background: var(--danger);
            color: white;
            text-decoration: none;
            border-radius: var(--border-radius);
            font-weight: 500;
            transition: var(--transition);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        a.logout:hover {
            background: #d1145a;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        img.profile {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .file-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: var(--accent);
            color: white;
            border-radius: 50%;
            text-decoration: none;
            transition: var(--transition);
        }
        
        .file-link:hover {
            background: var(--secondary);
            transform: scale(1.1);
        }
        
        /* Floating Back Button */
        .floating-back {
            position: fixed;
            bottom: 25px;
            left: 25px;
            background: linear-gradient(45deg, var(--primary), var(--accent));
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(67, 97, 238, 0.3);
            text-decoration: none;
            font-size: 24px;
            z-index: 1000;
            transition: var(--transition);
        }
        
        .floating-back:hover {
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 6px 25px rgba(67, 97, 238, 0.4);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
            
            .welcome-container {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

<h1>Admin Dashboard</h1>
<div class="welcome-container">
    <p>Welcome, Admin!</p>
    <a href="logout.php" class="logout">🚪 Logout</a>
</div>

<!-- Rest of your HTML remains the same -->
<h2>📋 Registered Users</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Profile Pic</th>
        <th>Joined On</th>
    </tr>
    <?php while($u = $users->fetch_assoc()): ?>
    <tr>
        <td><?php echo $u['id']; ?></td>
        <td><?php echo $u['name']; ?></td>
        <td><?php echo $u['email']; ?></td>
        <td>
            <?php if($u['profile_pic']): ?>
                <img src="uploads/<?php echo $u['profile_pic']; ?>" class="profile" />
            <?php else: ?>
                <div style="width:40px;height:40px;border-radius:50%;background:#e9ecef;display:flex;align-items:center;justify-content:center;color:var(--gray);">👤</div>
            <?php endif; ?>
        </td>
        <td><?php echo $u['created_at']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<h2>🛠 Income Tax Filing Requests</h2>
<table>
    <tr>
        <th>ID</th><th>User</th><th>Full Name</th><th>PAN Number</th><th>Email</th><th>Mobile</th>
        <th>Annual Income</th><th>Deductions</th><th>Taxable Income</th><th>Tax Payable</th><th>Remarks</th><th>Requested On</th>
    </tr>
    <?php while($r = $income_tax_requests->fetch_assoc()): ?>
    <tr>
        <td><?php echo $r['id']; ?></td>
        <td><?php echo $r['user_name']; ?></td>
        <td><?php echo $r['full_name']; ?></td>
        <td><?php echo $r['pan_number']; ?></td>
        <td><?php echo $r['email']; ?></td>
        <td><?php echo $r['mobile']; ?></td>
        <td><?php echo $r['annual_income']; ?></td>
        <td><?php echo $r['deductions']; ?></td>
        <td><?php echo $r['taxable_income']; ?></td>
        <td><?php echo $r['tax_payable']; ?></td>
        <td><?php echo $r['remarks']; ?></td>
        <td><?php echo $r['created_at']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<h2>🛠 GST Registration Requests</h2>
<table>
    <tr>
        <th>ID</th><th>User</th><th>Business Name</th><th>Owner Name</th><th>Email</th><th>Mobile</th>
        <th>Turnover</th><th>GST State</th><th>GST Category</th><th>GST Fee</th><th>Remarks</th><th>Requested On</th>
    </tr>
    <?php while($r = $gst_requests->fetch_assoc()): ?>
    <tr>
        <td><?php echo $r['id']; ?></td>
        <td><?php echo $r['user_name']; ?></td>
        <td><?php echo $r['business_name']; ?></td>
        <td><?php echo $r['owner_name']; ?></td>
        <td><?php echo $r['email']; ?></td>
        <td><?php echo $r['mobile']; ?></td>
        <td><?php echo $r['business_turnover']; ?></td>
        <td><?php echo $r['gst_state']; ?></td>
        <td><?php echo $r['gst_category']; ?></td>
        <td><?php echo $r['gst_fee']; ?></td>
        <td><?php echo $r['remarks']; ?></td>
        <td><?php echo $r['created_at']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<h2>🛠 Company Incorporation Requests</h2>
<table>
    <tr>
        <th>ID</th><th>User</th><th>Company Name</th><th>Director Name</th><th>Email</th><th>Mobile</th>
        <th>Capital</th><th>Incorporation Fee</th><th>Total Cost</th><th>Remarks</th><th>Requested On</th>
    </tr>
    <?php while($r = $company_requests->fetch_assoc()): ?>
    <tr>
        <td><?php echo $r['id']; ?></td>
        <td><?php echo $r['user_name']; ?></td>
        <td><?php echo $r['company_name']; ?></td>
        <td><?php echo $r['director_name']; ?></td>
        <td><?php echo $r['email']; ?></td>
        <td><?php echo $r['mobile']; ?></td>
        <td><?php echo $r['capital']; ?></td>
        <td><?php echo $r['incorporation_fee']; ?></td>
        <td><?php echo $r['total_cost']; ?></td>
        <td><?php echo $r['remarks']; ?></td>
        <td><?php echo $r['created_at']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<h2>📂 Recent Uploaded Documents</h2>
<table>
    <tr>
        <th>ID</th><th>User</th><th>File</th><th>Uploaded On</th>
    </tr>
    <?php while($d = $docs->fetch_assoc()): ?>
    <tr>
        <td><?php echo $d['id']; ?></td>
        <td><?php echo $d['user_name']; ?></td>
        <td>
            <?php $filename = basename($d['file_path']); ?>
            <a href="uploads/<?php echo htmlspecialchars($filename); ?>" target="_blank" class="file-link">
                📄
            </a>
        </td>
        <td><?php echo $d['uploaded_at']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<a href="index.php" class="floating-back">🔙</a>

</body>
</html>