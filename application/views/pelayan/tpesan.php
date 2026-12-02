<section class="content">
        <div class="container-fluid">
          <form action="<?php echo base_url('pelayan/apesan'); ?>" method="post">
          <!-- Input Nomor Meja -->
          <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="card">
              <div class="header">
                <h2>INPUT PESANAN</h2>
              </div>
              <div class="body">
                <br>
                <?php if($this->session->flashdata('success')){ ?>
                <div class="alert alert-success alert-dismissible" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <?php echo $this->session->flashdata('success'); ?>
                </div> 
                <?php } ?>
                        <select class="form-control show-tick" name="no_meja">
                            <option value="Disabled">-- Pilih Nomor Meja --</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                            <option value="6">6</option>
                            <option value="7">7</option>
                            <option value="8">8</option>
                            <option value="9">9</option>
                            <option value="10">10</option>
                        </select>
                </div>
              </div>
            </div>
            </div>
        <!-- End Input Nomor Meja -->
          <!-- Exportable Table -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                MENU MAKANAN
                            </h2>
                            <br>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover dataTable js-basic-example">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nama Menu</th>
                                            <th>Harga</th>
                                            <th>Jumlah Porsi</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nama Menu</th>
                                            <th>Harga</th>
                                            <th>Jumlah Porsi</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                      <?php $no = 1; foreach ($makanan as $key => $r): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo $r->nama_menu; ?></td>
                                            <td>Rp. <?php echo number_format($r->harga,'0',',','.'); ?></td>
                                            <?php if( $r->stok == 'Ada'){ ?>
                                            <input type="hidden" name="id_menu[]"  value="<?php echo $r->id_menu; ?>">
                                            <td><input type="number" name="jml_porsi[]"  value="0"></td>
                                              <?php 
                                                }else {
                                                  echo "<td>Stok Habis</td>";
                                                } ?>
                                        </tr>
                                      <?php endforeach ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #END# Exportable Table -->

            <!-- Exportable Table -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                MENU MINUMAN
                            </h2>
                            <br>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover dataTable js-basic-example">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nama Menu</th>
                                            <th>Harga</th>
                                            <th>Jumlah Porsi</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nama Menu</th>
                                            <th>Harga</th>
                                            <th>Jumlah Porsi</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                      <?php $no = 1; foreach ($minuman as $key => $r): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo $r->nama_menu; ?></td>
                                            <td>Rp. <?php echo number_format($r->harga,'0',',','.'); ?></td>
                                            <?php if( $r->stok == 'Ada'){ ?>
                                            <input type="hidden" name="id_menu[]"  value="<?php echo $r->id_menu; ?>">
                                            <td><input type="number" name="jml_porsi[]"  value="0"></td>
                                              <?php 
                                                }else {
                                                  echo "<td>Stok Habis</td>";
                                                } ?>
                                        </tr>
                                      <?php endforeach ?>
                                    </tbody>
                                </table>
                                <button class="btn bg-light-green waves-effect" type="submit" onClick="return confirm('apakah anda sudah Selesai menginput pesanan?')">
                            <i class="material-icons">save</i> <span>Simpan</span></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #END# Exportable Table -->

        </div>
    </form>
    </div>
      </section>