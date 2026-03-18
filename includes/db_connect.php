<?php
$servername = "sql210.infinityfree.com";
$username = "if0_41414119"; // Default XAMPP username
$password = "Password4587 git";     // Default XAMPP password
$dbname = "mentor_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<?php

// $servername = "localhost";
// $username = "root"; // Default XAMPP username
// $password = "";     // Default XAMPP password
// $dbname = "mentor_db";

// // Create connection
// $conn = new mysqli($servername, $username, $password, $dbname);

// // Check connection
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }
?>

