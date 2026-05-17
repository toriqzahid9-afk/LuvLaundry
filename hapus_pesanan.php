<?php
include 'koneksi.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = isset($_POST['order_id']) ? mysqli_real_escape_string($conn, $_POST['order_id']) : "";

    if (empty($order_id)) {
        echo json_encode(['status' => 'error', 'msg' => 'ID Pesanan tidak valid']);
        exit;
    }

    $sql = "DELETE FROM orders WHERE order_id = '$order_id'";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'msg' => 'Pesanan berhasil dihapus']);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Gagal menghapus database: ' . mysqli_error($conn)]);
    }
} else {
    echo json_encode(['status' => 'error', 'msg' => 'Invalid request method']);
}
?>
