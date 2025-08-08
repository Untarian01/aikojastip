        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-4 text-gray-800"></h1>
          <!-- /.Area Menu -->



          <div class="row">
            <div class="col-lg-5">
            
				<div class="card shadow-sm">
					<div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary>"><?= $title; ?></h6>
            </div>
					<div class="card-body p-0">
						<div class="table-responsive">
							<table class="table table-bordered" >
								<thead class="thead text-center">
									<tr>
										<th scope="col">No</th>
										<th scope="col">Menu</th>
										<th scope="col">Action</th>
									</tr>
								</thead>
								<tbody>
									<?php $i = 1; ?>
									<?php foreach ($menu as $m) : ?>
										<tr>
											<td scope="row" align="center"><?= $i; ?></td>
											<td><?= strtolower($m['menu']); ?></td>
											<td align="center">
												<a href="<?= base_url(); ?>menu/editMenuManagement/<?= $m['id']; ?>" class="badge badge-warning text-light"><i class="fa fa-edit"></i> </a>
												<a href="#" 
  class="badge badge-danger tombol-hapus" 
   data-url="<?= base_url(); ?>menu/hapus/<?= $m['id']; ?>">
   <i class="fas fa-fw fa-trash"></i>
</a>
</td>
										</tr>
										<?php $i++ ?>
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
<!-- End of Main Content -->



<script>
<?php if (form_error('menu')) : ?>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: <?= json_encode(strip_tags(form_error('menu'))) ?>,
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
