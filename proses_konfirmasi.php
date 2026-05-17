<?php
include 'koneksi.php';

header('Content-Type: application/json');

// Generate unique order ID
$order_id = "LW-" . rand(1000, 9999); 

// Ambil data yang dikirim dari frontend
$customer_name = isset($_POST['customer_name']) ? mysqli_real_escape_string($conn, $_POST['customer_name']) : "";
$phone         = isset($_POST['phone']) ? mysqli_real_escape_string($conn, $_POST['phone']) : "";
$service_name  = isset($_POST['service_name']) ? mysqli_real_escape_string($conn, $_POST['service_name']) : "";
$weight_qty    = isset($_POST['weight_qty']) ? mysqli_real_escape_string($conn, $_POST['weight_qty']) : "";
$total_price   = isset($_POST['total_price']) ? mysqli_real_escape_string($conn, $_POST['total_price']) : "";
$pickup_date   = isset($_POST['pickup_date']) ? mysqli_real_escape_string($conn, $_POST['pickup_date']) : NULL;
$pickup_time   = isset($_POST['pickup_time']) ? mysqli_real_escape_string($conn, $_POST['pickup_time']) : "";
$address       = isset($_POST['address']) ? mysqli_real_escape_string($conn, $_POST['address']) : "";
$status        = "DIJEMPUT"; // Status awal

// Format tanggal untuk MySQL jika ada
$date_val = ($pickup_date == "" || $pickup_date == "NULL") ? "NULL" : "'$pickup_date'";

// Query simpan ke tabel 'orders'
$sql = "INSERT INTO orders (order_id, customer_name, phone, service_name, weight_qty, total_price, pickup_date, pickup_time, address, status) 
        VALUES ('$order_id', '$customer_name', '$phone', '$service_name', '$weight_qty', '$total_price', $date_val, '$pickup_time', '$address', '$status')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success", "msg" => "Pesanan berhasil dibuat!", "order_id" => $order_id]);
} else {
    echo json_encode(["status" => "error", "msg" => "Gagal simpan: " . mysqli_error($conn)]);
}
?>