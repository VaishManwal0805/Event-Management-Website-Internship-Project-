<?php
include 'session.php';
$user_id=$_SESSION['user_id'];
$sql="SELECT * FROM user_info WHERE user_id='$user_id'";
$result=mysqli_query($conn,$sql);
$user=mysqli_fetch_assoc($result);
if ($user && isset($user['name'])) {
    $full_name = $user['name'];
    $nameParts = explode(' ', $full_name, 2);
    $_SESSION["first_name"] = $nameParts[0];
    $_SESSION["last_name"] = isset($nameParts[1]) ? $nameParts[1] : '';
}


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
        .content {
            width: 56%;
            height: 425px;
            position: relative;
            left: 331px;
            background-color: #eae3db;
            border-radius: 12px;
            top: 14px;
        }

        .account{
           background-color: white;
           width: 91%;
    left: 37px;
    position: relative;
    top: 34px;
    border-radius: 12px;
    height: 351px;
        }

        .account h4{
            font-size: 18px;
            margin-left: 53px;
        }
        .account form input{
            width: 67%;
    height: 31px;
    margin-top: 11px;
    margin-left: 53px;
    border-radius: 12px;
    border-width: 0.5px;
        }

        .account .name{
            width: 30%;
        }

        .account form{
            position: relative;
    top: 29px;
    left: 23px;
        }

        .address{
           background-color: white;
           width: 91%;
    left: 37px;
    position: relative;
    top: 57px;
    border-radius: 12px;
    height: 433px;
        }

        .address h4{
            font-size: 18px;
            margin-left: 53px;
        }
        .address form input{
            width: 67%;
    height: 31px;
    margin-top: 11px;
    margin-left: 53px;
    border-radius: 12px;
    border-width: 0.5px;
        }

        .address form{
            position: relative;
    top: 29px;
    left: 23px;
        }

        .content button{
            width: 120px;
    margin-top: 47px;
    margin-left: 296px;
    height: 36px;
    font-size: 20px;
    border-radius: 12px;
    border-width: 0.5px;
    background-color: limegreen;
        }

        @media (max-width: 768px) {
            body{
                width: 1120px;
            }
            .info h1,p{
                left: 287px;
            }

            .info .buttons{
                display: flex;
                gap: 7px;
                margin-right: 25px;
            }

            .navbar {
                position: relative;
                left: -231px;
            }

            .content{
                position: relative;
                left: 249px;
            }

            .account{
                position: relative;
                left: 30px;
            }
        }

        @media (max-width: 1024px){
            body{
                width: 1120px;
            }

            .info h1,p{
                left: 287px;
            }

            .navbar{
                position: relative;
                left: -231px;
            }
            .info .buttons{
                display: flex;
                gap: 7px;
                margin-right: 25px;
            }

            .content{
                position: relative;
                left: 249px;
            }

            .account{
                position: relative;
                left: 30px;
            }
        }

        /* @media (max-width:1440px){
            .info h1{
                left: 432px;
            }
            .info .buttons{
                margin-right: 126px;
            }
            .navbar{
                position: relative;
                left: -70px;
            }
        } */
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
    <p><?php echo $_SESSION['email'];?></p>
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
    <div class="account">
    <form action="" method="POST">
        <h4>Account Details</h4><br>
        <input type="hidden" name="id" value="1">
        <input class="name" type="text" name="fname" value="<?php echo htmlspecialchars($_SESSION['first_name']); ?>" placeholder="First Name" disabled>
        <input class="name" type="text" name="lname" value="<?php echo htmlspecialchars($_SESSION['last_name']); ?>" placeholder="Last Name" disabled><br><br>
        <input type="text" name="username" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" placeholder="Username" disabled><br><br>
        <input type="tel" maxlength="10" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="Phone Number" disabled><br><br>
        <input type="email" name="email" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" placeholder="Email" disabled>
    </form>
</div>
    </div>
</body>
</html>