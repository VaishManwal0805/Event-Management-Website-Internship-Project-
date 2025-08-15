<?php
session_start();
include 'db.php'; // Include your database connection file
// echo "<pre>";
//     print_r($_SESSION); // Check session variables
//     echo "</pre>";
// Check for session timeout (4 days)
if (isset($_SESSION["last_activity"]) && (time() - $_SESSION["last_activity"] > 4 * 24 * 60 * 60)) {
    // Session expired, check for remember me cookie
    if (isset($_SESSION["user_id"])) {
        $stmt = $conn->prepare("SELECT * FROM user_info WHERE user_id = ?");
        $stmt->bind_param("i", $_SESSION["user_id"]);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user) {
            // Restore session variables
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["first_name"] = $user["first_name"];
            $_SESSION["last_name"] = $user["last_name"];
            $_SESSION["phone"] = $user["phone"];
            $_SESSION["last_activity"] = time(); // Reset last activity time
        } else {
            // Cookie is invalid, clear it
            setcookie("user_id", $user["user_id"], time() - 3600, "/"); // Expire the cookie
        }
    } else {
        // No cookie, redirect to login
        header("Location: signup.php");
        exit();
    }
}

// Update last activity time
$_SESSION["last_activity"] = time(); 
?>  