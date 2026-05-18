<?php 
session_start();
require_once 'db.php'; 

// Protect page
if (!isset($_SESSION['user_role'])) {
    header("Location: landing.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan | LuvLaundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 min-h-screen p-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center gap-4 mb-8">
            <a href="index.php" class="p-2 hover:bg-slate-200 dark:hover:bg-slate-800 rounded-full transition">
                <i class="ph ph-arrow-left text-2xl"></i>
            </a>
            <h1 class="text-3xl font-bold">Riwayat Pesanan</h1>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 dark:bg-slate-900/50 text-[10px] uppercase tracking-widest font-bold text-slate-400">
                        <tr>
                            <th class="px-6 py-4">ID Pesanan</th>
                            <th class="px-6 py-4">Layanan</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        <?php
                        $result = $conn->query("SELECT * FROM orders ORDER BY order_date DESC");
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                $status_class = $row['status'] == 'SELESAI' ? 'bg-green-100 text-green-600' : 'bg-amber-100 text-amber-600';
                                echo "<tr class='hover:bg-slate-50 dark:hover:bg-slate-700/30 transition'>
                                    <td class='px-6 py-4 font-bold text-sm'>#{$row['order_id']}</td>
                                    <td class='px-6 py-4 text-sm text-slate-500'>{$row['service_name']}</td>
                                    <td class='px-6 py-4 text-sm'>" . date('d M Y', strtotime($row['order_date'])) . "</td>
                                    <td class='px-6 py-4'><span class='px-3 py-1 {$status_class} text-[10px] font-bold rounded-full'>{$row['status']}</span></td>
                                    <td class='px-6 py-4 font-bold text-sm'>{$row['total_price']}</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='px-6 py-8 text-center text-slate-500'>Belum ada riwayat pesanan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
