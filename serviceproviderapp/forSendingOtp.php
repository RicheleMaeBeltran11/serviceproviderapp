<?php
header('Content-Type: application/json');
include 'connectdb.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conn->prepare("SELECT id, mobileNumber, smsString, otpNumber FROM forsendingotp WHERE status = 0 ORDER BY created_at ASC");
    $stmt->execute();
    $result = $stmt->get_result();
    
    $pending = [];
    while ($row = $result->fetch_assoc()) {
        $pending[] = [
            'id' => $row['id'],
            'mobileNumber' => $row['mobileNumber'],
            'smsString' => $row['smsString'],
            'otpNumber' => $row['otpNumber']
        ];
    }
    
    echo json_encode($pending);
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid method']);
}
$conn->close();
?>
