<!DOCTYPE html>

<html>
<head>
  <link rel="icon" href="<?php echo base_url(); ?>/asset/images/logokuale.ico">
  <link rel="stylesheet" href="<?php echo base_url(); ?>/asset/css/style.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>/asset/css/slider.css">
  <title class="btn">Form Cetak Struk | Kuale Foodcourt Singkawang</title>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
  
  <link rel="stylesheet" href="<?php echo base_url(); ?>/asset/css/dataTables.bootstrap4.min.css">
    
    <link rel="stylesheet" href="<?php echo base_url(); ?>/asset/css/jquery.dataTables.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  
  <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>



<script type="text/javascript">
    
   function pinter(){
    $('.btn').hide();
    javascript:window.print();
    $('.btn').show();
   }
  </script>
  <style type="text/css">
body{
   background-color: #5fa022;  
  }
</style>
</head>

<body>
  <div class="main">
<header>
    <div class="container_12">
      <div class="grid_12">
        <h1><a href=""><img src="<?php echo base_url();?>/asset/images/logo kuale.jpg" style="width: 100%; height: 120%;" alt=""></a></h1>
        <div class="menu_block">
          <nav>
            <ul class="sf-menu">
              <li><a href="<?php echo site_url('pelayan/logout');?>" class="btn">Logout</a></li>
              
            </ul>
          </nav>
          <div class="clear"></div>
        </div>
        <div class="clear"></div>
      </div>
    </div>
  </header>


<section class="content">
      <div class="col-xs-12 col-sm-12 col-md-12"> 
             
<div class="box">  
              <h3 class="text-center">Struk Pesanan</h3>
    
<h4>Nomor Meja : <?php echo $no_meja; ?></h4>
<h5>Waktu Pemesanan : <?php echo $waktu; ?></h5>
<h5>Nama Pelayan : <?php echo $this->session->userdata('username'); ?></h5>
<table class="table table-hover table-striped table-bordered">
  <thead>
    <tr>
      <th>Nama Produk</th>
      <th>Harga</th>
      <th>Jumlah Porsi</th>
      <th>Total</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($tb_pesanan as $key => $r): ?>
      <tr>
        <td><?php echo $r['nama_menu']; ?></td>
        <td>Rp.<?php echo $r['harga']; ?></td>
        <td><?php echo $r['jml_porsi']; ?></td>
        <td>Rp.<?php echo $r['harga']*$r['jml_porsi']; ?></td>
      </tr>
  <?php endforeach ?>
  <tr><td colspan="4"> Total : Rp. <?php echo $total; ?></td></tr>
  </tbody>
</table>
</div>
 <a href="<?php echo site_url('pelayan/pesan'); ?>"><button class="btn btn-danger"><i class="fa fa-arrow-left"> Kembali</i></button></a>
 <button class="btn btn-danger" onclick="pinter()"><i class="fa fa-print"> Cetak</i></button>
</div>
</section>
</div>



<footer>
  <div class="col-xs-12 col-sm-12">
  <div class="container_12">
    <div class="grid_12"> Kuale Foodcourt Singkawang &copy; 2018 | <a>Privacy Policy</a> | Design by: Rommy Risyandi </div>
    <div class="clear"></div>
  </div>
</div>
</footer>







</body>
</html>