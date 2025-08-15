<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = mysqli_real_escape_string($conn, $_POST["username"]); // Prevent SQL injection
    $password = $_POST["password"];

    $sql = "SELECT * FROM admin WHERE username=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($result);

    if ($admin && password_verify($password, $admin["password"])) {
        header("Location: dashboard.php");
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
    <title>Admin</title>
    <style>
        * {
            padding: 0;
            margin: 0;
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

        body {
            overflow-x: hidden;
            position: relative;
            background-color: #54839f;
        }

        .container {
            top: 175px;
            width: 409px;
            height: 409px;
            text-align: center;
            position: relative;
            left: 565px;
        }

        .container .info {
            margin-top: 24px;
        }

        .container input {
            width: 361px;
            height: 36px;
            border-radius: 18px;
        }

        .container button {
            width: 312px;
            border-radius: 23px;
            margin-top: 21px;
            height: 41px;
            background-color: rgb(1, 113, 233);
        }

        .container label {
            margin-right: 272px;
            font-size: larger;
            margin-top: 12px;
            position: relative;
            bottom: 7px;
        }

        .container a {
            text-decoration: none;
            font-size: larger;
        }

        @media(max-width:320px) {
            body {
                width: 320px;
            }

            .nav {
                gap: 52px;
                float: right;
                position: relative;
                right: 344px;
            }

            .container {
                margin-left: -114px;
            }
        }

        @media (max-width:768px) {
            body {
                width: 975px;
            }

            .nav {
                gap: 52px;
                float: right;
                margin-right: 74px;
            }

            .container {
                left: 292px;
            }

        }

        @media (max-width:1024px) {
            body {
                width: 1024px;
            }

            .nav {
                gap: 52px;
                float: right;
                margin-right: 74px;
            }

            .container {
                left: 298px;
            }

        }

        @media (max-width:1440px) {
            body {
                width: 1440px;
            }

            .nav {
                gap: 52px;
                float: right;
                margin-right: 74px;
            }

            .container {
                left: 527px;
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
    <div class="container">
        <svg style="width: 91px;" xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
            <path fill="#ffffff"
                d="M399 384.2C376.9 345.8 335.4 320 288 320l-64 0c-47.4 0-88.9 25.8-111 64.2c35.2 39.2 86.2 63.8 143 63.8s107.8-24.7 143-63.8zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256zm256 16a72 72 0 1 0 0-144 72 72 0 1 0 0 144z" />
        </svg>
        <form method="POST" id="login_form" name="login_form">
            <div class="info">
                <label for="username">Username</label>
                <input type="text" name="username" placeholder="Username:" required>
            </div>
            <div class="info">
                <label for="password">Password</label>
                <input type="password" name="password" placeholder="Password:" required>
            </div>
            <button type="submit">LogIn</button>
        </form>
        <?php if (isset($message)) {
            echo '<p style="color:red;">' . $message . '</p>';
        } ?>
    </div>
    <script>
        document.getElementById("login_form").addEventListener("keydown", function (event) {
            if (event.key === "Enter") {
                event.preventDefault();
                this.submit();
            }
        });
    </script>
</body>

</html>