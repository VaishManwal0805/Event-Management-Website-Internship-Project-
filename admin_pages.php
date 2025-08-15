<?php
session_start();
include 'db.php';

// Initialize variables
$edit_page = null;
$message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_page'])) {
        // Validate and sanitize input
        $title = trim($_POST['title']);
        $slug = trim($_POST['slug']);
        $content = $_POST['content'];
        $show_in_nav = isset($_POST['show_in_nav']) ? 1 : 0;
        $is_published = isset($_POST['is_published']) ? 1 : 0;
        $is_system_page = isset($_POST['is_system_page']) ? 1 : 0;
        $system_page_type = $_POST['system_page_type'] ?? null;
        
        // Basic validation
        if (empty($title) || empty($slug)) {
            $_SESSION['error'] = "Title and URL slug are required fields.";
        } else {
            // Check if this is an edit or new page
            if (isset($_POST['page_id'])) {
                // Update existing page
                $page_id = (int)$_POST['page_id'];
                $stmt = $conn->prepare("UPDATE pages SET title=?, slug=?, content=?, show_in_nav=?, is_published=?, is_system_page=?, system_page_type=? WHERE id=?");
                $stmt->bind_param("sssiiisi", $title, $slug, $content, $show_in_nav, $is_published, $is_system_page, $system_page_type, $page_id);
            } else {
                // Create new page
                $stmt = $conn->prepare("INSERT INTO pages (title, slug, content, show_in_nav, is_published, is_system_page, system_page_type, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
                $stmt->bind_param("sssiiis", $title, $slug, $content, $show_in_nav, $is_published, $is_system_page, $system_page_type);
            }
            
            if ($stmt->execute()) {
                $_SESSION['success'] = isset($_POST['page_id']) ? "Page updated successfully!" : "Page created successfully!";
                header("Location: admin_pages.php");
                exit();
            } else {
                $_SESSION['error'] = "Database error: " . $stmt->error;
            }
        }
    } elseif (isset($_POST['delete_page'])) {
        // Handle page deletion
        $page_id = (int)$_POST['page_id'];
        $stmt = $conn->prepare("DELETE FROM pages WHERE id = ? AND is_system_page = 0");
        $stmt->bind_param("i", $page_id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Page deleted successfully!";
        } else {
            $_SESSION['error'] = "Cannot delete system pages or page doesn't exist.";
        }
        header("Location: admin_pages.php");
        exit();
    }
}

// Handle edit request
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $page_id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM pages WHERE id = ?");
    $stmt->bind_param("i", $page_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_page = $result->fetch_assoc();
}

// Function to get all pages
function get_all_pages($conn) {
    $sql = "SELECT * FROM pages ORDER BY is_system_page DESC, title ASC";
    $result = $conn->query($sql);
    $pages = [];
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $pages[] = $row;
        }
    }
    return $pages;
}

// System page types
$system_page_types = [
    'terms' => 'Terms & Conditions',
    'privacy' => 'Privacy Policy',
    'contact' => 'Contact Us',
    'faq' => 'FAQ'
];

// Get admin profile info
$admin_query = "SELECT * FROM admin WHERE id = 1";
$result = $conn->query($admin_query);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $admin_profile_image = $row['image'] ?? 'https://via.placeholder.com/80';
    $admin_name = $row['name'] ?? 'Administrator';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Your existing CSS remains the same */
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
            margin-top: 60px;
        }

        .event-actions a {
            position: relative;
            top: -30px;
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
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            animation: modalopen 0.3s;
        }

        @keyframes modalopen {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: #333;
        }

        /* Responsive Styles */
        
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
        .system-page-badge {
            background-color: #d1ecf1;
            color: #0c5460;
            margin-left: 5px;
        }
        
        .system-page-form {
            display: none;
            margin-top: 15px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 4px;
            border-left: 3px solid var(--primary);
        }
    </style>
