<?php
session_start();
include 'db.php';

// Initialize variables


// Fetch current admin data
$admin_query = "SELECT * FROM admin WHERE id = 1"; // Assuming there's only one admin or you have admin ID in session
$result = $conn->query($admin_query);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $admin_profile_image = $row['image'] ?? 'https://via.placeholder.com/80';
    $admin_name = $row['name'] ?? 'Administrator';
    $admin_username = $row['username'] ?? 'admin';
    $current_hashed_password = $row['password'] ?? '';
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update Profile Information
    if (isset($_POST['update_profile'])) {
        // Update Name
        if (!empty($_POST['new_name'])) {
            $new_name = trim($_POST['new_name']);
            if (strlen($new_name) > 2) {
                $update_name = $conn->prepare("UPDATE admin SET name = ? WHERE id = 1");
                $update_name->bind_param("s", $new_name);
                if ($update_name->execute()) {
                    $admin_name = $new_name;
                    $success = 'Name updated successfully!';
                } else {
                    $error = 'Failed to update name: ' . $conn->error;
                }
                $update_name->close();
            } else {
                $error = 'Name must be at least 3 characters long';
            }
        }
        
        // Handle Image Upload
        if (!empty($_FILES['profile_image']['name'])) {
            $target_dir = "uploads/admin/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            
            $file_name = basename($_FILES["profile_image"]["name"]);
            $target_file = $target_dir . uniqid() . '_' . $file_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            
            // Check if image file is a actual image
            $check = getimagesize($_FILES["profile_image"]["tmp_name"]);
            if ($check === false) {
                $error = "File is not an image.";
            }
            
            // Check file size (max 2MB)
            elseif ($_FILES["profile_image"]["size"] > 2000000) {
                $error = "Sorry, your file is too large (max 2MB).";
            }
            
            // Allow certain file formats
            elseif (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
                $error = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            }
            
            // If everything is ok, try to upload file
            elseif (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
                // Delete old image if it's not the default placeholder
                if ($admin_profile_image && $admin_profile_image != 'https://via.placeholder.com/80' && file_exists($admin_profile_image)) {
                    unlink($admin_profile_image);
                }
                
                // Update database with new image path
                $update_image = $conn->prepare("UPDATE admin SET image = ? WHERE id = 1");
                $update_image->bind_param("s", $target_file);
                if ($update_image->execute()) {
                    $admin_profile_image = $target_file;
                    $success = $success ? $success . ' And image uploaded successfully!' : 'Image uploaded successfully!';
                } else {
                    $error = $error ? $error . ' And failed to update image.' : 'Failed to update image.';
                }
                $update_image->close();
            } else {
                $error = "Sorry, there was an error uploading your file.";
            }
        }
        // Handle Image Removal
        if (isset($_POST['remove_image'])) {
            if ($admin_profile_image && $admin_profile_image != 'https://via.placeholder.com/80' && file_exists($admin_profile_image)) {
                unlink($admin_profile_image);
            }
            
            $default_image = 'https://via.placeholder.com/80';
            $update_image = $conn->prepare("UPDATE admin SET image = ? WHERE id = 1");
            $update_image->bind_param("s", $default_image);
            if ($update_image->execute()) {
                $admin_profile_image = $default_image;
                $success = $success ? $success . ' And image removed successfully!' : 'Image removed successfully!';
            } else {
                $error = $error ? $error . ' And failed to remove image.' : 'Failed to remove image.';
            }
            $update_image->close();
        }
    }
    
    // Change Password
    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Verify current password
        if (!password_verify($current_password, $current_hashed_password)) {
            $error = 'Current password is incorrect';
        }
        // Check if new password matches confirmation
        elseif ($new_password !== $confirm_password) {
            $error = 'New password and confirmation do not match';
        }
        // Check password strength
        elseif (strlen($new_password) < 8) {
            $error = 'Password must be at least 8 characters long';
        }
        elseif (!preg_match('/[A-Z]/', $new_password)) {
            $error = 'Password must contain at least one uppercase letter';
        }
        elseif (!preg_match('/[a-z]/', $new_password)) {
            $error = 'Password must contain at least one lowercase letter';
        }
        elseif (!preg_match('/[0-9]/', $new_password)) {
            $error = 'Password must contain at least one number';
        }
        elseif (!preg_match('/[^A-Za-z0-9]/', $new_password)) {
            $error = 'Password must contain at least one special character';
        }
        // If all validations pass, update password
        else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_password = $conn->prepare("UPDATE admin SET password = ? WHERE id = 1");
            $update_password->bind_param("s", $hashed_password);
            if ($update_password->execute()) {
                $success = 'Password changed successfully!';
            } else {
                $error = 'Failed to change password: ' . $conn->error;
            }
            $update_password->close();
        }
    }
    
    // Change Username (if you have this field)
    if (isset($_POST['change_username'])) {
        $new_username = trim($_POST['new_username'] ?? '');
        
        if (empty($new_username)) {
            $error = 'Username cannot be empty';
        } elseif (strlen($new_username) < 4) {
            $error = 'Username must be at least 4 characters long';
        } else {
            // Check if username already exists
            $check_username = $conn->prepare("SELECT id FROM admin WHERE username = ? AND id != 1");
            $check_username->bind_param("s", $new_username);
            $check_username->execute();
            $check_username->store_result();
            
            if ($check_username->num_rows > 0) {
                $error = 'Username already exists';
            } else {
                $update_username = $conn->prepare("UPDATE admin SET username = ? WHERE id = 1");
                $update_username->bind_param("s", $new_username);
                if ($update_username->execute()) {
                    $admin_username = $new_username;
                    $success = 'Username updated successfully!';
                } else {
                    $error = 'Failed to update username: ' . $conn->error;
                }
                $update_username->close();
            }
            $check_username->close();
        }
    }
}

