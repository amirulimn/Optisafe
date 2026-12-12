<?php 
//Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//Create Constants to Store Non Repeating Values
define('SITEURL', 'http://localhost/Optisafe/'); //Update the home URL of the project if you have changed port number or it's live on server
define('LOCALHOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'optisafe');
    
$conn = mysqli_connect(LOCALHOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

// FIX: Check the connection status
if (!$conn) {
    // Stop execution and display a descriptive error message if connection fails
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Set character set to UTF-8 for proper data handling
mysqli_set_charset($conn, 'utf8mb4'); 

// $conn is now available for use.
?>