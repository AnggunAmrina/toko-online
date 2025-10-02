<?php
session_start(); // Mulai sesi di paling atas
require_once 'config.php';
require_once 'produk_data.php';

// 1. Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    // Jika belum, redirect ke halaman login
    header('Location: login.php?redirect=checkout.php');
    exit();
}

// 2. Cek apakah keranjang belanja kosong
if (empty($_SESSION['keranjang'])) {
    // Jika kosong, redirect ke halaman keranjang yang akan menampilkan pesan
    header('Location: keranjang.php');
    exit();
}

// --- Semua pengecekan selesai, sekarang baru tampilkan konten halaman ---
require_once 'header.php';

// Membuat array produk yang diindeks berdasarkan ID untuk pencarian cepat
$products_by_id = [];
foreach ($products as $product) {
    $products_by_id[$product['id']] = $product;
}

// Ambil data pengguna dari database
$user_id = $_SESSION['user_id'];
$query_user = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($query_user);

?>

<h1 class="mb-4">Checkout</h1>

<?php
if (isset($_SESSION['checkout_error'])) {
    echo '<div class="alert alert-danger">' . htmlspecialchars($_SESSION['checkout_error']) . '</div>';
    unset($_SESSION['checkout_error']);
}
?>

<div class="row g-5">
    <!-- Kolom Ringkasan Pesanan -->
    <div class="col-md-7 col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h4>Ringkasan Pesanan</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $total = 0;
                            foreach ($_SESSION['keranjang'] as $cart_key => $jumlah):
                                // Parse the cart key to get ID and variant
                                $key_parts = explode('-', $cart_key, 2);
                                $id = (int)$key_parts[0];
                                $variant = isset($key_parts[1]) ? str_replace('-', ' ', $key_parts[1]) : null;

                                if (!isset($products_by_id[$id])) continue;

                                $product = $products_by_id[$id];
                                $subtotal = $product['harga'] * $jumlah;
                                $total += $subtotal;
                            ?>
                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($product['nama']); ?>
                                    <?php if ($variant): ?>
                                        <br><small class="text-muted">Rasa: <?php echo htmlspecialchars($variant); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center"><?php echo $jumlah; ?></td>
                                <td class="text-end">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2" class="text-end h5">Total Pembayaran</th>
                                <th class="text-end h5">Rp <?php echo number_format($total, 0, ',', '.'); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <div class="card shadow-sm">
             <div class="card-header">
                <h4>Metode Pembayaran</h4>
            </div>
            <div class="card-body">
                <p>Saat ini kami hanya menerima pembayaran melalui transfer bank. Silakan lakukan pembayaran ke rekening berikut dan konfirmasi pesanan Anda.</p>
                <p class="fs-5"><strong>Bank ABC:</strong> 123-456-7890 a/n Krimpy Store</p>
            </div>
        </div>
    </div>

    <!-- Kolom Informasi Pengiriman -->
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-sm sticky-top" style="top: 80px;">
            <div class="card-header">
                <h4>Informasi Pengiriman</h4>
            </div>
            <div class="card-body">
                <p><strong>Nama:</strong><br> <?php echo htmlspecialchars($user_data['nama']); ?></p>
                <p><strong>Email:</strong><br> <?php echo htmlspecialchars($user_data['email']); ?></p>
                <p><strong>Telepon:</strong><br> <?php echo htmlspecialchars($user_data['telepon']); ?></p>
                <p class="mb-0"><strong>Alamat:</strong><br> <?php echo nl2br(htmlspecialchars($user_data['alamat'])); ?></p>
            </div>
            <div class="card-footer">
                <form action="proses_order.php" method="post">
                    <input type="hidden" name="total" value="<?php echo $total; ?>">
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Konfirmasi & Proses Pesanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<?php
require_once 'footer.php';
?>
