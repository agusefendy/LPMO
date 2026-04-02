<?php session_start();
include "../../login/include/config.php";
include "logged.php";
include "asset.php";
$thispage = "petugas";
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo $data['title']; ?></title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="icon" type="image/png" href="images/<?php echo $data['titlepic']; ?>"/>
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="css/AdminLTE.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="css/_all-skins.min.css">
  <link rel="stylesheet" href="css/flat/blue.css">
  <link rel="stylesheet" type="text/css" href="css/sweetalert2.min.css">
  <script src="js/sweetalert2.min.js"></script>
</head>
<body class="hold-transition skin-<?php echo $data['skin']; ?> sidebar-mini">
<!-- Reset -->
<?php
  if(isset($_POST['reset'])){
    $id = $_POST['id'];
    $pass = md5('petugas');
    $a = mysqli_query($con, "UPDATE petugas SET password='$pass' WHERE idpetugas='$id'");
    if($a){ ?>
    <script type="text/javascript">
      swal({ 
        title: 'Success', 
        text: 'Reset Berhasil', 
        type: 'success', 
        timer: 3000, 
        showConfirmButton: false
      })

    </script>
  <?php }else{ ?>
    <script type="text/javascript">
      swal({ 
        title: 'Error', 
        text: 'Reset Gagal, Silahkan Ulangi!', 
        type: 'error', 
        timer: 3000, 
        showConfirmButton: false 
      })
    </script>
  <?php }
  }
?>

<!-- tambah -->
<?php
  
  if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telp = $_POST['telp'];
    $level = $_POST['level'];
    $pass = md5('petugas');
    date_default_timezone_set('Asia/Jakarta');
    $tgl = date('Y-m-d');
    $image = $_FILES['image']['tmp_name'];
    if(!$image == ""){
      //echo "ada";
      $target = 'images/';
      $imagename = $_FILES['image']['name'];
      $filetarget = $target.$imagename;
      $pindah = move_uploaded_file($_FILES['image']['tmp_name'],$filetarget);
    }else{
      //echo "kosong";
      $imagename = 'avatar_default.jpg';
    }
    //echo $imagename;
    //echo $nama;
    $b = mysqli_query($con, "INSERT INTO petugas(namapetugas,email,password,telp,level,image,tgl) VALUES ('$nama','$email','$pass','$telp','$level','$imagename','$tgl')");
    if($b){ ?>
    <script type="text/javascript">
      swal({ 
        title: 'Success', 
        text: 'Data Berhasil Ditambah', 
        type: 'success', 
        timer: 3000, 
        showConfirmButton: false
      })

    </script>
  <?php }else{ ?>
    <script type="text/javascript">
      swal({ 
        title: 'Error', 
        text: 'Gagal Menambah Data, Silahkan Ulangi!', 
        type: 'error', 
        timer: 3000, 
        showConfirmButton: false 
      })
    </script>
  <?php }
 
  }
?>
<!-- edit -->
<?php
  if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telp = $_POST['telp'];
    $level = $_POST['level'];

   $x = $_POST['x'];
    $image = $_FILES['image']['tmp_name'];
    if(!$image == ""){
      //echo "ada";
      $target = 'images/';
      $imagename = $_FILES['image']['name'];
      $filetarget = $target.$imagename;

      if($x == 'avatar_default.jpg'){}else{
        $d = 'images/'.$x;
        @unlink($d);
      }
      copy($image, $filetarget);
    }else{
      //echo "kosong";
      $imagename = $x;
    }
    
    $c = mysqli_query($con, "UPDATE petugas SET namapetugas='$nama',email='$email',telp='$telp',level='$level',image='$imagename' WHERE idpetugas='$id'");

    if($c){ ?>
    <script type="text/javascript">
      swal({ 
        title: 'Success', 
        text: 'Edit Berhasil', 
        type: 'success', 
        timer: 3000, 
        showConfirmButton: false
      })

    </script>
  <?php }else{ ?>
    <script type="text/javascript">
      swal({ 
        title: 'Error', 
        text: 'Edit Gagal, Silahkan Ulangi!', 
        type: 'error', 
        timer: 3000, 
        showConfirmButton: false 
      })
    </script>
  <?php }
 
  }
