      <section class="content">
        <div class="container-fluid">
           <!-- Exportable Table -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                DATA STOK PRODUK MAKANAN & MINUMAN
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
                                <table class="table table-bordered table-striped table-hover dataTable js-exportable">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nama Menu</th>
                                            <th>Status Stok</th>
                                            <th>Aksi Stok</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nama Menu</th>
                                            <th>Status Stok</th>
                                            <th>Aksi Stok</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                      <?php $no = 1; foreach ($tb_menu as $key => $r):  ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo $r->nama_menu; ?></td>
                                            <td><?php if($r->stok == 'Habis'){
                                                echo "Habis";
                                                }else{
                                                echo "Ada";
                                                } ?>
                                            </td>
                                            <td><a href="<?php echo site_url('admin/ada/').$r->id_menu; ?>"><button type="button" class="btn bg-green waves-effect"><i class="material-icons">check</i> <span>Ada</span></button></a> | 
                                                <a href="<?php echo site_url('admin/habis/').$r->id_menu; ?>"><button type="button" class="btn bg-red waves-effect"><i class="material-icons">close</i> <span>Habis</span></button></a>
                                            </td>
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
        </div>
    </div>
      </section>