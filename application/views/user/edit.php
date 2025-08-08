<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"></h1>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header text-white" style="background: linear-gradient(180deg, #2C3E50, #4CA1AF);">
                    <i class="fas fa-user-edit"></i> <?= $title; ?>
                </div>
                <div class="card-body">
                    <?= form_open_multipart('user/edit'); ?>

                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email</label>
                        <input type="text" class="form-control" id="email" name="email" value="<?= $user['email']; ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label for="name"><i class="fas fa-user"></i> Nama Lengkap</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= $user['name']; ?>">
                        <?= form_error('name', '<small class="text-danger pl-1">', '</small>'); ?>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-image"></i> Gambar Profil</label>
                        <div class="d-flex align-items-center">
                            <img src="<?= base_url('assets/img/profile/') . $user['image']; ?>" class="img-thumbnail mr-3" style="width: 60px; height: 60px; object-fit: cover;">
                            <div class="custom-file w-100">
                                <input type="file" class="custom-file-input" id="image" name="image">
                                <label class="custom-file-label" for="image">Pilih file</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group text-right mt-4">
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End of Main Content -->
</div>

<script>
    // Bootstrap custom file input label update
    $('.custom-file-input').on('change', function () {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
</script>
