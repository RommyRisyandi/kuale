<section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="body">
                    <?php echo form_open_multipart('admin/tambah'); ?>
                    <h2 class="card-inside-title">Tambah karyawan</h2>
                    <?php if($this->session->flashdata('error')){ ?>
                        <div class="alert alert-danger">
                        <?php echo $this->session->flashdata('error'); ?>
                        </div>  
                    <?php } ?>
                    
                    <div class="row clearfix">
                        <div class="col-sm-12">
                            <div class="form-group form-float">
                                <div class="form-line">
                                    <input type="text" name="nama" class="form-control" required autofocus>
                                    <label class="form-label">Nama</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-float">
                                <div class="form-line">
                                    <input type="text" name="username" class="form-control" required autofocus>
                                    <label class="form-label">Username</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-float">
                                <div class="form-line">
                                    <input type="password" name="password" class="form-control" required autofocus>
                                    <label class="form-label">Password</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <select class="form-control show-tick" name="level">
                                <option value="Disabled">-- Pilih Posisi Jabatan --</option>
                                <option value="pelayan">pelayan</option>
                                <option value="Kasir">Kasir</option>
                                <option value="Dapur">Dapur</option>
                            </select>
                        </div>
                         <button class="btn bg-light-green waves-effect" type="submit">
                            <i class="material-icons">save</i> <span>Simpan</span></button>
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
</section>