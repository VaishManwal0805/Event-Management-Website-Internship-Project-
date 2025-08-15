<?php
include 'db.php';

// Initialize message variables
$message = '';
$success = '';

// Handle create event
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["create_event"])) {
    // Sanitize input
    $event_title = mysqli_real_escape_string($conn, $_POST["event_title"]);
    $event_description = mysqli_real_escape_string($conn, $_POST["event_description"]);
    $event_sdesc = mysqli_real_escape_string($conn, $_POST["event_sdesc"]);
    $event_price = floatval($_POST["event_price"]);
    $event_location = mysqli_real_escape_string($conn, $_POST["event_location"]);
    $date_from = $_POST["event_date_from"];
    $date_to = $_POST["event_date_to"];
    $event_time = $_POST["event_time"];

    // File upload handling
    $imagePath = ''; // Initialize empty path

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "images/";

        // Create directory if it doesn't exist
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        // Generate unique filename
        $fileName = uniqid() . '_' . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;

        // Validate image
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            // Move uploaded file
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                $imagePath = $targetFile;
            } else {
                $message = "Sorry, there was an error uploading your file.";
            }
        } else {
            $message = "File is not an image.";
        }
    } else {
        $message = "Please select an image to upload.";
    }

    // Only proceed if no errors
    if (empty($message)) {
        $sql = "INSERT INTO events (event_name, description, location, sdescription, Price, event_date_from, event_date_to, image, event_time) 
                VALUES ('$event_title', '$event_description', '$event_location', '$event_sdesc', '$event_price', '$date_from', '$date_to', '$imagePath', '$event_time')";

        if (mysqli_query($conn, $sql)) {
            $success = "Event added successfully!";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}

// Handle delete event
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $sql = "DELETE FROM events WHERE event_id = $delete_id";
    if (mysqli_query($conn, $sql)) {
        $success = "Event deleted successfully!";
    } else {
        $message = "Error deleting event: " . mysqli_error($conn);
    }
}

// Handle update event
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_event"])) {
    $event_id = intval($_POST["event_id"]);
    $event_title = mysqli_real_escape_string($conn, $_POST["event_title"]);
    $event_description = mysqli_real_escape_string($conn, $_POST["event_description"]);
    $event_sdesc = mysqli_real_escape_string($conn, $_POST["event_sdesc"]);
    $event_price = floatval($_POST["event_price"]);
    $event_location = mysqli_real_escape_string($conn, $_POST["event_location"]);
    $date_from = $_POST["event_date_from"];
    $date_to = $_POST["event_date_to"];
    $event_time = $_POST["event_time"];

    // Handle file upload if a new image is provided
    $image_update = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "images/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $fileName = uniqid() . '_' . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $image_update = ", image = '$targetFile'";
            // Delete old image file if exists
            if (!empty($_POST['old_image'])) {
                @unlink($_POST['old_image']);
            }
        }
    }

    $sql = "UPDATE events SET 
            event_name = '$event_title',
            description = '$event_description',
            location = '$event_location',
            sdescription = '$event_sdesc',
            Price = '$event_price',
            event_date_from = '$date_from',
            event_date_to = '$date_to',
            event_time = '$event_time'
            $image_update
            WHERE event_id = $event_id";

    if (mysqli_query($conn, $sql)) {
        $success = "Event updated successfully!";
        // Refresh the page to show updated data
        echo "<script>window.location.href='event_admin.php';</script>";
        exit();
    } else {
        $message = "Error updating event: " . mysqli_error($conn);
    }
}

// Fetch all events for the manage section
$events = [];
$sql = "SELECT * FROM events ORDER BY event_date_from DESC";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $events[] = $row;
    }
}

// Check if we're editing an event
$edit_event = null;
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $edit_sql = "SELECT * FROM events WHERE event_id = $edit_id";
    $edit_result = mysqli_query($conn, $edit_sql);
    if ($edit_result && mysqli_num_rows($edit_result) > 0) {
        $edit_event = mysqli_fetch_assoc($edit_result);
    }
}

$admin_query = "SELECT * FROM admin WHERE id = 1";
$admin_result = $conn->query($admin_query);

