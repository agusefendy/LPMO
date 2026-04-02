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
  <link rel="stylesheet" href="css/dropzone.css">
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
<?php
  
  if(isset($_POST['cancel'])){
    $idp = $_POST['idp'];
    $ba = mysqli_query($con, "DELETE FROM pengaduan WHERE idpengaduan='$idp'");
    $ab = mysqli_query($con, "SELECT * FROM gambar WHERE idpengaduan='$idp'");
    $ac = mysqli_num_rows($ab);
    if($ac > 0){
      while($ad = mysqli_fetch_array($ab)){
        $unlink = $ad['gambar'];
        @unlink('tmp/'.$unlink);
      }
    }
    $ae = mysqli_query($con, "DELETE FROM gambar WHERE idpengaduan='$idp'");
    if($ba){ ?>
    <script type="text/javascript">
      setTimeout(function () { swal({ 
        title: 'Success', 
        text: 'Berhasil', 
        type: 'success', 
        timer: 3000, 
        showConfirmButton: false }); },10);
        window.setTimeout(function(){
          window.location.replace('../user/'); 
        } ,3000);

    </script>
  <?php }else{ ?>
    <script type="text/javascript">
      setTimeout(function () { swal({ 
        title: 'Error', 
        text: 'Error, Silahkan Ulangi!', 
        type: 'error', 
        timer: 3000, 
        showConfirmButton: false }); },10);
        window.setTimeout(function(){
          window.location.replace('../user/'); 
        } ,3000);
    </script>
  <?php }
  }

  if(isset($_POST['judul']) && isset($_POST['isi'])){
    $idpp = $_POST['idpp'];
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    //echo "OK";
   $aa = mysqli_query($con, "UPDATE pengaduan SET judul='$judul',isilaporan='$isi' WHERE idpengaduan='$idpp'");

   if($aa){ ?>
    <script type="text/javascript">
      setTimeout(function () { swal({ 
        title: 'Success', 
        text: 'Edit Berhasil', 
        type: 'success', 
        timer: 3000, 
        showConfirmButton: false }); },10);
        window.setTimeout(function(){
          window.location.replace('detail-<?php echo $idpp; ?>'); 
        } ,3000);

    </script>
  <?php }else{ ?>
    <script type="text/javascript">
      setTimeout(function () { swal({ 
        title: 'Error', 
        text: 'Gagal Mengedit, Silahkan Ulangi!', 
        type: 'error', 
        timer: 3000, 
        showConfirmButton: false }); },10);
        window.setTimeout(function(){
          window.location.replace('detail-<?php echo $idpp; ?>'); 
        } ,3000);
    </script>
  <?php }

  }


if(isset($_POST['edit'])){ 
  $idp = $_POST['idp']; 
?>
<body class="hold-transition skin-<?php echo $data['skin']; ?> sidebar-mini">
<div class="wrapper" id="up">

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
        <i class="fa fa-edit"></i> Edit
		<small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href=""><i class="fa fa-dashboard"></i> Dashboard</a></li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
      <?php
        $sql = mysqli_query($con, "SELECT * FROM pengaduan WHERE idpengaduan='$idp'");
        $row = mysqli_fetch_array($sql);
      ?>
    	<div class="row">
        <div class="col-md-12">
          <form method="POST" name="form_cek" id="form_cek">
            <div class="col-md-5">
              <input type="hidden" name="idpp" value="<?php echo $idp; ?>">
              <label>Judul Pengaduan</label>
              <input type="text" id="judul" class="form-control has-success" name="judul" value="<?php echo $row['judul']; ?>" placeholder="Judul Pengaduan" maxlength="100">
              <div class="text-danger" id="ej"></div><br>
            </div>
            <div class="col-md-12">
              <label>Isi Pengaduan</label>
               <textarea class="textarea" id="isi" name="isi" placeholder="Tulis Pengaduan Anda Disini.."
                style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"><?php echo $row['isilaporan']; ?></textarea>
                <div class="text-danger" id="ei"></div><br><br>
            </div>
          </form><br>
          <div class="row">
            <div id="response">
              <?php include "gbr.php"; ?>
            </div> 
            <div class="col-md-12">
              <label>Foto</label>
              <div class="text-danger">*(Tidak Wajib). Foto Maksimal 3 Dan Ukuran Foto Maksimal 2mb<br> Foto Yang Dipilih Langsung Tersimpan.</div>
              <form action="save.php" class="dropzone" id="my-awesome-dropzone">
                <input type="hidden" name="idpg" value="<?php echo $row['idpengaduan']; ?>">
                  <div class="fallback">
                    <input type="file" name="file" />
                  </div>
                </form>
              </div>
            </div>
            <br>
          </form>
        </div>
      </div>
      <div class="row">
          <div class="col-md-12">
        <center><button onclick="submit()" class="btn btn-primary btn-lg">Submit</button>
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

   //hapus
  function hapus(id) {
  $.ajax({
      type: 'POST',
      data: 'idg='+id,
      url: 'hps.php',
      success: function(result) {
        $('#response').load("gbr.php?pid=<?php echo $idp; ?>");
      }
    });
  }

   function submit(){
      var judul = document.getElementById("judul").value;
      var isi = document.getElementById("isi").value;

      if(judul !=""){
        document.getElementById("judul").style.border= 'solid #3c763d 1px';
        document.getElementById("ej").innerHTML = "";
        if(isi !=""){
          document.getElementById("ei").innerHTML = "";

          document.form_cek.submit();
          return false;
        }else{
          document.getElementById("ei").innerHTML = "Isi Pengaduan Harus Diisi!";
        }

      }else{
        document.getElementById("judul").style.border= 'solid #a94442 1px';
        document.getElementById("ej").innerHTML = "Judul Harus Diisi!";
        
      }

    } 

</script>
<!-- Bootstrap 3.3.7 -->
<script src="js/bootstrap.min.js"></script>
<!-- Slimscroll -->
<script src="js/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="js/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="js/adminlte.min.js"></script>
<script src="js/icheck.min.js"></script>
<script src="js/dropzone.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="js/bootstrap3-wysihtml5.all.min.js"></script>
<!-- page script -->
<script>

   Dropzone.options.myAwesomeDropzone = {
      paramName: "file",
      maxFiles: 3,
      maxFilesize: 2,
      acceptedFiles:'image/jpeg,image/png,image/jpg'
  };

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
<?php } ?>
</html>
