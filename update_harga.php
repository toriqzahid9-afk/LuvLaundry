<?php
header('Content-Type: application/json');
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? '';
    $total_price = $_POST['total_price'] ?? '';

    if (empty($order_id) || empty($total_price)) {
        echo json_encode(['status' => 'error', 'msg' => 'Data tidak lengkap']);
        exit;
    }

    $stmt = $conn->prepare("UPDATE orders SET total_price = ? WHERE order_id = ?");
    $stmt->bind_param("ss", $total_price, $order_id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'msg' => 'Harga berhasil diupdate']);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Gagal mengupdate database']);
    }

    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'msg' => 'Invalid request method']);
}
$conn->close();
?>
