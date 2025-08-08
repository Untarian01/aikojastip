<!-- Begin Page Content -->
    <div class="container-fluid">

      <!-- Page Heading -->
      <h1 class="h3 mb-4 text-gray-800"></h1>

      <div class="row">
        <div class="col-lg">
          <?php if (validation_errors()) : ?>
            <div class="alert alert-danger" role="alert">
              <?= validation_errors(); ?>
            </div>
          <?php endif; ?>

          <?= $this->session->flashdata('message'); ?>


           <!-- DataTales -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary>"><?= $title; ?></h6>
            </div>
            <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead class="table-secondary">
            <tr>
              <th>#</th>
              <th>Customer</th>
              <th>Nama Barang</th>
              <th>Nama Penerima</th>
              <th>Lokasi Pengantaran</th>
              <th>Berat (Kg)</th>
              <th>Ongkir</th>
              <th>Total</th>
              <th>No Resi</th>
              <th>Status</th>
              <th>Tanggal Order</th>
              <th>Kurir</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach ($transaksi as $t) : ?>
              <tr class="table-primary">
                <td class="bg-info"><?= $no++; ?> </td>
                <td><?= $t['nama_user']; ?></td>
                <td><?= $t['nama_barang']; ?></td>
                <td><?= $t['lokasi_penitipan']; ?></td>
                <td><?= $t['lokasi_pengantaran']; ?></td>
                <td><?= $t['berat']; ?> Kg</td>
                <td>Rp<?= number_format($t['ongkir'], 0, ',', '.'); ?></td>
                <td class="fw-bold text-primary">Rp<?= number_format($t['total_harga'], 0, ',', '.'); ?></td>
                <td><?= $t['no_resi']; ?></td>
                <td>
    <?php
        $status = strtolower($t['status']);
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

                <td><?= date('d M Y H:i', strtotime($t['created_at'])); ?></td>

                <?php 
                $id_kurir = $t['id_kurir']; 

                $kurir = $this->db->get_where('user', ['id' => $id_kurir])->row_array();


                
                ?>

                <td><?= $kurir ? $kurir['name'] : '-'; ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      </div>

    </div>
    </div>
    </div>
    </div>
  </div>

