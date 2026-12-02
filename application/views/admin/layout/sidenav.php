 <section>
        <!-- Left Sidebar -->
        <aside id="leftsidebar" class="sidebar">
            <!-- User Info -->
            <div class="user-info">
                <div class="image">
                    <img src="<?php echo base_url();?>/asset/images/logo kuale.jpg" width="48" height="48" alt="User" />
                </div>
                <div class="info-container">
                    <div class="name" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Hallo <?php echo $this->session->userdata('username') ?></div>
                    <div class="email"><?php echo $this->session->userdata('level') ?></div>
                    <div class="btn-group user-helper-dropdown">
                        <i class="material-icons" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">keyboard_arrow_down</i>
                        <ul class="dropdown-menu pull-right">
                            <li><a href="javascript:void(0);"><i class="material-icons">person</i>Profile</a></li>
                            <li role="separator" class="divider"></li>
                            <li><a href="<?php echo site_url('admin/logout');?>"><i class="material-icons">input</i>Sign Out</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- #User Info -->
            <!-- Menu -->
            <div class="menu">
                <ul class="list">
                    <li class="header">MAIN NAVIGATION</li>
                    <li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">restaurant_menu</i>
                            <span>Menu</span>
                        </a>
                        <ul class="ml-menu">
                            <li>
                                <a href="<?php echo site_url('admin/index');?>">
                                    <i class="material-icons">restaurant</i>
                                <span>Data Menu<span></a>
                            </li>
                            <li>
                                <a href="<?php echo site_url('admin/upload');?>">
                                    <i class="material-icons">add</i>
                                <span>Tambah Menu<span></a>
                            </li>
                            <li>
                                <a href="<?php echo site_url('admin/stok');?>">
                                    <i class="material-icons">local_shipping</i>
                                <span>Stok Produk<span></a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">people</i>
                            <span>Karyawan</span>
                        </a>
                        <ul class="ml-menu">
                            <li>
                                <a href="<?php echo site_url('admin/karyawan');?>">
                                    <i class="material-icons">person</i>
                                <span>Data Karyawan<span></a>
                            </li>
                            <li>
                                <a href="<?php echo site_url('admin/tambah');?>">
                                    <i class="material-icons">person_add</i>
                                <span>Tambah Karyawan<span></a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="<?php echo site_url('admin/laporan');?>">
                            <i class="material-icons">attach_money</i>
                            <span>Laporan</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo site_url('admin/panduan');?>">
                            <i class="material-icons">info</i>
                            <span>Panduan</span>
                        </a>
                    </li>
                </ul>
            </div>
            <!-- #Menu -->
             <!-- Footer -->
            <div class="legal">
                <div class="copyright">
                    &copy; 2026 <a href="javascript:void(0);">Kuale Foodcourt Singkawang</a>.
                </div>
                <div class="version">
                    <b>Version: </b> 2.0.0
                </div>
            </div>
            <!-- #Footer -->
        </aside>
        </section>