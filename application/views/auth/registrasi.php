<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $title; ?></title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet" />

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom Styles -->
  <style>
    body {
      background: linear-gradient(180deg, #2C3E50, #4CA1AF);
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .card-glass {
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(10px);
      border-radius: 16px;
      border: 1px solid rgba(255, 255, 255, 0.25);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      padding: 2rem;
      color: #fff;
    }

    .form-control {
      border-radius: 10px;
      background-color: rgba(255, 255, 255, 0.15);
      border: none;
      color: #fff;
    }

    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.7);
    }

    .form-control:focus {
      background-color: rgba(255, 255, 255, 0.2);
      color: #fff;
      box-shadow: none;
      border: 1px solid #90caf9;
    }

    .btn-primary {
      background-color: #000;
      border: none;
      border-radius: 30px;
      font-weight: 500;
    }

    .btn-primary:hover {
      background-color: #0d47a1;
    }

    a {
      color: #bbdefb;
      text-decoration: none;
    }

    a:hover {
      color: #ffffff;
      text-decoration: underline;
    }

    .form-error {
      color: #ff8a80;
      font-size: 0.875rem;
    }
  </style>
</head>

<body>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="card-glass">
          <h3 class="text-center mb-4">Daftar Akun AIKO JASTIP</h3>
          <?= $this->session->flashdata('message'); ?>
          <form method="post" action="<?= base_url('auth/registrasi'); ?>">
            <div class="mb-3">
              <input type="text" class="form-control" name="name" placeholder="Nama Lengkap" value="<?= set_value('name'); ?>">
              <?= form_error('name', '<div class="form-error">', '</div>'); ?>
            </div>
            <div class="mb-3">
              <input type="text" class="form-control" name="no_hp" placeholder="No HP" value="<?= set_value('no_hp'); ?>">
              <?= form_error('no_hp', '<div class="form-error">', '</div>'); ?>
            </div>
            <div class="mb-3">
              <input type="email" class="form-control" name="email" placeholder="Email" value="<?= set_value('email'); ?>">
              <?= form_error('email', '<div class="form-error">', '</div>'); ?>
            </div>
            <div class="row mb-3">
              <div class="col-sm-6">
                <input type="password" class="form-control" name="password1" placeholder="Password">
                <?= form_error('password1', '<div class="form-error">', '</div>'); ?>
              </div>
              <div class="col-sm-6">
                <input type="password" class="form-control" name="password2" placeholder="Konfirmasi Password">
              </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Daftar</button>
          </form>
          <hr style="border-color: rgba(255,255,255,0.3);" />
          <div class="text-center">
            <a href="<?= base_url('auth/login'); ?>">Sudah punya akun?</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
