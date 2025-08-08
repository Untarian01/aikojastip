<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title><?= $title; ?></title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">

  <!-- Bootstrap & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url('assets'); ?>/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

  <!-- Custom Styles -->
  <style>
    body {
      background: linear-gradient(180deg, #b49570ff, #93afb8ff);
      font-family: 'Montserrat', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .card-glass {
      background: rgba(119, 8, 8, 0.18);
      backdrop-filter: blur(10px);
      border-radius: 16px;
      border: 1px solid rgba(255, 255, 255, 0.34);
      box-shadow: 0 8px 32px rgba(71, 9, 9, 0.25);
      padding: 2rem;
      color: #fff;
    }

    .form-control {
      border-radius: 10px;
      background-color: rgba(121, 83, 83, 0.51);
      border: none;
      color: #fff;
    }

    .form-control::placeholder {
      color: rgba(243, 236, 236, 0.62);
    }

    .form-control:focus {
      background-color: rgba(255, 255, 255, 0.2);
      border: 1px solid #90caf9;
      color: #fff;
      box-shadow: none;
    }

    .btn-primary {
      background-color: #000;
      border: none;
      border-radius: 30px;
      font-weight: 500;
    }

    .btn-primary:hover {
      background-color: #0d72a1ff;
    }

    a {
      color: #3b75a5ff;
      text-decoration: none;
    }

    a:hover {
      color: #ffffff;
      text-decoration: underline;
    }

    .form-error {
      color: #a0342aff;
      font-size: 0.875rem;
    }

    .position-relative .fa-eye,
    .position-relative .fa-eye-slash {
      color: rgba(241, 231, 231, 0.8);
    }
  </style>
</head>

<body>

  <div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="col-md-6 col-lg-5">
      <div class="card card-glass">
        <h3 class="text-center mb-4 text-white">AIKO JASTIP</h3>
        <?= $this->session->flashdata('message'); ?>
        <form method="post" action="<?= base_url('auth/login'); ?>">
          <div class="mb-3">
            <input type="text" class="form-control" id="email" name="email" placeholder="Email" value="<?= set_value('email'); ?>">
            <?= form_error('email','<small class="form-error">','</small>'); ?>
          </div>
          <div class="mb-4 position-relative">
            <input type="password" class="form-control" id="password" name="password" placeholder="Password">
            <span class="position-absolute top-50 end-0 translate-middle-y pe-3" onclick="togglePassword()" style="cursor:pointer;">
              <i class="fas fa-eye" id="togglePasswordIcon"></i>
            </span>
            <?= form_error('password','<small class="form-error">','</small>'); ?>
          </div>
          <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>
        </form>
        <hr class="border-light">
        <div class="text-center small">
          <a href="<?= base_url('auth/registrasi'); ?>">Buat akun</a> |
          <a href="<?= base_url('auth'); ?>">Kembali</a>
        </div>
      </div>
    </div>
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function togglePassword() {
      const passwordInput = document.getElementById("password");
      const icon = document.getElementById("togglePasswordIcon");
      const isPassword = passwordInput.type === "password";
      passwordInput.type = isPassword ? "text" : "password";
      icon.classList.toggle("fa-eye");
      icon.classList.toggle("fa-eye-slash");
    }
  </script>

</body>
</html>
