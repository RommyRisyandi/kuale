<section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="body">
                    <?php echo form_open_multipart('admin/edit2/'.$r->id_user); ?>
                    <h2 class="card-inside-title">Edit karyawan</h2>
                    <?php if($this->session->flashdata('error')){ ?>
                        <div class="alert alert-danger">'
                        <?php echo $this->session->flashdata('error'); ?>
                        </div>  
                    <?php } ?>
                    <div class="row clearfix">
                        <div class="col-sm-12">
                            <div class="form-group form-float">
                                <div class="form-line">
                                    <input type="text" name="nama" class="form-control" value="<?php echo $r->nama; ?>" required autofocus>
                                    <label class="form-label">Nama</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-float">
                                <div class="form-line">
                                    <input type="text" name="username" class="form-control" value="<?php echo $r->username; ?>" required autofocus>
                                    <label class="form-label">Username</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group form-float">
                                <div class="form-line">
                                    <input type="password" name="password" class="form-control">
                                    <label class="form-label">Password (Kosongkan jika tidak ingin mengganti password)</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <select class="form-control show-tick" name="level">
                                <option value="Disabled">-- Pilih Posisi Jabatan --</option>
                                <option value="pelayan" <?php if($r->level=="pelayan") { echo "selected";} ?>>Pelayan</option>
                                <option value="kasir" <?php if($r->level=="kasir") { echo "selected";} ?>>Kasir</option>
                                <option value="dapur" <?php if($r->level=="dapur") { echo "selected";} ?>>Dapur</option>
                            </select>
                        </div>
                         <button class="btn bg-light-green waves-effect" type="submit">
                            <i class="material-icons">save</i> <span>Simpan</span></button>
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
</section>