if ($admin_result->num_rows > 0) {
    $row = $admin_result->fetch_assoc();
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
    <title>Event Management</title>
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
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header {
            text-align: center;
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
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
            margin-bottom: 5px;
            font-size: 18px;
        }

        .sidebar-header p {
            font-size: 14px;
            opacity: 0.8;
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

        /* Event Page Specific Styles */
        .event-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .event-header {
            margin-bottom: 30px;
        }

        .event-header h1 {
            font-size: 28px;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .event-content {
            display: none;
        }

        .event-content.active {
            display: block;
        }

        .event-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 25px;
            margin-bottom: 30px;
        }

        .event-card h2 {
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

        .btn-success {
            background-color: var(--success);
            color: white;
        }

        .btn-success:hover {
            background-color: #3aa8d1;
        }

        .btn-warning {
            background-color: var(--warning);
            color: white;
        }

        .btn-warning:hover {
            background-color: #e07e0c;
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

        .event-image-container {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .event-image-preview {
            width: 200px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            border: 3px solid #eee;
        }

        .image-upload-btn {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .event-list {
            width: 100%;
            border-collapse: collapse;
        }

        .event-list th,
        .event-list td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .event-list th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: var(--dark);
        }

        .event-list tr:hover {
            background-color: #f8f9fa;
        }

        .event-actions {
            display: flex;
            gap: 8px;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-active {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-inactive {
            background-color: #f8d7da;
            color: #721c24;
        }

        .datetime-input {
            display: flex;
            gap: 10px;
        }

        .datetime-input .form-control {
            flex: 1;
        }

        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .textarea-control {
            min-height: 120px;
            resize: vertical;
        }

        .search-filter {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .search-filter .form-control {
            flex: 1;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 20px;
        }

        .pagination .page-item {
            list-style: none;
        }

        .pagination .page-link {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            color: var(--primary);
            text-decoration: none;
        }

        .pagination .page-link:hover {
            background-color: #f1f1f1;
        }

        .pagination .active .page-link {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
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
            max-width: 800px;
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

        .modal-footer {
            padding-top: 20px;
            margin-top: 20px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .event-image {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin-bottom: 15px;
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
                <a href="event_admin.php" class="menu-item active">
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
            <div class="top-bar">
                <div class="menu-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </div>
                <div class="user-actions">
                    <div class="user-profile">
                        <img src="<?= htmlspecialchars($admin_profile_image ?? 'https://via.placeholder.com/80') ?>"
                            alt="User Profile">
                        <span></span>
                    </div>
                </div>
            </div>
            <div class="event-container">
                <!-- Event Header -->
                <div class="event-header">
                    <h1><i class="fas fa-calendar-alt"></i> Event Management</h1>
                    <p>Create, view and manage events</p>
                </div>

                <!-- Success/Error Messages -->
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <?= $success ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($message)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <?= $message ?>
                    </div>
                <?php endif; ?>

                <!-- Tabs Navigation -->
                <div class="event-card">
                    <div style="display: flex; border-bottom: 1px solid #eee; margin-bottom: 20px;">
                        <button class="btn btn-primary" onclick="showTab('create-event')"
                            style="border-radius: 6px 6px 0 0; margin-right: 5px;">
                            <i class="fas fa-plus"></i> Create Event
                        </button>
                        <button class="btn btn-primary" onclick="showTab('manage-events')"
                            style="border-radius: 6px 6px 0 0;">
                            <i class="fas fa-list"></i> Manage Events
                        </button>
                    </div>

                    <!-- Create Event Form -->
                    <div id="create-event" class="event-content <?= !isset($edit_event) ? 'active' : '' ?>">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="event_title">Event Title</label>
                                    <input type="text" id="event_title" name="event_title" class="form-control"
                                        placeholder="Enter event title" required>
                                </div>
                                <div class="form-group">
                                    <label for="event_location">Location</label>
                                    <input type="text" id="event_location" name="event_location" class="form-control"
                                        placeholder="Enter event location" required>
                                </div>
                                <div class="form-group">
                                    <label for="event_price">Price ($)</label>
                                    <input type="number" id="event_price" name="event_price" class="form-control"
                                        placeholder="0.00" min="0" step="0.01" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="event_sdesc">Short Description</label>
                                <textarea id="event_sdesc" name="event_sdesc" class="form-control textarea-control"
                                    placeholder="Enter event short description" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="event_description">Description</label>
                                <textarea id="event_description" name="event_description"
                                    class="form-control textarea-control" placeholder="Enter event description"
                                    required></textarea>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="event_date_from">Date From</label>
                                    <input type="date" id="event_date_from" name="event_date_from" class="form-control"
                                        required>
                                </div>
                                <div class="form-group">
                                    <label for="event_date_to">Date To</label>
                                    <input type="date" id="event_date_to" name="event_date_to" class="form-control"
                                        required>
                                </div>
                                <div class="form-group">
                                    <label for="event_time">Time</label>
                                    <input type="time" id="event_time" name="event_time" class="form-control" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="image">Event Image</label>
                                <div class="event-image-container">
                                    <img src="https://via.placeholder.com/200x150?text=Event+Image" alt="Event Preview"
                                        class="event-image-preview" id="event-image-preview">
                                    <div class="image-upload-btn">
                                        <input type="file" id="image" name="image" accept="image/*"
                                            style="display: none;" onchange="previewEventImage(this)">
                                        <button type="button" class="btn btn-primary"
                                            onclick="document.getElementById('image').click()">
                                            <i class="fas fa-upload"></i> Upload Image
                                        </button>
                                        <small class="text-muted">Recommended size: 800x600 pixels</small>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" name="create_event" class="btn btn-success">
                                <i class="fas fa-calendar-plus"></i> Create Event
                            </button>
                        </form>
                    </div>

                    <!-- Manage Events Section -->
                    <div id="manage-events" class="event-content <?= isset($edit_event) ? 'active' : '' ?>">
                        <div style="overflow-x: auto;">
                            <table class="event-list">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Date From</th>
                                        <th>Date To</th>
                                        <th>Location</th>
                                        <th>Price</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($events)): ?>
                                        <?php foreach ($events as $event): ?>
                                            <tr>
                                                <td>
                                                    <?php if (!empty($event['image'])): ?>
                                                        <img src="<?= htmlspecialchars($event['image']) ?>" alt="Event Image" style="width: 80px; height: 60px; object-fit: cover;">
                                                    <?php else: ?>
                                                        <span>No Image</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= htmlspecialchars($event['event_name']) ?></td>
                                                <td><?= date('M j, Y', strtotime($event['event_date_from'])) ?></td>
                                                <td><?= date('M j, Y', strtotime($event['event_date_to'])) ?></td>
                                                <td><?= htmlspecialchars($event['location']) ?></td>
                                                <td>$<?= number_format($event['Price'], 2) ?></td>
                                                <td>
                                                    <div class="event-actions">
                                                        <a href="event_admin.php?edit_id=<?= $event['event_id'] ?>" class="btn btn-warning">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </a>
                                                        <a href="event_admin.php?delete_id=<?= $event['event_id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this event?');">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" style="text-align: center;">No events found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Event Modal -->
    <?php if (isset($edit_event)): ?>
        <div class="modal" id="editEventModal" style="display: block;">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <div class="modal-header">
                    <h2><i class="fas fa-edit"></i> Edit Event</h2>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="event_id" value="<?= $edit_event['event_id'] ?>">
                    <input type="hidden" name="old_image" value="<?= $edit_event['image'] ?>">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="edit_event_title">Event Title</label>
                            <input type="text" id="edit_event_title" name="event_title" class="form-control"
                                value="<?= htmlspecialchars($edit_event['event_name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_event_location">Location</label>
                            <input type="text" id="edit_event_location" name="event_location" class="form-control"
                                value="<?= htmlspecialchars($edit_event['location']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_event_price">Price ($)</label>
                            <input type="number" id="edit_event_price" name="event_price" class="form-control"
                                value="<?= htmlspecialchars($edit_event['Price']) ?>" min="0" step="0.01" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="edit_event_sdesc">Short Description</label>
                        <textarea id="edit_event_sdesc" name="event_sdesc" class="form-control textarea-control"
                            required><?= htmlspecialchars($edit_event['sdescription']) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="edit_event_description">Description</label>
                        <textarea id="edit_event_description" name="event_description" class="form-control textarea-control"
                            required><?= htmlspecialchars($edit_event['description']) ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="edit_event_date_from">Date From</label>
                            <input type="date" id="edit_event_date_from" name="event_date_from" class="form-control"
                                value="<?= htmlspecialchars($edit_event['event_date_from']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_event_date_to">Date To</label>
                            <input type="date" id="edit_event_date_to" name="event_date_to" class="form-control"
                                value="<?= htmlspecialchars($edit_event['event_date_to']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_event_time">Time</label>
                            <input type="time" id="edit_event_time" name="event_time" class="form-control"
                                value="<?= htmlspecialchars($edit_event['event_time']) ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="edit_image">Event Image</label>
                        <div class="event-image-container">
                            <?php if (!empty($edit_event['image'])): ?>
                                <img src="<?= htmlspecialchars($edit_event['image']) ?>" alt="Current Event Image" 
                                    class="event-image-preview" id="edit-event-image-preview">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/200x150?text=Event+Image" alt="Event Preview"
                                    class="event-image-preview" id="edit-event-image-preview">
                            <?php endif; ?>
                            <div class="image-upload-btn">
                                <input type="file" id="edit_image" name="image" accept="image/*"
                                    style="display: none;" onchange="previewEditEventImage(this)">
                                <button type="button" class="btn btn-primary"
                                    onclick="document.getElementById('edit_image').click()">
                                    <i class="fas fa-upload"></i> Change Image
                                </button>
                                <small class="text-muted">Leave empty to keep current image</small>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" onclick="closeModal()">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="submit" name="update_event" class="btn btn-success">
                            <i class="fas fa-save"></i> Update Event
                        </button>
                    </div>
                </form>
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

        // Show the selected tab
        function showTab(tabId) {
            document.querySelectorAll('.event-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.getElementById(tabId).classList.add('active');
        }

        // Event image preview for create form
        function previewEventImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('event-image-preview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Event image preview for edit form
        function previewEditEventImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('edit-event-image-preview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Close modal
        function closeModal() {
            window.location.href = 'event_admin.php';
        }

        // Set minimum date to today for event date
        document.addEventListener('DOMContentLoaded', function () {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('event_date').min = today;
        });
        </script>
</body>

</html>