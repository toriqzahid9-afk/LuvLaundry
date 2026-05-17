<?php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_name = $_POST['service_name'] ?? '';
    $total_price  = $_POST['total_price'] ?? '';
    
    // Generate simple Order ID
    $order_id = "LW-" . rand(1000, 9999);

    if (empty($service_name) || empty($total_price)) {
        echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
        exit;
    }

    // Use Prepared Statement for security
    $stmt = $conn->prepare("INSERT INTO orders (order_id, service_name, total_price) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $order_id, $service_name, $total_price);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Pesanan berhasil disimpan']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan pesanan: ' . $conn->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>
