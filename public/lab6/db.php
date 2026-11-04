<?php
$host = "mysql";
$username = "mysql_user";
$password = "mysql_password";
$dbname = "mysql_db";
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Помилка підключення: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>