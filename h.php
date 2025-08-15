<?php
include 'db.php';
session_start();
$admin = $_SESSION['user'];


// Check if user is logged in
if (!isset($_SESSION['user'])) {
    // Redirect to login page or handle unauthorized access
    header("Location: admin.php");
    exit();
}


// Add show_in_nav column if it doesn't exist
$check_column = $conn->query("SHOW COLUMNS FROM pages LIKE 'show_in_nav'");
if ($check_column && $check_column->num_rows == 0) {
    $conn->query("ALTER TABLE pages ADD COLUMN show_in_nav TINYINT(1) DEFAULT 0");
}


$sql = "SELECT * FROM pages";
$res = $conn->query($sql);

// Handle page update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_page"])) {
    $page_id = $_POST["page_id"];
    $title = $_POST["title"];
    $slug = $_POST["slug"];
    $content = $_POST["content"];
    $meta_title = $_POST["meta_title"] ?? '';
    $meta_desc = $_POST["meta_description"] ?? '';
    $show_in_nav = isset($_POST["show_in_nav"]) ? 1 : 0;

    $update_sql = "UPDATE pages SET 
                  title = ?, 
                  slug = ?, 
                  content = ?, 
                  meta_title = ?, 
                  meta_description = ?,
                  show_in_nav = ?
                  WHERE page_id = ?";

    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("sssssii", $title, $slug, $content, $meta_title, $meta_desc, $show_in_nav, $page_id);

    if ($stmt->execute()) {
        $success = "Page updated successfully!";
        // Refresh the page to show updated data
        echo "<script>window.location.href = 'pages.php?success=1';</script>";
        exit();
    } else {
        $error = "Error updating page: " . $stmt->error;
    }
}


