<section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="body">
                    <?php echo form_open_multipart('admin/edit/'.$r->id_menu); ?>
                    <h2 class="card-inside-title">Edit Menu</h2>
                    <?php if($this->session->flashdata('error')){ ?>
                        <div class="alert alert-danger">
                        <?php echo $this->session->flashdata('error'); ?>
                        </div>  
                    <?php } ?>
                    <div class="row clearfix">
                        <div class="col-sm-12">
                            <div class="form-group form-float">
                                <div class="form-line">
                                    <input type="text" name="nama_menu" class="form-control" value="<?php echo $r->nama_menu;?>" required autofocus>
                                    <label class="form-label">Nama Menu</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <select class="form-control show-tick" name="kategori">
                                <option value="Disabled">-- Pilih Kategori Produk --</option>
                                <option value="Makanan" <?php if($r->kategori=="Makanan") { echo "selected";} ?>>Makanan</option>
                                <option value="Minuman" <?php if($r->kategori=="Minuman") { echo "selected";} ?>>Minuman</option>
                            </select>
                        </div>
                        <div class="col-sm-12">
                            <select class="form-control show-tick" name="stok">
                                <option value="Disabled">-- Pilih Status Stock --</option>
                                <option value="Ada" <?php if($r->stok=="Ada") { echo "selected";} ?>>Ada</option>
                                <option value="Habis" <?php if($r->stok=="Habis") { echo "selected";} ?>>Habis</option>
                            </select>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group form-float">
                                <div class="form-line">
                                    <input type="number" name="harga" class="form-control" value="<?php echo $r->harga;?>" required autofocus/>
                                    <label class="form-label">Harga</label>
                                </div>
                            </div>
                        </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   
                        <div class="header">
                            <h2>
                                Upload Gambar Produk
                            </h2>
                        </div>
                        
                            <div class="col-md-12">
                                <h2 class="card-inside-title">Foto Menu Makanan/Minuman</h2>
                                <div class="input-group">
                                    <span class="input-group-addon">
                                        <i class="material-icons">images</i>
                                    </span>
                                <div class="form-line">
                                    <input type="file" class="form-control" name="userfile" placeholder="Masukan File Foto/Gambar..." required autofocus>
                                </div>
                                </div>
                                <br>
                            </div>
                            <button type="submit" class="btn bg-light-green waves-effect">
                            <i class="material-icons">save</i> <span>Simpan</span></button>
                        
                    </div>
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
</section>