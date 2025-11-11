<?php
$host = 'localhost';
$db   = 'recipe_website_2';
$user = 'root';
$pass = '12345'; // your password
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>