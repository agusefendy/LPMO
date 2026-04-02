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
          window.location.replace('pengaduan'); 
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
          window.location.replace('pengaduan'); 
        } ,3000);
    </script>
    <?php }
  }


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
          window.location.replace('pengaduan'); 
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
          window.location.replace('pengaduan'); 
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
        <i class="fa fa-bullhorn"></i> Daftar Pengaduan
		<small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href=""><i class="fa fa-bullhorn"></i> Pengaduan</a></li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
      <div class="row">
      <div class="col-md-12">
          <div class="box-tools pull-right">
                <div class="has-feedback">
                  <input type="text" id="keyword" class="form-control input-sm" placeholder="Cari Pengaduan">
                  <span class="glyphicon glyphicon-search form-control-feedback"></span>
                </div>
              </div><br><br>
          </div>
      </div>
    	<div id="response"><?php include "content.php"; ?></div>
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
        var tpage = 'pengaduan';
        $.ajax({
          url: 'content.php',
          type: 'POST',
          data: {keyword: $('#keyword').val(), nik: $('#nk').val(), page: page_number, thispage: tpage},
          success: function(response){
            $('#response').html(response);
          } 
        })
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
