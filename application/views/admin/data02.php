<!DOCTYPE html>
<html>
<head>
  <link rel="icon" href="<?php echo base_url(); ?>/asset/images/logokuale.ico">
  <link rel="stylesheet" href="<?php echo base_url(); ?>/asset/css/style.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>/asset/css/slider.css">
  <title>Data Karyawan | Kuale Foodcourt Singkawang</title>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
  
  <link rel="stylesheet" href="<?php echo base_url(); ?>/asset/css/dataTables.bootstrap4.min.css">
    
    <link rel="stylesheet" href="<?php echo base_url(); ?>/asset/css/jquery.dataTables.css">

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  
  <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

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
               <li><a href="<?php echo site_url('admin/index');?>">Data Produk</a></li>
               <li class="current"><a href="<?php echo site_url('admin/karyawan');?>">Data Karyawan</a></li>
               <li><a href="<?php echo site_url('admin/laporan');?>">Laporan</a></li>
               <li><a href="<?php echo site_url('admin/panduan');?>">Panduan</a></li>
              <li><a href="<?php echo site_url('admin/logout');?>">Logout</a></li>
              
            </ul>
          </nav>
          <div class="clear"></div>
        </div>
        <div class="clear"></div>
      </div>
    </div>
  </header>


<section class="content">
      <div class="col-xs-12 col-sm-12"> 
              <h3 class="text-center">Data Karyawan</h3>
     
<div class="box">  
              <a href="<?php echo site_url('admin/tambah'); ?>"> <button class="btn btn-success"><i class="fa fa-pencil-square-o"> Tambah Karyawan</i></button></a>
              <h4></h4>
              <div style="overflow-y: scroll; width: 100%"><table id="example2" class="table table-bordered table-hover table-striped" style="width: 100%">
              <thead>
              <th>Nama Karyawan</th>
              <th>Username</th>
              <th>Jabatan</th>
              <th>Aksi</th>
              </thead>
    
        <tbody>
    <?php foreach ($data as $row => $r) {
      
     ?>

     <tr>
        
              
              <td><?php echo $r->nama; ?></td>
              <td><?php echo $r->username; ?></td>
              <td><?php echo $r->level; ?></td>
              <td><a href="<?php echo site_url('admin/edit2/').$r->id_user?>"><button class="btn btn-warning btn-xs"><i class="fa fa-cogs"></i></button></a> |
                  <a href="<?php echo site_url('admin/hapus2/').$r->id_user?>"
            onClick="return confirm('apakah anda yakin ingin menghapus User ini?')"><button class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></button></a></td></tr>
                
    <?php } ?>
    
</tbody></table><br/>   
</div>
</div>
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


<script type="text/javascript">
  $(document).ready(function() {
    $('#example2').DataTable();
      });
</script>




<style type="text/css">
body{
   background-color: #5fa022; 

  }
  table{
     overflow-x: hidden; 
  }


</style>
</body>
</html>