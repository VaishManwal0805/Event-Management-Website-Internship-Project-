<?php
include 'session.php';

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM user_info WHERE user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Initialize variables
$first_name = '';
$last_name = '';
$phone = '';
$email = '';

if ($user) {
    // Split full name for form display
    if (isset($user['name'])) {
        $nameParts = explode(' ', $user['name'], 2);
        $first_name = $nameParts[0];
        $last_name = isset($nameParts[1]) ? $nameParts[1] : '';
    }
    $phone = $user['phone'] ?? '';
    $email = $user['email'] ?? '';
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Validate and sanitize inputs
    $first_name = trim($_POST['fname']);
    $last_name = trim($_POST['lname']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    // Basic validation
    $errors = [];
    if (empty($first_name)) {
        $errors[] = "First name is required";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    if (!empty($phone) && !preg_match('/^[0-9]{10}$/', $phone)) {
        $errors[] = "Phone number must be 10 digits";
    }

    if (empty($errors)) {
        $full_name = $first_name . ' ' . $last_name;
        
        $sql = "UPDATE user_info SET name=?, phone=?, email=? WHERE user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $full_name, $phone, $email, $user_id);

        if ($stmt->execute()) {
            // Update session variables
            $_SESSION['user'] = $full_name;
            $_SESSION['email'] = $email;
            $_SESSION['phone'] = $phone;
            
            echo "<script>alert('Profile updated successfully');</script>";
            // Refresh the page to show updated data
            echo "<script>window.location.href = window.location.href;</script>";
        } else {
            echo "<script>alert('Error: " . addslashes($stmt->error) . "');</script>";
        }
    } else {
        echo "<script>alert('" . implode("\\n", $errors) . "');</script>";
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

            height: 425px;

            position: relative;

            left: 373px;

            background-color: #eae3db;

            border-radius: 12px;

            top: 14px;

        }



        .account {

            background-color: white;

            width: 80%;

            left: 79px;

            position: relative;

            top: 34px;

            border-radius: 12px;

            height: 351px;

        }



        .account h4 {

            font-size: 18px;

            margin-left: 53px;

        }

        .account form input {

            width: 67%;

            height: 31px;

            margin-top: 11px;

            margin-left: 53px;

            border-radius: 12px;

            border-width: 0.5px;

        }



        .account .name {

            width: 30%;

        }



        .account form {

            position: relative;

            top: 29px;

            left: 23px;

        }



        .address {

            background-color: white;

            width: 91%;

            left: 37px;

            position: relative;

            top: 57px;

            border-radius: 12px;

            height: 433px;

        }



        .address h4 {

            font-size: 18px;

            margin-left: 53px;

        }

        .address form input {

            width: 67%;

            height: 31px;

            margin-top: 11px;

            margin-left: 53px;

            border-radius: 12px;

            border-width: 0.5px;

        }



        .address form {

            position: relative;

            top: 29px;

            left: 23px;

        }



        .content button {

            width: 120px;

            margin-top: 47px;

            margin-left: 236px;

            height: 36px;

            font-size: 20px;

            border-radius: 12px;

            border-width: 0.5px;

            background-color: limegreen;

        }
        @media (max-width:768px){
            body{
                width: 1120px;
            }

            .info h1,p{
                left: 272px;
            }

             .buttons{
                display: flex
;
        gap: 12px;
        right: 265px;
            }

            .navbar{
                position: relative;
                left: -240px;
            }

            .content{
                left: 263px;
            }

            .account{
                left: 54px;
            }
            
        }

        @media(max-width:1024px){
            body{
                width:1120px;
            }
            .navbar{
                position: relative;
                right: 230px;
            }

            .content{
                left: 267px;
            }

            .account{
                left: 58px;
            }

            .info h1,p{
                left: 272px;
            }

            .info .buttons{
                display: flex;
                gap: 12px;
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

            <button><a href="/logout.php">LOG OUT</a></button>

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

                <h4>Please update your account details below</h4><br>

                <input type="hidden" name="id" value="1">

                <input class="name" type="text" name="fname" placeholder="First Name">

                <input class="name" type="text" name="lname" placeholder="Last Name"><br><br>

                <input type="tel" maxlength="10" name="phone" placeholder="Phone Number"><br><br>

                <input type="email" name="email" placeholder="Email">

                <button type="submit">Update</button>

            </form>

        </div>

    </div>

</body>

</html>