<?php
    session_start();
    session_unset(); // Unset all session variables
    session_destroy(); // Destroy the session
    setcookie("user_id", "", time() - 3600, "/"); // Expire the cookie
    header("Location: signup.php"); // Redirect to the signup/signin page
    exit();

?>