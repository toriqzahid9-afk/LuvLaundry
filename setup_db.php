<?php
require_once 'db.php';

// SQL to create users table
$table_sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$response = [];

if ($conn->query($table_sql) === TRUE) {
    $response[] = "Tabel 'users' berhasil dibuat atau sudah ada.";
    
    // Hash password for admins (130408)
    $password_hash = password_hash('130408', PASSWORD_DEFAULT);
    $role = 'admin';
    
    // List of legacy and new admin emails to insert for seamless compatibility
    $admins = [
        'admin1@laundry.id',
        'admin1@luvlaundry.com',
        'admin@luvlaundry.com',
        'admin',
        'admin@id'
    ];
    
    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE password = VALUES(password)");
    
    foreach ($admins as $admin_user) {
        $stmt->bind_param("sss", $admin_user, $password_hash, $role);
        if ($stmt->execute()) {
            $response[] = "Pengguna admin '$admin_user' berhasil disinkronkan dengan password '130408'.";
        } else {
            $response[] = "Gagal menyinkronkan '$admin_user': " . $stmt->error;
        }
    }
    
    $stmt->close();
} else {
    $response[] = "Gagal membuat tabel: " . $conn->error;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup | LuvLaundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-[#0f172a] text-white min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-slate-900/50 backdrop-blur-md border border-white/5 p-8 rounded-[2.5rem] text-center shadow-2xl">
        <div class="w-16 h-16 bg-indigo-600/10 border border-indigo-500/20 text-indigo-400 rounded-2xl flex items-center justify-center mx-auto mb-6">
            <i class="ph ph-database text-3xl"></i>
        </div>
        <h2 class="text-2xl font-bold mb-4">Database Setup</h2>
        <div class="space-y-3 text-left bg-slate-950/50 p-4 rounded-2xl border border-white/5 text-sm mb-6 max-h-60 overflow-y-auto">
            <?php foreach ($response as $msg): ?>
                <div class="flex items-start gap-2">
                    <i class="ph ph-check-circle text-green-400 text-lg mt-0.5 flex-shrink-0"></i>
                    <p class="text-slate-300 leading-relaxed"><?= htmlspecialchars($msg) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="text-xs text-slate-500 mb-8 leading-relaxed">
            Tabel database untuk sistem autentikasi server-side LuvLaundry telah berhasil dipersiapkan secara aman.
        </p>
        <a href="landing.html" class="block w-full py-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold transition-all shadow-lg shadow-indigo-600/20 active:scale-95">
            Menuju Halaman Login
        </a>
    </div>
</body>
</html>
