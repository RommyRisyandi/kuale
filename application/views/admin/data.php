      <section class="content">
        <div class="container-fluid">
           <!-- Exportable Table -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                DATA MENU MAKANAN & MINUMAN
                            </h2>
                            <br>
                            <?php if($this->session->flashdata('success')){ ?>
                            <div class="alert alert-success alert-dismissible" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            <?php echo $this->session->flashdata('success'); ?>
                            </div> 
                            <?php } ?>
                            <a href="<?php echo site_url('admin/upload'); ?>"><button type="button" class="btn bg-light-green waves-effect">
                              <i class="material-icons">add</i> <span>Tambah Menu</span></button></a>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover dataTable js-exportable">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nama Menu</th>
                                            <th>Harga</th>
                                            <th>Kategori</th>
                                            <th>Stok</th>
                                            <th>Gambar</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nama Menu</th>
                                            <th>Harga</th>
                                            <th>Kategori</th>
                                            <th>Stok</th>
                                            <th>Gambar</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                      <?php $no = 1; foreach ($data as $row => $r) { ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo $r->nama_menu; ?></td>
                                            <td>Rp. <?php echo number_format($r->harga,'0',',','.'); ?></td>
                                            <td><?php echo $r->kategori; ?></td>
                                            <td><?php echo $r->stok; ?></td>
                                            <td><img src="<?php echo base_url('/img/'.$r->foto)?>" class="img img-responsive img-thumbnail" width="60"></td>
                                            <td><a href="<?php echo site_url('admin/edit/').$r->id_menu?>"><button type="button" class="btn bg-amber waves-effect"><i class="material-icons">edit</i> <span>Edit</span></button></a> | <a href="<?php echo site_url('admin/hapus/').$r->id_menu?>"
                                                onClick="return confirm('apakah anda yakin ingin menghapus menu?')"><button type="button" class="btn bg-red waves-effect"><i class="material-icons">delete_forever</i> <span>Hapus</span></button></a></td>
                                        </tr>
                                      <?php } ?>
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