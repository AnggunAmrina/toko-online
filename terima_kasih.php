<?php
require_once 'header.php';

// Cek apakah ada ID order di session, jika tidak, redirect
if (!isset($_SESSION['last_order_id'])) {
    header('Location: index.php');
    exit();
}

$order_id = $_SESSION['last_order_id'];

// Hapus session agar halaman tidak bisa di-refresh dengan data yang sama
unset($_SESSION['last_order_id']);
?>

<div class="py-5 text-center">
    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
    <h1 class="mt-3">Terima Kasih!</h1>
    <p class="lead">Pesanan Anda telah berhasil kami terima.</p>
    <p>Nomor Pesanan Anda adalah: <strong>#<?php echo $order_id; ?></strong></p>
    <hr>
    <p>Kami akan segera memproses pesanan Anda setelah pembayaran kami terima.</p>
    <a href="index.php" class="btn btn-primary mt-3">Kembali ke Halaman Utama</a>
</div>

<?php
require_once 'footer.php';
?>