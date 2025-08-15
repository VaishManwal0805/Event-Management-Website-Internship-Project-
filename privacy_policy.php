<?php
session_start();
include 'db.php';
$sql="SELECT * FROM pages where slug='http://localhost/internship_project/privacy_policy.php'";
$result=mysqli_query($conn,$sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $title=$row['title'] ?? 'Privacy Policy';
    $slug=$row['slug'] ?? 'privacy_policy';
    $content=$row['content'] ?? 'No content available.';
    $meta_title=$row['meta_title'] ?? 'Privacy Policy';
    $meta_description=$row['meta_description'] ?? 'Learn how we collect, use, and protect your personal information on our website.';
    $updated_at=$row['updated_at'] ?? date('Y-m-d H:i:s');
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($meta_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta_description); ?>">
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
        
        /* Terms Page Specific Styles */
        .terms-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 30px;
            background-color: white;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        
        .terms-title {
            color: #1a73e8;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .terms-content {
            color: #333;
        }
        
        .terms-content h2 {
            color: #1a73e8;
            margin: 25px 0 15px;
            font-size: 1.5rem;
        }
        
        .terms-content p {
            margin-bottom: 15px;
            text-align: justify;
        }
        
        .terms-content ul, .terms-content ol {
            margin-left: 30px;
            margin-bottom: 20px;
        }
        
        .terms-meta {
            text-align: right;
            font-style: italic;
            color: #666;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        
        .accept-section {
            margin-top: 40px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        
        .accept-checkbox {
            margin-right: 10px;
        }
        
        .accept-button {
            display: block;
            width: 200px;
            margin: 20px auto 0;
            padding: 12px;
            background-color: dodgerblue;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .accept-button:hover {
            background-color: #1a73e8;
        }
        
        .accept-button:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
<header>
    <div class="logo"><img id="main_logo" src="images/logo-removebg-preview (1).png" alt="Company Logo"></div>
    <ul class="nav">
        <li class="nav-list"><a class="hyperlink" href="http://localhost/internship_project/home.php">Home</a></li>
        <li class="nav-list"><a class="hyperlink" href="http://localhost/internship_project/about.php">About</a></li>
        <li class="nav-list"><a class="hyperlink" href="http://localhost/internship_project/events.php">Events</a></li>
        <?php if (isset($_SESSION['user'])): ?>
            <li class="nav-list"><a class="hyperlink" href="profile.php">User</a></li>
            <li class="nav-list"><a class="hyperlink" href="logout.php">Logout</a></li>
        <?php else: ?>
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

<main class="terms-container">
    <h1 class="terms-title"><?php echo htmlspecialchars($title); ?></h1>
    
    <div class="terms-meta">
        Last Updated: <?php echo date($updated_at); ?>
    </div>
    
    <div class="terms-content">
        <?php echo $content ?>
    </div>
    
</main>
</body>
</html>