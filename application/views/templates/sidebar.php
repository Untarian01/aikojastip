
    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient sidebar accordion" style="background: linear-gradient(180deg, #695233ff, #4CA1AF);" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#" style="color:white;">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <div class="sidebar-brand-text mx-3">AIKO JASTIP</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider" style="border-top: 1px solid white;">

			<!-- QUERY MENU -->
			<?php
			$role_id = $this->session->userdata('role');
			$queryMenu = "SELECT `user_menu`.`id`, `menu` 
			FROM `user_menu` JOIN `user_access_menu` 
			ON `user_menu`.`id` = `user_access_menu`.`menu_id` 
			WHERE `user_access_menu`.`role_id` = $role_id 
			ORDER BY `user_access_menu`.`menu_id` ASC";

			$menu = $this->db->query($queryMenu)->result_array();
			?>
			
			<!-- LOOPING MENU -->
			<?php foreach ($menu as $m) : ?>
				<li class="nav-item" style="color:white;">
				<div class="sidebar-heading">
					
							<?= $m['menu']; ?>



					
							  <!--Looping Sub Menu-->
							<?php
							$menuId = $m['id'];
							$querySubMenu = "SELECT * 
							FROM `user_sub_menu` JOIN `user_menu` 
							ON `user_sub_menu`.`menu_id` = `user_menu`.`id` 
							WHERE `user_sub_menu`.`menu_id` = $menuId 
							AND `user_sub_menu`.`is_active` = 1";
							$subMenu = $this->db->query($querySubMenu)->result_array();
							?>
							<?php foreach ($subMenu as $sm) : ?>
								<?php if ($title == $sm['title']) : ?>
									<li class="nav-item active">
									<?php else : ?>
									<li class="nav-item">
									<?php endif; ?>
									<a class="nav-link pb-0" href="<?= base_url($sm['url']); ?>" style="color:white;">
										<i class="<?= $sm['icon']; ?> text-light"></i>
										<span><?= $sm['title']; ?></span>
									</a>
									</li>
								<?php endforeach; ?>
						&nbsp;
				 <hr class="sidebar-divider d-none d-md-block" style="border-top: 1px solid white;">
			<?php endforeach; ?>

            <li class="nav-item">
			<a class="nav-link pb-0" href="<?= base_url('auth/logout'); ?>" data-toggle="modal" data-target="#logoutModal">
        <i class="fas fa-fw fa-sign-out-alt" style="color:white;"></i>
        <span style="color:white;">Logout</span></a>
            </li>

			 <!-- Divider -->
			 <hr class="sidebar-divider mt-3">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->
