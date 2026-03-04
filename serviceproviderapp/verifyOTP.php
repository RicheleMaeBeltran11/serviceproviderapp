<?php
header('Content-Type: application/json');
session_start();

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

$otp = trim($_POST['otp'] ?? '');
$newPassword = trim($_POST['newPassword'] ?? '');

if (empty($otp) || empty($newPassword)) {
    echo json_encode(['status' => 'error', 'message' => 'OTP and new password are required']);
    exit;
}

try {
    // Verify OTP from database
    $stmt = $pdo->prepare("SELECT user_id, expires_at FROM password_reset_otp WHERE otp = ? AND used = 0 ORDER BY created_at DESC LIMIT 1");
    $stmt->execute([$otp]);
    $otpRecord = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$otpRecord) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid OTP']);
        exit;
    }

    // Check if OTP is expired
    if (strtotime($otpRecord['expires_at']) < time()) {
        echo json_encode(['status' => 'error', 'message' => 'OTP has expired']);
        exit;
    }

    // Hash the new password
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    // Update user password
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->execute([$hashedPassword, $otpRecord['user_id']]);

    // Mark OTP as used
    $stmt = $pdo->prepare("UPDATE password_reset_otp SET used = 1 WHERE otp = ?");
    $stmt->execute([$otp]);

    // Clear session
    unset($_SESSION['otp']);
    unset($_SESSION['otp_user_id']);
    unset($_SESSION['otp_expiry']);

    echo json_encode(['status' => 'success', 'message' => 'Password reset successfully']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Server error: ' . $e->getMessage()]);
}
?>
