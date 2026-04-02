<?php session_start();
include "../../login/include/config.php";
include "logged.php";
include "asset.php";
$thispage = "masyarakat";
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
<?php
  if(isset($_POST['reset'])){
    $nik = $_POST['id'];
    $pass = md5('masyarakat');

    $a = mysqli_query($con, "UPDATE masyarakat SET password='$pass' WHERE nik='$nik'");

    if($a){ ?>
    <script type="text/javascript">
      swal({ 
        title: 'Success', 
        text: 'Reset Berhasil', 
        type: 'success', 
        timer: 3000, 
        showConfirmButton: false 
      });

    </script>
  <?php }else{ ?>
    <script type="text/javascript">
      swal({ 
        title: 'Error', 
        text: 'Reset Gagal, Silahkan Ulangi!', 
        type: 'error', 
        timer: 3000, 
        showConfirmButton: false 
      });
    </script>
  <?php }
  }
?>
<?php
  if(isset($_POST['tambah'])){
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $telp = $_POST['telp'];
    $email = $_POST['email'];
    $pass = md5('masyarakat');
    
    date_default_timezone_set('Asia/Jakarta');
    $tgl = date('Y-m-d');
    $image = $_FILES['image']['tmp_name'];
    if(!$image == ""){
      //echo "ada";
      $target = '../../user/images/';
      $imagename = $_FILES['image']['name'];
      $filetarget = $target.$imagename;
      $pindah = move_uploaded_file($_FILES['image']['tmp_name'],$filetarget);
    }else{
      //echo "kosong";
      $imagename = 'avatar_default.jpg';
    }

    $b = mysqli_query($con, "INSERT INTO masyarakat(nik,nama,email,password,telp,image,tgl) VALUES ('$nik','$nama','$email','$pass','$telp','$imagename','$tgl')");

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

<?php
  if(isset($_POST['edit'])){
    $nikp = $_POST['nikp'];
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $telp = $_POST['telp'];
    $email = $_POST['email'];

    $x = $_POST['x'];
    $image = $_FILES['image']['tmp_name'];
    if(!$image == ""){
      //echo "ada";
      $target = '../../user/images/';
      $imagename = $_FILES['image']['name'];
      $filetarget = $target.$imagename;

      if($x == 'avatar_default.jpg'){}else{
        $d = '../../user/images/'.$x;
        @unlink($d);
      }
      copy($image, $filetarget);
    }else{
      //echo "kosong";
      $imagename = $x;
    }

    $c = mysqli_query($con, "UPDATE masyarakat SET nik='$nik',nama='$nama',email='$email',telp='$telp',image='$imagename' WHERE nik='$nikp'");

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

<?php
   if(isset($_POST['hapus'])){
    $nik = $_POST['nik'];
    $option = $_POST['option'];

    if($option == "login"){
      $d = mysqli_query($con, "UPDATE masyarakat SET email='<i>deleted</i>',password='deleted' WHERE nik='$nik'");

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
      $g = mysqli_query($con, "SELECT * FROM pengaduan WHERE nik='$nik'");
      while($h = mysqli_fetch_array($g)){
        $i = mysqli_query($con, "SELECT * FROM gambar WHERE idpengaduan='$h[idpengaduan]'");
        $j = mysqli_num_rows($i);
        if($j > 0){
          while($k = mysqli_fetch_array($i)){
          $im = $k['gambar'];
          @unlink('../../user/tmp/'.$im);
          }
        }
      }
      $e = mysqli_query($con, "DELETE FROM pengaduan WHERE nik='$nik'");
      $f = mysqli_query($con, "DELETE FROM masyarakat WHERE nik='$nik'");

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
        <i class="fa fa-users"></i> Masyarakat
		<small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href=""><i class="fa fa-users"></i> Masyarakat</a></li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
    	<div class="row">
        <div class="col-md-12">
          <div class="box-tools pull-right">
            <div class="has-feedback">
              <input type="text" id="keyword" class="form-control input-sm" placeholder="Cari Masyarakat">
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
        var tpage = 'masyarakat';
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
