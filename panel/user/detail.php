<?php session_start();
include "../../login/include/config.php";
include "logged.php";
include "asset.php";
$thispage = "pengaduan";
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
  <link rel="stylesheet" href="css/bootstrap3-wysihtml5.min.css">
  <link rel="stylesheet" type="text/css" href="css/sweetalert2.min.css">
  <script src="js/sweetalert2.min.js"></script>
<style type="text/css">
.to_top{
    display: inline-block;
    padding: 6px 10px;
    position: fixed;
    right: 10px;
    background-color: #1361aa;
    color: #fff;
    cursor: pointer;
    bottom: 10px;
    font-weight: bold;
}
</style>
</head>
<body class="hold-transition skin-<?php echo $data['skin']; ?> sidebar-mini">
<?php
  //verifikasi
  if(isset($_POST['ver'])){
    $id = $_POST['id'];
    $v = mysqli_query($con, "UPDATE pengaduan SET status='proses' WHERE idpengaduan='$id'");

    if($v){ ?>
      <script type="text/javascript">
      setTimeout(function () { swal({ 
        title: 'Success', 
        text: 'Verifikasi Berhasil', 
        type: 'success', 
        timer: 3000, 
        showConfirmButton: false }); },10);
        window.setTimeout(function(){
          window.location.replace('detail-<?php echo $id; ?>'); 
        } ,3000);

    </script>
    <?php }else{ ?>
      <script type="text/javascript">
      setTimeout(function () { swal({ 
        title: 'Error', 
        text: 'Verifikasi Gagal, Silahkan Ulangi!', 
        type: 'error', 
        timer: 3000, 
        showConfirmButton: false }); },10);
        window.setTimeout(function(){
          window.location.replace('detail-<?php echo $id; ?>'); 
        } ,3000);
    </script>
    <?php }
  }

  //tolak
  if(isset($_POST['tol'])){
     $id = $_POST['id'];
    $v = mysqli_query($con, "UPDATE pengaduan SET status='tolak' WHERE idpengaduan='$id'");

    if($v){ ?>
      <script type="text/javascript">
      setTimeout(function () { swal({ 
        title: 'Success', 
        text: 'Success', 
        type: 'success', 
        timer: 3000, 
        showConfirmButton: false }); },10);
        window.setTimeout(function(){
          window.location.replace('detail-<?php echo $id; ?>'); 
        } ,3000);

    </script>
    <?php }else{ ?>
      <script type="text/javascript">
      setTimeout(function () { swal({ 
        title: 'Error', 
        text: 'Error', 
        type: 'error', 
        timer: 3000, 
        showConfirmButton: false }); },10);
        window.setTimeout(function(){
          window.location.replace('detail-<?php echo $id; ?>'); 
        } ,3000);
    </script>
    <?php }
  }

  //Tanggapan
  if(isset($_POST['tang'])){
    $idpengaduan = $_POST['idt']; 
    $idpetugas = $_POST['idp']; 
    $tanggapan = $_POST['tanggapan'];
    date_default_timezone_set('Asia/Jakarta');
    $now = date('Y-m-d');

    $aa = mysqli_query($con, "INSERT INTO tanggapan(idpengaduan, idpetugas, tgltanggapan, tanggapan) VALUES ('$idpengaduan','$idpetugas','$now','$tanggapan')");
    $bb = mysqli_query($con, "UPDATE pengaduan SET status='selesai' WHERE idpengaduan='$idpengaduan'");

     if($aa && $bb){ ?>
      <script type="text/javascript">
      setTimeout(function () { swal({ 
        title: 'Success', 
        text: 'Tanggapan Berhasil', 
        type: 'success', 
        timer: 3000, 
        showConfirmButton: false }); },10);
        window.setTimeout(function(){
          window.location.replace('detail-<?php echo $idpengaduan; ?>'); 
        } ,3000);

    </script>
    <?php }else{ ?>
      <script type="text/javascript">
      setTimeout(function () { swal({ 
        title: 'Error', 
        text: 'Tanggapan Gagal, Silahkan Ulangi!', 
        type: 'error', 
        timer: 3000, 
        showConfirmButton: false }); },10);
        window.setTimeout(function(){
          window.location.replace('detail-<?php echo $idpengaduan; ?>'); 
        } ,3000);
    </script>
    <?php }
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
  <!-- Left side column. contains the logo and sidebar -->
  <?php include "sidebar.php"; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-dashboard"></i> Detail
		<small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href=""><i class="fa fa-dashboard"></i> Dashboard</a></li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
    	<div class="row">
        <?php
          //col md setting
          $id = $_GET['id'];
          $col = mysqli_query($con, "SELECT * FROM tanggapan WHERE idpengaduan='$id'");
          $md = mysqli_num_rows($col);
          if($md == 0){
            $md = '12';
          }else{
            $md = '11';
          }
        ?>
        <div class="col-md-<?php echo $md; ?>">
          <!-- Box Comment -->
          <div class="box box-widget">
            <div class="box-header with-border">
              <div class="user-block">
                <?php 
                  $sql = mysqli_query($con, "SELECT * FROM masyarakat NATURAL JOIN pengaduan WHERE pengaduan.idpengaduan='$id'");
                  $row = mysqli_fetch_array($sql);
                  $status = $row['status'];
                  if($status == 'tolak'){
                    $class = 'bg-red';
                   }else{
                    $class = '';
                   }
                ?>
                <img class="img-circle" src="images/<?php echo $row['image']; ?>" alt="User Image">
                <span class="username"><a href="#"><?php echo "$row[nama]"; ?></a></span>
                <span class="description"><?php echo $row['tglpengaduan']; ?></span>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body <?php echo $class; ?>">
              <h2 class="text-center"><?php echo $row['judul']; ?></h2><br>
              <?php echo $row['isilaporan']; ?><br>
              <!-- <img class="img-responsive pad" src="images/person_1.jpg" alt="Photo"> -->
              <?php 
                $q = mysqli_query($con, "SELECT * FROM gambar where idpengaduan='$id'");
                $k = mysqli_query($con, "SELECT * FROM gambar where idpengaduan='$id'");
                $s = mysqli_num_rows($q);
                if($s > 0){
              ?>
               <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
                <ol class="carousel-indicators">
                  <?php $no = 0; while($g = mysqli_fetch_array($q)){?>
                  <li data-target="#carousel-example-generic" data-slide-to="<?php echo $no; ?>" class="<?php if($no == 0){ echo "active";}else{}?>"></li>
                  <?php $no++; } ?>
                </ol>
                <div class="carousel-inner">
                  <?php $no = 0; while($g = mysqli_fetch_array($k)){?>
                  <div class="item <?php if($no == 0){ echo "active";}else{echo 'notactive';}?>">
                    <a href="../../user/tmp/<?php echo $g['gambar']; ?>" target="_blank"><center><img style="max-height: 200px;" class="img-responsive" src="../../user/tmp/<?php echo $g['gambar']; ?>" alt="Image"></center></a>
                  </div>
                  <?php $no++; } ?>
                </div>
                <a class="left carousel-control" href="#carousel-example-generic" data-slide="prev">
                  <span class="text-primary fa fa-angle-left"></span>
                </a>
                <a class="right carousel-control" href="#carousel-example-generic" data-slide="next">
                  <span class="text-primary fa fa-angle-right"></span>
                </a>
              </div>
              <?php }

                      if($status == 'selesai'){
                        $s = 'Selesai';
                        $bg = 'green';
                      }else if($status == 'proses'){
                        $s = 'Proses';
                        $bg = 'yellow';
                      }else if($status == '0'){
                        $bg = 'blue';
                        $s = 'Menunggu Verifikasi';
                      }else if($status == 'tolak'){
                        $bg = 'red';
                        $s = 'Pengaduan Ditolak';
                      }?>

                <?php if($status == '0'){ ?>
                  <div class="pull-right">
                   <form method="POST">
                      <input type="hidden" name="id" value="<?php echo $row['idpengaduan']; ?>">
                      <input type="submit" name="ver" class="btn btn-primary" value="Verifikasi">
                      <input type="submit" name="tol" class="btn btn-danger" value="Tolak">
                    </form>
                    </div>
                <?php }else{ ?>
                  <span class="pull-right"><small class="label pull-right bg-<?php echo $bg; ?>"><?php echo $s; ?></small></span>
                <?php } ?>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <?php if($row['status'] == 'selesai'){ ?>
        <?php 
          $l = mysqli_query($con, "SELECT * FROM pengaduan NATURAL JOIN tanggapan NATURAL JOIN petugas WHERE idpengaduan='$id'");
          $c = mysqli_num_rows($l);
        ?>
      <!-- Tanggapan -->
      <h2>Tanggapan</h2>
      <hr style="border: dotted 3px black">
      <?php if($c > 0){ while($rw = mysqli_fetch_array($l)){?>
      <div class="row">
        <div class="col-md-11 pull-right">
          <!-- Box Comment -->
          <div class="box box-widget">
            <div class="box-header with-border">
              <div class="user-block">
                <img class="img-circle" src="images/<?php echo $rw['image']; ?>" alt="User Image">
                <span class="username"><a href="#"><?php echo ucwords("$rw[namapetugas]"); ?></a></span>
                <span class="description"><?php echo $rw['tgltanggapan']; ?></span>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <?php echo $rw['tanggapan']; ?><br>
              <div class="pull-right text-muted">
                <?php echo $rw['level']; ?>
              </div>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /Tanggapan -->
     <?php } 
      } ?>

      <?php } ?>

      <?php if($status == 'proses' | $status == 'selesai'){ ?>
        <button type="button" onclick="show()" class="btn btn-success btn-block">Beri Tanggapan</button><br>
        <div style="display: none;" id="tg" class="row">
        <div class="col-md-12">
          <form method="POST">
           <input type="hidden" name="idt" value="<?php echo $row['idpengaduan']; ?>">
           <input type="hidden" name="idp" value="<?php echo $logged['idpetugas']; ?>">
           <textarea class="textarea" id="isi" name="tanggapan" placeholder="Tulis Tanggapan Anda Disini.."
            style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" required></textarea>
            <input type="submit" name="tang" class="btn btn-primary" value="Submit">
          </form>
        </div>
      </div>
      <?php  } ?>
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
<!-- Bootstrap 3.3.7 -->
<script src="js/bootstrap.min.js"></script>
<!-- Slimscroll -->
<script src="js/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="js/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="js/adminlte.min.js"></script>
<script src="js/icheck.min.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="js/bootstrap3-wysihtml5.all.min.js"></script>
<!-- page script -->
<script>

  function show(){
    $("#tg").toggle(1500);
  }

//bootstrap WYSIHTML5 - text editor
    $('.textarea').wysihtml5({image: false});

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
