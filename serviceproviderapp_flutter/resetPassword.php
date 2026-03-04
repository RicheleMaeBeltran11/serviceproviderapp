<?php
header('Content-Type: application/json');
include 'connectdb.php';

$action = $_POST['action'] ?? 'changepassword';

if ($action === 'changepassword') {
    $mobileNumber = $_POST['mobileNumber'] ?? $_POST['phone'] ?? '';
    $otp = $_POST['otp'] ?? '';
    $newPassword = $_POST['newPassword'] ?? $_POST['newpassword'] ?? '';
    
    if (empty($mobileNumber) || empty($otp) || empty($newPassword)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields required']);
        exit;
    }
    
    // Normalize mobile
    $mobileNumber = preg_replace('/[^0-9]/', '', $mobileNumber);
    if (strlen($mobileNumber) == 11 && $mobileNumber[0] == '0') {
        $mobileNumber = '63' . substr($mobileNumber, 1);
    } elseif (strlen($mobileNumber) != 12 || substr($mobileNumber, 0, 2) != '63') {
        echo json_encode(['status' => 'error', 'message' => 'Invalid mobile format']);
        exit;
    }
    
    // Verify OTP: status=0, valid
    $stmt = $conn->prepare("SELECT id FROM smsforotp WHERE mobileNumber = ? AND otpNumber = ? AND status = 0 ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("ss", $mobileNumber, $otp);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid or expired OTP']);
        exit;
    }
    
    $row = $result->fetch_assoc();
    $otp_id = $row['id'];
    
    // Update password
    $hashed_password = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE useraccounts SET passwd = ? WHERE mobileNumber = ?");
    $stmt->bind_param("ss", $hashed_password, $mobileNumber);
    
    if ($stmt->execute()) {
        // Mark OTP as used (status=1)
        $stmt = $conn->prepare("UPDATE smsforotp SET status = 1 WHERE id = ?");
        $stmt->bind_param("i", $otp_id);
        $stmt->execute();
        
        echo json_encode(['status' => 'success', 'message' => 'Password changed successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to change password']);
    }
    $stmt->close();
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
$conn->close();
?>
