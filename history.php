<?php
include 'session.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete_btn') {
    if (isset($_POST['user_id'])) {
        $booking_id = $_POST['user_id']; // Note: This should probably be renamed to booking_id for clarity
        $user_id = $_SESSION['user_id']; // Assuming you have user_id in session
        
        // First verify the booking belongs to the logged-in user
        $verify_sql = "SELECT * FROM booking WHERE booking_id = $booking_id AND user_id = $user_id";
        $verify_result = $conn->query($verify_sql);
        
        if ($verify_result->num_rows > 0) {
            // Update the status to 'Cancelled' instead of deleting
            $update_sql = "UPDATE booking SET status = 'Cancelled' WHERE booking_id = $booking_id";
            
            if ($conn->query($update_sql) === TRUE) {
                echo "<script>alert('Booking cancelled successfully');</script>";
                // Refresh the page to show updated status
                echo "<script>window.location.href='history.php';</script>";
            } else {
                echo "<script>alert('Error cancelling booking: " . $conn->error . "');</script>";
            }
        } else {
            echo "<script>alert('You can only cancel your own bookings');</script>";
        }
    }
}
$sql="SELECT * FROM booking WHERE user_id = {$_SESSION['user_id']} ORDER BY booking_date DESC";
$result=$conn->query($sql);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            padding: 0;
            margin: 0;
        }

        body {
            overflow-x: hidden;
            position: relative;

        }

        header {
            width: 100%;
            top: 0;
            background-color: dodgerblue;
        }

        #main_logo {
            height: 72px;
            margin-top: 1px;
            margin-left: 47px;
        }

        .nav {
            height: 74px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 52px;
            float: right;
            font-size: 18px;
            margin-top: -76px;
            margin-right: 241px;
        }

        .nav-list {
            list-style-type: none;

        }

        a {
            color: black;
            text-decoration: none;
        }

        .hyperlink:hover {
            color: rgb(0, 30, 255);
            font-size: 19px;
        }

        .gap {
            width: 100%;
            height: 40px;
            background-color: lightblue;
        }

        .info {
            width: 100%;
            height: 195px;
            background-color: dodgerblue;
        }

        
        .buttons {
            width: 20%;
            float: inline-end;
            position: relative;
            top: 21px;
    right: 378px;
        }

        .buttons button {
            height: 39px;
            width: 113px;
            font-size: 15px;
            border-radius: 12px;
            border-width: 0;
            background-color: #95bce2;
        }
        .navbar {
            width: 100%;
            height: 51px;
            display: flex;
            position: relative;
    left: -27px;
        }

        .navbar ul {
            display: flex;
            gap: 34px;
            list-style-type: none;
            font-size: larger;
            align-items: center;
            position: relative;
            left: 480px;
        }

        .navbar li:hover {
            text-decoration: underline;
            text-decoration-color: blue;
        }

        .navbar a{
            cursor: pointer;
        }
        .info h1{
            width: 36%;
    position: relative;
    left: 484px;
    top: 63px;
    font-size: xxx-large;
    letter-spacing: 6px;
        }

        .info p{
            width: 25%;
    font-size: 21px;
    position: relative;
    top: 66px;
    left: 542px;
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

        @media (max-width:768px){
            body{
                width: 1120px;
            }
            .info h1,p{
                left: 304px
            }
            .info .buttons{
                display: flex;
        gap: 12px;
        right: 242px;
            }
            .navbar{
                position: relative;
                right: 224px;
            }

        }

        @media (max-width:1024px){
            body{
                width: 1120px;
            }
            .navbar{
                position: relative;
                right: 229px;
            }
            .info h1,p{
                left: 287px;
            }
            .info .buttons{
                display: flex;
                gap: 12px;
                right: 251px;
            }
        }

        @media (max-width:1440px){
            .info h1,p{

            }
            .navbar{
                position: relative;
                right: 114px;
            }
            .info .buttons{
                right: 409px;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="logo"><img id="main_logo" src="images/logo-removebg-preview (1).png" alt></div>
        <ul class="nav">
            <li class="nav-list"><a class="hyperlink" href="http://localhost/internship_project/home.php">Home</a></li>
            <li class="nav-list"><a class="hyperlink" href="http://localhost/internship_project/about.php">About</a>
            </li>
            <li class="nav-list"><a class="hyperlink" href="http://localhost/internship_project/events.php">Events</a>
            </li>
            <?php if (isset($_SESSION['user'])): ?>
                <!-- Show User link when session is active -->

                <li class="nav-list"><a class="hyperlink" href="profile.php">User</a></li>
                <li class="nav-list"><a class="hyperlink" href="logout.php">Logout</a></li>
            <?php else: ?>
                <!-- Show Signin link when no session -->

                <li class="nav-list"><a class="hyperlink" href="signup.php">Signup/Signin</a></li>
            <?php endif; ?>
            <li class="nav-list"><a class="hyperlink" href="http://localhost/internship_project/admin.php">Admin</a>
            </li>
            <?php
    // Display only pages marked for navigation
    $nav_pages = $conn->query("SELECT title, slug FROM pages WHERE show_in_nav = 1 ORDER BY title");
while ($page = $nav_pages->fetch_assoc()) {
    echo '<li class="nav-list"><a href="'.$page['slug'].'">'.$page['title'].'</a></li>';
}
    ?>
        </ul>
    </header>
    <div class="gap"></div>
    <div class="info">
        <h1><?php echo htmlspecialchars($_SESSION['username']); ?></h1>
        <p><?php echo $_SESSION['email']; ?></p>
        <div class="buttons">
            <button><a href="http://localhost/internship_project/edit_info.php">EDIT PROFILE</a></button>
            <button><a href="http://localhost/internship_project/logout.php">LOG OUT</a></button>
        </div>
    </div>
    <div class="navbar">
        <ul>
            <li><a href="http://localhost/internship_project/profile.php">PROFILE</a></li>
            <li><a href="http://localhost/internship_project/edit_info.php">EDIT INFO</a></li>
            <li><a href="http://localhost/internship_project/change_pass.php">CHANGE PASSWORD</a></li>
            <li><a href="http://localhost/internship_project/history.php">HISTORY</a></li>
            <li><a href="http://localhost/internship_project/issues.php">ISSUES</a></li>
        </ul>
    </div>
    <div class="content">
        <div class="table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Booking ID</th>
                        <th>Event Name</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Booking Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row["booking_id"]}</td>
                                    <td>#BN{$row["booking_id"]}</td>
                                    <td>{$row["event_name"]}</td>
                                    <td>{$row['date_from']}</td>
                                    <td>{$row['date_to']}</td>
                                    <td>{$row['comment']}</td>
                                    <td>{$row['status']}</td>
                                    <td>{$row['booking_date']}</td>
                                    <td>";
                            
                            if ($row['status'] == 'Confirmed' || $row['status'] == 'Pending') {
                                echo "<form method='post' onsubmit=\"return confirm('Are you sure you want to cancel this booking?');\">
                                        <input type='hidden' name='user_id' value='{$row['booking_id']}'>
                                        <input type='hidden' name='action' value='delete_btn'>
                                        <button type='submit' class='delete-btn'>Cancel</button>
                                      </form>";
                            } else {
                                echo "<button type='button' class='delete-btn' disabled>{$row['status']}</button>";
                            }
                            
                            echo "</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='9'>No bookings found</td></tr>";
                    }
                    $conn->close();
                    ?>
                </tbody>
            </table>

        </div>
    </div>

</body>

</html>