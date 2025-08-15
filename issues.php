<?php
include 'session.php';
// echo "<pre>";
// print_r($_SESSION);
// echo "</pre>";
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM user_info WHERE user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fname = $_POST['fname'];
    $email = $_POST['email'];
    $type = $_POST['type'];
    $issue = $_POST['issue'];

    // Insert the issue into the database
    $sql = "INSERT INTO issues (id, reported_by, email, issue_type, message) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issss", $id, $fname, $email, $type, $issue);
    if ($stmt->execute()) {
        echo "<script>alert('Issue added successfully!');</script>";
    } else {
        echo "<script>alert('Error adding issue.');</script>";
    }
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
        width: 52%;
        height: 596px;
        position: relative;
        left: 383px;
        background-color: #eae3db;
        border-radius: 12px;
    }



    .issue{
       background-color: white;
       width: 80%;
left: 76px;
position: relative;
top: 34px;
border-radius: 12px;
height: 525px;
    }


    .issue h3{
        font-size: 27px;
        margin-left: 210px;
    }



    .issue form{
        margin-top: 18px;
font-size: 16px;
position: relative;
top: 33px;
left: 46px;
width: 581px;
    }



    .issue form input{
        width: 93%;
height: 31px;
margin-top: 11px;

    }


    .issue button{
        width: 93px;
height: 40px;
font-size: 18px;
border-radius: 12px;
border-width: 0.5px;
margin-left: 183px;
background-color: limegreen;
    }

    form textarea{
        width: 540px;
    height: 87px;
    }

    @media (max-width:768px){
        body{
            width: 1120px;
        }
        .navbar{
            position: relative;
            right: 231px;
        }
        .info h1,p{
            left: 19pc;
        }
        .info .buttons{
            display: flex;
        gap: 12px;
        right: 16pc;
        }

        .content{
            left: 17pc;
        }
        .issue{
            left: 58px;
        }   
        .issue form{
            width: 392px;
        }

        form h3{
            position: relative;
        left: -54px;
        }

        form textarea{
            width: 364px;
        }

        form button{
            position: relative;
            left: -27px;
        }
     }

     @media (max-width:1024px){
        body{
            width: 1120px;
        }
        .navbar{
            position: relative;
            right: 233px;
        }
        .content{
            left: 268px;
        }
        .info h1,p{
            left: 282px;
        }
        .info .buttons{
            display: flex;
        gap: 12px;
        right: 276px;
        }
        .issue{
            left: 58px;
        }
        .issue form{
            width: 394px;
        }
        form h3{
            position: relative;
            right: 53px;
        }
        form textarea{
            width: 368px;
        }
        form button{
            position: relative;
        right: 42px;
        }
     }

     @media (max-width:1440px){
        .info h1,p{
            left: 438px;
        }
        .info .buttons{
            display: flex
;
        gap: 13px;
        right: 405px;
        }
        .navbar{
            position: relative;
            right: 86px;
        }
        .content{
            left: 332px;
        }
        
        .issue form{
            width: 535px;
        }
        
        form textarea{
            width: 501px;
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
    <div class="issue">
        <form action="" method="POST">
        <h3>Issue</h3><br>
                <input type="hidden" name="id" value="1">
                <label for="fname">Name:</label><br>
                <input type="text" name="fname" value="<?php echo htmlspecialchars($_SESSION['user']);?>" required><br><br>
                <label for="email">Email:</label><br>
                <input type="email" name="email" value="<?php echo htmlspecialchars($_SESSION['email']);?>" required><br><br>
                <label for="type">Issue Type:</label><br>
                <input type="text" name="type" required><br><br>
                Issues:
                <textarea name="issue" rows="5" cols="60"></textarea><br><br>
                <button type="submit">Add</button>
        </form>
    </div>
</div>
</body>

</html>