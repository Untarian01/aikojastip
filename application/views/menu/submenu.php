    <!-- Begin Page Content -->
    <div class="container-fluid">

      <!-- Page Heading -->
      <h1 class="h3 mb-4 text-gray-800"></h1>

      <div class="row">
        <div class="col-lg">
          <script>
<?php if (validation_errors()) : ?>
    Swal.fire({
        icon: 'error',
        title: 'Validasi Gagal',
        html: <?= json_encode(validation_errors()) ?>,
        confirmButtonColor: '#d33'
    });
<?php endif; ?>

<?php if ($this->session->flashdata('message')) : ?>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        html: <?= json_encode($this->session->flashdata('message')) ?>,
        timer: 3000,
        showConfirmButton: false
    });
<?php endif; ?>
</script>


          <a href="" class="btn btn-primary mb-3" data-toggle="modal" data-target="#newSubMenuModal">Tambah Sub Menu</a>

          <!-- DataTales -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary>"><?= $title; ?></h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Title</th>
                      <th scope="col">Menu</th>
                      <th scope="col">Url</th>
                      <th scope="col">Icon</th>
                      <th scope="col">Active</th>
                      <th scope="col">Action</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Title</th>
                      <th scope="col">Menu</th>
                      <th scope="col">Url</th>
                      <th scope="col">Icon</th>
                      <th scope="col">Active</th>
                      <th scope="col">Action</th>
                    </tr>
                  </tfoot>
                  <tbody>
                    <?php $i = 1;
                    foreach ($subMenu as $sm) : ?>
                      <tr>
                        <th scope="row"><?= $i++; ?></th>
                        <td><?= $sm['title']; ?></td>
                        <td><?= strtolower($sm['menu']); ?></td>
                        <td><?= $sm['url']; ?></td>
                        <td> <i class="<?= $sm['icon']; ?>"></i></td>
                        <td>
                          <?php $active = $sm['is_active'];
                          if ($active == 0) { ?>
                            <a href="<?= base_url('menu/aktif/') . $sm['id']; ?>" class="badge badge-warning activate text-light">Nonaktif</a>
                          <?php } else { ?>
                            <a href="<?= base_url('menu/nonaktif/') . $sm['id']; ?>" class="badge badge-primary activate">Aktif</a>
                          <?php } ?>
                        </td>
                        <td>
                          <a class="badge badge-warning text-light" href="<?= base_url('menu/editSubMenu/') . $sm['id']; ?>"><i class="fas fa-fw fa-edit"></i></a>
                           <a href="#" 
   class="badge badge-danger tombol-hapus" 
   data-url="<?= base_url(); ?>menu/deleteSubMenu/<?= $sm['id']; ?>">
   <i class="fas fa-fw fa-trash"></i>
</a>
                        </td>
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
    <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

    <!-- model add-->
    <div class="modal fade" id="newSubMenuModal" tabindex="-1" role="dialog" aria-labelledby="newSubMenuModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="newSubMenuModalLabel">Tambah Sub Menu</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="<?= base_url('menu/submenu'); ?>" method="post">
            <div class="modal-body">
              <div class="form-group">
                <input type="text" class="form-control" id="title" name="title" placeholder="Nama Submenu">
              </div>
              <div class="form-group">
                <select name="menu_id" id="menu_id" class="form-control">
                  <option value="">Pilih Menu</option>
                  <?php foreach ($menu as $m) : ?>
                    <option value="<?= $m['id']; ?>"><?= $m['menu']; ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" id="url" name="url" placeholder="Url Submenu">
              </div>
              <div class="form-group">
                <input type="text" class="form-control" id="icon" name="icon" placeholder="Icon Submenu">
              </div>
              <div class="form-group">
                <div class="form-group form-check">
                  <input type="checkbox" class="form-check-input" value="1" name="is_active" id="is_active" checked>
                  <label class="form-check-label" for="is_active">Aktif?</label>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Tambah</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal edit-->
    <div class="modal fade" id="editSubMenuModal" tabindex="-1" role="dialog" aria-labelledby="editSubMenuLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="editSubMenuLabel">Edit Sub Menu</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="<?= base_url('menu/editsubmenu'); ?>" method="post">
            <div class="modal-body">
              <div class="d-lg-none">
                <input type="text" class="form-control" id="idsub" name="id" placeholder="Input Sub Menu Title">
              </div>

              <div class="form-group">
                <input type="text" class="form-control" id="etitle" name="title" placeholder="Input Sub Menu Title">
              </div>
              <div class="form-group">
                <select name="menu_id" id="menu_id" class="form-control">
                  <option value="0">Select Menu</option>
                  <?php foreach ($menu as $m) : ?>
                    <option value="<?= $m['id']; ?>"><?= $m['menu']; ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" id="eurl" name="url" placeholder="Input Sub Menu Url">
              </div>
              <div class="form-group">
                <input type="text" class="form-control" id="eicon" name="icon" placeholder="Input Sub Menu Icon">
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">Edit</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal delete-->
    <div class="modal fade" id="deleteSubMenuModal" tabindex="-1" role="dialog" aria-labelledby="deleteSubMenuLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="deleteSubMenuLabel">Delete Message</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="<?= base_url('menu/deletesubmenu'); ?>" method="post">
            <div class="modal-body">
              <label>Yakin Ingin Menghapus Sub Menu Ini ?</label>
              <div class="d-lg-none">
                <input type="text" class="form-control" id="iddelete" name="id" placeholder="Input Sub Menu Title">
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">Delete</button>
            </div>
          </form>
        </div>
      </div>
