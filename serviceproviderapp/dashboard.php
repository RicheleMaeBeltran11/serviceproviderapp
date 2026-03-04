<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: /serviceproviderapp/frontend/login.php');
    exit;
}

require_once 'connectdb.php';

$userId = $_SESSION['user_id'] ?? null;
$user = null;

if ($userId) {
    $stmt = $conn->prepare("SELECT id, eMail, mobileNumber FROM useraccounts WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
    }

    $stmt->close();
}

$conn->close();

/*
|--------------------------------------------------------------------------
| Load the frontend design
|--------------------------------------------------------------------------
*/
require 'frontend/dashboard.php';