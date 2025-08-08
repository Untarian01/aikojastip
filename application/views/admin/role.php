    <!-- Begin Page Content -->
<div class="container-fluid">

  <!-- Page Heading -->
  <h1 class="h3 mb-4 text-gray-800"></h1>

  <!-- Card Wrapper -->
  <div class="card shadow-sm mb-4">
    <div class="card-header text-white" style="background: linear-gradient(180deg, #2C3E50, #4CA1AF);">
      <h5 class="mb-0">Roles Management</h5>
      
    </div>
    <div class="card-body">

      <?= form_error('role', '<div class="alert alert-danger" role="alert">', '</div>'); ?>
      <?= $this->session->flashdata('message'); ?>

      <div class="table-responsive">
        <table class="table table-hover">
          <thead class="thead-light">
            <tr>
              <th scope="col" style="width: 5%;">#</th>
              <th scope="col">Role</th>
              <th scope="col" style="width: 30%;">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php $i = 1; ?>
            <?php foreach ($role as $r) : ?>
              <tr>
                <th scope="row"><?= $i; ?></th>
                <td><?= htmlspecialchars($r['role']); ?></td>
                <td>
                  <a href="<?= base_url('admin/roleaccess/') . $r['id']; ?>" class="badge badge-warning mr-1">Access</a>
                </td>
              </tr>
              <?php $i++; ?>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>

</div>
</div>
<!-- /.container-fluid -->

<!-- Pastikan Anda sudah punya modal untuk Add, Edit, Delete di bagian lain -->





        <!-- Modal Add-->
        <div class="modal fade" id="newRoleModal" tabindex="-1" role="dialog" aria-labelledby="newRoleModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="newRoleModalLabel">Add New Role</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <form action="<?= base_url('admin/role'); ?>" method="post">
                <div class="modal-body">
                  <div class="form-group">
                    <input type="text" class="form-control" id="role" name="role" placeholder="Input Role Name">
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary">Add</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Modal Edit-->
        <div class="modal fade" id="editRoleModal" tabindex="-1" role="dialog" aria-labelledby="editRoleModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="editRoleModalLabel">Edit Role</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>

              <form action="<?= base_url('admin/editroleaccess'); ?>" method="post">
                <div class="modal-body">
                  <div class="form-group">
                    <input type="text" class="form-control" id="irole" name="role">
                  </div>
                  <div class="d-lg-none">
                    <input type="text" class="form-control" id="idrole" name="id">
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


        <!-- Modal Delete-->
        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Delete Message</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>

              <form action="<?= base_url('admin/deleterole'); ?>" method="post">
                <div class="modal-body">
                  <label>Yakin ingin Hapus?</label>
                  <div class="d-lg-none">
                    <input type="text" class="form-control" id="id" name="id">
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary">Delete</button>
                </div>
              </form>
            </div>
          </div>
        </div>