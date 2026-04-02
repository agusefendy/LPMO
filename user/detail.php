<?php session_start();
include "../login/include/config.php";
include "logged.php";
include "asset.php";
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo $data['title']; ?></title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="icon" type="image/png" href="../panel/user/images/<?php echo $data['titlepic']; ?>"/>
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
  <aside class="main-sidebar">

    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">

      <!-- Sidebar user panel (optional) -->
      <div class="user-panel">
        <div class="pull-left image">
          <img src="images/<?php echo $logged['image']; ?>" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p><?php echo ucwords($logged['nama']); ?></p>
          <!-- Status -->
          <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div>
      <!-- Sidebar Menu -->
      <ul class="sidebar-menu" data-widget="tree">
		<li class="header">Main Menu</li>
        <!-- Optionally, you can add icons to the links -->
        <li class="active"><a href="../user/"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>
        <li><a href="pengaduan"><i class="fa fa-plus"></i> <span>Buat Pengaduan</span></a></li>
        <li><a href="profile"><i class="fa fa-user"></i> <span>Profile</span></a></li>
        <li><a href="logout"><i class="glyphicon glyphicon-off"></i> <span>Log Out</span></a></li>
      </ul>
      <!-- /.sidebar-menu -->
    </section>
    <!-- /.sidebar -->
  </aside>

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
        <div class="col-md-12">
          <!-- Box Comment -->
          <div class="box box-widget">
            <div class="box-header with-border">
              <div class="user-block">
                <?php 
                  $nik = $_SESSION['logged'];
                  $id = $_GET['id'];
                  $sql = mysqli_query($con, "SELECT * FROM masyarakat NATURAL JOIN pengaduan WHERE nik='$nik' AND pengaduan.idpengaduan='$id'");
                  $row = mysqli_fetch_array($sql);
                  $status = $row['status'];
                 if($status == 'tolak'){
                  $class = 'bg-red';
                 }else{
                  $class = '';
                 }
                ?>
                <img class="img-circle" src="images/<?php echo $row['image']; ?>" alt="User Image">
                <span class="username"><a href="#"><?php echo "$logged[nama]"; ?></a></span>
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
                    <a href="tmp/<?php echo $g['gambar']; ?>" target="_blank"><center><img style="max-height: 200px;" class="img-responsive" src="tmp/<?php echo $g['gambar']; ?>" alt="Image"></center></a>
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
                      } ?><br>
              <?php
                if($status == 'tolak'){ ?>
                  <form method="POST" action="edit">
                    <input type="hidden" name="idp" value="<?php echo $row['idpengaduan']; ?>">
                    <button type="submit" name="cancel" class="btn btn-warning"><i class="fa fa-trash"></i> Hapus</button>
                  </form>
                <?php }
              ?>
              <?php if($status == '0'){ ?>
              <form method="POST" action="edit">
                <input type="hidden" name="idp" value="<?php echo $row['idpengaduan']; ?>">
                <button type="submit" name="edit" class="btn btn-success"><i class="fa fa-edit"></i> Edit</button>
                <button type="submit" name="cancel" class="btn btn-danger"><i class="fa fa-edit"></i> Cancel</button>
              </form>
              <?php } ?>
              <span class="pull-right"><small class="label pull-right bg-<?php echo $bg; ?>"><?php echo $s; ?></small></span>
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
      <h2>Tanggapan<span class="text-muted">(<?php echo $c; ?>)</span></h2>
      <hr style="border: dotted 3px black">
      <?php if($c > 0){ while($rw = mysqli_fetch_array($l)){?>
      <div class="row">
        <div class="col-md-11 pull-right">
          <!-- Box Comment -->
          <div class="box box-widget">
            <div class="box-header with-border">
              <div class="user-block">
                <img class="img-circle" src="../panel/user/images/<?php echo $rw['image']; ?>" alt="User Image">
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