</head>
<body>
<div class="admin-container">
    <!-- Sidebar Navigation (same as your existing code) -->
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
            <a href="admin_enquires.php" class="menu-item">
                <i class="fa-solid fa-file-pen" style="color: white;"></i>
                <span>Enquires</span>
            </a>
            <a href="admin_issues.php" class="menu-item active">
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

        <div class="main-content-container">
            <h2 class="admin-header">Page Management</h2>
            
            <!-- Display success/error messages -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            
            <div class="content-row">
                <!-- Add/Edit Page Form -->
                <div class="form-column">
                    <div class="admin-card">
                        <h3 class="card-title"><?php echo isset($edit_page) ? 'Edit Page' : 'Add New Page'; ?></h3>
                        
                        <form id="page-form" method="POST" action="admin_pages.php">
                            <?php if (isset($edit_page)): ?>
                                <input type="hidden" name="page_id" value="<?php echo $edit_page['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="form-group">
                                <label for="page-title">Page Title *</label>
                                <input type="text" id="page-title" name="title" class="form-control" 
                                       value="<?php echo isset($edit_page) ? htmlspecialchars($edit_page['title']) : ''; ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="page-slug">URL Slug *</label>
                                <input type="text" id="page-slug" name="slug" class="form-control" 
                                       value="<?php echo isset($edit_page) ? htmlspecialchars($edit_page['slug']) : ''; ?>" required>
                                <small class="text-muted">This will be used in the page URL (e.g., /about-us)</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="page-content">Content</label>
                                <textarea id="page-content" name="content" class="form-control" rows="10"><?php 
                                    echo isset($edit_page) ? htmlspecialchars($edit_page['content']) : ''; 
                                ?></textarea>
                            </div>
                            
                            <div class="form-group form-check">
                                <input type="checkbox" id="is-system-page" name="is_system_page" class="form-check-input" 
                                    <?php echo (isset($edit_page) && $edit_page['is_system_page']) ? 'checked' : ''; ?>
                                    onchange="toggleSystemPageFields()">
                                <label for="is-system-page" class="form-check-label">This is a system page</label>
                            </div>
                            
                            <div id="system-page-fields" class="system-page-form" 
                                 style="<?php echo (isset($edit_page) && $edit_page['is_system_page']) ? 'display:block;' : 'display:none;' ?>">
                                <div class="form-group">
                                    <label for="system-page-type">System Page Type</label>
                                    <select id="system-page-type" name="system_page_type" class="form-control">
                                        <option value="">-- Select Type --</option>
                                        <?php foreach ($system_page_types as $key => $type): ?>
                                            <option value="<?php echo $key; ?>" 
                                                <?php echo (isset($edit_page) && $edit_page['system_page_type'] === $key) ? 'selected' : ''; ?>>
                                                <?php echo $type; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group form-check">
                                <input type="checkbox" id="show-in-nav" name="show_in_nav" class="form-check-input" 
                                    <?php echo (isset($edit_page) && $edit_page['show_in_nav']) ? 'checked' : ''; ?>>
                                <label for="show-in-nav" class="form-check-label">Show in Navigation Menu</label>
                            </div>
                            
                            <div class="form-group form-check">
                                <input type="checkbox" id="is-published" name="is_published" class="form-check-input" 
                                    <?php echo (isset($edit_page) && $edit_page['is_published']) ? 'checked' : ''; ?>>
                                <label for="is-published" class="form-check-label">Publish Page</label>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" name="save_page" class="btn btn-primary">
                                    <i class="fas fa-save"></i> <?php echo isset($edit_page) ? 'Update Page' : 'Create Page'; ?>
                                </button>
                                
                                <?php if (isset($edit_page)): ?>
                                    <a href="admin_pages.php" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Existing Pages List -->
                <div class="list-column">
                    <div class="admin-card">
                        <h3 class="card-title">Existing Pages</h3>
                        
                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>URL</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $pages = get_all_pages($conn);
                                    foreach ($pages as $page):
                                    ?>
                                    <tr>
                                        <td>
                                            <?php echo htmlspecialchars($page['title']); ?>
                                            <?php if ($page['is_system_page']): ?>
                                                <span class="system-page-badge">System</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>/<?php echo htmlspecialchars($page['slug']); ?></td>
                                        <td>
                                            <span class="status-badge <?php echo $page['is_published'] ? 'published' : 'draft'; ?>">
                                                <?php echo $page['is_published'] ? 'Published' : 'Draft'; ?>
                                            </span>
                                            <?php if ($page['show_in_nav']): ?>
                                                <span class="nav-badge">In Menu</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="actions">
                                            <a href="admin_pages.php?action=edit&id=<?php echo $page['id']; ?>" class="btn btn-edit">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <?php if (!$page['is_system_page']): ?>
                                                <form method="POST" action="admin_pages.php" style="display:inline;">
                                                    <input type="hidden" name="page_id" value="<?php echo $page['id']; ?>">
                                                    <button type="submit" name="delete_page" class="btn btn-delete" 
                                                            onclick="return confirm('Are you sure you want to delete this page?');">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle system page fields
    function toggleSystemPageFields() {
        const checkbox = document.getElementById('is-system-page');
        const systemFields = document.getElementById('system-page-fields');
        
        if (checkbox.checked) {
            systemFields.style.display = 'block';
        } else {
            systemFields.style.display = 'none';
        }
    }

    // Auto-generate slug from title
    document.getElementById('page-title').addEventListener('input', function() {
        const title = this.value;
        const slugInput = document.getElementById('page-slug');
        
        if (!slugInput.value || slugInput.dataset.manuallyEdited !== 'true') {
            const slug = title.toLowerCase()
                .replace(/[^\w\s-]/g, '')  // Remove non-word chars
                .replace(/\s+/g, '-')       // Replace spaces with -
                .replace(/-+/g, '-');       // Replace multiple - with single -
            slugInput.value = slug;
        }
    });

    // Mark slug as manually edited
    document.getElementById('page-slug').addEventListener('input', function() {
        this.dataset.manuallyEdited = 'true';
    });

    // Your existing sidebar toggle function
    function toggleSidebar() {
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
</script>
</body>
</html>