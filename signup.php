<?php
session_start();
include "db.php"; // Ensure this file contains the correct database connection code

$message = "";

// Set session duration (4 days in seconds)
$session_duration = 4 * 24 * 60 * 60; // 4 days

// Check if the user is logged in and if the session has expired
if (isset($_SESSION['user_id'])) {
    // Check if the session has expired
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $session_duration) {
        // Session has expired
        session_unset(); // Unset all session variables
        session_destroy(); // Destroy the session
        header("Location: signup.php"); // Redirect to signup page
        exit();
    }
    // Update last activity time
    $_SESSION['last_activity'] = time();
}

// Handle Sign Up
if (isset($_POST["signup"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $nameParts = explode(' ', $name, 2);
    $firstName = $nameParts[0];
    $lastName = isset($nameParts[1]) ? $nameParts[1] : '';

    $check_email = "SELECT * FROM user_info WHERE email='$email'";
    $result = mysqli_query($conn, $check_email);

    if (mysqli_num_rows($result) > 0) {
        $message = "Email already registered!";
    } else {
        $sql = "INSERT INTO user_info (name, email, password,phone,username) VALUES ('$name', '$email', '$password','$phone','$username')";
        if (mysqli_query($conn, $sql)) {
            $user_id = mysqli_insert_id($conn);
            $_SESSION['user_id'] = $user_id;
            $_SESSION["user"] = $name;
            $_SESSION["username"] = $username;
            $_SESSION["phone"] = $phone;// Assuming username is the same as name
            $_SESSION["email"] = $email;
            $_SESSION["first_name"] = $firstName;
            $_SESSION["last_name"] = $lastName;
            $_SESSION['last_activity'] = time(); // Set last activity time
            header("Location: profile.php");
            exit();
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}

// Handle Sign In
if (isset($_POST["signin"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM user_info WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["user_id"]; // Use the correct column name for user ID
        $_SESSION["user"] = $user["name"];
        $_SESSION["email"] = $user["email"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["phone"] = $user["phone"];
        $name = $user["name"];

        // Split full name into first and last names
        $nameParts = explode(' ', $name, 2);
        $_SESSION["first_name"] = $nameParts[0];
        $_SESSION["last_name"] = isset($nameParts[1]) ? $nameParts[1] : '';
        $_SESSION['last_activity'] = time(); // Set last activity time
        setcookie("user_id", $user["id"], time() + (4 * 24 * 60 * 60), "/");
        header("Location: profile.php");
        exit();
    } else {
        $message = "Invalid credentials!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup/SignIn</title>
    <style>
        /* Your existing CSS styles */
        * {
            padding: 0;
            margin: 0;
        }

        body {
            overflow-x: hidden;
            position: relative;
            overflow-y: hidden;
        }

        header {
            width: 1537px;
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

        .image {
            height: 654px;
            ;
        }

        .container {
            width: 350px;
            background: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            text-align: center;
            position: relative;
            left: 38%;
            bottom: 573px;
            opacity: 0.9;
        }

        h2 {
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        label {
            display: block;
            font-size: 14px;
        }

        input {
            width: 95%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #2a6d9b;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #1d35d1;
        }

        .toggle-link {
            margin-top: 10px;
            display: block;
            color: #007bff;
            cursor: pointer;
        }

        .error-message {
            color: red;
            margin-bottom: 15px;
        }


        @media(max-width:500px) {
            body {
                overflow-x: hidden;
                width: 484px;
            }

            header {
                width: 100%;
                height: auto;
                padding: 10px 0;
            }

            #main_logo {
                height: 50px;
                margin: 0 auto;
                display: block;
                float: none;
            }

            .nav {
                float: none;
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
                margin: 10px 0;
                font-size: 14px;
            }


            .image img {
                width: 100%;
                height: auto;
                max-height: 900px;
            }

            .container {
                width: 73%;
                margin: -200px auto 20px;
                left: -128px;
                padding: 20px;
            }

            input {
                width: 93%;
                padding: 10px;
            }

            button {
                font-size: 14px;
            }

            .toggle-link {
                font-size: 14px;
            }
        }

        @media (max-width: 768px) {
            body{

            }

            header {
                width: 150%;
                height: auto;
                padding: 10px 0;
            }

            #main_logo {
                height: 50px;
                margin: 0 auto;
                display: block;
                float: none;
            }

            .nav {
                float: none;
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
                margin: 10px 0;
                font-size: 14px;
            }

            .nav-list {
                margin: 0 5px;
            }

            .image img {
                width: 150%;
                height: auto;
                max-height: 130vh;
                object-fit: cover;
            }

            .container {
                position: relative;
                left: 139px;
            }

            input {
                padding: 10px;
                font-size: 15px;
            }

            button {
                padding: 10px;
                font-size: 16px;
            }

            .toggle-link {
                font-size: 15px;
                margin-top: 15px;
            }


            .error-message {
                font-size: 15px;
                margin-bottom: 20px;
            }
        }

        @media (max-width: 320px) {
            body {
                width: 498px;
            }

            header {
                width: 100%;
                height: auto;
                padding: 10px 0;
            }

            #main_logo {
                height: 50px;
                margin: 0 auto;
                display: block;
                float: none;
            }

            .nav {
                float: none;
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
                margin: 10px 0;
                font-size: 14px;
            }

            .nav-list {
                margin: 0 5px;
            }

            .image {
                height: auto;
            }

            .image img {
                width: 100%;
                height: auto;
                max-height: 130vh;
                object-fit: cover;
            }

            .container {
                width: 90%;
                max-width: 300px;
                position: relative;
                left: -94px;
                margin: -150px auto 0;
                padding: 15px;
                bottom: 566px;
                opacity: 0.95;
            }

            input {
                padding: 8px;
                font-size: 14px;
            }

            button {
                padding: 8px;
                font-size: 14px;
            }

            .toggle-link {
                font-size: 14px;
            }
        }

        @media(max-width:1024px) {
            .image img {
                height: 887px;
            }

            .container {
                margin-top: -111px;
                margin-left: 180px;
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
                echo '<li class="nav-list"><a href="' . $page['slug'] . '">' . $page['title'] . '</a></li>';
            }
            ?>
        </ul>
    </header>
    <div class="image">
        <img src="images/signup.jpg" width="1536px" height="654px" alt="">
        <div class="container" id="form-container">
            <h2 id="form-title">Sign Up</h2>
            <?php if ($message): ?>
                <div class="error-message"><?php echo $message; ?></div>
            <?php endif; ?>
            <form id="signup-form" method="POST">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="mail" name="email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" maxlength="10" name="phone">
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="pass" name="password" required>
                </div>
                <button type="submit" name="signup">Sign Up</button>
                <p class="toggle-link" onclick="Form()">Already have an account? Sign In</p>
            </form>
            <!-- Sign In form -->
            <form id="signin-form" method="POST" style="display:none;">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" name="signin">Sign In</button>
                <p class="toggle-link" onclick="Form()">Create an Account? Sign Up</p>
            </form>
        </div>
    </div>
    <script>
        function Form() {
            var signupForm = document.getElementById("signup-form");
            var signinForm = document.getElementById("signin-form");
            var formTitle = document.getElementById("form-title");

            if (signupForm.style.display === "none") {
                signupForm.style.display = "block";
                signinForm.style.display = "none";
                formTitle.innerText = "Sign Up";
            } else {
                signupForm.style.display = "none";
                signinForm.style.display = "block";
                formTitle.innerText = "Sign In";
            }
        }
    </script>
</body>

</html>