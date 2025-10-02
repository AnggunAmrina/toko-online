<?php
require_once 'header.php';
require_once 'produk_data.php';

// Logika untuk membersihkan sesi lama jika formatnya tidak sesuai
if (!empty($_SESSION['keranjang'])) {
    $first_key = key($_SESSION['keranjang']);
    if (is_int($first_key) && is_array($_SESSION['keranjang'][$first_key])) {
        $_SESSION['keranjang'] = [];
    }
}

$products_by_id = [];
foreach ($products as $product) {
    $products_by_id[$product['id']] = $product;
}
?>

<h1 class="mb-4">Keranjang Belanja</h1>

<div id="cart-container">
    <?php if (empty($_SESSION['keranjang'])):
    ?>
        <div class="alert alert-info">
            Keranjang belanja Anda kosong. Silakan kembali ke <a href="index.php">halaman produk</a>.
        </div>
    <?php else:
    ?>
        <div id="cart-view">
            <form action="aksi_keranjang.php?act=update" method="post" id="cart-form">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 50%;">Produk</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center" style="width: 120px;">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $total = 0;
                            foreach ($_SESSION['keranjang'] as $cart_key => $jumlah):
                                // Pecah kunci keranjang untuk mendapatkan ID dan Varian
                                $key_parts = explode('-', $cart_key, 2);
                                $id = (int)$key_parts[0];
                                $variant = isset($key_parts[1]) ? str_replace('-', ' ', $key_parts[1]) : null;

                                if (!isset($products_by_id[$id])) continue;

                                $product = $products_by_id[$id];
                                $subtotal = $product['harga'] * $jumlah;
                                $total += $subtotal;
                            ?>
                            <tr class="cart-item-row" id="row-<?php echo htmlspecialchars($cart_key); ?>" data-price="<?php echo $product['harga']; ?>">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="asset/img/<?php echo htmlspecialchars($product['gambar']); ?>" alt="<?php echo htmlspecialchars($product['nama']); ?>" style="width: 60px; height: 60px; object-fit: cover; margin-right: 15px; border-radius: 0.25rem;">
                                        <div>
                                            <h6 class="mb-0"><?php echo htmlspecialchars($product['nama']); ?></h6>
                                            <?php if ($variant):
                                            ?>
                                                <small class="text-muted">Rasa: <?php echo htmlspecialchars($variant); ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></td>
                                <td class="text-center">
                                    <input type="number" name="jumlah[<?php echo htmlspecialchars($cart_key); ?>]" value="<?php echo $jumlah; ?>" min="0" class="form-control text-center quantity-input">
                                </td>
                                <td class="text-end subtotal-cell">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                                <td class="text-center">
                                    <a href="aksi_keranjang.php?act=delete&key=<?php echo htmlspecialchars($cart_key); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus item ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end h4">Total</th>
                                <th class="text-end h4" id="grand-total-cell">Rp <?php echo number_format($total, 0, ',', '.'); ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="d-flex flex-column flex-md-row justify-content-between">
                    <div class="mb-2 mb-md-0">
                        <a href="aksi_keranjang.php?act=clear" class="btn btn-warning" onclick="return confirm('Yakin ingin mengosongkan keranjang?')">
                            <i class="bi bi-cart-x"></i> Kosongkan Keranjang
                        </a>
                    </div>
                    <a href="checkout.php" class="btn btn-primary">
                        Lanjutkan ke Checkout <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>

<div id="cart-empty-template" style="display: none;">
    <div class="alert alert-info">
        Keranjang belanja Anda kosong. Silakan kembali ke <a href="index.php">halaman produk</a>.
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cartContainer = document.getElementById('cart-container');
    if (!cartContainer) return;

    let debounceTimer;

    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(number).replace('Rp', 'Rp ');
    }

    function updateGrandTotal() {
        let grandTotal = 0;
        const rows = cartContainer.querySelectorAll('.cart-item-row');
        
        rows.forEach(row => {
            const quantityInput = row.querySelector('.quantity-input');
            const price = parseFloat(row.dataset.price);
            const quantity = parseInt(quantityInput.value, 10);
            if (!isNaN(price) && !isNaN(quantity) && quantity >= 0) {
                grandTotal += price * quantity;
            }
        });
        
        const grandTotalCell = document.getElementById('grand-total-cell');
        if (grandTotalCell) {
            grandTotalCell.textContent = formatRupiah(grandTotal);
        }

        if (rows.length === 0) {
            const cartView = document.getElementById('cart-view');
            const emptyTemplate = document.getElementById('cart-empty-template');
            if(cartView && emptyTemplate) {
                cartView.remove();
                cartContainer.innerHTML = emptyTemplate.innerHTML;
            }
        }
    }

    function updateCartOnServer(cartKey, jumlah) {
        const formData = new FormData();
        formData.append('cart_key', cartKey);
        formData.append('jumlah', jumlah);

        fetch('aksi_keranjang.php?act=ajax_update', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Server cart updated.');
                if (data.removed) {
                    const rowToRemove = document.getElementById('row-' + data.cart_key);
                    if(rowToRemove) {
                        rowToRemove.remove();
                        updateGrandTotal();
                    }
                }
            } else { console.error('Failed to update server cart.'); }
        })
        .catch(error => console.error('Error:', error));
    }

    cartContainer.addEventListener('input', function(event) {
        if (event.target.classList.contains('quantity-input')) {
            const input = event.target;
            const row = input.closest('.cart-item-row');
            const subtotalCell = row.querySelector('.subtotal-cell');
            const price = parseFloat(row.dataset.price);
            const quantity = parseInt(input.value, 10);

            if (!isNaN(price) && !isNaN(quantity) && quantity >= 0) {
                subtotalCell.textContent = formatRupiah(price * quantity);
            } else if (quantity < 0) {
                input.value = 0;
                subtotalCell.textContent = formatRupiah(0);
            }

            updateGrandTotal();

            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                const cartKey = input.name.match(/\[(.*?)\]/)[1];
                if (!isNaN(quantity) && quantity >= 0) {
                    updateCartOnServer(cartKey, quantity);
                }
            }, 500);
        }
    });
});
</script>

<?php
require_once 'footer.php';
?>