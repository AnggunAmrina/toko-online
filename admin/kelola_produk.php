<?php
require_once 'header.php';

// Default action
$action = isset($_GET['action']) ? $_GET['action'] : 'view';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// --- LOGIKA CRUD ---

// Proses Tambah Produk
if (isset($_POST['save'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga = (int)$_POST['harga'];
    
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "../img/";
        $gambar = basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $gambar;
        // Pindahkan file ke folder img
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
    }

    $query = "INSERT INTO products (nama, deskripsi, harga, gambar) VALUES ('$nama', '$deskripsi', $harga, '$gambar')";
    mysqli_query($conn, $query);
    header('Location: kelola_produk.php');
    exit();
}

// Proses Update Produk
if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga = (int)$_POST['harga'];
    
    $gambar = mysqli_real_escape_string($conn, $_POST['gambar_lama']);
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "../img/";
        $gambar = basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $gambar;
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
    }

    $query = "UPDATE products SET nama='$nama', deskripsi='$deskripsi', harga=$harga, gambar='$gambar' WHERE id=$id";
    mysqli_query($conn, $query);
    header('Location: kelola_produk.php');
    exit();
}

// Proses Hapus Produk
if ($action == 'delete' && $id > 0) {
    // Cek apakah produk ada di order_items
    $check_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM order_items WHERE product_id=$id");
    $check_result = mysqli_fetch_assoc($check_query);

    if ($check_result['count'] > 0) {
        // Jika produk sudah ada di pesanan, jangan hapus
        $_SESSION['error_message'] = "Produk tidak dapat dihapus karena sudah menjadi bagian dari pesanan yang ada.";
    } else {
        // Jika tidak ada, lanjutkan proses hapus
        $result = mysqli_query($conn, "SELECT gambar FROM products WHERE id=$id");
        if($row = mysqli_fetch_assoc($result)) {
            if ($row['gambar'] && file_exists('../asset/img/' . $row['gambar'])) {
                unlink('../asset/img/' . $row['gambar']);
            }
        }
        mysqli_query($conn, "DELETE FROM products WHERE id=$id");
        $_SESSION['success_message'] = "Produk berhasil dihapus.";
    }
    header('Location: kelola_produk.php');
    exit();
}

// --- TAMPILAN HTML ---

switch ($action) {
    case 'add':
    case 'edit':
        $produk = ['id' => '', 'nama' => '', 'deskripsi' => '', 'harga' => '', 'gambar' => ''];
        $form_action = 'save';
        $title = "Tambah Produk Baru";

        if ($action == 'edit' && $id > 0) {
            $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
            $produk = mysqli_fetch_assoc($result);
            $form_action = 'update';
            $title = "Edit Produk";
        }
?>
        <h1 class="mb-4"><?php echo $title; ?></h1>
        <form method="post" action="kelola_produk.php" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $produk['id']; ?>">
            <input type="hidden" name="gambar_lama" value="<?php echo $produk['gambar']; ?>">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($produk['nama']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required><?php echo htmlspecialchars($produk['deskripsi']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" class="form-control" id="harga" name="harga" value="<?php echo $produk['harga']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar</label>
                <input type="file" class="form-control" id="gambar" name="gambar">
                <?php if ($produk['gambar']): ?>
                    <img src="../img/<?php echo htmlspecialchars($produk['gambar']); ?>" alt="" width="100" class="mt-2">
                <?php endif; ?>
            </div>
            <button type="submit" name="<?php echo $form_action; ?>" class="btn btn-primary">Simpan</button>
            <a href="kelola_produk.php" class="btn btn-secondary">Batal</a>
        </form>
<?php
        break;

    default: // case 'view'
?>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Kelola Produk</h1>
            <a href="?action=add" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Tambah Produk</a>
        </div>

        <?php
        if (isset($_SESSION['error_message'])) {
            echo '<div class="alert alert-danger">' . $_SESSION['error_message'] . '</div>';
            unset($_SESSION['error_message']);
        }
        if (isset($_SESSION['success_message'])) {
            echo '<div class="alert alert-success">' . $_SESSION['success_message'] . '</div>';
            unset($_SESSION['success_message']);
        }
        ?>

        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                            <tr>
                                <td><img src="../img/<?php echo htmlspecialchars($row['gambar']); ?>" alt="" width="80"></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <a href="?action=edit&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</a>
                                    <a href="?action=delete&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus produk ini?')"><i class="bi bi-trash"></i> Hapus</a>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="4" class="text-center">Belum ada produk.</td></tr>';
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