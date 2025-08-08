<div class="container mt-4">
    <h3 class="mb-3">Pesanan Saya</h3>

    <a href="<?= base_url('costumer/tambah_order'); ?>" class="btn btn-primary mb-3">+ Buat Pesanan Baru</a>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (empty($orders)) : ?>
                <div class="alert alert-info">
                    Anda belum memiliki pesanan jastip.
                </div>
            <?php else : ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Nama Barang</th>
                                <th>Nama Penerima</th>
                                <th>Lokasi Pengantaran</th>
                                <th>Ongkir</th>
                                <th>Total Harga</th>
                                <th>No Resi</th>
                                <th>Status</th>
                                <th>Tanggal Pesan</th>
                                <th>Nama Kurir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($orders as $order) : ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $order['nama_barang']; ?></td>
                                    <td><?= $order['lokasi_penitipan']; ?></td>
                                    <td><?= $order['lokasi_pengantaran']; ?></td>
                                    <td>Rp <?= number_format($order['ongkir'], 0, ',', '.'); ?></td>
                                    <td>Rp <?= number_format($order['total_harga'], 0, ',', '.'); ?></td>
                                    <td>
    <span class="text-primary resi-clickable" style="cursor: pointer;" onclick="copyToClipboard('<?= $order['no_resi']; ?>', this)">
        <?= $order['no_resi']; ?>
    </span>
</td>

                                     <td align="center">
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
                                    <td><?= date('d M Y', strtotime($order['created_at'])); ?></td>

<?php 
    $nama_kurir = '-';
    if ($order['id_kurir'] != null) {
        $kurir = $this->db->get_where('user', ['id' => $order['id_kurir']])->row_array();
        if ($kurir) {
            $nama_kurir = $kurir['name'];
        }
    }
?>
<td align="center"><?= $nama_kurir; ?></td>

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

<script>
function copyToClipboard(text, el) {
    navigator.clipboard.writeText(text).then(function () {
        // Optional: Ganti teks sementara untuk feedback
        const original = el.innerText;
        el.innerText = 'Disalin!';
        el.classList.remove('text-primary');
        el.classList.add('text-success');

        setTimeout(() => {
            el.innerText = original;
            el.classList.remove('text-success');
            el.classList.add('text-primary');
        }, 1500);
    }).catch(function (err) {
        alert('Gagal menyalin: ' + err);
    });
}
</script>