// Close database connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Settings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        .sidebar-header {
            text-align: center;
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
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
            margin-bottom: 5px;
            font-size: 18px;
        }

        .sidebar-header p {
            font-size: 14px;
            opacity: 0.8;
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

        .menu-toggle {
            font-size: 24px;
            cursor: pointer;
            color: var(--dark);
        }

        /* Settings Page Specific Styles */
        .settings-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .settings-header {
            margin-bottom: 30px;
        }

        .settings-header h1 {
            font-size: 28px;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .settings-content {
            display: none;
        }

        .settings-content.active {
            display: block;
        }

        .settings-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 25px;
            margin-bottom: 30px;
        }

        .settings-card h2 {
            font-size: 20px;
            margin-bottom: 20px;
            color: var(--dark);
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
            outline: none;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            gap: 8px;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary);
        }

        .btn-danger {
            background-color: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background-color: #d1144a;
        }

        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        .profile-image-container {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .profile-image-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #eee;
        }

        .image-upload-btn {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .password-strength {
            height: 5px;
            background: #eee;
            margin-top: 5px;
            border-radius: 3px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: width 0.3s;
        }

        .password-requirements {
            margin-top: 10px;
            font-size: 13px;
            color: #666;
        }

        .password-requirements ul {
            padding-left: 20px;
            margin-top: 5px;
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
            .event-content form{
                width: 901px;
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
            .event-content form{
                width: 856px;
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

            .event-content form{
                width: 799px;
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
            }
            .event-content form{
                width: 914px;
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
            <a href="admin_enquires.php" class="menu-item">
                <i class="fa-solid fa-file-pen"></i>
                <span>Enquiries</span>
            </a>
            <a href="admin_issues.php" class="menu-item">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>Issues</span>
            </a>
            <a href="admin_pages.php" class="menu-item">
                <i class="fa-regular fa-file-lines"></i>
                <span>Pages</span>
            </a>
            <p class="menu-title">System</p>
            <a href="setting.php" class="menu-item active">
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
        <div class="settings-container">
            <!-- Settings Header -->
            <div class="settings-header">
                <h1><i class="fas fa-cog"></i> Profile Settings</h1>
                <p>Update your profile information</p>
            </div>
            
            <!-- Success/Error Messages -->
            <?php if (isset($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?= $success ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>
            
            <!-- Settings Form -->
            <form method="POST" enctype="multipart/form-data">
                <!-- Profile Settings -->
                <div id="profile-settings" class="settings-content active">
                    <div class="settings-card">
                        <h2><i class="fas fa-user-cog"></i> Profile Information</h2>
                        
                        <div class="form-group">
                            <label>Profile Image</label>
                            <div class="profile-image-container">
                                <img src="<?= htmlspecialchars($admin_profile_image ?? 'https://via.placeholder.com/120') ?>" alt="Profile Preview" class="profile-image-preview" id="profile-image-preview">
                                <div class="image-upload-btn">
                                    <input type="file" id="profile_image" name="profile_image" accept="image/*" style="display: none;" onchange="previewImage(this)">
                                    <button type="button" class="btn btn-primary" onclick="document.getElementById('profile_image').click()">
                                        <i class="fas fa-upload"></i> Upload New Image
                                    </button>
                                    <?php if (!empty($admin_profile_image) && $admin_profile_image != 'https://via.placeholder.com/120'): ?>
                                        <button type="submit" name="remove_image" class="btn btn-danger">
                                            <i class="fas fa-trash"></i> Remove Image
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <small class="text-muted">Recommended size: 120x120 pixels (square image)</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="current_name">Current Name</label>
                            <input type="text" id="current_name" class="form-control" 
                                   value="Administrator" readonly>
                        </div>
                        
                        <div class="form-group">
                            <label for="new_name">New Name</label>
                            <input type="text" id="new_name" name="new_name" class="form-control" 
                                   placeholder="Enter new name">
                        </div>
                    </div>
                    
                    <div class="settings-card">
                        <h2><i class="fas fa-lock"></i> Change Password</h2>
                        
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" id="current_password" name="current_password" class="form-control" 
                                   placeholder="Enter your current password">
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" name="new_password" class="form-control" 
                                   placeholder="Enter new password" onkeyup="checkPasswordStrength(this.value)">
                            <div class="password-strength">
                                <div class="password-strength-bar" id="password-strength-bar"></div>
                            </div>
                            <div class="password-requirements">
                                <p>Password must contain:</p>
                                <ul>
                                    <li id="req-length">At least 8 characters</li>
                                    <li id="req-uppercase">At least one uppercase letter</li>
                                    <li id="req-lowercase">At least one lowercase letter</li>
                                    <li id="req-number">At least one number</li>
                                    <li id="req-special">At least one special character</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" 
                                   placeholder="Confirm your new password">
                        </div>
                        
                        <button type="submit" name="change_password" class="btn btn-primary">
                            <i class="fas fa-key"></i> Change Password
                        </button>
                    </div>
                    
                    <!-- Save Button -->
                    <div class="settings-card">
                        <button type="submit" name="update_profile" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Profile Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Profile image preview
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                document.getElementById('profile-image-preview').src = e.target.result;
                document.getElementById('sidebar-profile-img').src = e.target.result;
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Password strength checker
    function checkPasswordStrength(password) {
        const strengthBar = document.getElementById('password-strength-bar');
        const requirements = {
            length: document.getElementById('req-length'),
            uppercase: document.getElementById('req-uppercase'),
            lowercase: document.getElementById('req-lowercase'),
            number: document.getElementById('req-number'),
            special: document.getElementById('req-special')
        };

        // Reset all requirements
        Object.values(requirements).forEach(req => {
            req.style.color = '#666';
            req.style.textDecoration = 'none';
        });

        let strength = 0;
        
        // Check length
        if (password.length >= 8) {
            strength += 20;
            requirements.length.style.color = 'green';
            requirements.length.style.textDecoration = 'line-through';
        }
        
        // Check uppercase
        if (/[A-Z]/.test(password)) {
            strength += 20;
            requirements.uppercase.style.color = 'green';
            requirements.uppercase.style.textDecoration = 'line-through';
        }
        
        // Check lowercase
        if (/[a-z]/.test(password)) {
            strength += 20;
            requirements.lowercase.style.color = 'green';
            requirements.lowercase.style.textDecoration = 'line-through';
        }
        if (/[0-9]/.test(password)) {
            strength += 20;
            requirements.number.style.color = 'green';
            requirements.number.style.textDecoration = 'line-through';
        }
        
        // Check special character
        if (/[^A-Za-z0-9]/.test(password)) {
            strength += 20;
            requirements.special.style.color = 'green';
            requirements.special.style.textDecoration = 'line-through';
        }
        strengthBar.style.width = strength + '%';
        
        // Update color based on strength
        if (strength < 40) {
            strengthBar.style.backgroundColor = 'red';
        } else if (strength < 80) {
            strengthBar.style.backgroundColor = 'orange';
        } else {
            strengthBar.style.backgroundColor = 'green';
        }
    }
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
</script>
</body>
</html> 