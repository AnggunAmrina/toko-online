<?php
require_once 'header.php';

// --- LOGIKA LOGIN ---
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Untuk contoh ini, username dan password di-hardcode.
    // Dalam aplikasi nyata, gunakan database dengan password yang di-hash.
    $admin_user = 'admin';
    $admin_pass = 'admin123';

    if ($_POST['username'] == $admin_user && $_POST['password'] == $admin_pass) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: index.php');
        exit();
    } else {
        $error = 'Username atau password salah!';
    }
}
// --- AKHIR LOGIKA LOGIN ---

// Jika admin belum login, tampilkan halaman login
if (!isset($_SESSION['admin_logged_in'])):
?>
<div class="container">
    <div class="row justify-content-center align-items-center" style="height:100vh;">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title text-center mb-4">Admin Login</h3>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <form action="index.php" method="post">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" id="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
// Jika admin sudah login, tampilkan dasbor
else:
    // Ambil data statistik
    $total_produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products"))['total'];
    $total_pesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders"))['total'];
    $total_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
    $pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) as total FROM orders WHERE status = 'Completed'"))['total'];
?>
    <h1 class="mb-4">Dashboard</h1>
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-box-seam"></i> Total Produk</h5>
                    <p class="card-text fs-4"><?php echo $total_produk; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-receipt"></i> Total Pesanan</h5>
                    <p class="card-text fs-4"><?php echo $total_pesanan; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-people"></i> Total User</h5>
                    <p class="card-text fs-4"><?php echo $total_user; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-cash-stack"></i> Pendapatan</h5>
                    <p class="card-text fs-4">Rp <?php echo number_format($pendapatan, 0, ',', '.'); ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <h4>Selamat Datang di Panel Admin</h4>
        <p>Dari sini Anda dapat mengelola produk dan melihat pesanan yang masuk.</p>
    </div>

<?php
endif;
require_once 'footer.php';
?>