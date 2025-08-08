<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Judul Halaman -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <div class="row">
    <!-- Kolom Info Jastip -->
    <div class="col-md-6 mb-4">
        <div class="card shadow border-0 h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-circle bg-info text-white mr-3"
                        style="width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h5 class="font-weight-bold text-info mb-0">Tentang Layanan Jastip</h5>
                </div>
                <p class="text-gray-700 mb-3">
                    <strong>Aiko Jastip</strong> adalah solusi jasa titip terpercaya yang melayani area <strong>Ambon</strong> dan <strong>Namlea</strong>.
                </p>
                <p class="text-gray-700 mb-3">
                    Kami berkomitmen memberikan layanan yang <span class="text-success font-weight-bold">cepat</span>, <span class="text-success font-weight-bold">aman</span>, dan <span class="text-success font-weight-bold">terjangkau</span>.
                </p>
                <p class="text-gray-700 mb-3">
                    Dengan pengalaman yang kami miliki, kami menjamin proses yang <span class="text-primary font-italic">transparan</span> dan <span class="text-primary font-italic">mudah</span> bagi semua pelanggan.
                </p>
                <p class="text-gray-700 mb-0">
                    Kami siap membantu Anda dengan layanan yang <span class="text-warning font-weight-bold">ramah</span> dan <span class="text-warning font-weight-bold">profesional</span>.
                </p>
            </div>
        </div>
    </div>

    <!-- Kolom Selamat Datang Admin -->
    <div class="col-md-6 mb-4">
        <div class="card shadow border-0 h-100 bg-light">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="font-weight-bold text-dark mb-2">
                        <i class="fas fa-user-circle text-primary mr-2"></i> Selamat Datang, Admin!
                    </h5>
                    <p class="text-muted mb-3">
                        Senang melihat Anda kembali. Semoga hari Anda produktif dan menyenangkan!
                    </p>
                    <a href="<?= base_url('user'); ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-cogs mr-1"></i> Kelola Profil
                    </a>
                </div>
                <div>
                    <img src="<?= base_url('assets/img/profile/') . $user['image']; ?>" alt="Welcome Admin" width="90" class="rounded-circle d-none d-md-block shadow-sm">
                </div>
            </div>
        </div>
    </div>
</div>


    <!-- Statistik Kartu -->
    <div class="row">
        <?php
        $totalOrder = $this->db->get('jastip_orders')->num_rows();
        $waiting = $this->db->get_where('jastip_orders', ['status' => 'menunggu'])->num_rows();
        $inProcess = $this->db->get_where('jastip_orders', ['status' => 'diproses'])->num_rows();
        $delivered = $this->db->get_where('jastip_orders', ['status' => 'dikirim'])->num_rows();
        $completed = $this->db->get_where('jastip_orders', ['status' => 'selesai'])->num_rows();
        $cancelled = $this->db->get_where('jastip_orders', ['status' => 'dibatalkan'])->num_rows();
        $totalIncome = $this->db->select_sum('total_harga')->get('jastip_orders')->row()->total_harga;
        ?>

        <?php
        $cards = [
            ['title' => 'Total Pesanan', 'value' => "$totalOrder Pesanan", 'color' => 'info'],
            ['title' => 'Menunggu', 'value' => $waiting, 'color' => 'warning'],
            ['title' => 'Diproses', 'value' => $inProcess, 'color' => 'primary'],
            ['title' => 'Dikirim', 'value' => $delivered, 'color' => 'success'],
            ['title' => 'Selesai', 'value' => $completed, 'color' => 'dark'],
            ['title' => 'Dibatalkan', 'value' => $cancelled, 'color' => 'danger'],
            ['title' => 'Total Pendapatan', 'value' => 'Rp' . number_format($totalIncome, 0, ',', '.'), 'color' => 'secondary'],
        ];
        foreach ($cards as $card) :
        ?>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-<?= $card['color']; ?> shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-<?= $card['color']; ?> text-uppercase mb-1"><?= $card['title']; ?></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $card['value']; ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row">
    <!-- Grafik Penjualan -->
    <div class="col-md-8 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Grafik Penjualan Bulanan</h6>
            </div>
            <div class="card-body">
                <div style="max-height: 300px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Tambahan: Layanan Kami -->
<div class="col-md-4 mb-4">
    <div class="card shadow h-100 border-0">
        <div class="card-body">
            <h5 class="font-weight-bold text-dark mb-4">Layanan Unggulan Kami</h5>

            <!-- Item: Pengiriman Barang -->
            <div class="d-flex align-items-start mb-4">
                <div class="icon-circle bg-primary text-white mr-3 shadow-sm" style="width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-box"></i>
                </div>
                <div>
                    <h6 class="text-dark font-weight-bold mb-1">Pengiriman Barang</h6>
                    <p class="mb-0 text-muted small">
                        Kirim barang dari Ambon ke Namlea dan sebaliknya. Harga transparan dan tanpa biaya tersembunyi.
                    </p>
                </div>
            </div>

            <!-- Item: Pengiriman Cepat -->
            <div class="d-flex align-items-start mb-4">
                <div class="icon-circle bg-success text-white mr-3 shadow-sm" style="width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <div>
                    <h6 class="text-dark font-weight-bold mb-1">Pengiriman Cepat</h6>
                    <p class="mb-0 text-muted small">
                        Pengiriman cepat dan tepat waktu. Kami pastikan barang sampai dengan aman.
                    </p>
                </div>
            </div>

            <!-- Item: Konsultasi Gratis -->
            <div class="d-flex align-items-start">
                <div class="icon-circle bg-warning text-white mr-3 shadow-sm" style="width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-comments"></i>
                </div>
                <div>
                    <h6 class="text-dark font-weight-bold mb-1">Konsultasi Gratis</h6>
                    <p class="mb-0 text-muted small">
                        Kami siap bantu proses pembelian dan pengiriman. Konsultasikan kebutuhan Anda kapan saja.
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>



</div>
<!-- /.container-fluid -->

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Data Chart Penjualan -->
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode(["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"]); ?>,
            datasets: [{
                label: 'Pendapatan',
                data: <?= json_encode(array_map(function ($month) {
                    // Ambil pendapatan per bulan
                    $CI =& get_instance();
                    $CI->db->select_sum('total_harga');
                    $CI->db->where("MONTH(created_at)", $month);
                    $CI->db->where("YEAR(created_at)", date('Y'));
                    $sum = $CI->db->get('jastip_orders')->row()->total_harga ?? 0;
                    return (int) $sum;
                }, range(1, 12))); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: '#4e73df',
                borderWidth: 2,
                fill: true,
                tension: 0.3,
                pointRadius: 3
            }]
        },
        options: {
            scales: {
                y: {
                    ticks: {
                        callback: value => 'Rp' + value.toLocaleString('id-ID')
                    },
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp' + context.raw.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>
