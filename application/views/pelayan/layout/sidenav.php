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
                            <li><a href="<?php echo site_url('pelayan/logout');?>"><i class="material-icons">input</i>Sign Out</a></li>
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
                        <a href="<?php echo site_url('pelayan/pesan');?>">
                            <i class="material-icons">restaurant</i>
                        <span>Input Pesanan<span></a>
                    </li>
                    
                    <li>
                        <a href="<?php echo site_url('pelayan/kelola_meja');?>">
                            <i class="material-icons">room_service</i>
                        <span>Kelola Meja<span></a>
                    </li>

                    <li>
                        <a href="<?php echo site_url('pelayan/panduan');?>">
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
                    &copy; 2018 <a href="javascript:void(0);">Kuale Foodcourt Singkawang</a>.
                </div>
                <div class="version">
                    <b>Version: </b> 2.0.0
                </div>
            </div>
            <!-- #Footer -->
        </aside>
        </section>