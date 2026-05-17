<?php
header('Content-Type: application/json');
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? '';
    $status = $_POST['status'] ?? '';

    if (empty($order_id) || empty($status)) {
        echo json_encode(['status' => 'error', 'msg' => 'Data tidak lengkap']);
        exit;
    }

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    $stmt->bind_param("ss", $status, $order_id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['status' => 'success', 'msg' => 'Status berhasil diupdate']);
        } else {
            // Cek apakah order_id ada atau tidak
            $check = $conn->prepare("SELECT order_id FROM orders WHERE order_id = ?");
            $check->bind_param("s", $order_id);
            $check->execute();
            $res = $check->get_result();
            if ($res->num_rows === 0) {
                echo json_encode(['status' => 'error', 'msg' => "ID Pesanan #$order_id tidak ditemukan di database"]);
            } else {
                echo json_encode(['status' => 'success', 'msg' => 'Status sudah sama, tidak ada perubahan']);
            }
            $check->close();
        }
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Gagal eksekusi query: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'msg' => 'Invalid request method']);
}
$conn->close();
?>
