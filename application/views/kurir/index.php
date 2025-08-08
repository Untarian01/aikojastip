<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="card-title mb-4" style="color:black;">Pesanan Siap Dikirim</h3>

            <?php if (empty($orders)) : ?>
                <div class="alert alert-info">Tidak ada pesanan untuk dikirim saat ini.</div>
            <?php else : ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>Id Order</th>
                                <th>No Resi</th>
                                <th>Nama Barang</th>
                                <th>Lokasi Pengantaran</th>
                                <th>Status</th>
                                <th>Keterangan</th> <!-- tambahkan ini -->
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order) : ?>
                                <tr>
                                    <td class="text-center"><?= $order['id']; ?></td>
                                    <td class="text-center"><?= $order['no_resi']; ?></td>
                                    <td><?= $order['nama_barang']; ?></td>
                                    <td><?= $order['lokasi_pengantaran']; ?></td>
                                   
                                    <td>
    <?php
        $status = strtolower($order['status']);
        switch ($status) {
            case 'menunggu':
                $class = 'badge-dark';
                break;
            case 'diproses':
                $class = 'badge-warning';
                break;
            case 'dikirim':
                $class = 'badge-success';
                break;
            case 'selesai':
                $class = 'badge-primary';
                break;
            case 'dibatalkan':
                $class = 'badge-danger';
                break;
            default:
                $class = 'badge-secondary';
                break;
        }
    ?>
    <span class="badge <?= $class; ?>"><?= ucfirst($status); ?></span>
</td>
<td><?= !empty($order['keterangan']) ? $order['keterangan'] : '<span class="text-muted">Belum ada</span>'; ?></td>


                        
                                    <td class="text-center">
    

    <!-- tombol kirim/selesaikan tetap -->
    <?php if ($order['status'] == 'diproses') : ?>
       

        <a href="<?= base_url('kurir/update_status/' . $order['id'] . '/dikirim'); ?>" class="btn btn-sm btn-primary">
            <i class="bi bi-truck"></i> Kirim
        </a>
    <?php elseif ($order['status'] == 'dikirim') : ?>

        <!-- tombol tracking -->
    <button class="btn btn-sm btn-info" onclick="showTrackingModal(<?= $order['id']; ?>)">
        <i class="bi bi-clock-history"></i> Tracking
    </button>
        
    <a href="<?= base_url('kurir/update_status2/' . $order['id'] . '/selesai'); ?>" class="btn btn-sm btn-success">
            <i class="bi bi-check-circle"></i> Selesaikan
        </a>

    <?php endif; ?>
</td>

                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>



<!-- Modal -->
<div class="modal fade" id="trackingModal" tabindex="-1" aria-labelledby="trackingModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="trackingModalLabel">Riwayat Tracking</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
    <ul class="list-group mb-3" id="trackingList">
        <li class="list-group-item">Memuat data...</li>
    </ul>

    <form action="<?= base_url('kurir/insert_tracking'); ?>" method="post">
        <input type="hidden" name="id_order" id="inputIdOrder">
        <div class="mb-3">
            <label for="keterangan" class="form-label fw-semibold">Tambah Keterangan</label>
            <textarea name="keterangan" id="keterangan" rows="3" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Tracking</button>
    </form>
</div>

    </div>
  </div>
</div>





<script>
function showTrackingModal(orderId) {
    const list = document.getElementById('trackingList');
    list.innerHTML = '<li class="list-group-item">Memuat data...</li>';
    document.getElementById('inputIdOrder').value = orderId;

    fetch("<?= base_url('kurir/get_tracking/'); ?>" + orderId)
        .then(response => response.json())
        .then(data => {
            list.innerHTML = '';

            if (data.length === 0) {
                list.innerHTML = '<li class="list-group-item text-muted">Belum ada tracking.</li>';
                return;
            }

            data.forEach(item => {
                const li = document.createElement('li');
                li.classList.add('list-group-item');
                li.innerHTML = `<strong>${new Date(item.waktu).toLocaleString()}</strong><br>${item.keterangan}`;
                list.appendChild(li);
            });
        });

    new bootstrap.Modal(document.getElementById('trackingModal')).show();
}

</script>
