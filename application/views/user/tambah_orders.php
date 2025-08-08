<div class="container mt-5">
  <h3 class="mb-4 text-primary fw-bold">Form Pemesanan Jastip</h3>

  <div class="card shadow-sm border-0 rounded-3">
    <div class="card-body">
      <form action="<?= base_url('costumer/tambah_order'); ?>" method="post" enctype="multipart/form-data" novalidate>
        
        <div class="mb-3">
          <label for="nama_barang" class="form-label fw-semibold">Nama Barang</label>
          <input type="text" id="nama_barang" name="nama_barang" class="form-control" placeholder="Masukkan nama barang" required>
        </div>

        <div class="mb-3">
          <label for="deskripsi" class="form-label fw-semibold">Deskripsi Barang</label>
          <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control" placeholder="Deskripsikan barang secara singkat" required></textarea>
        </div>

        <div class="mb-3">
          <label for="berat" class="form-label fw-semibold">Berat Barang (kg)</label>
          <input type="number" step="0.01" id="berat" name="berat" class="form-control" placeholder="Contoh: 0.5" required>
        </div>

        <div class="mb-3">
          <label for="lokasi_penitipan" class="form-label fw-semibold">Nama Penerima</label>
          <input type="text" id="lokasi_penitipan" name="lokasi_penitipan" class="form-control" placeholder="Nama Penerima" required>
        </div>

        <div class="mb-3">
          <label for="lokasi_pengantaran" class="form-label fw-semibold">Lokasi Pengantaran</label>
          <input type="text" id="lokasi_pengantaran" name="lokasi_pengantaran" class="form-control" placeholder="Alamat tujuan pengantaran" required>
        </div>

        <div class="mb-3">
          <label for="ongkir_display" class="form-label fw-semibold">Ongkir</label>
          <input type="text" id="ongkir_display" class="form-control bg-light" readonly placeholder="Ongkir akan dihitung otomatis">
          <input type="hidden" name="ongkir" id="ongkir">
        </div>

        <div class="mb-4">
          <label for="metode_pembayaran" class="form-label fw-semibold">Metode Pembayaran</label>
          <select id="metode_pembayaran" name="metode_pembayaran" class="form-select" required>
            <option value="" selected disabled>-- Pilih Metode --</option>
            <option value="transfer">Transfer Bank</option>
            <option value="qris">QRIS</option>
          </select>
        </div>

        <!-- QRIS Info -->
        <div id="qris_info" class="card border-info mb-4 p-3 text-center" style="display: none; border-radius: 0.5rem;">
          <label class="fw-semibold mb-2">Scan QRIS:</label>
          <img src="<?= base_url('assets/img/qris.png'); ?>" alt="QRIS" class="img-fluid" style="max-width: 250px; margin: 0 auto;">
        </div>

        <!-- Transfer Bank Info -->
        <div id="transfer_info" class="card border-warning mb-4 p-3" style="display: none; border-radius: 0.5rem;">
          <label class="fw-semibold mb-1">Transfer ke Rekening:</label>
          <p class="mb-0 fs-6"><strong>Bank BCA - 1234567890 a.n. AIKO JASTIP</strong></p>
        </div>

        <div id="bukti_bayar_group" class="mb-4" style="display: none;">
          <label for="bukti_bayar" class="form-label fw-semibold">Upload Bukti Pembayaran</label>
          <input type="file" id="bukti_bayar" name="bukti_bayar" accept="image/*,application/pdf" class="form-control" required>
          <img id="preview_image" src="#" alt="Preview Gambar" class="img-thumbnail mt-3" style="display:none; max-width: 300px;">
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Buat Pesanan</button>

      </form>
    </div>
  </div>
</div>

<script>
  const metodePembayaran = document.getElementById('metode_pembayaran');
  const buktiBayarGroup = document.getElementById('bukti_bayar_group');
  const qrisInfo = document.getElementById('qris_info');
  const transferInfo = document.getElementById('transfer_info');
  const previewImage = document.getElementById('preview_image');
  const buktiBayarInput = document.getElementById('bukti_bayar');

  metodePembayaran.addEventListener('change', () => {
    const metode = metodePembayaran.value;

    buktiBayarGroup.style.display = 'none';
    qrisInfo.style.display = 'none';
    transferInfo.style.display = 'none';
    previewImage.style.display = 'none';
    previewImage.src = '#';
    buktiBayarInput.value = '';

    if (metode === 'qris') {
      buktiBayarGroup.style.display = 'block';
      qrisInfo.style.display = 'block';
    } else if (metode === 'transfer') {
      buktiBayarGroup.style.display = 'block';
      transferInfo.style.display = 'block';
    }
  });

  buktiBayarInput.addEventListener('change', () => {
    const file = buktiBayarInput.files[0];

    if (file && file.type.startsWith('image/')) {
      const reader = new FileReader();
      reader.onload = e => {
        previewImage.src = e.target.result;
        previewImage.style.display = 'block';
      }
      reader.readAsDataURL(file);
    } else {
      previewImage.style.display = 'none';
      previewImage.src = '#';
    }
  });
</script>

<!-- Tambahkan ini sebelum tag penutup body -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
<?php if (validation_errors()) : ?>
    Swal.fire({
        icon: 'error',
        title: 'Validasi Gagal',
        html: <?= json_encode(validation_errors()) ?>,
        confirmButtonColor: '#d33'
    });
<?php endif; ?>

<?php if ($this->session->flashdata('message')) : ?>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        html: <?= json_encode(strip_tags($this->session->flashdata('message'))) ?>,
        timer: 3000,
        showConfirmButton: false
        }).then(() => {
  window.location.href = '<?= base_url("costumer/orders"); ?>';
});

<?php endif; ?>

<?php if ($this->session->flashdata('error')) : ?>
    Swal.fire({
        icon: 'warning',
        title: 'Gagal',
        html: <?= json_encode(strip_tags($this->session->flashdata('error'))) ?>,
        timer: 3000,
        showConfirmButton: false
        }).then(() => {
  window.location.href = '<?= base_url("costumer/tambah_order"); ?>';
});

<?php endif; ?>
</script>
