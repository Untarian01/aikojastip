<div class="container mt-4">
  <div class="card shadow-sm border-0">
    <div class="card-body">
      <h3 class="card-title mb-4" style="color:black;">Pesanan Menunggu Verifikasi</h3>
      <?php if (empty($new_orders)) : ?>
        <div class="alert alert-info shadow-sm">
          Tidak ada pesanan baru.
        </div>
      <?php else : ?>
        <div class="table-responsive">
          <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead class="table-dark">
              <tr>
                <th scope="col" style="width: 40px;">#</th>
                <th scope="col">Nama Barang</th>
                <th scope="col">Customer</th>
                <th scope="col">Nama Penerima</th>
                <th scope="col">Alamat Pengantaran</th>
                <th scope="col">No Resi</th>
                <th>Bukti Bayar</th>
                <th scope="col" style="width: 130px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($new_orders as $order): ?>
                <tr>
                  <th class = "table-primary"><?= $no++; ?></th>
                  <td><?= htmlspecialchars($order['nama_barang']); ?></td>
                  <td>
                    <?php
                      $customer = $this->db->get_where('user', ['id' => $order['id_user']])->row_array();
                      echo htmlspecialchars($customer['name']);
                    ?>
                  </td>
                  <td><?= htmlspecialchars($order['lokasi_penitipan']); ?></td>
                  <td><?= htmlspecialchars($order['lokasi_pengantaran']); ?></td>
                  <td><?= htmlspecialchars($order['no_resi']); ?></td>
                  <td align="center">
    <?php if (!empty($order['bukti_bayar'])): ?>
        <?php
            $file_ext = pathinfo($order['bukti_bayar'], PATHINFO_EXTENSION);
            $file_url = base_url('assets/bukti_bayar/' . $order['bukti_bayar']);
        ?>
        <?php if (in_array(strtolower($file_ext), ['jpg', 'jpeg', 'png'])): ?>
            <a href="<?= $file_url; ?>" target="_blank">
                <img src="<?= $file_url; ?>" alt="Bukti Bayar" style="height: 50px; border-radius: 4px;">
            </a>
        <?php else: ?>
            <a href="<?= $file_url; ?>" class="btn btn-sm btn-outline-secondary" target="_blank">Lihat File</a>
        <?php endif; ?>
    <?php else: ?>
        <span class="text-muted">-</span>
    <?php endif; ?>
</td>
                  <td>
                    

                    <!-- Tombol untuk membuka modal -->
<a class="badge badge-success btn-verifikasi" data-toggle="modal" data-target="#formModal" data-id="<?= $order['id']; ?>" data-nama="<?= $order['nama_barang']; ?>">
  <i class="fas fa-fw fa-edit"></i> Verifikasi
</a>



              <!-- <a id="edit2" class="badge badge-warning" data-toggle="modal" data-target="#editLansiaModal"  data-id="<?= $l['id'];?>"><i class="fas fa-fw fa-edit"></i></a> -->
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
<div class="modal fade" id="formModal" tabindex="-1" role="dialog" aria-labelledby="formModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">


    <form action="<?= base_url('admin/aksi'); ?>" method="post">

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="formModalLabel">Form Verifikasi</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body">
          <!-- Contoh inputan -->
          

        <div class="form-group">
            <label for="kurir">Pilih Kurir</label>
            <select name="kurir" id="kurir" class="form-control" required>
                <option value="" disabled selected>-- Pilih Kurir --</option>
                <?php foreach ($kurir as $k): ?>
                    <option value="<?= $k['id']; ?>"><?= $k['name']; ?></option>
                    <?php endforeach; ?>
            </select>
        </div>

          <!-- Hidden input jika perlu -->
          <input type="hidden" name="id" id="id" value="">
          
        </div>

        <div class="modal-footer">
  <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
  <button type="submit" class="btn btn-primary">Verifikasi</button>
</div>


        <!--<div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <a href="<?= base_url('admin/verifikasi/'.$order['id']); ?>" class="btn btn-success btn-sm">Verifikasi</a>
        </div> -->
      </div>
    </form>
  </div>
</div>



<script type="text/javascript">
$(document).ready(function(){
  $(document).on('click', '.btn-verifikasi', function(){
    var id = $(this).data('id');
    $('#formModal input#id').val(id);
  });
});

</script>


