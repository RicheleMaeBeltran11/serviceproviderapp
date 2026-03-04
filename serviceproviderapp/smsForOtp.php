<?php
header('Content-Type: application/json');
include 'connectdb.php';

$action = $_POST['action'] ?? '';

if ($action === 'send_otp') {
    $mobileNumber = $_POST['mobileNumber'] ?? '';
    
    if (empty($mobileNumber)) {
        echo json_encode(['status' => 'error', 'message' => 'Mobile number required']);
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
    
    $stmt = $conn->prepare("SELECT id FROM useraccounts WHERE mobileNumber = ?");
    $stmt->bind_param("s", $mobileNumber);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['status' => 'error', 'message' => 'User not found']);
        exit;
    }
    
    $otp = rand(100000, 999999);
    $sms_message = "Your OTP for password reset is: $otp. Valid for 10 minutes. One time use.";
    
    // Insert into smsforotp (status=0, expiredAt = NOW() + 10 min)
    $stmt = $conn->prepare("INSERT INTO smsforotp (mobileNumber, smsString, otpNumber, status, expiredAt) VALUES (?, ?, ?, 0, DATE_ADD(NOW(), INTERVAL 10 MINUTE))");
    $stmt->bind_param("sss", $mobileNumber, $sms_message, $otp);
    
    if ($stmt->execute()) {
        // Insert into forsendingotp (queue for Android)
        // Inside the if ($stmt->execute()) block, when inserting to forsendingotp
        $stmt2 = $conn->prepare("INSERT INTO forsendingotp (mobileNumber, smsString, otpNumber, status) VALUES (?, ?, ?, ?)");
        $status = 0;
        $stmt2->bind_param("sssi", $mobileNumber, $sms_message, $otp, $status);
        $stmt2->execute();
        $stmt2->close();
        
        echo json_encode([
            'status' => 'success', 
            'message' => 'OTP queued for sending via Android app'
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to generate OTP']);
    }
    $stmt->close();
    exit;
}

// for change password using OTP
if ($action === 'changepassword') {
    $mobileNumber = $_POST['mobileNumber'] ?? '';
    $otp = $_POST['otp'] ?? '';
    $newpassword = $_POST['newpassword'] ?? '';
    
    if (empty($mobileNumber) || empty($otp) || empty($newpassword)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields required']);
        exit;
    }
    
    // Normalize mobile - remove all non-digits
    $mobileNumber = preg_replace('/[^0-9]/', '', $mobileNumber);
    
    // Convert various formats to standard 63 format
    if (strlen($mobileNumber) == 11 && $mobileNumber[0] == '0') {
        // 09XXXXXXXXX → 639XXXXXXXXX
        $mobileNumber = '63' . substr($mobileNumber, 1);
    } elseif (strlen($mobileNumber) == 10) {
        // 9XXXXXXXXX → 639XXXXXXXXX
        $mobileNumber = '63' . $mobileNumber;
    } elseif (strlen($mobileNumber) == 12 && substr($mobileNumber, 0, 2) == '63') {
        // Already in 639XXXXXXXXX format
        // Do nothing
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid mobile format']);
        exit;
    }
    
    // Verify OTP: status=0 (pending) or status=1 (sent) - both are valid
    $stmt = $conn->prepare("SELECT id FROM smsforotp WHERE mobileNumber = ? AND otpNumber = ? AND (status = 0 OR status = 1) ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("ss", $mobileNumber, $otp);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Debug logging
    error_log("🔍 Looking for OTP: mobileNumber=$mobileNumber, otp=$otp");
    error_log("📊 Found " . $result->num_rows . " matching OTP(s)");
    
    if ($result->num_rows === 0) {
        // Check if OTP exists but with wrong status
        $debugStmt = $conn->prepare("SELECT id, status FROM smsforotp WHERE mobileNumber = ? AND otpNumber = ?");
        $debugStmt->bind_param("ss", $mobileNumber, $otp);
        $debugStmt->execute();
        $debugResult = $debugStmt->get_result();
        
        if ($debugResult->num_rows > 0) {
            $debugRow = $debugResult->fetch_assoc();
            error_log("❌ OTP exists but status=" . $debugRow['status'] . " (we need 0 or 1)");
        } else {
            error_log("❌ OTP not found in database at all");
        }
        
        echo json_encode(['status' => 'error', 'message' => 'Invalid or expired OTP']);
        exit;
    }
    
    $row = $result->fetch_assoc();
    $otp_id = $row['id'];
    
    // Update password
    $hashed_password = password_hash($newpassword, PASSWORD_DEFAULT);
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
