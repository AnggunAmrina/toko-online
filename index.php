<?php
require_once 'config.php';
require_once 'header.php';
?>

<!-- Hero Banner -->
<div class="container-fluid p-0 mb-5">
    <div style="background: linear-gradient(to right, #A2D2FF, #D7E5FF); height: 400px;" class="position-relative hero-banner">
        <div class="position-relative h-100 d-flex flex-column justify-content-center align-items-center text-center">
            <h1 class="display-3 fw-bold" style="color: #2c3e50;">Selamat Datang di Krimpy!</h1>
            <p class="lead fw-normal" style="color: #2c3e50;">Aneka snack renyah dan lezat untuk menemani harimu.</p>
            <a class="btn btn-primary btn-lg" href="#produk">Lihat Produk</a>
        </div>
    </div>
</div>


<div class="container" id="produk">
    <div class="row">
        <div class="col-12 text-center">
            <h2 class="mb-5">Produk Kami</h2>
        </div>
    </div>

    <div class="row">
        <?php
        require_once 'produk_data.php';

        foreach ($products as $product) {
        ?>
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal" data-image-url="asset/img/<?php echo htmlspecialchars($product['gambar']); ?>" data-image-title="<?php echo htmlspecialchars($product['nama']); ?>">
                        <img src="asset/img/<?php echo htmlspecialchars($product['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['nama']); ?>" style="height: 200px; object-fit: cover; cursor: pointer;">
                    </a>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($product['nama']); ?></h5>
                        <p class="card-text flex-grow-1 text-muted"><?php echo htmlspecialchars($product['deskripsi']); ?></p>
                        <h6 class="card-subtitle mb-2 fw-bold">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?>
                            <?php if (isset($product['berat'])):
                            ?>
                                <span class="text-muted fw-normal">/ <?php echo htmlspecialchars($product['berat']); ?></span>
                            <?php endif; ?>
                        </h6>
                        
                        <?php if (isset($product['variants'])):
                        ?>
                            <button type="button" class="btn btn-primary mt-auto" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#variantModal"
                                    data-product-id="<?php echo $product['id']; ?>"
                                    data-product-name="<?php echo htmlspecialchars($product['nama']); ?>"
                                    data-variants='<?php echo json_encode($product['variants']); ?>'>
                                Pilih Rasa
                            </button>
                        <?php else: ?>
                            <a href="aksi_keranjang.php?act=add&id=<?php echo $product['id']; ?>&ref=index.php" class="btn btn-primary mt-auto">Tambah ke Keranjang</a>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </div>
</div>

<?php
require_once 'footer.php';
?>
