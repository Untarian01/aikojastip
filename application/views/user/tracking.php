<div class="container mt-5 mb-5">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-4">
            <h5 class="text-center mb-3 fw-semibold text-primary">
                <i class="fas fa-map-marker-alt me-2"></i>Tracking Status
            </h5>
            <form id="form-tracking" class="mb-3">
                <div class="input-group">
                    <input type="text" class="form-control rounded-start border-end-0 small" id="kode" placeholder="Masukkan Kode Tracking" required>
                    <button class="btn btn-primary rounded-end px-3 small" type="submit">
                        <i class="fas fa-search me-1"></i> Cek
                    </button>
                </div>
            </form>
            <div id="status-tracking" class="mt-3 border-top pt-3 text-center text-muted small" style="min-height: 40px;">
                <!-- Status tracking akan ditampilkan di sini -->
            </div>
        </div>
    </div>
</div>


<script>
document.getElementById('form-tracking').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const kode = document.getElementById('kode').value.trim();
    const statusEl = document.getElementById('status-tracking');

    // Validasi input kosong
    if (!kode) {
        statusEl.innerHTML = '<div class="text-danger">Masukkan kode tracking terlebih dahulu</div>';
        return;
    }

    // Loading indicator
    statusEl.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memuat data...';

    // Kirim permintaan ke server
    fetch("<?= base_url('costumer/get_tracking_status'); ?>", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "kode=" + encodeURIComponent(kode)
    })
    .then(response => response.json())
    .then(res => {
    if (res.status === 'success') {
        const d = res.data;
        const riwayat = d.riwayat;
        const order = d.order;

        if (riwayat.length === 0) {
            statusEl.innerHTML = '<div class="text-muted">Belum ada riwayat tracking</div>';
            return;
        }

        let html = `<div class="fw-semibold mb-3">Riwayat Tracking:</div>`;
        riwayat.forEach(item => {
            html += `<pre class="text-start mb-3 bg-light p-2 rounded border">
[✓] Waktu : ${item.waktu}
     Status : <b> ${item.keterangan} </b>
${item.keterangan.toLowerCase().includes("diterima") ? `
     <div class="text-primary text-start">
    <div class="badge badge-primary mb-2">SELESAI</div>
    <hr style="border: none;
    border-top: 2px solid #0d6efd; /* Ganti warna sesuai keinginan */
    margin: 0.5rem 0;
    width: 100%;">
    Lokasi Pengantaran : ${order.lokasi_pengantaran}
    Nama Penerima : ${order.lokasi_penitipan}
    Berat (kg) : ${order.berat}
</div>
` : ''}
</pre>`;
        });

        statusEl.innerHTML = html;
    } else {
        statusEl.innerHTML = `<div class="text-danger">${res.message}</div>`;
    }
})

    .catch(error => {
        // Tampilkan pesan error jika AJAX gagal
        console.error('Error:', error);
        statusEl.innerHTML = '<div class="text-danger">Terjadi kesalahan saat mengambil data</div>';
    });
});
</script>
