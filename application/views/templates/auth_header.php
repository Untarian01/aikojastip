<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token-name" content="<?= $this->security->get_csrf_token_name(); ?>">
<meta name="csrf-token-value" content="<?= $this->security->get_csrf_hash(); ?>">


    <title> <?= $title; ?> </title>

    <!-- Custom fonts for this template-->
    <link href="<?= base_url('assets'); ?>/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="<?= base_url('assets'); ?>/https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?= base_url('assets'); ?>/css/sb-admin-2.min.css" rel="stylesheet">
	 <!-- Favicon -->
   <link href='<?= base_url('assets/img/ikon.png') ?>' rel='shortcut icon'>

	<!-- Bootstrap Icons -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />

	<!-- Google Fonts -->
	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,300italic,400italic,700italic" rel="stylesheet" />

	<!-- Core Theme CSS -->
	<link href="<?= base_url('assets/css/styles.css'); ?>" rel="stylesheet" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">

    <style>
  .form-control:focus {
    border-color: #2e76b1ff;
    box-shadow: 0 0 0 0.1rem rgba(25, 118, 210, 0.2);
}

.btn-primary {
    background-color: #1976d2;
    border-color: #1976d2;
    font-size: 0.875rem;
}

.btn-primary:hover {
    background-color: #1565c0;
    border-color: #1565c0;
}

/* Tampilan elegan dan compact untuk <pre> */
#status-tracking pre {
    background-color: #f8f9fa;
    padding: 0.75rem 1rem;
    border-radius: 0.5rem;
    border-left: 4px solid #4d0dfdff;
    font-family: 'Segoe UI', sans-serif;
    font-size: 0.85rem; /* Ukuran font lebih kecil */
    white-space: pre-wrap;
    word-break: break-word;
    margin-bottom: 1rem;
}

/* Responsif di layar kecil */
@media (max-width: 576px) {
    #status-tracking pre {
        font-size: 0.8rem;
        padding: 0.65rem 0.75rem;
    }
}

/* Gaya badge SELESAI */
#status-tracking .badge-primary {
    background-color: #198754 !important; /* Hijau (success) */
    color: #fff;
    font-size: 0.75rem;
    padding: 0.35em 0.7em;
    border-radius: 1rem;
    display: inline-block;
    margin-bottom: 0.5rem;
}

/* Garis pemisah */
#status-tracking hr {
    border-top: 1px solid #dee2e6;
    margin: 0.5rem 0;
}

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <style>
  .form-control:focus {
    border-color: #85b3daff;
    box-shadow: 0 0 0 0.1rem rgba(25, 118, 210, 0.2);
}

.btn-primary {
    background-color: #1976d2;
    border-color: #1976d2;
    font-size: 0.875rem;
}

.btn-primary:hover {
    background-color: #1565c0;
    border-color: #1565c0;
}

@media (max-width: 991px) {
    .navbar-nav .nav-link {
      font-size: 0.95rem;
      padding: 0.5rem 0;
    }
  }

</style>



</head>

<body class="bg-gradient-light">
<!-- Elegant Navigation -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top" style="backdrop-filter: blur(10px); background-color: rgba(255, 255, 255, 0.85);">
  <div class="container">
    <a class="navbar-brand fw-bold text-dark" href="#" style="font-family: 'Montserrat', sans-serif;">
      <img src="<?= base_url('assets/img/ikon.png'); ?>" alt="Logo" width="30" height="30" class="d-inline-block align-text-top rounded-circle">
     AIKO JASTIP
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link text-dark fw-medium" href="<?= base_url('auth'); ?>">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark fw-medium" href="<?= base_url('auth/tracking'); ?>">Lacak Barang</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark fw-medium" href="<?= base_url('auth/about'); ?>">Tentang Kami</a>
        </li>
      </ul>
      <a class="btn btn-outline-primary ms-lg-3 btn-sm rounded-pill" href="<?= base_url('auth/login'); ?>">Masuk</a>
    </div>
  </div>
</nav>


