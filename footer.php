</div> <!-- /container -->

<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5>Krimpy</h5>
                <p class="text-muted">Toko snack online terpercaya dengan berbagai macam pilihan produk berkualitas. Nikmati cemilan lezat setiap hari!</p>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Tautan Cepat</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="#produk">Produk</a></li>
                    <li><a href="keranjang.php">Keranjang</a></li>
                    <li><a href="admin/index.php">Admin</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Hubungi Kami</h5>
                <p class="text-muted">
                    <i class="bi bi-geo-alt-fill"></i> Gumiwang RT02/RW10, Purwanegara, Banjarnegara<br>
                    <i class="bi bi-envelope-fill"></i> <a href="mailto:krimkrimpy@gmail.com">krimkrimpy@gmail.com</a><br>
                    <i class="bi bi-whatsapp"></i> <a href="https://wa.me/6281234567890" target="_blank">0812-3456-7890</a>
                </p>
                <div>
                    <a href="https://www.instagram.com/krimpyy_" target="_blank" class="fs-4 me-2"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="fs-4 me-2"><i class="bi bi-facebook"></i></a> 
                    <a href="https://www.tiktok.com/@krimpy_" target="_blank" class="fs-4"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>
        </div>
        <div class="text-center border-top pt-3 mt-3">
            <p class="text-muted">&copy; <?php echo date("Y"); ?> Krimpy. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<!-- Modal untuk Pilihan Varian -->
<div class="modal fade" id="variantModal" tabindex="-1" aria-labelledby="variantModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="aksi_keranjang.php?act=add" method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="variantModalLabel">Pilih Varian Rasa</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="modalProductId">
          <div class="mb-3">
            <label for="variantSelect" class="form-label">Rasa Tersedia:</label>
            <select class="form-select" name="variant" id="variantSelect" required>
              <!-- Opsi rasa akan diisi oleh JavaScript -->
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Tambah ke Keranjang</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal untuk menampilkan gambar -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="imageModalLabel">Gambar Produk</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img src="" id="modalImage" class="img-fluid" alt="Gambar Produk diperbesar">
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Logika untuk modal gambar
    var imageModal = document.getElementById('imageModal');
    if (imageModal) {
        imageModal.addEventListener('show.bs.modal', function (event) {
            var triggerElement = event.relatedTarget;
            var imageUrl = triggerElement.getAttribute('data-image-url');
            var imageTitle = triggerElement.getAttribute('data-image-title');
            var modalTitle = imageModal.querySelector('.modal-title');
            var modalImage = imageModal.querySelector('#modalImage');
            modalTitle.textContent = imageTitle;
            modalImage.src = imageUrl;
        });
    }

    // Logika untuk modal varian
    var variantModal = document.getElementById('variantModal');
    if (variantModal) {
        variantModal.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            var productId = button.getAttribute('data-product-id');
            var productName = button.getAttribute('data-product-name');
            var variants = JSON.parse(button.getAttribute('data-variants'));

            var modalTitle = variantModal.querySelector('.modal-title');
            var productIdInput = variantModal.querySelector('#modalProductId');
            var variantSelect = variantModal.querySelector('#variantSelect');

            // Bersihkan opsi sebelumnya
            variantSelect.innerHTML = '';

            // Isi dengan opsi baru
            variants.forEach(function(variant) {
                var option = document.createElement('option');
                option.value = variant;
                option.textContent = variant;
                variantSelect.appendChild(option);
            });

            // Set ID produk dan judul modal
            modalTitle.textContent = 'Pilih Varian untuk ' + productName;
            productIdInput.value = productId;
        });
    }
});
</script>

</body>
</html>