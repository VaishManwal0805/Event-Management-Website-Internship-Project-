<?php
include 'session.php';

if($_SERVER["REQUEST_METHOD"] === "POST"){
    // Sanitize user inputs
    $fullname = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);
    $type = htmlspecialchars($_POST['type']);

    // Prepare SQL statement
    $sql = "INSERT INTO enquires (name, email, phone, subject, message, type) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if($stmt) {
        $stmt->bind_param("ssssss", $fullname, $email, $phone, $subject, $message, $type);

        if ($stmt->execute()) {
            echo "<script>alert('Enquiry Submitted Successfully');</script>";
            // Clear form or redirect if needed
        } else {
            echo "<script>alert('Error: " . addslashes($stmt->error) . "');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Database Error: " . addslashes($conn->error) . "');</script>";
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
        *{
            padding: 0;
            margin: 0;
        }
         
        body{
            overflow-x: hidden;
            position: relative;
        }
        header{
            width: 100%;
            top: 0;
            background-color: dodgerblue;
        }
        #main_logo{
            height:72px;
            margin-top: 1px;
            margin-left: 47px;
        }
        .nav{
            height: 74px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 52px;
            float: right;
            font-size:18px;
            margin-top: -76px;
            margin-right: 241px;
        }

        .nav-list{
            list-style-type: none;
            
        }
        a{
            color: black;
            text-decoration: none;
        }
        .hyperlink:hover{
            color: rgb(0, 30, 255);
            font-size: 19px;
        }

        .head {
            position: relative;
            width: 788px;
            height: 445px;
            border-radius: 168px;
            top: -169px;
            left: 356px;
            background-color: white;
        }

        .head p{
            text-align: center;
    font-size: x-large;
    width: 78%;
    margin-left: 77px;
    position: relative;
    top: 60px;
        }

        .head h2{
            font-size: xxx-large;
    margin-left: 148px;
    position: relative;
    top: 30px;
        }

        .right-content {
            display: flex;
            align-items: center;
            justify-content: space-evenly;
            gap: 10px;
        }

        .rimage img {
            width: 463px;
            height: 500px;
            margin-left: 0px;
        }

        .left-content {
            display: flex;
            align-items: center;
            justify-content: space-evenly;
            gap: 10px;
            position: relative;
            top: 120px;
        }

        .limage img {
            width: 463px;
            height: 500px;
            margin-left: 0px;
        }

        .enquires {
            width: 100%;
            height: 330px;
            margin-top: 198px;
            background-color: cornflowerblue;
        }


        .form {
            width: 453px;
            height: 445px;
            position: relative;
            left: 537px;
            top: 108px;
            background-color: white;
        }

        .form form input{
            width: 405px;
    height: 30px;
    margin-left: 21px;
    margin-top: 23px;
        }

        form h2{
            font-size: xx-large;
            margin-left: 161px;
            position: relative;
            top: 15px;
        }

        form label{
            position: relative;
    top: 17px;
    left: 26px;
    font-size: large;
        }
        form textarea{
            margin-top: 29px;
            margin-left: 27px;
        }

        form select{
            position: relative;
    left: 34px;
    top: 16px;
    height: 32px;
    width: 96px;
        }

    

        footer {
            height: 300px;
            position: relative;
            top: 482px;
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

        @media (max-width:768px){
            body{
                width: 1144px;
            }
            .image .head{
                left: 160px;
            }
            
            .rimage img{
                width: 409px;
                height: 409px;
            }
            .rcontent h2,p{
                max-width: 644px;
            }
            .limage img{
                width: 409px;
                height: 409px;
            }
            .lcontent h2,p{
                max-width: 644px;
            }
            .form{
                width: 456px;
        height: 445px;
        position: relative;
        left: 346px;
        top: 108px;
        background-color: white;
            }
        }

        @media (max-width:1024px){
            body{
                width: 1144px;
            }
            .image .head{
                left: 167px;
            }
            .rimage img{
                width: 409px;
                height: 409px;
            }
            .rcontent h2,p{
                max-width: 644px;
            }
            .limage img{
                width: 409px;
                height: 409px;
            }
            .lcontent h2,p{
                max-width: 644px;
            }

            .form{
                left: 320px;
            }
        }

        @media (max-width:1440px){
            body{
                width: 1440px;
            }
            .image .head{
                left: 272px;
            }
            .rimage img{
                width: 409px;
                height: 409px;
            }
            .rcontent h2,p{
                max-width: 644px;
            }
            .limage img{
                width: 409px;
                height: 409px;
            }
            .lcontent h2,p{
                max-width: 644px;
            }

            .form{
                left: 464px;
            }
        }

        @media (max-width:320px){
            .image .head{
                left: 248px;
            }

            .right-content,.left-content{
                display: flex;
        margin-right: 141px;
            }
            .rimage img{
                width: 409px;
                height: 409px;
            }
            .rcontent h2,p{
                max-width: 644px;
            }
            .limage img{
                width: 409px;
                height: 409px;
            }
            .lcontent h2,p{
                max-width: 644px;
            }

            .form{
                left: 436px;
            }

            .footer-content{
                        position: relative;
        right: 80px;
            }
        }
    </style>
</head>

<body>
<header>
        <div class="logo"><img id="main_logo" src="images/logo-removebg-preview (1).png" alt></div>
        <ul class="nav">
            <li class="nav-list"><a class="hyperlink" href="http://localhost/internship_project/home.php">Home</a></li>
            <li class="nav-list"><a class="hyperlink" href="http://localhost/internship_project/about.php">About</a></li>
            <li class="nav-list"><a class="hyperlink" href="http://localhost/internship_project/events.php">Events</a></li>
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
    // Display only pages marked for navigation
    $nav_pages = $conn->query("SELECT title, slug FROM pages WHERE show_in_nav = 1 ORDER BY title");
while ($page = $nav_pages->fetch_assoc()) {
    echo '<li class="nav-list"><a href="'.$page['slug'].'">'.$page['title'].'</a></li>';
}
    ?>
        </ul>
    </header>
    <div class="image">
        <div class="mask">
            <img src="images/about.jpg" alt height="500px" width="100%">
        </div>
        <div class="head">
            <h2>Bringing Events to Life</h2>
            <p>We are an event management platform that helps you discover, book, and enjoy unforgettable events like concerts, carnivals, and shows. Our mission is to simplify planning and make every celebration seamless and stress-free. With a creative team and strong vendor network, we turn your ideas into lively, memorable experiences.</p>
        </div>
    </div>
    <div class="right-content">
        <div class="rimage">
            <img src="images/subimage.jpg" alt="">
        </div>
        <div class="rcontent" style="width: 654px;">
            <h2>Lorem ipsum dolor sit amet.</h2>
            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Deleniti odio nihil voluptas eos atque, facilis
                sint ex, temporibus rem magnam fuga aliquid modi? Sed, velit necessitatibus saepe labore aperiam totam
                alias iusto in, doloremque, eaque impedit accusantium minima minus eum molestias at voluptas a earum
                inventore quo assumenda? Quia, adipisci.</p>
        </div>
    </div>

    <div class="left-content">
        <div class="lcontent" style="width: 654px;">
            <h2>Lorem ipsum dolor sit amet.</h2>
            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Deleniti odio nihil voluptas eos atque, facilis
                sint ex, temporibus rem magnam fuga aliquid modi? Sed, velit necessitatibus saepe labore aperiam totam
                alias iusto in, doloremque, eaque impedit accusantium minima minus eum molestias at voluptas a earum
                inventore quo assumenda? Quia, adipisci.</p>
        </div>
        <div class="limage">
            <img src="images/subimage1.jpg" alt="">
        </div>
    </div>
    <div class="enquires">
        <div class="form">
            <form action="" method="post">
                <h2>Enquires</h2>
                <label for="name">Name:</label>
                <input type="text" name="name" required>

                <label for="email">Email:</label>
                <input type="email" name="email" required>

                <label for="phone">Phone:</label>
                <input type="tel" name="phone" required>

                <label for="subject">Subject:</label>
                <input type="text" name="subject" required>

                <label for="message">Message:</label>
                <textarea name="message" rows="5" cols="52" required></textarea>

                <label for="type">Type:</label>
                <select name="type" required>
                    <option value="query" name="type">Query</option>
                    <option value="feedback" name="type">Feedback</option>
                    <option value="complaint" name="type">Complaint</option>
                </select><br>
                <button type="submit"
                    style="margin-left: 192px; margin-top: 34px; padding: 10px; background-color: dodgerblue; color: white; border: none; border-radius: 5px;">Submit</button>
            </form>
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