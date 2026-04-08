<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// InfinityFree Database credentials
$servername = "sql103.infinityfree.com";          // Replace with your Database Host from InfinityFree
$username   = "if0_41201280";              // Replace with your Database Username
$password   = "chaitu868849";          // Replace with your Database Password
$dbname     = "if0_41201280_college_events";              // Replace with your Database Name

// Connect to database
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}
?>