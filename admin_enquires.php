<?php
session_start();
include 'db.php';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['delete_id'])) {
        // Delete enquiry
        $delete_id = $_POST['delete_id'];
        $sql = "DELETE FROM enquires WHERE id = $delete_id";
        if ($conn->query($sql)){
            echo "<script>alert('Enquiry deleted successfully');</script>";
        }
    } elseif (isset($_POST['status_update'])) {
        // Update status
        $update_id = $_POST['update_id'];
        $new_status = $_POST['status_update'];
        $sql = "UPDATE enquires SET status = '$new_status' WHERE id = $update_id";
        if ($conn->query($sql)) {
            echo "<script>alert('Status updated successfully');</script>";
        }
    }
}

// Fetch all enquiries
$enquires = "SELECT * FROM enquires ORDER BY created_at DESC";
$res = $conn->query($enquires);



$admin_query = "SELECT * FROM admin WHERE id = 1"; // Assuming there's only one admin or you have admin ID in session
$result = $conn->query($admin_query);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $admin_profile_image = $row['image'] ?? 'https://via.placeholder.com/80';
    $admin_name = $row['name'] ?? 'Administrator';
    $admin_username = $row['username'] ?? 'admin';
    $current_hashed_password = $row['password'] ?? '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enquiries Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reuse your existing admin dashboard styles */
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --accent: #4895ef;
            --dark: #212529;
            --light: #f8f9fa;
            --success: #28a745;
            --danger: #dc3545;
            --warning: #fd7e14;
            --info: #17a2b8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: var(--dark);
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 20px 0;
            transition: all 0.3s;
            position: fixed;
            height: 100vh;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }

        .sidebar-header img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(255,255,255,0.2);
            margin-bottom: 10px;
        }

        .sidebar-header h3 {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .sidebar-header p {
            font-size: 13px;
            color: rgba(255,255,255,0.7);
        }

        .sidebar-menu {
            padding: 20px 0;
            margin-top: -15px;
        }

        .menu-title {
            padding: 0 20px;
            font-size: 12px;
            color: rgba(255,255,255,0.5);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu-item {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .menu-item:hover, .menu-item.active {
            background: rgba(255,255,255,0.1);
            border-left: 3px solid var(--accent);
            color: white;
        }

        .menu-item i {
            margin-right: 10px;
            font-size: 18px;
            width: 25px;
            text-align: center;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .menu-toggle {
            cursor: pointer;
            font-size: 20px;
            color: var(--dark);
        }

        .user-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification {
            position: relative;
            color: var(--dark);
            font-size: 20px;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .user-profile span {
            font-weight: 500;
        }

        .table {
            padding: 100px 40px 40px 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        thead {
            background-color: #1672d5;
            color: white;
            font-weight: 600;
        }

        th, td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Button Styles */
        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            font-size: 14px;
        }

        .btn i {
            font-size: 12px;
        }

        .btn-confirm {
            background-color: var(--success);
            color: white;
        }

        .btn-confirm:hover {
            background-color: #218838;
        }

        .btn-cancel {
            background-color: var(--danger);
            color: white;
        }

        .btn-cancel:hover {
            background-color: #c82333;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: capitalize;
        }

        .status-confirmed {
            background-color: #d4edda;
            color: #155724;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }

              
        @media (max-width: 1200px) {
    .table {
        padding: 100px 20px 40px 20px;
    }
    
    th, td {
        padding: 12px 15px;
        font-size: 14px;
    }
}
@media (max-width:1440px){
    .sidebar {
    width: 250px;
    height: 131vh;
    background-color: #f8f9fa;
    padding: 20px 0;
    overflow-y: auto;
    position: fixed;
}

.sidebar .profile-pic {
    width: 100px;
    height: 100px;
    margin: 0 auto;
    border-radius: 50%;
    overflow: hidden;
}
.sidebar-header h3, 
    .sidebar-header p {
        display: none;
    }

.sidebar .profile-pic img {
    width: 100%;
    height: auto;
    object-fit: cover;
}

    .sidebar-menu a i,span{
        margin-left: 14px;
    }

   
    .main-content {
        margin-left: 242px;
        padding: 15px;
    }
    
    .top-bar {
        flex-direction: row;
        padding: 15px;
        max-width: 1322px;
        position: relative;
        left: 11px;
    }
    
    .menu-toggle {
        display: block;
        z-index: 1001;
    }
    
    .user-actions {
        margin-left: auto;
    }
    
    .table {
        padding: 80px 10px 20px 10px;
    }
    
    table {
        overflow-x: auto;
        white-space: nowrap;
    }

    
    button.view-btn, 
    button.delete-btn {
        padding: 6px 12px;
        font-size: 13px;
    }
}

@media (max-width: 768px) {
    .sidebar {
        width: 0;
        position: fixed;
        z-index: 1000;
        height: 100%;
    }
    
    .sidebar.active {
        width: 250px;
    }
    .sidebar-header h3, 
    .sidebar-header p,
    .menu-title,
    .menu-item span {
        display: none;
    }

    .sidebar-menu a i,span{
        margin-left: 14px;
    }
    
    .main-content {
        margin-left: 0;
        padding: 15px;
    }
    
    .top-bar {
        flex-direction: row;
        padding: 15px;
        position: relative;
    }
    
    .menu-toggle {
        display: block;
        z-index: 1001;
    }
    
    .user-actions {
        margin-left: auto;
    }
    
    .table {
        padding: 80px 10px 20px 10px;
    }
    
    table {
        overflow-x: auto;
        white-space: nowrap;
    }

    
    button.view-btn, 
    button.delete-btn {
        padding: 6px 12px;
        font-size: 13px;
    }
}

@media (max-width: 576px) {
    .sidebar {
        width: 0;
        position: fixed;
        z-index: 1000;
        height: 100%;
    }
    
    .sidebar.active {
        width: 250px;
    }
    .sidebar-header h3, 
    .sidebar-header p,
    .menu-title,
    .menu-item span {
        display: none;
    }

    .sidebar-menu a i,span{
        margin-left: 14px;
    }
    
    .main-content {
        margin-left: 0;
        padding: 15px;
    }
    
    .top-bar {
        flex-direction: row;
        padding: 15px;
        position: relative;
    }
    
    .menu-toggle {
        display: block;
        z-index: 1001;
    }
    
    .user-actions {
        margin-left: auto;
    }
    
    .table {
        padding: 80px 10px 20px 10px;
    }
    
    table {
        overflow-x: auto;
        white-space: nowrap;
    }

    
    button.view-btn, 
    button.delete-btn {
        padding: 6px 12px;
        font-size: 13px;
    }
    
    tbody td:last-child {
        white-space: normal;
    }
    
    tbody td:last-child form {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
}

@media (max-width: 400px) {
    .sidebar.active {
        width: 100%;
    }
    
    .user-profile span {
        display: none;
    }
    
    th, td {
        padding: 6px 8px;
        font-size: 12px;
    }
}

@media (max-width:1024px) {
    .sidebar {
        width: 0;
        position: fixed;
        z-index: 1000;
        height: 100%;
    }
    
    .sidebar.active {
        width: 250px;
    }
    .sidebar-header h3, 
    .sidebar-header p,
    .menu-title,
    .menu-item span {
        display: none;
    }

    .sidebar-menu a i,span{
        margin-left: 14px;
    }
    
    .main-content {
        margin-left: 0;
        padding: 15px;
    }
    
    .top-bar {
        flex-direction: row;
        padding: 15px;
        position: relative;
    }
    
    .menu-toggle {
        display: block;
        /* z-index: 1001; */
    }
    
    .user-actions {
        margin-left: auto;
    }
    
    .table {
        padding: 80px 10px 20px 10px;
    }
    
    table {
        overflow-x: auto;
        white-space: nowrap;
    }

    
    button.view-btn, 
    button.delete-btn {
        padding: 6px 12px;
        font-size: 13px;
    }
    
}
        /* Add specific styles for enquiries table */
        .enquiry-details {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            display: none;
        }

        .enquiry-details.active {
            display: block;
        }

        .enquiry-meta {
            display: flex;
            gap: 15px;
            margin-bottom: 10px;
            font-size: 14px;
            color: #666;
        }

        .enquiry-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .enquiry-content {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .status-select {
            padding: 5px 10px;
            border-radius: 4px;
            border: 1px solid #ddd;
            background: white;
            cursor: pointer;
        }

        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-processing { background-color: #cce5ff; color: #004085; }
        .status-resolved { background-color: #d4edda; color: #155724; }
        .status-rejected { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
<div class="admin-container">
    <!-- Sidebar Navigation (same as your bookings page) -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
        <img src="<?= htmlspecialchars($admin_profile_image ?? 'https://via.placeholder.com/80') ?>"
                    alt="Admin Profile" id="sidebar-profile-img">
                <h3>Welcome</h3>
                <p><?php echo htmlspecialchars($admin_name); ?></p>
        </div>
        
        <div class="sidebar-menu">
            <p class="menu-title">Main</p>
            <a href="dashboard.php" class="menu-item">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            
            <p class="menu-title">Management</p>
            <a href="user_info.php" class="menu-item">
                <i class="fas fa-users"></i>
                <span>Users</span>
            </a>
            <a href="event_admin.php" class="menu-item">
                <i class="fas fa-calendar-alt"></i>
                <span>Events</span>
            </a>
            <a href="admin_booking.php" class="menu-item">
                <i class="fas fa-ticket-alt"></i>
                <span>Bookings</span>
            </a>
            <a href="admin_enquires.php" class="menu-item active">
                <i class="fa-solid fa-file-pen"></i>
                <span>Enquiries</span>
            </a>
            <a href="admin_issues.php" class="menu-item">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>Issues</span>
            </a>
            <a href="pages.php" class="menu-item">
                <i class="fa-regular fa-file-lines"></i>
                <span>Pages</span>
            </a>

            <p class="menu-title">System</p>
                <a href="setting.php" class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
                <a href="admin_logout.php" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <div class="menu-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </div>
            <div class="user-actions">
                <div class="user-profile">
                    <img src="<?= htmlspecialchars($admin_profile_image ?? 'https://via.placeholder.com/80') ?>" alt="User Profile">
                </div>
            </div>
        </div>

        <div class="table">
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($res->num_rows > 0): ?>
                        <?php while ($row = $res->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['subject']) ?></td>
                                <td>
                                    <span class="status status-<?= strtolower($row['status']) ?>">
                                        <?= $row['status'] ?>
                                    </span>
                                </td>
                                <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                                <td class="action-buttons">
                                    <button class="btn btn-view" onclick="toggleEnquiryDetails(<?= $row['id'] ?>)">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                        <button type="submit" class="btn btn-cancel" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="7" style="padding: 0;">
                                    <div class="enquiry-details" id="enquiry-<?= $row['id'] ?>">
                                        <div class="enquiry-meta">
                                            <span><i class="fas fa-phone"></i> <?= $row['phone'] ?? 'N/A' ?></span>
                                            <span><i class="fas fa-calendar"></i> <?= date('M d, Y H:i', strtotime($row['created_at'])) ?></span>
                                            <span><i class="fas fa-tag"></i> <?= $row['type'] ?? 'General' ?></span>
                                        </div>
                                        <div class="enquiry-content">
                                            <h4>Message:</h4>
                                            <p><?= nl2br(htmlspecialchars($row['message'])) ?></p>
                                        </div>
                                        <div class="enquiry-actions">
                                            <form method="POST">
                                                <input type="hidden" name="update_id" value="<?= $row['id'] ?>">
                                                <select name="status_update" class="status-select" onchange="this.form.submit()">
                                                    <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                                    <option value="Processing" <?= $row['status'] == 'Processing' ? 'selected' : '' ?>>Processing</option>
                                                    <option value="Resolved" <?= $row['status'] == 'Resolved' ? 'selected' : '' ?>>Resolved</option>
                                                    <option value="Rejected" <?= $row['status'] == 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                                                </select>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">No enquiries found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function toggleSidebar() {
        // Your existing sidebar toggle function
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.querySelector('.main-content');
        
        if (sidebar.style.width === '250px') {
            sidebar.style.width = '60px';
            mainContent.style.marginLeft = '60px';
            document.querySelectorAll('.menu-item span').forEach(el => el.style.display = 'none');
            document.querySelector('.sidebar-header').style.display = 'none';
            document.querySelectorAll('.menu-title').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.menu-item').forEach(el => el.style.justifyContent = 'center');
        } else {
            sidebar.style.width = '250px';
            mainContent.style.marginLeft = '250px';
            document.querySelectorAll('.menu-item span').forEach(el => el.style.display = 'inline');
            document.querySelector('.sidebar-header').style.display = 'block';
            document.querySelectorAll('.menu-title').forEach(el => el.style.display = 'block');
            document.querySelectorAll('.menu-item').forEach(el => el.style.justifyContent = 'flex-start');
        }
    }

    function toggleEnquiryDetails(id) {
        const details = document.getElementById(`enquiry-${id}`);
        details.classList.toggle('active');
    }
</script>
</body>
</html>