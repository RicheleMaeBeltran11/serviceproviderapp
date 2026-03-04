<?php
header('Content-Type: application/json');
include 'connectdb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    $otpNumber = $_POST['otpNumber'] ?? '';

    if ($id <= 0 || empty($otpNumber)) {
        echo json_encode(['status' => 'error', 'message' => 'ID and OTP required']);
        exit;
    }

    // 1. Update smsforotp status to 1 (sent/used)
    $stmt = $conn->prepare("UPDATE smsforotp SET status = 1 WHERE otpNumber = ? AND status = 0");
    $stmt->bind_param("s", $otpNumber);
    $stmt->execute();
    $stmt->close();

    // 2. Update forsendingotp status to 1 (sent)
    $stmt2 = $conn->prepare("UPDATE forsendingotp SET status = 1 WHERE id = ? AND otpNumber = ?");
    $stmt2->bind_param("is", $id, $otpNumber);

    if ($stmt2->execute()) {
        if ($stmt2->affected_rows > 0) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Marked as sent'
            ]);
        } else {
            echo json_encode([
                'status' => 'warning',
                'message' => 'Already processed'
            ]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update']);
    }

    $stmt2->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid method']);
}

$conn->close();
?>
