<?php
header('Content-Type: application/json');
include 'koneksi.php';

try {
    $today = date('Y-m-d');

    // Hitung Total Pesanan (Semua)
    $res_orders = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders");
    $total_orders = mysqli_fetch_assoc($res_orders)['total'];

    // Hitung Total Pelanggan (Disamakan dengan jumlah pesanan sesuai request)
    $res_cust = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders");
    $total_cust = mysqli_fetch_assoc($res_cust)['total'];

    // Hitung Pemasukan Hari Ini
    $res_rev = mysqli_query($conn, "SELECT total_price FROM orders WHERE DATE(order_date) = '$today' AND total_price != 'Menunggu'");
    $today_revenue = 0;
    while ($row = mysqli_fetch_assoc($res_rev)) {
        // Bersihkan Rp dan titik
        $clean_price = preg_replace('/[^0-9]/', '', $row['total_price']);
        $today_revenue += (int)$clean_price;
    }

    // Ambil List Pemasukan Hari Ini (Portofolio)
    $res_list = mysqli_query($conn, "SELECT customer_name, service_name, total_price, order_date FROM orders WHERE DATE(order_date) = '$today' AND total_price != 'Menunggu' ORDER BY order_date DESC");
    $portfolio = [];
    while ($row = mysqli_fetch_assoc($res_list)) {
        $portfolio[] = $row;
    }

    echo json_encode([
        "status" => "success",
        "total_orders" => (int)$total_orders,
        "total_customers" => (int)$total_cust,
        "today_revenue" => $today_revenue,
        "portfolio" => $portfolio
    ]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "msg" => $e->getMessage()]);
}
?>
