<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="card-title mb-4" style="color:black;">Riwayat Pengantaran</h3>

            <?php if (empty($riwayat)) : ?>
                <div class="alert alert-info">Belum ada riwayat pengantaran.</div>
            <?php else : ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr class="text-center">
                                <th>#</th>
                                <th>Nama Customer</th>
                                <th>Nama Barang</th>
                                <th>Lokasi Pengantaran</th>
                                <th>No Resi</th>
                                <th>Berat</th>
                                <th>Ongkir</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($riwayat as $order) : ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td><?= $order['nama_customer']; ?></td>
                                    <td><?= $order['nama_barang']; ?></td>
                                    <td><?= $order['lokasi_pengantaran']; ?></td>
                                    <td><?= $order['no_resi']; ?></td>
                                    <td><?= $order['berat']; ?> kg</td>
                                    <td>Rp<?= number_format($order['ongkir'], 0, ',', '.'); ?></td>
                                    <td class="text-center">
                                        <span style="color:white;" class="badge bg-<?= $order['status'] == 'selesai' ? 'success' : 'secondary'; ?>">
                                            <?= ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                    <td><?= date('d M Y, H:i', strtotime($order['created_at'])); ?></td>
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
