
<section class="content">
  <div class="container-fluid">
      <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="card" id="struk">
            <div class="header">
                <h3>KUALE FOODCOURT SINGKAWANG</h3>
                <h4>Jl.pelangi, Pasar Semi Modern Alianyang Lantai 2 Singkawang Barat</h4>
                <br>
                <h4>Waktu Pemesanan : <?php echo $waktu; ?></h4>
                <h4>Nomor Meja : <?php echo $no_meja; ?></h4>
                <h4>Nama Pelayan : <?php echo $this->session->userdata('username'); ?></h4>
            </div>
              <div class="body">
                <div class="table-responsive">
                  <table class="table table-bordered table-striped table-hover dataTable js-exportable">
                      <thead>
                          <tr>
                              <th>No.</th>
                              <th>Nama Menu</th>
                              <th>Harga</th>
                              <th>Jumlah Porsi</th>
                              <th>Total</th>
                          </tr>
                      </thead>
                      <tbody>
                        <?php $no = 1; foreach ($tb_pesanan as $key => $r): ?>
                          <tr>
                              <td><?php echo $no++; ?></td>
                              <td><?php echo $r['nama_menu']; ?></td>
                              <td>Rp.<?php echo $r['harga']; ?></td>
                              <td><?php echo $r['jml_porsi']; ?></td>
                              <td>Rp.<?php echo $r['harga']*$r['jml_porsi']; ?></td>
                          </tr>
                        <?php endforeach ?>
                        <tr>
                          <td>Total : Rp. <?php echo $total; ?></td>
                        </tr>
                      </tbody>
                  </table>
                  <a href="<?php echo site_url('pelayan/pesan'); ?>"><button class="btn bg-light-green waves-effect">
                  <i class="material-icons">keyboard_backspace</i> <span>Kembali</span></button></a>
                  <button class="btn bg-light-green waves-effect" onclick="printArea()"><i class="material-icons">print</i> <span>Cetak</span></button></a>
                </div>
              </div>
        </div>
      </div>
    </div>
  </div>
</section>
