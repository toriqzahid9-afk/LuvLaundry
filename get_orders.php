<?php
include 'koneksi.php';

// Ambil data pesanan terbaru
$sql = "SELECT * FROM orders ORDER BY order_date DESC LIMIT 10";
$result = mysqli_query($conn, $sql);

$orders = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Format tanggal agar lebih enak dibaca
        $row['formatted_date'] = date('d M Y', strtotime($row['order_date']));
        $orders[] = $row;
    }
    echo json_encode(["status" => "success", "data" => $orders]);
} else {
    echo json_encode(["status" => "error", "msg" => mysqli_error($conn)]);
}
?>
