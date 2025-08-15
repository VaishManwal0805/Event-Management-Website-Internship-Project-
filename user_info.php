<?php
session_start();
include 'db.php';
$sql = "SELECT * FROM user_info";
$result = $conn->query($sql);

// Handle delete action
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
    $user_id = $_POST["user_id"];
    if ($_POST["action"] === "delete_btn") {
        $sql = "DELETE FROM user_info WHERE user_id = $user_id";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('User Deleted Successfully!'); window.location.href='user_info.php';</script>";
        } else {
            echo "<script>alert('Error deleting user.');</script>";
        }
    }
}

// Fetch user details for modal when view is clicked
$user_details = null;
if (isset($_GET['view_id'])) {
    $view_id = intval($_GET['view_id']);
    $view_sql = "SELECT * FROM user_info WHERE user_id = $view_id";
    $view_result = $conn->query($view_sql);
    if ($view_result && $view_result->num_rows > 0) {
        $user_details = $view_result->fetch_assoc();
    }
}

$admin = "SELECT * FROM admin";
$r = $conn->query($admin);
if ($r->num_rows > 0) {
    $row = $r->fetch_assoc();
    $admin_profile_image = $row['image'];
    $admin_name = $row['name'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Users</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --accent: #4895ef;
            --dark: #212529;
            --light: #f8f9fa;
            --success: #4cc9f0;
            --danger: #f72585;
            --warning: #f8961e;
            --info: #560bad;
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
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .sidebar-header img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 10px;
        }

        .sidebar-header h3 {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .sidebar-header p {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.7);
        }

        .sidebar-menu {
            padding: 20px 0;
            margin-top: -15px;
        }

        .menu-title {
            padding: 0 20px;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.5);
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

        .menu-item:hover,
        .menu-item.active {
            background: rgba(255, 255, 255, 0.1);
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
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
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
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        thead {
            background-color: #1672d5;
            color: white;
            font-weight: 600;
        }

        th,
        td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        button.view-btn {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button.view-btn:hover {
            background-color: #218838;
        }

        button.delete-btn {
            background-color: rgb(182, 21, 37);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button.delete-btn:hover {
            background-color: rgb(136, 33, 33);
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            overflow: auto;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            width: 80%;
            max-width: 600px;
            position: relative;
        }

        .close {
            position: absolute;
            right: 20px;
            top: 15px;
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: #333;
        }

        .modal-header {
            padding-bottom: 15px;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .modal-header h2 {
            font-size: 24px;
            color: var(--dark);
        }

        .user-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .detail-group {
            margin-bottom: 15px;
        }

        .detail-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
            display: block;
        }

        .detail-value {
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 6px;
            border: 1px solid #eee;
        }

        .user-image {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 20px;
            display: block;
            border: 3px solid #eee;
        }

        @media (max-width: 768px) {
            .user-details {
                grid-template-columns: 1fr;
            }
            
            .modal-content {
                width: 95%;
                margin: 10% auto;
            }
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
                margin-top: 12px;
            }
        }
    </style>
</head>

<body>
    <div class="admin-container">
        <!-- Sidebar Navigation -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <img src="<?= htmlspecialchars($admin_profile_image ?? 'https://via.placeholder.com/80') ?>" alt="Admin Profile">
                <h3>Welcome</h3>
                <p><?= htmlspecialchars($admin_name);?></p>
            </div>

            <div class="sidebar-menu">
                <p class="menu-title">Main</p>
                <a href="dashboard.php" class="menu-item">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>

                <p class="menu-title">Management</p>
                <a href="user_info.php" class="menu-item active">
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
                <a href="admin_enquires.php" class="menu-item">
                    <i class="fa-solid fa-file-pen" style="color: white;"></i>
                    <span>Enquires</span>
                </a>
                <a href="admin_issues.php" class="menu-item">
                    <i class="fa-solid fa-circle-exclamation" style="color: white;"></i>
                    <span>Issues</span>
                </a>
                <a href="pages.php" class="menu-item">
                    <i class="fa-regular fa-file-lines" style="color: white"></i>
                    <span>Pages</span>
                </a>

                <p class="menu-title">System</p>
                <a href="setting.php" class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
                <a href="adminlogout.php" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="menu-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </div>
                <div class="user-actions">
                    <div class="user-profile">
                        <img src="<?= htmlspecialchars($admin_profile_image ?? 'https://via.placeholder.com/80') ?>" alt="User Profile">
                        <span></span>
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
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                        <td>{$row["user_id"]}</td>
                                        <td>{$row["name"]}</td>
                                        <td>{$row["email"]}</td>
                                        <td>
                                            <button style='background-color: #28a745; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; transition: background-color 0.3s ease'><a style='text-decoration:none; color:white;' href='user_info.php?view_id={$row["user_id"]}' class='view-btn' onclick='return showUserModal()'>View</a></button>
                                            <form method='post' style='display:inline;'>
                                                <input type='hidden' name='user_id' value='{$row["user_id"]}'>
                                                <button type='submit' class='delete-btn' value='delete_btn' name='action' onclick='return confirm(\"Are you sure you want to delete this user?\")'>Delete</button>
                                            </form>
                                        </td>
                                    </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>No Users Found</td></tr>";
                        }
                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- User Details Modal -->
    <?php if ($user_details): ?>
        <div class="modal" id="userModal" style="display: block;">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <div class="modal-header">
                    <h2><i class="fas fa-user"></i> User Details</h2>
                </div>
                
                <div class="user-details">
                    <div class="detail-group">
                        <span class="detail-label">User ID</span>
                        <div class="detail-value"><?= htmlspecialchars($user_details['user_id']) ?></div>
                    </div>
                    
                    <div class="detail-group">
                        <span class="detail-label">Name</span>
                        <div class="detail-value"><?= htmlspecialchars($user_details['name']) ?></div>
                    </div>
                    
                    <div class="detail-group">
                        <span class="detail-label">Email</span>
                        <div class="detail-value"><?= htmlspecialchars($user_details['email']) ?></div>
                    </div>
                    
                    <div class="detail-group">
                        <span class="detail-label">Mobile</span>
                        <div class="detail-value"><?= htmlspecialchars($user_details['phone'] ?? 'N/A') ?></div>
                    </div>
                    
                    <div class="detail-group">
                        <span class="detail-label">Registration Date</span>
                        <div class="detail-value">
                            <?= date('M j, Y', strtotime($user_details['created_at'] ?? 'N/A')) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.querySelector('.main-content');
            
            if (sidebar.style.width === '250px') {
                sidebar.style.width = '60px';
                mainContent.style.marginLeft = '60px';
                // Hide text in menu items
                document.querySelectorAll('.menu-item span').forEach(el => el.style.display = 'none');
                document.querySelector('.sidebar-header').style.display = 'none';
                document.querySelectorAll('.menu-title').forEach(el => el.style.display = 'none');
                document.querySelectorAll('.menu-item').forEach(el => el.style.justifyContent = 'center');
            } else {
                sidebar.style.width = '250px';
                mainContent.style.marginLeft = '250px';
                // Show text in menu items
                document.querySelectorAll('.menu-item span').forEach(el => el.style.display = 'inline');
                document.querySelector('.sidebar-header').style.display = 'block';
                document.querySelectorAll('.menu-title').forEach(el => el.style.display = 'block');
                document.querySelectorAll('.menu-item').forEach(el => el.style.justifyContent = 'flex-start');
            }
        }

        function showUserModal() {
            // This function is called when clicking the View link
            // The actual modal is shown by PHP when view_id is set
            return true;
        }

        function closeModal() {
            // Redirect back to the user list without the view_id parameter
            window.location.href = 'user_info.php';
        }

        // Close modal if clicked outside of it
        window.onclick = function(event) {
            const modal = document.getElementById('userModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>