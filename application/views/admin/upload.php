<section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="body">
                    <?php echo form_open_multipart('admin/upload'); ?>
                    <h2 class="card-inside-title">Tambah Menu</h2>
                    <?php if($this->session->flashdata('error')){ ?>
                        <div class="alert alert-danger">
                        <?php echo $this->session->flashdata('error'); ?>
                        </div>  
                    <?php } ?>
                    <div class="row clearfix">
                        <div class="col-sm-12">
                            <div class="form-group form-float">
                                <div class="form-line">
                                    <input type="text" name="nama_menu" class="form-control" required autofocus>
                                    <label class="form-label">Nama Menu</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <select class="form-control show-tick" name="kategori">
                                <option value="Disabled">-- Pilih Kategori Produk --</option>
                                <option value="Makanan">Makanan</option>
                                <option value="Minuman">Minuman</option>
                            </select>
                        </div>
                        <div class="col-sm-12">
                            <select class="form-control show-tick" name="stok">
                                <option value="Disabled">-- Pilih Status Stock --</option>
                                <option value="Ada">Ada</option>
                                <option value="Habis">Habis</option>
                            </select>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group form-float">
                                <div class="form-line">
                                    <input type="number" name="harga" class="form-control" required/>
                                    <label class="form-label">Harga</label>
                                </div>
                            </div>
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
                        
                    <button class="btn bg-light-green waves-effect" type="submit">
                    <i class="material-icons">save</i> <span>Simpan</span></button>
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
</section>