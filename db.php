<?php

// ==========================================
// WOMEN SAFETY SYSTEM
// Database Connection File
// ==========================================

// Database Server
$servername = "localhost";

// Database Username
$username = "root";

// Database Password
// XAMPP me default password blank hota hai
$password = "";

// Database Name
$database = "women_safety";


// ==========================================
// CREATE DATABASE CONNECTION
// ==========================================

$conn = mysqli_connect(
    $servername,
    $username,
    $password,
    $database
);


// ==========================================
// CHECK DATABASE CONNECTION
// ==========================================

if (!$conn) {

    die(
        "Database Connection Failed: "
        . mysqli_connect_error()
    );

}


// ==========================================
// SET CHARACTER SET
// ==========================================

mysqli_set_charset($conn, "utf8mb4");


// ==========================================
// TIME ZONE
// ==========================================

date_default_timezone_set("Asia/Kolkata");

?>