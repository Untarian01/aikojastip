<div class="container mt-5 mb-5">
  <!-- Card wrapper -->
  <div class="card shadow-sm border-0">
    <div class="card-header text-white" style="background: linear-gradient(180deg, #2C3E50, #4CA1AF);">
      <h5 class="mb-0"><?= $title; ?></h5>
    </div>
    <div class="card-body">
      <?= $this->session->flashdata('message'); ?>
      <form action="<?= base_url('costumer/changepassword'); ?>" method="post" novalidate>
        <div class="mb-3">
          <label for="current_password" class="form-label">Password Lama</label>
          <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Masukkan password lama">
          <?= form_error('current_password', '<small class="text-danger">', '</small>'); ?>
        </div>

        <div class="mb-3">
          <label for="new_password1" class="form-label">Password Baru</label>
          <input type="password" class="form-control" id="new_password1" name="new_password1" placeholder="Masukkan password baru">
          <?= form_error('new_password1', '<small class="text-danger">', '</small>'); ?>
        </div>

        <div class="mb-3">
          <label for="new_password2" class="form-label">Ulangi Password</label>
          <input type="password" class="form-control" id="new_password2" name="new_password2" placeholder="Ulangi password baru">
          <?= form_error('new_password2', '<small class="text-danger">', '</small>'); ?>
        </div>

        <div class="form-check mb-3">
          <input type="checkbox" class="form-check-input" id="showPassword">
          <label class="form-check-label" for="showPassword">Tampilkan Password</label>
        </div>

        <button type="submit" class="btn w-100" style="background: linear-gradient(180deg, #2C3E50, #4CA1AF);color:white;">UBAH</button>
      </form>
    </div>
  </div>
  <!-- End Card wrapper -->
</div>

<!-- Tambahkan script di bawah -->
<script>
  document.getElementById('showPassword').addEventListener('change', function () {
    const passwordFields = ['current_password', 'new_password1', 'new_password2'];
    passwordFields.forEach(id => {
      const field = document.getElementById(id);
      field.type = this.checked ? 'text' : 'password';
    });
  });
</script>
