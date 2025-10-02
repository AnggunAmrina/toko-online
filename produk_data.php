<?php
require_once 'config.php'; // Menghubungkan ke database

$products = [];
$query = "SELECT * FROM products ORDER BY id ASC";
$result = mysqli_query($conn, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Konversi tipe data jika perlu, misal harga ke integer
        $row['id'] = (int)$row['id'];
        $row['harga'] = (int)$row['harga'];

        // Penanganan khusus untuk produk dengan ID 4 (Saleis) untuk menambahkan varian
        // Ini adalah cara cepat, idealnya data varian juga ada di database
        if ($row['id'] == 4) {
            $row['variants'] = ['Cokelat', 'Keju', 'Almond', 'Nanas'];
        }

        $products[] = $row;
    }
}

?>
