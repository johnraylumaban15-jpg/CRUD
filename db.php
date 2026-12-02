<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "crud_lesson";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>