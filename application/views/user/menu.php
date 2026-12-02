<div id="menu" class="section lb">
        <div class="container-fluid">
            <div class="section-title text-center">
                <h3>Daftar Menu</h3>
                <p>Berikut Daftar Menu Makanan dan Minuman yang Tersedia.</p>
            </div><!-- end title -->

            <div class="row">
              <?php foreach ($kuale as $key) { ?>
				        <div class="col-md-3">
                    <div class="services-inner-box">
                <div class="ser-icon">
                  <img src="<?php echo base_url('img/'.$key['foto']) ?>" class="img-fluid" alt="" />
                </div>
                <h2><?php echo $key['nama_menu'] ?></h2>
                <a class="hvr-radial-in" href="#">Rp. <?php echo number_format($key['harga']) ?></a>
					      </div>
                </div><!-- end col -->
                <?php } ?>
            </div><!-- end row -->
        </div><!-- end container -->
    </div><!-- end section -->