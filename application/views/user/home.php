<!-- Carousel -->
<div id="carouselExampleInterval" class="carousel slide mb-5" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active" data-bs-interval="10000">
      <img src="<?= base_url('assets/img/aiko.png'); ?>" class="d-block w-100" alt="Slide 1">
    </div>
    <div class="carousel-item" data-bs-interval="2000">
      <img src="<?= base_url('assets/img/aiko1.png'); ?>" class="d-block w-100" alt="Slide 2">
    </div>
  </div>
  
  <!-- Tombol Navigasi -->
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<!-- Welcome Card -->
<div class="container mb-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card border-0 shadow-sm rounded-4 text-center bg-light py-4">
        <div class="card-body">
          <h3 class="card-title fw-bold text-dark">Selamat Datang, <?= $user['name']; ?> !</h3>
          <p class="card-text fs-5 text-secondary">Terima kasih telah menggunakan layanan Aiko Jastip. Kami siap membantu Anda!</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Features Section -->
<section class="features-icons bg-light text-center py-5">
    <div class="container">
        <div class="row">
            <!-- Kecepatan -->
            <div class="col-lg-4 mb-4">
                <div class="features-icons-item mx-auto">
                    <div class="features-icons-icon d-flex"><i class="bi-lightning-charge-fill m-auto text-primary fs-1"></i></div>
                    <h3>Kecepatan</h3>
                    <p class="lead mb-0">Paket yang ingin dikirimkan akan kami proses dengan cepat dan diantar tepat waktu.</p>
                </div>
            </div>
            <!-- Kepercayaan -->
            <div class="col-lg-4 mb-4">
                <div class="features-icons-item mx-auto">
                    <div class="features-icons-icon d-flex"><i class="bi-shield-lock-fill m-auto text-primary fs-1"></i></div>
                    <h3>Kepercayaan</h3>
                    <p class="lead mb-0">Kami menjamin paket Anda akan sampai ditempat tujuan dengan aman.</p>
                </div>
            </div>
            <!-- Kemudahan -->
            <div class="col-lg-4 mb-4">
                <div class="features-icons-item mx-auto">
                    <div class="features-icons-icon d-flex"><i class="bi-cart-check-fill m-auto text-primary fs-1"></i></div>
                    <h3>Kemudahan</h3>
                    <p class="lead mb-0">Pemesanan mudah dan cepat hanya dengan beberapa langkah sederhana.</p>
                </div>
            </div>
        </div>
    </div>
</section>
  <!-- Footer -->
	<footer class="footer bg-light py-1">
    <div class="container text-center">
        <p class="text-muted">&copy; Aiko Jastip 2025. All Rights Reserved.</p>
    </div>
</footer>

