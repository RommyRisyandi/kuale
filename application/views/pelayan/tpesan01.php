
<!DOCTYPE html>
<html>
<head>
  <link rel="icon" href="<?php echo base_url(); ?>/asset/images/logokuale.ico">
  <link rel="stylesheet" href="<?php echo base_url(); ?>/asset/css/style.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>/asset/css/slider.css">
  <title>
    Menu Pelayan | Kuale Foodcourt Singkawang
  </title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
  
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">


    <link rel="stylesheet" href="<?php echo base_url(); ?>/asset/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>/asset/css/jquery.dataTables.css">

    <script src="https://code.jquery.com/jquery-latest.min.js"></script>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  

  <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
  
        <style type="text/css">
body{
   background-color: #5fa022;

   
  }
  table{
    overflow-y: none;
  }
#menu{
  width: 150px;

}

</style>  


        <script type="text/javascript">
 function hitung() {
   
   var a = $(".harga_satuan").val();
   var b = $(".jml_porsi").val();
   c = a * b;
   $(".subtotal").val(c); 
 }
/*function isNumberKey(evt){
  var charCode = (evt.which) ? evt.which : event.keyCode;
  if (charCode != 46 && charCode > 31 && (charCode  < 48 || charCode  > 57))
    return false;
      return true;
}*/
//date picker

        </script>
       
<script>
 $(document).ready(function() {
    $('#example2').DataTable();
      });
</script>
<script type="text/javascript">
 $(document).ready(function() {
    $('#example3').DataTable();
      });
</script>
  </head>
<body>  
<div class="main">
<header>
    <div class="container_12">
      <div class="grid_12">
        <h1><a href=""><img src="<?php echo base_url();?>/asset/images/logo kuale.jpg" style="width: 100%; height:120%;" alt=""></a></h1>
        <div class="menu_block">
          <nav>
            <ul class="sf-menu">
              <li class="current"><a href="<?php echo site_url('pelayan/pesan');?>">Menu Pesan</a></li>
              <li><a href="<?php echo site_url('pelayan/panduan');?>">Panduan</a></li>
              <li><a href="<?php echo site_url('pelayan/logout');?>">Logout</a></li>
              
            </ul>
          </nav>
          <div class="clear"></div>
        </div>
        <div class="clear"></div>
      </div>
    </div>
  </header>
<section class="content">
<div class="container_12">
<div class="grid_12">
<form action="<?php echo base_url('pelayan/apesan'); ?>" method="post">
  <h3 class="text-center">Tambah Pesanan</h3>
  <div class="text-center">
  <p>Masukan Nomor Meja:</p>
  <select name="no_meja">
    <option value="1">1</option>
    <option value="2">2</option>
    <option value="3">3</option>
    <option value="4">4</option>
    <option value="5">5</option>
    <option value="6">6</option>
    <option value="7">7</option>
    <option value="8">8</option>
    <option value="9">9</option>
    <option value="10">10</option>
  </select>

  </div>
    
    
    <h3 class="text-center">Menu Makanan</h3>
    <div style="overflow-y: scroll; width: 100%"><table id="example3" class="table table-bordered table-hover table-striped" style="width: 100%">
          <thead>
            <tr>
            <th>Nama Makanan dan Harga Satuan</th>
            <th>Jumlah Porsi</th>
          </tr>
          </thead>
          <tbody>
    <?php foreach ($makanan as $key => $r): ?>
        
          
            <tr>
       <td style="padding-top: 20px"> <?php echo $r->nama_menu.' - Rp.' .$r->harga; ?></td>
       <?php if( $r->stok == 'ada'){ ?>
          <input type="hidden" name="id_menu[]"  value="<?php echo $r->id_menu; ?>">
          <td><input type="number" name="jml_porsi[]"  value="0"></td>
         <?php 
         }else {

          echo "<td>Stok Habis</td>";
         } ?>
   
    </tr>
    
    <?php endforeach ?>
    </tbody></table><br/>
  </div>
   
    <h3 class="text-center">Menu Minuman</h3>
    <div style="overflow-y: scroll; width: 100%"><table id="example2" class="table table-bordered table-hover table-striped" style="width: 100%">
        <thead>
            <tr>
            <th>Nama Minuman dan Harga Satuan</th>
            <th>Jumlah Porsi</th>
          </tr>
          </thead>
          <tbody>
    <?php foreach ($minuman as $key => $r): ?>
       <tr>
      <td style="padding-top: 20px"> <?php echo $r->nama_menu.' - Rp.' .$r->harga; ?></td>
      <?php if( $r->stok == 'ada'){ ?>
          <input type="hidden" name="id_menu[]"  value="<?php echo $r->id_menu; ?>">
          <td><input type="number" name="jml_porsi[]"  value="0"></td>
         <?php 
         }else {

          echo "<td>Stok Habis</td>";
         } ?>
    </tr>
    
    <?php endforeach ?>
</tbody></table><br/>
    
  </div>
  <div class="col-sm-12 text-center">

  <button type="submit" onClick="return confirm('apakah anda sudah Selesai menginput pesanan?')" class="btn btn-success"><i class="fa fa-check"> Selesai</i></button>
</div>
  </div>
</form>
</div>
</div>

</section>

<footer>
<div class="container_12">
    <div class="grid_12"> Kuale Foodcourt Singkawang &copy; 2018 | <a>Privacy Policy</a> | Design by: Rommy Risyandi </div>
    <div class="clear"></div>
  </div>
</footer>
</body>



</html>