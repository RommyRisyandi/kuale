      <section class="content">
        <div class="container-fluid">
           <!-- Exportable Table -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                DATA KARYAWAN
                            </h2>
                            <br>
                            <?php if($this->session->flashdata('success')){ ?>
                            <div class="alert alert-success alert-dismissible" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            <?php echo $this->session->flashdata('success'); ?>
                            </div> 
                            <?php } ?>
                            <a href="<?php echo site_url('admin/tambah'); ?>"><button type="button" class="btn bg-light-green waves-effect">
                              <i class="material-icons">person_add</i> <span>Tambah Karyawan</span></button></a>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover dataTable js-exportable">
                                    <thead>
                                        <tr>
                                            <th>Nama Karyawan</th>
                                            <th>Username</th>
                                            <th>Jabatan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Nama Karyawan</th>
                                            <th>Username</th>
                                            <th>Jabatan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                      <?php foreach ($data as $row => $r) { ?>
                                        <tr>
                                            <td><?php echo $r->nama; ?></td>
                                            <td><?php echo $r->username; ?></td>
                                            <td><?php echo $r->level; ?></td>
                                            <td><a href="<?php echo site_url('admin/edit2/').$r->id_user?>"><button type="button" class="btn bg-amber waves-effect"><i class="material-icons">edit</i> <span>Edit</span></button></a> | <a href="<?php echo site_url('admin/hapus2/').$r->id_user?>"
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