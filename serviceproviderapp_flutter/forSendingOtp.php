<?php
header('Content-Type: application/json');
include 'connectdb.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conn->prepare("SELECT id, mobileNumber, message as smsString, status FROM forsendingotp WHERE status = 'pending' ORDER BY created_at ASC LIMIT 10");
    $stmt->execute();
    $result = $stmt->get_result();
    
    $pending = [];
    while ($row = $result->fetch_assoc()) {
        $pending[] = [
            'id' => $row['id'],
            'mobileNumber' => $row['mobileNumber'],
            'smsString' => $row['smsString'],
            'status' => $row['status']
        ];
    }
    
    echo json_encode($pending);
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid method. Use GET']);
}
$conn->close();
?>
