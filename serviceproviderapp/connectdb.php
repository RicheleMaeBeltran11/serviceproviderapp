<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "serviceproviderapp";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database Connection Failed"]));
}

$conn->query("SET time_zone = '+08:00'");
date_default_timezone_set('Asia/Manila');
?>