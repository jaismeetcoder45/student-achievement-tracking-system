<?php

$host = "127.0.0.1";
$username = "root";
$password = "";
$database = "student_achievement_db";
$port = 3307;

$conn = new mysqli($host, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>