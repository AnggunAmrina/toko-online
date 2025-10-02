<?php
require_once 'header.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'view';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Proses Update Status
if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    mysqli_query($conn, "UPDATE orders SET status = '$status' WHERE id = $order_id");
    
    // Redirect kembali ke halaman detail
    header("Location: pesanan.php?action=detail&id=$order_id&status_updated=1");
    exit();
}

switch ($action) {
    case 'detail':
        if ($id <= 0) {
            header('Location: pesanan.php');
            exit();
        }

        // Ambil data pesanan dan user
        $query_order = "SELECT orders.*, users.nama as user_nama, users.email, users.telepon, users.alamat 
                        FROM orders 
                        JOIN users ON orders.user_id = users.id 
                        WHERE orders.id = $id";
        $result_order = mysqli_query($conn, $query_order);
        $order = mysqli_fetch_assoc($result_order);

        // Ambil item pesanan
        $query_items = "SELECT order_items.*, products.nama as product_nama 
                        FROM order_items 
                        JOIN products ON order_items.product_id = products.id 
                        WHERE order_items.order_id = $id";
        $result_items = mysqli_query($conn, $query_items);
?>
        <h1 class="mb-4">Detail Pesanan #<?php echo $order['id']; ?></h1>

        <?php if(isset($_GET['status_updated'])): ?>
            <div class="alert alert-success">Status pesanan berhasil diperbarui.</div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header"><h4>Informasi Pelanggan</h4></div>
                    <div class="card-body">
                        <p><strong>Nama:</strong> <?php echo htmlspecialchars($order['user_nama']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
                        <p><strong>Telepon:</strong> <?php echo htmlspecialchars($order['telepon']); ?></p>
                        <p><strong>Alamat:</strong><br><?php echo nl2br(htmlspecialchars($order['alamat'])); ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header"><h4>Item Pesanan</h4></div>
                    <div class="card-body">
                        <table class="table">
                            <tbody>
                            <?php while($item = mysqli_fetch_assoc($result_items)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['product_nama']); ?></td>
                                    <td class="text-center">x <?php echo $item['jumlah']; ?></td>
                                    <td class="text-end">Rp <?php echo number_format($item['harga'] * $item['jumlah'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2" class="text-end">Total</th>
                                    <th class="text-end">Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="card mt-4">
                    <div class="card-header"><h4>Status Pesanan</h4></div>
                    <div class="card-body">
                        <form method="post" action="pesanan.php">
                            <input type="hidden" name="order_id" value="<?php echo $id; ?>">
                            <div class="input-group">
                                <select name="status" class="form-select">
                                    <option value="Pending" <?php echo ($order['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Processing" <?php echo ($order['status'] == 'Processing') ? 'selected' : ''; ?>>Processing</option>
                                    <option value="Shipped" <?php echo ($order['status'] == 'Shipped') ? 'selected' : ''; ?>>Shipped</option>
                                    <option value="Completed" <?php echo ($order['status'] == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                                    <option value="Cancelled" <?php echo ($order['status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <a href="pesanan.php" class="btn btn-secondary mt-4">Kembali ke Daftar Pesanan</a>
<?php
        break;

    default: // case 'view'
?>
        <h1 class="mb-4">Daftar Pesanan</h1>
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th class="text-end">Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT orders.*, users.nama as user_nama FROM orders JOIN users ON orders.user_id = users.id ORDER BY tanggal_order DESC";
                    $result = mysqli_query($conn, $query);
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['user_nama']); ?></td>
                                <td><?php echo date('d M Y, H:i', strtotime($row['tanggal_order'])); ?></td>
                                <td class="text-end">Rp <?php echo number_format($row['total'], 0, ',', '.'); ?></td>
                                <td><span class="badge bg-info"><?php echo htmlspecialchars($row['status']); ?></span></td>
                                <td>
                                    <a href="?action=detail&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary"><i class="bi bi-eye"></i> Lihat Detail</a>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="6" class="text-center">Belum ada pesanan.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
<?php
        break;
}

require_once 'footer.php';
?>