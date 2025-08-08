<div class="container mt-4">
    <div class="card shadow-lg">
        <div class="card-body">
            <h3 class="card-title mb-4 text-center">Selamat Datang, <?= $user['name']; ?>!</h3>

            <div class="row">
                <div class="col-md-4 text-center mb-3">
                    <img src="<?= base_url('assets/img/profile/') . $user['image']; ?>" class="img-thumbnail rounded-circle" style="max-width: 150px;">
                </div>
                <div class="col-md-8">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Nama :</strong> <?= $user['name']; ?></li>
                        <li class="list-group-item"><strong>Email :</strong> <?= $user['email']; ?></li>
                        <li class="list-group-item"><strong>No HP :</strong> <?= $user['no_hp']; ?></li>
                        <li class="list-group-item"><strong>Aktif Sejak :</strong> <?= date('d M Y', $user['date_created']); ?></li>
                    </ul>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="<?= base_url('user/edit'); ?>" class="btn btn-primary mb-2 me-2">Edit Profil</a>
                <a href="<?= base_url('user/changepassword'); ?>" class="btn btn-warning mb-2">Ganti Password</a>
            </div>
        </div>
    </div>
</div>
</div>
