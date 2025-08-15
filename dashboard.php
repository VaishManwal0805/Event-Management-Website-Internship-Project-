<?php
session_start(); // Start the session

    include 'db.php';
    // echo "<pre>";
    //     print_r($_SESSION); // Check session variables
    // echo "</pre>";
    $sql="SELECT COUNT(*) AS total_users FROM user_info";
    $res1=$conn->query($sql);
    $enq="SELECT COUNT(*) AS total_enquires FROM enquires;";
    $res2=$conn->query($enq);
    $booking="SELECT COUNT(*) AS total_booking FROM booking;";
    $res3=$conn->query($booking);
    $issue="SELECT COUNT(*) AS total_issues FROM issues;";
    $res4=$conn->query($issue);
    $events="SELECT COUNT(*) AS total_event FROM events";
    $res5=$conn->query($events);
    $pages="SELECT COUNT(*) AS total_pages FROM pages";
    $res6=$conn->query($pages);
    
    if($res1->num_rows>0 && $res2->num_rows>0 && $res3->num_rows>0 && $res4->num_rows>0 && $res5->num_rows>0){
        $row1=$res1->fetch_assoc();
        $row2=$res2->fetch_assoc();
        $row3=$res3->fetch_assoc();
        $row4=$res4->fetch_assoc();
        $row5=$res5->fetch_assoc();
        $row6=$res6->fetch_assoc();
        $total_enquires=$row2['total_enquires'];
        $total_users=$row1['total_users'];
        $total_booking=$row3['total_booking'];
        $total_issue=$row4['total_issues'];
        $total_event=$row5['total_event'];
        $total_pages=$row6['total_pages'];
    }else{
        $total_users=0;
        $total_enquires=0;
        $total_booking=0;
        $total_issue=0;
        $total_event=0;
        $total_pages=0;
    }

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
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;600&display=swap" rel="stylesheet">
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

        /* Dashboard Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            border-top: 4px solid var(--primary);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .stat-card.users {
            border-top-color: var(--success);
        }

        .stat-card.events {
            border-top-color: var(--accent);
        }

        .stat-card.bookings {
            border-top-color: var(--warning);
        }

        .stat-card.revenue {
            border-top-color: var(--danger);
        }

        .stat-card .card-title {
            font-size: 14px;
            color: #777;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-card .card-title i {
            font-size: 20px;
            opacity: 0.7;
        }

        .stat-card .card-value {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-card .card-change {
            font-size: 12px;
            color: #28a745;
        }

        .stat-card .card-change.negative {
            color: var(--danger);
        }

        /* Charts Section */
        .charts-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        @media (max-width: 1024px) {
            .charts-section {
                grid-template-columns: 1fr;
            }
        }

        .chart-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .chart-header h3 {
            font-size: 18px;
            font-weight: 600;
        }

        .chart-actions select {
            padding: 8px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            outline: none;
            background: white;
        }

        .chart-placeholder {
            height: 300px;
            background: #f9f9f9;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 14px;
        }

        /* Recent Activity */
        .recent-activity {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .activity-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .activity-header h3 {
            font-size: 18px;
            font-weight: 600;
        }

        .activity-list {
            list-style: none;
        }

        .activity-item {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-weight: 500;
            margin-bottom: 5px;
        }

        .activity-time {
            font-size: 12px;
            color: #777;
        }

        .activity-amount {
            font-weight: 600;
            color: var(--primary);
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
                overflow: hidden;
            }
            .sidebar-header h3, 
            .sidebar-header p,
            .menu-title,
            .menu-item span {
                display: none;
            }
            .menu-item {
                justify-content: center;
                padding: 15px 0;
            }
            .menu-item i {
                margin-right: 0;
                font-size: 20px;
            }
            .main-content {
                margin-left: 80px;
            }
        }

        @media (max-width: 768px) {
            .stats-cards {
                grid-template-columns: 1fr 1fr;
            }
            .top-bar {
                flex-direction: column;
                gap: 15px;
            }
            .search-bar {
                width: 100%;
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
        display: block;
        overflow-x: auto;
        white-space: nowrap;
    }

    .table tr{

    }
    
    button.view-btn, 
    button.delete-btn {
        padding: 6px 12px;
        font-size: 13px;
    }
}

        }

        @media (max-width: 576px) {
            .stats-cards {
                grid-template-columns: 1fr;
            }
            .sidebar {
                width: 0;
                position: fixed;
                z-index: 1000;
                height: 100%;
            }
            .sidebar.active {
                width: 250px;
            }
            .main-content {
                margin-left: 0;
            }
            .menu-toggle {
                display: block !important;
            }
        }

        /* Toggle button for mobile */
        .menu-toggle {
            font-size: 24px;
            cursor: pointer;
            color: var(--dark);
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
                <a href="dashboard.php" class="menu-item active">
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
            
            <!-- Stats Cards -->
            <div class="stats-cards">
                <div class="stat-card users">
                    <div class="card-title">
                        <span>Total Users</span>
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="card-value"><?php echo $total_users ?></div>
                    <div class="card-change">
                        <i class="fas fa-arrow-up"></i> 12% from last month
                    </div>
                </div>
                
                <div class="stat-card events">
                    <div class="card-title">
                        <span>Total Events</span>
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="card-value"><?php echo $total_event ?></div>
                    <div class="card-change">
                        <i class="fas fa-arrow-up"></i> 5% from last month
                    </div>
                </div>
                
                <div class="stat-card bookings">
                    <div class="card-title">
                        <span>Total Bookings</span>
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <div class="card-value"><?php echo $total_booking; ?></div>
                    <div class="card-change">
                        <i class="fas fa-arrow-up"></i> 8% from last month
                    </div>
                </div>

                <div class="stat-card bookings">
                    <div class="card-title">
                        <span>Total Enquires</span>
                        <i class="fa-solid fa-file-pen" style="color: #4e4f51;"></i>
                    </div>
                    <div class="card-value"><?php echo $total_enquires; ?></div>
                    <div class="card-change">
                        <i class="fas fa-arrow-up"></i> 8% from last month
                    </div>
                </div>

                <div class="stat-card bookings">
                    <div class="card-title">
                        <span>Total Issues</span>
                        <i class="fa-solid fa-circle-exclamation" style="color: #4e4f51;"></i>
                    </div>
                    <div class="card-value"><?php echo $total_issue; ?></div>
                    <div class="card-change">
                        <i class="fas fa-arrow-up"></i> 8% from last month
                    </div>
                </div>

                <div class="stat-card bookings">
                    <div class="card-title">
                        <span>Total Pages</span>
                        <i class="fa-regular fa-file-lines" style="color: #4e4f51"></i>
                    </div>
                    <div class="card-value"><?php echo $total_pages; ?></div>
                    <div class="card-change">
                        <i class="fas fa-arrow-up"></i> 8% from last month
                    </div>
                </div>
            </div>
            
            <!-- Charts Section -->
            <div class="charts-section">
                <div class="chart-card">
                    <div class="chart-header">
                        <h3>Bookings Overview</h3>
                        <div class="chart-actions">
                            <select>
                                <option>Last 7 Days</option>
                                <option>Last Month</option>
                                <option>Last Year</option>
                            </select>
                        </div>
                    </div>
                    <div class="chart-placeholder">
                        [Booking Trends Chart Would Appear Here]
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity -->
            
           
        </div>
    </div>

    <script>
        // Toggle sidebar on mobile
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

        // In a real implementation, you would add:
        // - Chart.js initialization for the charts
        // - AJAX calls to fetch real data
        // - More interactive elements
        
        // Example for chart initialization (would need Chart.js library):
        /*
        const bookingChart = new Chart(document.getElementById('bookingChart'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Bookings',
                    data: [12, 19, 3, 5, 2, 3],
                    backgroundColor: 'rgba(67, 97, 238, 0.2)',
                    borderColor: 'rgba(67, 97, 238, 1)',
                    borderWidth: 2,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });
        */
    </script>
</body>
</html> 
