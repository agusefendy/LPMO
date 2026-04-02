<?php session_start();
include "../../login/include/config.php";
include "logged.php";
include "asset.php";
$thispage = "spanel";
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
    $title = $_POST['title'];
    $brand = $_POST['brand'];
    $minibrand = $_POST['minibrand'];
    $skin = $_POST['skin'];
    $footer = $_POST['footer'];
    $x = $_POST['x'];
    $image = $_FILES['image']['tmp_name'];
    if(!$image == ""){
      //echo "ada";
      $target = 'images/';
      $imagename = $_FILES['image']['name'];
      $filetarget = $target.$imagename;

      $d = 'images/'.$x;
      @unlink($d);
      copy($image, $filetarget);
    }else{
      //echo "kosong";
      $imagename = $x;
    }

    $sql = mysqli_query($con, "UPDATE assetpanel SET title='$title', titlepic='$imagename', brand='$brand', minibrand='$minibrand', skin='$skin', footer='$footer' WHERE id='1'");

     if($sql){ ?>
      <script type="text/javascript">
        setTimeout(function () { swal({ 
          title: 'Success', 
          text: 'Setting Success', 
          type: 'success', 
          timer: 3000, 
          showConfirmButton: false }); },10);
          window.setTimeout(function(){
            window.location.replace('spanel'); 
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
            window.location.replace('spanel'); 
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
        <i class="fa fa-cogs"></i> Setting Panel
		<small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href=""><i class="fa fa-cogs"></i> Setting Panel</a></li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
      <?php
        $a = mysqli_query($con, "SELECT * FROM assetpanel");
        $b = mysqli_fetch_array($a);
      ?>
    	<div class="row">
        <div class="col-md-12">
          <form method="POST" enctype="multipart/form-data">
            <div class="col-md-6">
              <div class="form-group">
                <label>Icon</label>
                <div class="thumb"><img id="gambar_nodin" style="max-height: 100px;" src="images/<?php echo $b['titlepic']; ?>"></div><br>
                <input type="file" name="image" accept="image/*" id="preview_gambar" class="filestyle" data-icon="false" data-classButton="btn btn-default" data-classInput="form-control inline input-s">
                 <input name="x" type="hidden" id="x" value="<?php echo $b['titlepic']; ?>"><br>
              </div>
              <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" class="form-control" value="<?php echo $b['title']; ?>" maxlength="50" required/>
              </div>
              <div class="form-group">
                <label>Brand</label>
                <input type="text" name="brand" class="form-control" value="<?php echo $b['brand']; ?>" maxlength="35" required/>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Mini Brand</label>
                <input type="text" name="minibrand" class="form-control" value="<?php echo $b['minibrand']; ?>" maxlength="35" required/>
              </div>
              <div class="form-group">
                <label>Skin</label>
                <select class="form-control" name="skin">
                  <option><?php echo $b['skin']; ?></option>
                  <option>blue</option>
                  <option>green</option>
                  <option>purple</option>
                  <option>red</option>
                  <option>yellow</option>
                  <option>blue-light</option>
                  <option>green-light</option>
                  <option>purple-light</option>
                  <option>red-light</option>
                  <option>yellow-light</option>
                </select>
              </div>
              <div class="form-group">
                <label>Footer</label>
                <input type="text" name="footer" class="form-control" value="<?php echo $b['footer']; ?>">
              </div>
              <div class="form-group"><br>
                <input type="submit" name="submt" class="btn btn-primary" value="Submit">
              </div>
            </div>
          </form>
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
<script src="js/bootstrap-filestyle.min.js"></script>
<!-- page script -->
<script>

function bacaGambar(input) {
   if (input.files && input.files[0]) {
      var reader = new FileReader();
 
      reader.onload = function (e) {
          $('#gambar_nodin').attr('src', e.target.result);
      }
 
      reader.readAsDataURL(input.files[0]);
   }
}

$("#preview_gambar").change(function(){
   bacaGambar(this);
});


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
