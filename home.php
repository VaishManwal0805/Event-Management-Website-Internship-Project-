<?php
session_start();
include "db.php"; // Ensure this file contains the correct database connection code

// Store the events in an array to avoid multiple fetches
$sql = "SELECT * FROM events";
$result = $conn->query($sql);
$events = [];
while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,100,0,0&icon_names=settings" />
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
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

        .image {
            height: 648px;
        }

        .head {
            position: relative;
            bottom: 497px;
            font-size: 42px;
            color: #9d0505;
            left: 36px;
            text-align: center;
        }

        .upcoming {
            font-size: 45px;
            text-align: center;
            position: relative;
            top: 169px;
        }

        .description {
            height: 914px;
            opacity: 0.8px;
        }

        .container {
            height: 743px;
            width: 63%;
            position: relative;
            left: 287px;
            display: block;
            top: 96px;
            border-radius: 15px;
            display: flex;
        }

        .events {
            width: 100%;
            height: 623px;
        }

        .festiv {
            margin-left: 29px;
            margin-top: 21px;
            display: flex;
            justify-content: space-between;
        }

        .buttons {
            margin-right: 26px;
        }

        .buttons button {
            width: 104px;
            height: 38px;
            font-size: 19px;
            border-radius: 20px;
            background-color: red;
            margin-right: 48px;
        }

        .detail {
            background-color: rgb(89, 89, 226);
            border-radius: 12px;
            width: 54px;
            height: 23px;
        }

        .more {
            background-color: rgb(57, 222, 57);
            border-radius: 12px;
        }

        hr {
            width: 92%;
            margin-left: 30px;
        }

        .service {
            width: 100%;
            height: 802px;
            position: relative;
            top: 197px;
        }

        .heading {
            width: 50%;
            position: relative;
            left: 437px;
            top: 116px;
        }

        .cards {
            width: 100%;
            height: 439px;
            position: relative;
            top: 207px;
            display: flex;
            justify-content: space-around;
        }

        .card {
            width: 332px;
            height: 376px;
            background-color: rgb(226, 220, 220);
            border-radius: 20px;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
        }

        .icon-content {
            margin-top: 28px;
            padding: 12px 12px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .modal-content {
            background-color: rgb(231, 222, 222);
            margin: 12% auto;
            padding: 44px;
            border: 1px solid #888;
            width: 300px;
            border-radius: 8px;
            text-align: center;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: black;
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

        .submitbtn {
            width: 100%;
            padding: 10px;
            background: #2a6d9b;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .submitbtn:hover {
            background: #1d35d1;
        }

        .toggle-link {
            margin-top: 10px;
            display: block;
            color: #007bff;
            cursor: pointer;
        }

        #book-now {
            background-color: #4169E1;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }

        .service svg {
            width: 90px;
            margin-left: 112px;
            margin-top: 21px;
        }

        #book-now:hover {
            background-color: #3A5FCD;
        }

        .content form {
            position: relative;
            left: 712px;
            bottom: 32px;
            width: 157px
        }

        footer {
            height: 300px;
            position: relative;
            top: 301px;
            background-color: black;
            color: white;
        }

        footer .footer-content {
            display: flex;
            align-items: center;
            justify-content: space-evenly;
            gap: 185px;
            height: 157px;
        }


        @media (max-width:768px) {
            body {
                overflow-x: hidden;
                width: 947px;
                position: relative;
            }

            .nav {
                gap: 22px;
                position: relative;
                left: 182px;
            }

            .head {
                position: relative;
                bottom: 562px;
                left: -14px;
            }

            .container {
                position: relative;
                left: 170px;
            }

            .heading h1 {
                position: relative;
                right: 220px;
            }

            .heading p {
                position: relative;
                right: 220px;
            }

            .card {
                width: 200px;
                height: 300px;
            }

            .content form {
                position: relative;
                left: 454px;
                width: 93px;
            }

            .icon {}

            .icon img {
                width: 55px;
                height: 52px;
                position: relative;
                right: 37px;
                top: -5px;
            }

            .icon-content {
                margin-top: -3px;
                font-size: 11.5px;
            }
        }

        @media (max-width:320px) {
            .nav {
                margin-right: 570px;
            }

            .container {
                margin-left: -44px;
            }

            .heading {
                position: relative;
                left: 466px;
            }

            .heading h1 {
                margin-left: -155px;
            }

            .heading p {
                margin-left: -114px;
            }

            .cards {
                display: flex;
                justify-content: space-evenly;
                margin-left: -84px;
            }

            footer .footer-content {
                display: flex;
                justify-content: space-evenly;
                margin-left: -158px;
            }


        }

        @media (max-width:1024px) {
            body {
                overflow-x: hidden;
                width: 1024px;
                position: relative;
            }

            .nav {
                gap: 39px;
                position: relative;
                left: 182px;
            }

            .head {
                position: relative;
                bottom: 504px;
                left: -14px;
            }

            .head h1 {
                font-size: 79px;
            }

            .container {
                position: relative;
                left: 246px;
            }

            .container button {
                position: relative;
                left: 223px;
            }

            .container h4,
            h2 {
                position: relative;
                top: 21px;
            }

            .heading {
                position: relative;
                left: 466px;
            }

            .heading h1 {
                position: relative;
                right: 105px;
            }

            .heading p {
                position: relative;
                right: 120px;
            }

            .card {
                width: 200px;
                height: 300px;
            }

            .cards svg {
                width: 53px;
                margin-left: 69px;
            }

            .cards span {
                font-size: 23px;
            }


            .content form {
                position: relative;
                left: 484px;
                width: 104px;
            }

            .icon img {
                width: 55px;
                height: 52px;
                position: relative;
                right: 37px;
                top: -5px;
            }

            .icon-content {
                margin-top: -3px;
                font-size: 11.5px;
            }
        }

        @media (max-width:1440px) {
            body {
                width: 1441px;
            }

            .head {
                width: 95%;
            }

            .container button {
                position: relative;
                right: 39px;
                top: 10px;

            }
        }
    </style>
    <script>
        window.onload = function () {
            <?php if (isset($_GET['message'])): ?>
                alert("<?php echo $_GET['message']; ?>");
            <?php endif; ?>

            // Automatically open modal if there's a pending booking and user is not logged in
            <?php if (isset($_SESSION['pending_booking']) && !isset($_SESSION['user_id'])): ?>
                document.getElementById('signupModal').style.display = 'block';
                document.getElementById('signup-form').style.display = "none";
                document.getElementById('signin-form').style.display = "block";
            <?php endif; ?>
        };

        function closeModal() {
            document.getElementById("signupModal").style.display = "none";
        }

        window.onclick = function (event) {
            var modal = document.getElementById("signupModal");
            if (event.target === modal) {
                closeModal();
            }
        }

        function Form() {
            var signupForm = document.getElementById("signup-form");
            var signinForm = document.getElementById("signin-form");

            if (signupForm.style.display === "none") {
                signupForm.style.display = "block";
                signinForm.style.display = "none";
            } else {
                signupForm.style.display = "none";
                signinForm.style.display = "block";
            }
        }
    </script>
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
        <div class="mask">
            <img src="images/theme.jpg" alt height="648px" width="100%" style="opacity: 0.6;">
        </div>
        <div class="head">
            <h1>Big Moments Deserve Grand Celebrations!</h1> <br>
            <p style="font-size: xx-large;">Enjoy Every Moment, We'll Handle the Rest!</p> <br>
            <button style="border-radius: 11px; height: 39px; width: 121px; background-color:#f55b5b">
                <a style="font-size: 18px;" href="/about.html">Read More</a>
            </button>
        </div>
    </div>

    <h1 class="upcoming">Upcoming Events</h1>
    <div class="description"
        style="background-image: url('images/holi.jpg'); background-repeat: no-repeat; background-size: cover; position: relative; top: 196px; opacity: 0.8;">
        <div class="container" style="background-color: white;">
            <div class="events">
                <?php foreach ($events as $row): ?>
                    <div class="festiv">
                        <div class="content">
                            <h4><?php echo htmlspecialchars($row['event_date_from']); ?></h4>
                            <h2><?php echo htmlspecialchars($row['event_name']); ?></h2>
                            <form method="POST">
                                <input type="hidden" name="event_name"
                                    value="<?php echo htmlspecialchars($row['event_name']); ?>">
                                <button type="submit" name="book_now" id="book-now"><a style="color: white;"
                                        href="http://localhost/internship_project/events.php#event_id=<?php echo htmlspecialchars($row['event_id']); ?>">Details</a></button>
                            </form>
                        </div>
                    </div>
                    <br>
                    <hr>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Modal for Sign In/Sign Up -->
    <div class="service">
        <div class="heading">
            <h1 style="font-size: 45px;text-align: center;color: red;">Our Services</h1>
            <p style="font-size: 28px;text-align: center;">Our event management platform ensures seamless organization,
                registration, and participation in corporate events. Whether it's professional training, team-building
                activities, or festive celebrations, we've got you covered!</p>
        </div>
        <div class="cards">
            <div class="card">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-1 -1 102 102" id="icon-callcenter" width="100%"
                        height="100%">
                        <path
                            d="M68.8 29.4c0-10.4-8.4-18.8-18.8-18.8S31.2 19 31.2 29.4 39.6 48.2 50 48.2s18.8-8.4 18.8-18.8zm-35.8 0c0-9.3 7.6-17 17-17 9.3 0 17 7.6 17 17 0 9.3-7.6 17-17 17-9.3 0-17-7.6-17-17z">
                        </path>
                        <path
                            d="M24 30.3c.5 0 .9-.4.9-.9C24.9 15.6 36.2 4.3 50 4.3s25.1 11.3 25.1 25.1c0 13.1-10.5 28.3-24.2 29v-3.9c0-.5-.4-.9-.9-.9s-.9.4-.9.9v8.6c0 .5.4.9.9.9s.9-.4.9-.9v-2.9c14.7-.7 26-16.8 26-30.8C76.9 14.6 64.8 2.5 50 2.5S23.1 14.6 23.1 29.4c0 .5.4.9.9.9z">
                        </path>
                        <path
                            d="M68.1 63c-.6-.2-1.2-.3-1.9-.3-.9 0-2.3.7-4.9 2.1-3.2 1.7-7.7 4-10.6 4-3.2 0-8-2.3-11.5-4-2.8-1.3-4.3-2-5.3-2-.7 0-1.3.1-1.9.3C16.7 68.2 11.2 86 11.2 96.7c0 .5.4.9.9.9H88c.5 0 .9-.4.9-.9 0-10.8-5.6-28.6-20.8-33.7zM13 95.7c.3-12.1 7.2-26.8 19.6-30.9.4-.1.8-.2 1.3-.2.6 0 2.7 1 4.5 1.9 3.9 1.9 8.7 4.2 12.3 4.2 3.3 0 7.8-2.3 11.4-4.2 1.6-.8 3.6-1.9 4.1-1.9s.9.1 1.3.2C79.9 68.9 86.7 83.6 87 95.7H13zm3.6-55.3c.5 0 .9-.4.9-.9V26.3c0-.5-.4-.9-.9-.9s-.9.4-.9.9v13.2c0 .5.4.9.9.9zm66.8 0c.5 0 .9-.4.9-.9V26.3c0-.5-.4-.9-.9-.9s-.9.4-.9.9v13.2c-.1.5.4.9.9.9z">
                        </path>
                    </svg>
                </div>
                <div class="icon-content">
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Assumenda aliquam ipsum molestiae.
                        Excepturi vero odio doloremque! Harum maiores error repellendus sequi asperiores ipsa
                        consequuntur non, recusandae nam deserunt odio tenetur commodi cumque dolorem nihil, omnis animi
                        aperiam sint doloribus. Modi dolor neque sapiente praesentium hic? Maiores minus reiciendis,
                        hic, eveniet atque esse eaque facere laborum tenetur id dolorum molest...<a style="color: blue;"
                            href="">Find out more</a></p>
                </div>
            </div>
            <div class="card">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-1 -1 102 102" id="icon-resend" width="100%"
                        height="100%">
                        <path
                            d="M92.1 69l-5.6-13.9a1 1 0 0 0-1.1-.5c-1.9.8-4.1-.2-4.8-2.1-.4-.9-.4-1.9 0-2.8.4-.9 1.1-1.6 2-2 .2-.1.4-.2.5-.4s.1-.4 0-.6l-5.6-13.9a1 1 0 0 0-1.1-.5L61 38.5l9-20.9c.2-.4 0-.9-.4-1.1L57 11.1c-.4-.2-.9 0-1.1.4a3.3 3.3 0 0 1-4.3 1.8c-.8-.3-1.4-1-1.8-1.8-.3-.8-.3-1.7 0-2.5.1-.2.1-.4 0-.6-.1-.2-.2-.4-.4-.5L36.8 2.6c-.4-.2-.9 0-1.1.4L12.3 58.2l-3.9 1.5c-.2.2-.4.3-.4.5-.1.2-.1.4 0 .6l5.6 13.9c.2.4.7.6 1.1.5 1.9-.7 4.1.2 4.8 2 .4.9.4 1.9 0 2.8s-1.1 1.6-2 2c-.2.1-.4.2-.5.4-.1.2-.1.4 0 .6l5.4 14c.1.2.2.4.4.5.1 0 .2.1.3.1.1 0 .2 0 .3-.1l68.1-27.3c.5-.2.7-.7.6-1.2zM36.9 4.4L48 9.1c-.2 1-.2 2 .2 3 .5 1.2 1.4 2.2 2.7 2.7 2.3 1 4.8.1 6.1-1.9l11.1 4.7-9.3 21.8-4.7 1.9L59 30.2l2.5-5.8c.1-.2.1-.4 0-.6s-.2-.4-.4-.5L38 13.5c-.2-.1-.4-.1-.6 0-.2.1-.4.2-.5.4L19.1 55.5l-4.7 1.9 22.5-53zm-1.4 16.7l.8.3c.1 0 .2.1.3.1.3 0 .6-.2.8-.5.2-.4 0-.9-.4-1.1l-.8-.3 1.8-4.3 21.6 9.2-1.8 4.3-.8-.4c-.4-.2-.9 0-1.1.4-.2.4 0 .9.4 1.1l.8.3-5.1 12-30.7 12.4 14.2-33.5zM23.7 95.6l-5-12.4c1-.6 1.7-1.4 2.2-2.5.6-1.3.6-2.8 0-4.1-.8-2-2.8-3.4-5-3.4-.4 0-.8 0-1.2.1L9.8 61l66.5-26.7 5 12.4c-1 .6-1.7 1.4-2.2 2.5a4.9 4.9 0 0 0 0 4.1c.8 2 2.8 3.4 5 3.4.4 0 .8 0 1.2-.1l5 12.4-66.6 26.6z">
                        </path>
                        <path
                            d="M70 42.1c-.1-.2-.2-.4-.4-.5-.2-.1-.4-.1-.6 0L20.2 61.2a1 1 0 0 0-.5 1.1L30 87.8c.1.2.2.4.4.5.1 0 .2.1.3.1.1 0 .2 0 .3-.1l42.3-17 6.4-2.6c.4-.2.6-.7.5-1.1L70 42.1zm3.5 27.3l-.3-.8a1 1 0 0 0-1.1-.5 1 1 0 0 0-.5 1.1l.4.8-34.2 13.7-.3-.7a1 1 0 0 0-1.1-.5 1 1 0 0 0-.5 1.1l.3.8-5.1 2-9.6-23.9 5.1-2 .3.8c.1.3.4.5.8.5.1 0 .2 0 .3-.1.4-.2.6-.7.5-1.1l-.3-.8 34.1-13.7.3.8c.1.3.4.5.8.5.1 0 .2 0 .3-.1.4-.2.6-.7.5-1.1l-.3-.8 4.9-2 9.6 23.9-4.9 2.1z">
                        </path>
                        <path
                            d="M30.6 65.7c-.2-.4-.7-.6-1.1-.5s-.6.7-.5 1.1l1.4 3.4c.1.3.4.5.8.5.1 0 .2 0 .3-.1.4-.2.6-.7.5-1.1l-1.4-3.3zm3.5 8.6a1 1 0 0 0-1.1-.5 1 1 0 0 0-.5 1.1l1.4 3.4c.1.3.4.5.8.5.1 0 .2 0 .3-.1.4-.2.6-.7.5-1.1l-1.4-3.3zm32.2-22.9a1 1 0 0 0-1.1-.5 1 1 0 0 0-.5 1.1l1.4 3.4c.1.3.4.5.8.5.1 0 .2 0 .3-.1.4-.2.6-.7.5-1.1l-1.4-3.3zm1.9 9.3l1.4 3.4c.1.3.4.5.8.5.1 0 .2 0 .3-.1.4-.2.6-.7.5-1.1L69.7 60a1 1 0 0 0-1.1-.5c-.4.2-.6.7-.4 1.2zm-19.5-34l3.1 1.3c.1 0 .2.1.3.1.3 0 .6-.2.8-.5.2-.4 0-.9-.4-1.1l-3.1-1.3c-.4-.2-.9 0-1.1.4-.3.4-.1.9.4 1.1zm-7.8-3.3l3.1 1.3c.1 0 .2.1.3.1.3 0 .6-.2.8-.5.2-.4 0-.9-.4-1.1l-3.1-1.3c-.4-.2-.9 0-1.1.4-.2.4 0 .9.4 1.1zm13.4 41.4c-.5 0-.8.4-.8.8 0 2.4-2 4.4-4.4 4.4s-4.4-2-4.4-4.4c0-2.3 1.9-4.2 4.2-4.3l-1.6 2.3c-.3.4-.2.9.2 1.2.1.1.3.1.5.1.3 0 .5-.1.7-.4l2.6-3.7c.3-.4.2-.9-.2-1.1L47.5 57c-.4-.3-.9-.2-1.2.2s-.2.9.2 1.2l1.9 1.4c-3 .3-5.4 2.9-5.4 5.9 0 3.3 2.7 6 6 6s6-2.7 6-6c.1-.5-.3-.9-.7-.9z">
                        </path>
                    </svg>
                </div>
                <div class="icon-content">
                    <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Fugiat corrupti corporis molestiae
                        obcaecati saepe? Similique animi ad eveniet cumque, ipsa magnam praesentium amet quo veritatis
                        corporis deserunt nemo optio aut consequuntur qui quasi nostrum eum quos non dolores incidunt
                        adipisci. Molestiae accusantium laudantium repudiandae nulla suscipit saepe, vitae, architecto
                        ex impedit voluptatum ipsam? Nemo explicabo repellat ipsa.... <a style="color: blue;"
                            href="">Find out more</a></p>
                </div>
            </div>
            <div class="card">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" id="icon-newsletter" viewBox="-1 -1 102 102" width="100%"
                        height="100%">
                        <g id="elnewsletter">
                            <path class="elst0"
                                d="M97.5 90.3V33.6c0-.5-.4-1-1-1H82.9V9.8c0-.5-.4-1-1-1H18.1a1 1 0 0 0-1 1v22.8H3.5a1 1 0 0 0-1 1v56.9c0 .1.1.1.1.2v.1c0 .1.1.1.2.1.1.1.2.1.2.1.1 0 .1 0 .2.1h93.4c.1 0 .3 0 .4-.1 0 0 .1 0 .1-.1.1-.1.2-.1.2-.2v-.1c0-.1.1-.1.1-.2.1 0 .1 0 .1-.1zm-1.9-55.7v53.6L63.9 64.1l18.6-17.7 7.7-7.4c.3-.3.4-.7.2-1.1-.1-.4-.5-.6-.9-.6h-6.8v-2.7h12.9zM50.2 56.1l43.4 33.1H6.4l43.8-33.1zm32.7-16.8h4.4l-4.4 4.1v-4.1zM19.1 10.8h61.8v34.5L62.4 62.9l-11.6-8.8c-.3-.3-.8-.3-1.2 0L37.8 63 19.1 45.3V10.8zm-2 32.6l-4.4-4.1h4.4v4.1zm0-8.8v2.7h-6.8c-.4 0-.8.2-.9.6-.1.4-.1.8.2 1.1l26.5 25.2-31.8 24V34.6h12.8z">
                            </path>
                            <path class="elst0"
                                d="M28.9 22.5h42.7a1 1 0 0 0 0-2H28.9c-.5 0-1 .4-1 1s.4 1 1 1zm0 10h42.7a1 1 0 0 0 0-2H28.9a1 1 0 0 0 0 2zm0 9.9h42.7a1 1 0 0 0 0-2H28.9c-.5 0-1 .4-1 1s.4 1 1 1z">
                            </path>
                        </g>
                    </svg>
                </div>
                <div class="icon-content">
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Asperiores quasi aliquid molestiae
                        itaque autem eveniet at voluptatum vero maxime ratione facilis ipsam, obcaecati alias. Magni
                        quos cumque assumenda ducimus ratione nisi, dicta vel, et qui quod ut? Et odit recusandae, ad
                        voluptate unde laborum? Asperiores, enim consectetur, distinctio molestiae necessitatibus,
                        tenetur cumque repellat voluptates earum quia nulla nam nihil obcaecati.... <a
                            style="color: blue;" href="">Find out more</a></p>
                </div>
            </div>
            <div class="card">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 512 512" viewBox="0 0 512 512"
                        id="payment">
                        <path fill="#0d0d0d" d="M319.3,488H143v-10h175.9l97.7-17.8l65-58.2l18.6-59.1h-8.4c-14.4,0-28.1,8.5-34.7,21.6
                    l-8.9,17.8c-0.4,0.8-1,1.5-1.8,2l-65.5,41.7c-0.8,0.5-1.7,0.8-2.7,0.8h-25.5c-2.8,0-5-2.2-5-5s2.2-5,5-5
                    c11.2,0,20.3-9.2,20.3-20.5c0-11.4-9.1-20.5-20.3-20.5h-92.2c-1.2,0-2.3-0.4-3.2-1.2c-18.2-9.9-40.5-9.8-58.5,0.3l-33.5,18.8
                    c-0.8,0.4-1.6,0.6-2.5,0.6l-39.8-0.1l0-10l38.5,0.1l32.4-18.1c20.9-11.7,46.9-11.8,68.1-0.4h90.7c16.7,0,30.3,13.6,30.3,30.4
                    c0,7.9-3,15.1-7.9,20.6h1.6l63.1-40.2l8.3-16.6c8.4-16.5,25.5-27.2,43.7-27.2H507c1.6,0,3.1,0.8,4,2c0.9,1.3,1.2,2.9,0.7,4.5
                    l-21.1,66.9c-0.3,0.9-0.8,1.6-1.4,2.2l-67.1,60c-0.7,0.6-1.5,1-2.4,1.2l-99.5,18.1C319.9,488,319.6,488,319.3,488z">
                        </path>
                        <rect width="103" height="10" x="250" y="417" fill="#0d0d0d"></rect>
                        <rect width="10" height="117.6" x="78" y="389.4" fill="#0d0d0d"></rect>
                        <path fill="#0d0d0d" d="M123,512H5c-2.8,0-5-2.2-5-5V389.4c0-2.8,2.2-5,5-5h118c2.8,0,5,2.2,5,5V507
                C128,509.8,125.8,512,123,512z M10,502h108V394.4H10V502z"></path>
                        <rect width="10" height="27" x="251" fill="#0d0d0d"></rect>
                        <rect width="27" height="10" x="202.9" y="16.4" fill="#0d0d0d"
                            transform="rotate(67.5 216.388 21.379)"></rect>
                        <rect width="10" height="27" x="290.6" y="7.9" fill="#0d0d0d"
                            transform="rotate(22.5 295.603 21.379)"></rect>
                        <path fill="#0d0d0d" d="M451,302H61c-2.8,0-5-2.2-5-5V87c0-2.8,2.2-5,5-5h390c2.8,0,5,2.2,5,5v210
                C456,299.8,453.8,302,451,302z M66,292h380V92H66V292z"></path>
                        <path fill="#0d0d0d" d="M401,272H111c-1.3,0-2.6-0.5-3.5-1.5l-20-20c-0.9-0.9-1.5-2.2-1.5-3.5V137
                c0-1.3,0.5-2.6,1.5-3.5l20-20c0.9-0.9,2.2-1.5,3.5-1.5h270v10H113.1L96,139.1v105.9l17.1,17.1h285.9l17.1-17.1V139.1l-18.5-18.5
                l7.1-7.1l20,20c0.9,0.9,1.5,2.2,1.5,3.5v110c0,1.3-0.5,2.6-1.5,3.5l-20,20C403.6,271.5,402.3,272,401,272z"></path>
                        <g>
                            <path fill="#0d0d0d" d="M256,237c-24.8,0-45-20.2-45-45s20.2-45,45-45s45,20.2,45,45S280.8,237,256,237z M256,157
                c-19.3,0-35,15.7-35,35s15.7,35,35,35s35-15.7,35-35S275.3,157,256,157z"></path>
                        </g>
                        <g>
                            <path fill="#0d0d0d" d="M351,212c-11,0-20-9-20-20s9-20,20-20s20,9,20,20S362,212,351,212z M351,182
                c-5.5,0-10,4.5-10,10s4.5,10,10,10s10-4.5,10-10S356.5,182,351,182z"></path>
                        </g>
                        <g>
                            <path fill="#0d0d0d" d="M156,212c-11,0-20-9-20-20s9-20,20-20s20,9,20,20S167,212,156,212z M156,182
                c-5.5,0-10,4.5-10,10s4.5,10,10,10s10-4.5,10-10S161.5,182,156,182z"></path>
                        </g>
                    </svg>
                </div>
                <div class="icon-content">
                    <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Beatae unde ullam, laborum explicabo in
                        sint officiis dignissimos tempora nulla magnam nihil quaerat ex recusandae obcaecati accusantium
                        omnis! Assumenda cum ex culpa molestias quia possimus, sunt nam aut nulla voluptas, a eum earum.
                        Voluptate, voluptates. Voluptates aliquam officia at nesciunt deserunt! Qui ratione minima
                        fugiat voluptate molestiae reiciendis dolorum commodi error.... <a style="color: blue;"
                            href="">Find out more</a></p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-content">
            <div class="left-side">
                <h4>About Us</h4>
                <p>Lorem ipsum dolor, sit amet <br> consectetur adipisicing elit. <br> Molestias, cum voluptatem! <br>
                    Eveniet odit perspiciatis et?</p>
            </div>
            <div class="middle" style="margin-top: 71px;">
                <p><b>Social Media</b></p>
                <br>
                <div class="list">
                    <ul style="list-style-type: none;">
                        <li><a style="color: white;" href="">Instagram</a></li>
                        <li><a style="color: white;" href="">Twitter</a></li>
                        <li><a style="color: white;" href="">LinkedIn</a></li>
                        <li><a style="color: white;" href="">Facebook</a></li>
                    </ul>
                </div>
            </div>
            <div class="right-side" style="margin-bottom: 12px;">
                <p><b>Our Location <br>
                        123 Event Street, Suite 456 <br>
                        City, State, ZIP Code <br>
                        Country</b></p>
            </div>
        </div>
    </footer>
</body>

</html>