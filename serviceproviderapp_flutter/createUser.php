<?php
include 'connectdb.php';

$email = $_POST['email'];
$phone = $_POST['phone'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO useraccounts (eMail, mobileNumber, passwd) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $email, $phone, $password);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'User created']);
} else {
    echo json_encode(['success' => false, 'error' => $conn->error]);
}

$stmt->close();
$conn->close();
?>
