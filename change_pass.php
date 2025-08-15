<?php
include 'session.php';
if (!isset($_SESSION["user"]) && !isset($_SESSION["user_id"]) && !isset($_SESSION['email']) && !isset($_SESSION['first_name']) && !isset($_SESSION['last_name'])) {

    header("Location: signup_signin.php");

    exit();

}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $user_id = $_SESSION['user_id'];

    $current_password = $_POST['cpass'];

    $new_password = $_POST['npass'];

    $confirm_password = $_POST['rpass'];



    // Fetch the current hashed password from the database

    $stmt = $conn->prepare("SELECT password FROM user_info WHERE user_id = ?");

    $stmt->bind_param("i", $user_id);

    $stmt->execute();

    $result = $stmt->get_result();



    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();



        // Verify current password

        if (password_verify($current_password, $user['password'])) {



            // Check if new and confirm passwords match

            if ($new_password === $confirm_password) {



                // Hash the new password

                $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);



                // Update the password in the database

                $update_stmt = $conn->prepare("UPDATE user_info SET password = ? WHERE user_id = ?");

                $update_stmt->bind_param("si", $new_hashed_password, $user_id);



                if ($update_stmt->execute()) {

                    echo "<script>alert('Password updated successfully!');</script>";

                    header("Location: change_pass.php");  // Redirect back to profile

                } else {

                    echo "Error updating password.";

                }



            } else {

                echo "New password and confirm password do not match.";

            }



        } else {

            echo "Current password is incorrect.";

        }

    } else {

        echo "User not found.";

    }



    $stmt->close();

}
// Replace your current pages query with this:
$sql = "SELECT title, slug FROM pages WHERE show_in_nav = 1 ORDER BY title";
$result = $conn->query($sql);

$conn->close();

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

        .navbar a {
            cursor: pointer;
        }

        .info h1 {
            width: 36%;
            position: relative;
            left: 484px;
            top: 63px;
            font-size: xxx-large;
            letter-spacing: 6px;
        }

        .info p {
            width: 25%;
            font-size: 21px;
            position: relative;
            top: 66px;
            left: 542px;
        }


        .content {
            width: 56%;
            height: 482px;
            position: relative;
            left: 338px;
            background-color: #eae3db;
            border-radius: 12px;
        }



        .password {
            background-color: white;
            width: 91%;
            left: 37px;
            position: relative;
            top: 34px;
            border-radius: 12px;
            height: 400px;
        }


        .password h3 {
            font-size: 27px;
        }



        .password form {
            margin-top: 18px;
            font-size: 16px;
            position: relative;
            top: 33px;
            left: 153px;
        }



        .password form input {
            width: 61%;
            height: 31px;
            margin-top: 11px;
            border-radius: 12px;
            border-width: 0.5px;
        }


        .password button {
            width: 93px;
            height: 40px;
            font-size: 18px;
            border-radius: 12px;
            border-width: 0.5px;
            margin-left: 183px;
            background-color: limegreen;
        }

        @media (max-width: 768px) {
            body {
                width: 1120px
            }

            .navbar {
                position: relative;
                right: 230px;
            }

            .content {
                left: 252px
            }

            .password {
                left: 26px;
                top: 40px;
            }

            .password form {
                left: 109px;
            }

            form h3 {
                margin-left: 65px;
            }

            form button {
                position: relative;
                right: 45px;
            }

            .info h1,
            p {
                left: 278px
            }

            .info .buttons {
                display: flex;
                gap: 13px;
                right: 244px;
            }

        }

        @media (max-width:1024px) {
            body {
                width: 1120px;
            }

            .content {
                left: 261px;
            }

            .navbar {
                position: relative;
                right: 220px;
            }

            .info h1,
            p {
                left: 300px
            }

            .info .buttons {
                display: flex;
                gap: 12px;
                right: 247px;
            }

            .password {
                left: 28px;
                top: 46px;
            }

            .password form {
                left: 104px;
            }

            form h3 {
                margin-left: 66px
            }

            form button {
                position: relative;
                right: 55px;
            }
        }

        @media (max-width:1440px) {
            body {
                width: 1440px;
            }

            .content {
                left: 291px;
            }

            .navbar {
                position: relative;
                right: 100px;
            }

            .info h1,
            p {
                left: 406px
            }

            .info .buttons {
                display: flex;
                gap: 12px;
                right: 401px;
            }

            .password {
                left: 35px;
                top: 43px;
            }

            .password form {
                left: 141px;
            }

            form h3 {
                margin-left: 112px
            }

            form button {
                position: relative;
                right: 18px;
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
            <li class="nav-list"><a class="hyperlink" href="http://localhost/internship_project/admin.php">Admin</a></li>
            <?php
            while ($page = $result->fetch_assoc()) {
                echo '<li class="nav-list"><a href="' . $page['slug'] . '">' . $page['title'] . '</a></li>';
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
            <li><a href="http://localhost/internship_project/user.php">PROFILE</a></li>
            <li><a href="http://localhost/internship_project/edit_info.php">EDIT INFO</a></li>
            <li><a href="http://localhost/internship_project/change_pass.php">CHANGE PASSWORD</a></li>
            <li><a href="http://localhost/internship_project/history.php">HISTORY</a></li>
            <li><a href="http://localhost/internship_project/issues.php">ISSUES</a></li>
        </ul>
    </div>
    <div class="content">
        <div class="password">
            <form action="" method="POST">
                <h3>Change Password</h3><br>
                <label for="cpass">Current Password</label><br>
                <input type="password" name="cpass" required><br><br>
                <label for="npass">New Password</label><br>
                <input type="password" name="npass" required><br><br>
                <label for="rpass">Re-enter Password</label><br>
                <input type="password" name="rpass" required><br><br>
                <button type="submit">Change</button>
            </form>
        </div>
    </div>
</body>

</html>