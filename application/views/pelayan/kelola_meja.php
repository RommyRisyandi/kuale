<section class="content">
        <div class="container-fluid">  
          <!-- Exportable Table -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                KELOLA MEJA
                            </h2>
                            <br>
                            <?php if($this->session->flashdata('success')){ ?>
                        <div class="alert alert-success alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <?php echo $this->session->flashdata('success'); ?>
                        </div> 
                        <?php } ?>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover dataTable js-basic-example">
                                    <thead>
                                        <tr>
                                            <th>No.Meja</th>
                                            <th>Pesanan & Jumlah Porsi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>No.Meja</th>
                                            <th>Pesanan & Jumlah Porsi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                      
                                        <tr>
                                            <td>1</td>
                                            <td><?php foreach ($meja1 as $key => $r): ?>
                                            <?php $cek = $this->kuale->select('tb_menu', array('id_menu' => $r->id_menu))->row(); ?>
                                            <?php echo $cek->nama_menu.' - '.$r->jml_porsi;  ?>
                                            <?php endforeach ?></td>
                                            <td><a href="<?php echo site_url('pelayan/selesai2/1') ?>"><button type="button" class="btn bg-green waves-effect"><i class="material-icons">check</i> <span>Selesai</span></button></a></td>
                                        </tr>

                                        <tr>
                                            <td>2</td>
                                            <td><?php foreach ($meja2 as $key => $r): ?>
                                            <?php $cek = $this->kuale->select('tb_menu', array('id_menu' => $r->id_menu))->row(); ?>
                                            <?php echo $cek->nama_menu.' - '.$r->jml_porsi;  ?>
                                            <?php endforeach ?></td>
                                            <td><a href="<?php echo site_url('pelayan/selesai2/2') ?>"><button type="button" class="btn bg-green waves-effect"><i class="material-icons">check</i> <span>Selesai</span></button></a></td>
                                        </tr>

                                        <tr>
                                            <td>3</td>
                                            <td><?php foreach ($meja3 as $key => $r): ?>
                                            <?php $cek = $this->kuale->select('tb_menu', array('id_menu' => $r->id_menu))->row(); ?>
                                            <?php echo $cek->nama_menu.' - '.$r->jml_porsi;  ?>
                                            <?php endforeach ?></td>
                                            <td><a href="<?php echo site_url('pelayan/selesai2/3') ?>"><button type="button" class="btn bg-green waves-effect"><i class="material-icons">check</i> <span>Selesai</span></button></a></td>
                                        </tr>
                                        
                                        <tr>
                                            <td>4</td>
                                            <td><?php foreach ($meja4 as $key => $r): ?>
                                            <?php $cek = $this->kuale->select('tb_menu', array('id_menu' => $r->id_menu))->row(); ?>
                                            <?php echo $cek->nama_menu.' - '.$r->jml_porsi;  ?>
                                            <?php endforeach ?></td>
                                            <td><a href="<?php echo site_url('pelayan/selesai2/4') ?>"><button type="button" class="btn bg-green waves-effect"><i class="material-icons">check</i> <span>Selesai</span></button></a></td>
                                        </tr>
                                        
                                        <tr>
                                            <td>5</td>
                                            <td><?php foreach ($meja5 as $key => $r): ?>
                                            <?php $cek = $this->kuale->select('tb_menu', array('id_menu' => $r->id_menu))->row(); ?>
                                            <?php echo $cek->nama_menu.' - '.$r->jml_porsi;  ?>
                                            <?php endforeach ?></td>
                                            <td><a href="<?php echo site_url('pelayan/selesai2/5') ?>"><button type="button" class="btn bg-green waves-effect"><i class="material-icons">check</i> <span>Selesai</span></button></a></td>
                                        </tr>
                                        
                                        <tr>
                                            <td>6</td>
                                            <td><?php foreach ($meja6 as $key => $r): ?>
                                            <?php $cek = $this->kuale->select('tb_menu', array('id_menu' => $r->id_menu))->row(); ?>
                                            <?php echo $cek->nama_menu.' - '.$r->jml_porsi;  ?>
                                            <?php endforeach ?></td>
                                            <td><a href="<?php echo site_url('pelayan/selesai2/6') ?>"><button type="button" class="btn bg-green waves-effect"><i class="material-icons">check</i> <span>Selesai</span></button></a></td>
                                        </tr>
                                        
                                        <tr>
                                            <td>7</td>
                                            <td><?php foreach ($meja7 as $key => $r): ?>
                                            <?php $cek = $this->kuale->select('tb_menu', array('id_menu' => $r->id_menu))->row(); ?>
                                            <?php echo $cek->nama_menu.' - '.$r->jml_porsi;  ?>
                                            <?php endforeach ?></td>
                                            <td><a href="<?php echo site_url('pelayan/selesai2/7') ?>"><button type="button" class="btn bg-green waves-effect"><i class="material-icons">check</i> <span>Selesai</span></button></a></td>
                                        </tr>
                                        
                                        <tr>
                                            <td>8</td>
                                            <td><?php foreach ($meja8 as $key => $r): ?>
                                            <?php $cek = $this->kuale->select('tb_menu', array('id_menu' => $r->id_menu))->row(); ?>
                                            <?php echo $cek->nama_menu.' - '.$r->jml_porsi;  ?>
                                            <?php endforeach ?></td>
                                            <td><a href="<?php echo site_url('pelayan/selesai2/8') ?>"><button type="button" class="btn bg-green waves-effect"><i class="material-icons">check</i> <span>Selesai</span></button></a></td>
                                        </tr>
                                        
                                        <tr>
                                            <td>9</td>
                                            <td><?php foreach ($meja9 as $key => $r): ?>
                                            <?php $cek = $this->kuale->select('tb_menu', array('id_menu' => $r->id_menu))->row(); ?>
                                            <?php echo $cek->nama_menu.' - '.$r->jml_porsi;  ?>
                                            <?php endforeach ?></td>
                                            <td><a href="<?php echo site_url('pelayan/selesai2/9') ?>"><button type="button" class="btn bg-green waves-effect"><i class="material-icons">check</i> <span>Selesai</span></button></a></td>
                                        </tr>
                                        
                                        <tr>
                                            <td>10</td>
                                            <td><?php foreach ($meja10 as $key => $r): ?>
                                            <?php $cek = $this->kuale->select('tb_menu', array('id_menu' => $r->id_menu))->row(); ?>
                                            <?php echo $cek->nama_menu.' - '.$r->jml_porsi;  ?>
                                            <?php endforeach ?></td>
                                            <td><a href="<?php echo site_url('pelayan/selesai2/10') ?>"><button type="button" class="btn bg-green waves-effect"><i class="material-icons">check</i> <span>Selesai</span></button></a></td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #END# Exportable Table -->
        </div>
    </div>
      </section>