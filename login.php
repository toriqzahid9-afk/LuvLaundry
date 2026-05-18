<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

// Handle customer login (direct bypass to customer role)
if (isset($_POST['customer_login']) && $_POST['customer_login'] === 'true') {
    $_SESSION['user_role'] = 'customer';
    $_SESSION['user_name'] = 'Pelanggan Setia';
    echo json_encode([
        'status' => 'success',
        'role' => 'customer',
        'name' => 'Pelanggan Setia'
    ]);
    exit();
}

// Handle admin login
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

if (empty($email) || empty($password)) {
    echo json_encode([
        'status' => 'error',
        'msg' => 'Username/Email dan password tidak boleh kosong!'
    ]);
    exit();
}

// Search user in database
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    
    // Verify password hash
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = ($user['role'] === 'admin') ? 'Admin Luv' : 'User';
        
        echo json_encode([
            'status' => 'success',
            'role' => $user['role'],
            'name' => $_SESSION['user_name']
        ]);
        exit();
    }
}

// If username not found or password verification failed
echo json_encode([
    'status' => 'error',
    'msg' => 'Akses Ditolak: Username atau Password salah!'
]);
$stmt->close();
$conn->close();
?>
