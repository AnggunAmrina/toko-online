<?php
session_start();
require_once 'config.php';
require_once 'produk_data.php';

// 1. Keamanan: Cek login dan keranjang
if (!isset($_SESSION['user_id']) || empty($_SESSION['keranjang'])) {
    header('Location: index.php');
    exit();
}

// 2. Keamanan: Cek metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: checkout.php');
    exit();
}

// --- Logika Inti Dimulai ---

$products_by_id = [];
foreach ($products as $product) {
    $products_by_id[$product['id']] = $product;
}

// 3. Keamanan: Hitung ulang total di sisi server
$server_calculated_total = 0;
foreach ($_SESSION['keranjang'] as $cart_key => $jumlah) {
    $key_parts = explode('-', $cart_key, 2);
    $id = (int)$key_parts[0];
    if (isset($products_by_id[$id])) {
        $server_calculated_total += $products_by_id[$id]['harga'] * $jumlah;
    }
}

if ($server_calculated_total <= 0) {
    header('Location: index.php');
    exit();
}

$user_id = $_SESSION['user_id'];

mysqli_begin_transaction($conn);

try {
    // 4. Masukkan ke tabel 'orders'
    $status = 'Pending';
    $query_order = "INSERT INTO orders (user_id, total, status) VALUES (?, ?, ?)";
    $stmt_order = mysqli_prepare($conn, $query_order);
    mysqli_stmt_bind_param($stmt_order, "ids", $user_id, $server_calculated_total, $status);
    mysqli_stmt_execute($stmt_order);

    $order_id = mysqli_insert_id($conn);
    if ($order_id == 0) {
        throw new Exception("Gagal membuat data pesanan.");
    }

    // 5. Masukkan setiap item ke tabel 'order_items' dengan kolom variant
    $query_items = "INSERT INTO order_items (order_id, product_id, variant, jumlah, harga) VALUES (?, ?, ?, ?, ?)";
    $stmt_items = mysqli_prepare($conn, $query_items);

    foreach ($_SESSION['keranjang'] as $cart_key => $jumlah) {
        $key_parts = explode('-', $cart_key, 2);
        $id = (int)$key_parts[0];
        $variant = isset($key_parts[1]) ? str_replace('-', ' ', $key_parts[1]) : null;

        if (isset($products_by_id[$id])) {
            $product = $products_by_id[$id];
            $product_id = $product['id'];
            $harga = $product['harga'];
            // Tipe data untuk bind_param: i (integer), s (string)
            mysqli_stmt_bind_param($stmt_items, "isisi", $order_id, $product_id, $variant, $jumlah, $harga);
            mysqli_stmt_execute($stmt_items);
        }
    }

    mysqli_commit($conn);

    $_SESSION['last_order_id'] = $order_id;
    $_SESSION['keranjang'] = [];

    header('Location: terima_kasih.php');
    exit();

} catch (Exception $e) {
    mysqli_rollback($conn);
    // Untuk debugging, bisa dicatat ke log: error_log($e->getMessage());
    $_SESSION['checkout_error'] = "Terjadi kesalahan saat memproses pesanan Anda. Silakan coba lagi.";
    header('Location: checkout.php');
    exit();
}
?>