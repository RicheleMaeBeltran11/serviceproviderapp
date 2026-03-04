<?php
header("Content-Type: application/json");
include "connectdb.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['eMail'] ?? '';
    $mobile = $_POST['mobileNumber'] ?? '';
    $password = $_POST['passwd'] ?? '';

    if (empty($email) || empty($mobile) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "All fields required"]);
        exit();
    }

    // Normalize mobile
    $mobile = preg_replace('/[^0-9]/', '', $mobile);
    if (strlen($mobile) == 11 && $mobile[0] == '0') {
        $mobile = '63' . substr($mobile, 1);
    } elseif (strlen($mobile) != 12 || substr($mobile, 0, 2) != '63') {
        echo json_encode(["status" => "error", "message" => "Invalid mobile format"]);
        exit();
    }

    // Check duplicates
    $check = $conn->prepare("SELECT id FROM useraccounts WHERE eMail = ? OR mobileNumber = ?");
    $check->bind_param("ss", $email, $mobile);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "Email or mobile exists"]);
        exit();
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO useraccounts (eMail, mobileNumber, passwd) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $mobile, $hashed);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "User created"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to create user"]);
    }
    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid method"]);
}
$conn->close();
?>