<?php session_start();
include "../../login/include/config.php";
include "logged.php";
include "asset.php";
$thispage = "shome";
$ting = "setting";
if($level == 'petugas'){
  header('location:../user/');
}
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

  @media screen and (max-width: 460px) {
    .chart{
      display: none;
    }
  }
</style>
<link rel="stylesheet" type="text/css" href="css/sweetalert2.min.css">
  <script src="js/sweetalert2.min.js"></script>
</head>
<body class="hold-transition skin-<?php echo $data['skin']; ?> sidebar-mini">
<?php
  if(isset($_POST['submt'])){
    $brand = $_POST['brand'];
    $minibrand = $_POST['minibrand'];
    $deskripsi = $_POST['deskripsi'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['telp'];
    $email = $_POST['email'];
    $instagram = $_POST['instagram'];
    $twitter = $_POST['twitter'];
    $facebook = $_POST['facebook'];

    $sql = mysqli_query($con, "UPDATE assethome SET brand='$brand',minibrand='$minibrand',deskripsi='$deskripsi',alamat='$alamat',telp='$telp',email='$email',instagram='$instagram',twitter='$twitter',facebook='$facebook' WHERE id='1'");

    if($sql){ ?>
      <script type="text/javascript">
        setTimeout(function () { swal({ 
          title: 'Success', 
          text: 'Setting Success', 
          type: 'success', 
          timer: 3000, 
          showConfirmButton: false }); },10);
          window.setTimeout(function(){
            window.location.replace('shome'); 
          } ,3000);

      </script>
    <?php }else{ ?>
      <script type="text/javascript">
        setTimeout(function () { swal({ 
          title: 'Error', 
          text: 'Setting Error, Try Again!', 
          type: 'error', 
          timer: 3000, 
          showConfirmButton: false }); },10);
          window.setTimeout(function(){
            window.location.replace('shome'); 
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
  <?php include "sidebar.php"; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-cogs"></i> Setting Home
		<small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href=""><i class="fa fa-cogs"></i> Setting Home</a></li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
      <?php
        $a = mysqli_query($con, "SELECT * FROM assethome");
        $b = mysqli_fetch_array($a);
      ?>
      <div class="row">
    	  <form method="POST">
          <div class="col-md-6">
            <div class="form-group">
              <label>Brand</label>
              <input type="text" name="brand" class="form-control" maxlength="50" value="<?php echo $b['brand']; ?>" required/>
            </div>
             <div class="form-group">
              <label>Mini Brand</label>
              <input type="text" name="minibrand" class="form-control" maxlength="25" value="<?php echo $b['minibrand']; ?>" required/>
            </div> 
            <div class="form-group">
              <label>Deskripsi</label>
              <input type="text" name="deskripsi" class="form-control" value="<?php echo $b['deskripsi']; ?>" required/>
            </div> 
            <div class="form-group">
              <label>Alamat</label>
              <input type="text" name="alamat" class="form-control" maxlength="50" value="<?php echo $b['alamat']; ?>" required/>
            </div>
            <div class="form-group">
              <label>Telp</label>
              <input type="number" name="telp" class="form-control" maxlength="20" value="<?php echo $b['telp']; ?>" required/>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>Email</label>
              <input type="email" name="email" class="form-control" maxlength="35" value="<?php echo $b['email']; ?>" required/>
            </div>
             <div class="form-group">
              <label>Instagram</label>
              <input type="text" name="instagram" class="form-control" maxlength="255" value="<?php echo $b['instagram']; ?>" required/>
            </div> 
            <div class="form-group">
              <label>Twitter</label>
              <input type="text" name="twitter" class="form-control" maxlength="255" value="<?php echo $b['twitter']; ?>" required/>
            </div> 
            <div class="form-group">
              <label>Facebook</label>
              <input type="text" name="facebook" class="form-control" maxlength="255" value="<?php echo $b['facebook']; ?>" required/>
            </div> 
            <div class="form-group"><br>
              <input type="submit" class="btn btn-primary" name="submt" value="Submit">
              <a href="../../" target="_blank" class="btn btn-success">View Home<a>
            </div>
          </div>
        </form>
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
