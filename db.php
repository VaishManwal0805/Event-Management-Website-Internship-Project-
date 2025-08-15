<?php
    $servername="localhost";
    $username="root";
    $password="";


    $conn=new mysqli($servername,$username,$password);

    if($conn->connect_error){
        die("Connection Error:".$conn->connect_error);
    }

    $sql="CREATE DATABASE IF NOT EXISTS Event";

    $conn->select_db("Event");
    $usertable="CREATE TABLE IF NOT EXISTS user_info(
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL);";
    $conn->query($usertable);
    $admintable="CREATE TABLE IF NOT EXISTS admin(
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(100) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL);";
    $conn->query($admintable);
    $issue_table="CREATE TABLE IF NOT EXISTS issues(
                id INT AUTO_INCREMENT PRIMARY KEY,
                reported_by VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL,
                issue_type VARCHAR(100) NOT NULL,
                priority ENUM('Low', 'Medium', 'High') NOT NULL,
                status ENUM('Open', 'In Progress', 'Resolved') DEFAULT 'Open',
                date TIMESTAMP DEFAULT CURRENT_TIMESTAMP);";
    $conn->query($issue_table);
    $enquires="CREATE TABLE IF NOT EXISTS enquires  (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(20),
        subject VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        type VARCHAR(50) DEFAULT 'General',
        status ENUM('Pending', 'Processing', 'Resolved', 'Rejected') DEFAULT 'Pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP);";
    $conn->query($enquires);
    $events="CREATE TABLE IF NOT EXISTS events(
                id INT AUTO_INCREMENT PRIMARY KEY,
                event_name VARCHAR(100) NOT NULL,
                event_date_from DATE NOT NULL,
                event_date_to DATE NOT NULL,
                event_time TIME NOT NULL,
                location VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                sdescription TEXT NOT NULL,
                Price DECIMAL(10, 2) NOT NULL,
                image VARCHAR(255) NOT NULL);";
    $conn->query($events);
    
    // $booking="CREATE TABLE IF NOT EXISTS booking (
    //     booking_id INT AUTO_INCREMENT PRIMARY KEY,
    //     user_id INT NOT NULL,
    //     event_id INT NOT NULL,
    //     booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    //     status ENUM('Pending', 'Confirmed', 'Cancelled') DEFAULT 'Pending',
    //     quantity INT NOT NULL DEFAULT 1,
    //     total_price DECIMAL(10,2),
    //     FOREIGN KEY (user_id) REFERENCES user_info(user_id),
    //     FOREIGN KEY (event_id) REFERENCES event(event_id)
    //     )";
    // $conn->query($booking);
    // Create pages table if not exists
// $pages_table = "CREATE TABLE IF NOT EXISTS pages (
//     page_id INT AUTO_INCREMENT PRIMARY KEY,
//     title VARCHAR(100) NOT NULL,
//     slug VARCHAR(100) NOT NULL UNIQUE,
//     content TEXT,
//     meta_title VARCHAR(100),
//     meta_description VARCHAR(200),
//     is_published BOOLEAN DEFAULT TRUE,
//     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
//     updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
// )";
// $conn->query($pages_table);


?>

    