?>
<!-- hapus -->
<?php
  if(isset($_POST['hapus'])){
    $id = $_POST['id'];
    $option = $_POST['option'];

    if($option == "login"){
      $d = mysqli_query($con, "UPDATE petugas SET email='<i>deleted</i>',password='deleted' WHERE idpetugas='$id'");

       if($d){ ?>
        <script type="text/javascript">
          swal({ 
            title: 'Success', 
            text: 'Hapus Berhasil', 
            type: 'success', 
            timer: 3000, 
            showConfirmButton: false
          })

        </script>
      <?php }else{ ?>
        <script type="text/javascript">
          swal({ 
            title: 'Error', 
            text: 'Hapus Gagal, Silahkan Ulangi!', 
            type: 'error', 
            timer: 3000, 
            showConfirmButton: false 
          })
        </script>
      <?php }

    }else if($option == "data"){
      $e = mysqli_query($con, "DELETE FROM tanggapan WHERE idpetugas='$id'");
      $f = mysqli_query($con, "DELETE FROM petugas WHERE idpetugas='$id'");

       if($f){ ?>
      <script type="text/javascript">
        swal({ 
          title: 'Success', 
          text: 'Hapus Berhasil', 
          type: 'success', 
          timer: 3000, 
          showConfirmButton: false
        })

      </script>
    <?php }else{ ?>
      <script type="text/javascript">
        swal({ 
          title: 'Error', 
          text: 'Hapus Gagal, Silahkan Ulangi!', 
          type: 'error', 
          timer: 3000, 
          showConfirmButton: false 
        })
      </script>
    <?php }
      }

  }
?>
<div class="wrapper">

  <header class="main-header">
    <!-- Logo -->
    <a href="home.php" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><?php echo $data['minibrand']; ?></span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg"><?php echo $data['brand']; ?></span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </a>

      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
		
		</ul>
      </div>
    </nav>
  </header>
  <?php include "sidebar.php"; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-male"></i> Petugas
		<small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href=""><i class="fa fa-dashboard"></i> Petugas</a></li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
    	<div class="row">
        <div class="col-md-12">
          <div class="box-tools pull-right">
            <div class="has-feedback">
              <input type="text" id="keyword" class="form-control input-sm" placeholder="Cari Petugas">
              <span class="glyphicon glyphicon-search form-control-feedback"></span>
            </div>
          </div><br><br>
          <div id="response"><?php include "content.php"; ?></div>
        </div>
      </div>
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    &copy; <?php echo $data['footer']; ?>
  </footer>
</div>
<!-- ./wrapper -->

<!-- jQuery 3 -->
<script src="js/jquery.min.js"></script>
<script type="text/javascript">

  $(document).ready(function(){
        $('#keyword').keyup(function(){
          Pagination(1);
        })
      })
        
      function Pagination(page_number){
        var tpage = 'petugas';
        $.ajax({
          url: 'content.php',
          type: 'POST',
          data: {keyword: $('#keyword').val(), page: page_number, thispage: tpage},
          success: function(response){
            $('#response').html(response);
          } 
        })
      }
</script>
<!-- Bootstrap 3.3.7 -->
<script src="js/bootstrap.min.js"></script>
<!-- ChartJS -->
<script src="js/hightchart.js"></script>
<!-- Slimscroll -->
<script src="js/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="js/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="js/adminlte.min.js"></script>
<script src="js/icheck.min.js"></script>
<!-- page script -->
<script>
$(function(){
    $('.to_top').hide().on('click', function(){
        $('body,html').animate({scrollTop : 0}, 800);
    });
    $(window).on('scroll', function(){
        if($(this).scrollTop() > 100){
            $('.to_top').show();
        }else{
            $('.to_top').hide();
        }
    });
});
</script>
</body>
</html>