// Handle page save
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save_page"])) {
    $selected_slug = $_POST["slug"] ?? '';
    $show_in_nav = isset($_POST["show_in_nav"]) ? 1 : 0;

    if (!empty($selected_slug)) {
        // Get page title from the selected slug
        $page_query = $conn->prepare("SELECT title FROM pages WHERE slug = ?");
        $page_query->bind_param("s", $selected_slug);
        $page_query->execute();
        $page_result = $page_query->get_result();

        if ($page_result->num_rows > 0) {
            $page_data = $page_result->fetch_assoc();
            $title = $page_data['title'];

            // Update the show_in_nav status
            $update_sql = "UPDATE pages SET show_in_nav = ? WHERE slug = ?";
            $stmt = $conn->prepare($update_sql);
            $stmt->bind_param("is", $show_in_nav, $selected_slug);

            if ($stmt->execute()) {
                $success = "Page saved successfully! It will " . ($show_in_nav ? "" : "not ") . "appear in the user navigation.";
                echo "<script>
                    alert('Page saved successfully!');
                    window.location.href = 'pages.php?success=1';
                </script>";
                exit();
            } else {
                $error = "Error saving page: " . $stmt->error;
            }
        } else {
            $error = "Selected page not found!";
        }
    } else {
        $error = "No page selected!";
    }
}
// Handle remove from navigation
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["remove_from_nav"])) {
    $page_id = $_POST["page_id"];

    $remove_sql = "UPDATE pages SET show_in_nav = 0 WHERE page_id = ?";
    $stmt = $conn->prepare($remove_sql);
    $stmt->bind_param("i", $page_id);

    if ($stmt->execute()) {
        $success = "Page removed from navigation!";
        echo "<script>window.location.href = 'pages.php?success=1';</script>";
        exit();
    } else {
        $error = "Error removing page from navigation: " . $stmt->error;
    }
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
          
          --sidebar-bg: #111827;
          --sidebar-hover: #1e293b;
          --sidebar-text: #F3F4F6;
          --sidebar-icon: #9CA3AF;
          --header-bg: #253047;
          --content-bg: #E5E7EB;
          --card-bg: #FFFFFF;
          --primary-color: #3B82F6;
          --success-color: #10B981;
          --warning-color: #F59E0B;
          --danger-color: #EF4444;
          --form-text:rgb(0, 0, 0);
      }

      * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
          font-family: 'Poppins', sans-serif;
      }

      body {
          background-color: var(--content-bg);
          display: flex;
          min-height: 100vh;
      }

      #menu {
            background-color: var(--sidebar-bg);
            width: 300px;
            min-height: 100vh;
            transition: all 0.3s ease;
            position: relative;
            z-index: 100;
        }

        #menu.collapsed {
            width: 80px;
            overflow: hidden;
        }

        #menu.collapsed .logo img {
            width: 80px;
        }

        #menu.collapsed .items li a span {
            display: none;
        }

        #menu.collapsed .items li i {
            margin-right: 0;
            font-size: 1.2rem;
        }

        #menu.collapsed .items li {
            padding: 15px 0;
            text-align: center;
        }

        #menu.collapsed .dropdown {
            position: absolute;
            left: 80px;
            top: 0;
            width: 200px;
            display: none !important;
        }

        #menu.collapsed .items li:hover .dropdown {
            display: flex !important;
        }

        #menu .logo {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        #menu .logo img {
            width: 200px;
            transition: all 0.3s ease;
        }

        #menu .items {
            margin-top: -26px;
        }

        #menu .items li {
            list-style: none;
            padding: 12px 20px;
            transition: all 0.3s ease;
            position: relative;
        }

        #menu .items li:hover {
            background-color: var(--sidebar-hover);
            cursor: pointer;
        }

        #menu .items li.active {
            background-color: var(--sidebar-hover);
            border-left: 4px solid var(--primary-color);
        }

        #menu .items li i {
            color: var(--sidebar-icon);
            width: 24px;
            height: 24px;
            text-align: center;
            margin-right: 10px;
            transition: all 0.3s ease;
        }

        #menu .items li:hover i,
        #menu .items li.active i,
        #menu .items li:hover a,
        #menu .items li.active a {
            color: var(--sidebar-text);
        }

        #menu .items li a {
            text-decoration: none;
            color: var(--sidebar-icon);
            font-weight: 300;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            flex: 1;
            padding-left: 25px;
        }

        .dropdown-arrow {
            margin-left: auto;
            padding-right: 10px;
            transition: transform 0.3s ease;
        }

        .manage-package.active .dropdown-arrow {
            transform: rotate(180deg);
        }

        .dropdown {
            display: none;
            background-color: var(--sidebar-hover);
            padding: 10px 0;
            flex-direction: column;
            position: relative;
        }

        .dropdown li {
            padding: 8px 20px;
        }

        .dropdown li a {
            color: var(--sidebar-icon);
            text-decoration: none;
            font-size: 0.9rem;
        }

        .dropdown li:hover a {
            color: var(--sidebar-text);
        }

        .dropdown-active {
            display: flex;
        }

        #interface {
            flex: 1;
            transition: all 0.3s ease;
        }

        #interface.expanded {
            margin-left: -220px;
        }

        .navigation {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: var(--header-bg);
            padding: 43px 59px;
            color: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .navigation .n1 {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        #menu-btn {
            font-size: 1.2rem;
            cursor: pointer;
            color: white;
            display: none;
        }

        .profile {
            position: relative;
            display: flex;
            align-items: center;
            gap: 30px;
            margin-right: 16px;
        }

        .notification {
            position: relative;
            cursor: pointer;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--danger-color);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-dropdown {
            display: none;
            position: absolute;
            top: 40px;
            right: 0;
            background-color: white;
            width: 350px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            z-index: 20;
            max-height: 400px;
            overflow-y: auto;
        }

        .notification-header {
            padding: 15px;
            border-bottom: 1px solid #E5E7EB;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notification-header h4 {
            margin: 0;
            font-size: 1rem;
            color: #1F2937;
        }

        .view-all {
            font-size: 0.8rem;
            color: var(--primary-color);
            text-decoration: none;
        }

        .notification-items {
            padding: 0;
        }

        .notification-item {
            display: flex;
            padding: 12px 15px;
            border-bottom: 1px solid #E5E7EB;
            transition: background-color 0.2s;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-item:hover {
            background-color: #F9FAFB;
        }

        .notification-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #E5E7EB;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            color: #6B7280;
            flex-shrink: 0;
        }

        .notification-details {
            flex: 1;
        }

        .notification-title {
            font-size: 0.9rem;
            color: #1F2937;
            margin-bottom: 3px;
        }

        .notification-time {
            font-size: 0.8rem;
            color: #6B7280;
        }

        #profileDropdown {
            display: none;
            position: absolute;
            top: 40px;
            right: 0;
            background-color: var(--sidebar-hover);
            width: 180px;
            border-radius: 5px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            z-index: 10;
        }

        #profileDropdown li {
            list-style: none;
            padding: 10px 15px;
            transition: background 0.3s ease;
        }

        #profileDropdown li:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        #profileDropdown li a {
            color: var(--sidebar-text);
            text-decoration: none;
            display: block;
            font-size: 0.9rem;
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

            th,
            td {
                padding: 12px 15px;
                font-size: 14px;
            }
        }

        @media (max-width:1440px) {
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

            .sidebar-menu a i,
            span {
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

            .sidebar-menu a i,
            span {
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

            .event-content form {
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

            .sidebar-menu a i,
            span {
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

            .event-content form {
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

            th,
            td {
                padding: 6px 8px;
                font-size: 12px;
            }

            .event-content form {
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

            .sidebar-menu a i,
            span {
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

            .event-content form {
                width: 914px;
            }
        }
    </style>
</head>

<body>
<section id="menu">
    <div class="logo">
        <img src="./images/Logo.png" alt="Admin Logo">  
    </div>
    <div class="items">
        <li><i class="fa-solid fa-table-columns" style="display: block; top: 25px; position: relative; right: 14px;"></i><a href="http://localhost/Internship/adminDashboard.php"><span>Dashboard</span></a></li>
    
        <li class="manage-package"><i class="fa-solid fa-box" style="display: block; top: 25px; position: relative; right: 14px;"></i><a href="#"><span>Manage Events</span></a>
            <i class="fa-solid fa-chevron-down dropdown-arrow" style="padding-right: 10px; display: block; bottom: 17px; position: relative; right: 40px;"></i>
            <ul class="dropdown">
                <li><a href="http://localhost/Internship/create.php"><i class="fa-solid fa-plus"></i> Create Events</a></li>
                <li><a href="http://localhost/Internship/update.php"><i class="fa-solid fa-list"></i> Update Events</a></li>
            </ul>
        </li>
        <li><i class="fa-solid fa-users" style="display: block; top: 25px; position: relative; right: 14px;"></i><a href="http://localhost/Internship/manageUser.php"><span>Manage Users</span></a></li>
        
        <li class="active"><i class="fa-solid fa-calendar" style="display: block; top: 25px; position: relative; right: 14px;"></i><a href="http://localhost/Internship/manageBooking.php"><span>Manage Bookings</span></a></li>
        
        <li><i class="fa-solid fa-envelope" style="display: block; top: 25px; position: relative; right: 14px;"></i><a href="http://localhost/Internship/manageEnquiry.php"><span>Manage Enquiries</span></a></li>
        
        <li><i class="fa-solid fa-exclamation-circle" style="display: block; top: 25px; position: relative; right: 14px;"></i><a href="http://localhost/Internship/manageIssues.php"><span>Manage Issues</span></a></li>
        
        <li><i class="fa-solid fa-file" style="display: block; top: 25px; position: relative; right: 14px;"></i><a href="#"><span>Manage Pages</span></a></li>
    </div>
   </section>

   <section id="interface">
   <div class="navigation">
            <div class="n1">
                <div id="menu-btn">
                    <i class="fas fa-bars"></i>
                </div>
                <h2>Welcome <?php echo htmlspecialchars($admin['UserName']); ?></h2>
            </div>
            <div class="profile">
                <div class="notification">
                    <i class="far fa-bell" id="notificationIcon" style="font-size: 1.5rem;"></i>
                    
                </div>
                <i class="fa-regular fa-circle-user" id="profileIcon" style="font-size: 1.8rem;"></i>
                <ul id="profileDropdown">
                    <li><a href="#"><i class="fa-solid fa-key"></i> Change Password</a></li>
                    <li><a href="aLogout.php"><i class="fa-solid fa-right-from-bracket"></i> Log Out</a></li>
                </ul>
            </div>
        </div>


        
            <div class="event-container">
                <!-- Event Header -->
                <div class="event-header">
                    <h1><i class="fas fa-calendar-alt"></i> Page Management</h1>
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

                <!-- Tabs Navigation -->
                <div class="event-card">
                    <div style="display: flex; border-bottom: 1px solid #eee; margin-bottom: 20px;">
                        <button class="btn btn-primary" onclick="showTab('create-event')"
                            style="border-radius: 6px 6px 0 0; margin-right: 5px;">
                            <i class="fas fa-plus"></i> New Pages
                        </button>
                        <button class="btn btn-primary" onclick="showTab('manage-events')"
                            style="border-radius: 6px 6px 0 0;">
                            <i class="fas fa-list"></i> Existing Pages
                        </button>
                    </div>

                    <!-- Create Event Form -->
                    <div id="create-event" class="event-content active">
                        <form method="POST" enctype="multipart/form-data">
                            <select id="pageSelector" onchange="loadPage()">
                                <option value="">Select a Page</option>
                                <?php
                                $sql = "SELECT slug, title FROM pages";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<option value='" . $row['slug'] . "'>" . $row['title'] . "</option>";
                                    }
                                } else {
                                    echo "<option>No Pages Found</option>";
                                }
                                ?>
                            </select>

                            <br><br>

                            <iframe id="pageFrame" src="" width="100%" height="500px"
                                style="border:1px solid black;"></iframe>

                            <div class="form-group" style="margin-top: 20px;">
                                <label>
                                    <input type="checkbox" name="show_in_nav" value="1" checked>
                                    Show this page in navigation menu
                                </label>
                            </div>

                            <div class="form-actions">
                                <input type="hidden" name="slug" id="selected_page_slug">
                                <button type="submit" name="save_page" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save Page
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Manage Events Section -->
                    <div id="manage-events" class="event-content">
                        <div style="overflow-x: auto;">
                            <table class="event-list">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>URL</th>
                                        <th>Show in Nav</th>
                                        <th>Created_at</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($res->num_rows > 0) {
                                        while ($row = $res->fetch_assoc()) {
                                            echo "<tr>
                <td>{$row["page_id"]}</td>
                <td>{$row["title"]}</td>
                <td>{$row["slug"]}</td>
                <td>" . ($row["show_in_nav"] ? "Yes" : "No") . "</td>
                <td>{$row["created_at"]}</td>
                <td style='display: flex; gap: 10px;'>
                    <button class='view-btn' 
                        data-page-id='{$row["page_id"]}'
                        data-title='" . htmlspecialchars($row["title"], ENT_QUOTES) . "'
                        data-slug='" . htmlspecialchars($row["slug"], ENT_QUOTES) . "'
                        data-content='" . htmlspecialchars($row["content"], ENT_QUOTES) . "'
                        data-meta-title='" . htmlspecialchars($row["meta_title"] ?? '', ENT_QUOTES) . "'
                        data-meta-desc='" . htmlspecialchars($row["meta_description"] ?? '', ENT_QUOTES) . "'
                        data-show-in-nav='" . ($row["show_in_nav"] ?? 0) . "'
                        onclick='openPageModal(this)'>Edit</button>
                    
                    <form method='post' style='display:inline;'>
                        <input type='hidden' name='page_id' value='{$row["page_id"]}'>
                        <input type='hidden' name='remove_from_nav' value='1'>
                        <button type='submit' class='delete-btn' onclick='return confirm(\"Remove this page from navigation?\")' name='action' value='delete'>Delete</button>
                    </form>
                </td>
            </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6'>No Pages Found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Page Modal -->
    <div class="modal" id="pageModal">
        <div class="modal-content" style="width: 80%; max-width: 800px;">
            <span class="close" onclick="closeModal()">&times;</span>
            <form method="POST" id="pageForm">
                <h2>Edit Page</h2>
                <input type="hidden" name="page_id" id="modal_page_id">

                <div class="form-row">
                    <div class="form-group">
                        <label for="modal_title">Page Title</label>
                        <input type="text" name="title" id="modal_title" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="modal_slug">Page URL</label>
                        <input type="text" name="slug" id="modal_slug" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="modal_content">Content</label>
                    <textarea name="content" id="modal_content" class="form-control textarea-control" rows="10"
                        required></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="modal_meta_title">Meta Title</label>
                        <input type="text" name="meta_title" id="modal_meta_title" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="modal_meta_desc">Meta Description</label>
                        <input type="text" name="meta_description" id="modal_meta_desc" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="show_in_nav" id="modal_show_in_nav" value="1">
                        Show in Navigation Menu
                    </label>
                </div>

                <div class="form-actions" style="margin-top: 20px;">
                    <button type="submit" name="update_page" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Page
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Show the selected tab
        function showTab(tabId) {
            document.querySelectorAll('.event-content').forEach(tab => {
                tab.style.display = 'none';
                tab.classList.remove('active');
            });

            const activeTab = document.getElementById(tabId);
            activeTab.style.display = 'block';
            setTimeout(() => {
                activeTab.classList.add('active');
            }, 10);
        }

        function loadPage() {
            var selectedPage = document.getElementById('pageSelector').value;
            document.getElementById('pageFrame').src = selectedPage;
            document.getElementById('selected_page_slug').value = selectedPage;
        }

        // Function to open modal with page data
        function openPageModal(buttonElement) {
            const modal = document.getElementById("pageModal");

            // Get all data attributes from the clicked button
            const pageId = buttonElement.getAttribute('data-page-id');
            const title = buttonElement.getAttribute('data-title');
            const slug = buttonElement.getAttribute('data-slug');
            const content = buttonElement.getAttribute('data-content');
            const metaTitle = buttonElement.getAttribute('data-meta-title');
            const metaDesc = buttonElement.getAttribute('data-meta-desc');
            const showInNav = buttonElement.getAttribute('data-show-in-nav');

            // Set the values in the modal form
            document.getElementById("modal_page_id").value = pageId;
            document.getElementById("modal_title").value = title;
            document.getElementById("modal_slug").value = slug;
            document.getElementById("modal_content").value = content;
            document.getElementById("modal_meta_title").value = metaTitle;
            document.getElementById("modal_meta_desc").value = metaDesc;
            document.getElementById("modal_show_in_nav").checked = showInNav === '1';

            // Show the modal
            modal.style.display = "block";
        }

        // Function to close modal
        function closeModal() {
            document.getElementById("pageModal").style.display = "none";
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

        // Initialize the page with the first tab active
        document.addEventListener('DOMContentLoaded', function () {
            showTab('create-event');
        });
    </script>
</body>

</html>