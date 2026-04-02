<?php session_start();
include "../login/include/config.php";
include "logged.php";
include "asset.php";
include "timeago.php";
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
  if(isset($_POST['edit'])){
  $nikw = $_SESSION['logged'];
  $nik = $_POST['nik'];
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $telp = $_POST['telp'];
  $x = $_POST['x'];
  $image = $_FILES['image']['tmp_name'];
  if(!$image == ""){
    //echo "ada";
    $target = 'images/';
    $imagename = $_FILES['image']['name'];
    $filetarget = $target.$imagename;
    if($x == "avatar_default.jpg"){}else{
      $d = 'images/'.$x;
      @unlink($d);
    }
    copy($image, $filetarget);
  }else{
    //echo "kosong";
    $imagename = $x;
  }

  $query = mysqli_query($con, "UPDATE masyarakat SET nik='$nik',nama='$nama',email='$email',telp='$telp',image='$imagename' WHERE nik='$nikw'");

  if($query){ $_SESSION['logged'] = $nik; ?>
    <script type="text/javascript">
      setTimeout(function () { swal({ 
        title: 'Success', 
        text: 'Profile Berhasil Diedit', 
        type: 'success', 
        timer: 3000, 
        showConfirmButton: false }); },10);
        window.setTimeout(function(){
          window.location.replace('profile'); 
        } ,3000);

    </script>
  <?php }else{ ?>
    <script type="text/javascript">
      setTimeout(function () { swal({ 
        title: 'Error', 
        text: 'Gagal Mengedit Profile, Silahkan Ulangi!', 
        type: 'error', 
        timer: 3000, 
        showConfirmButton: false }); },10);
        window.setTimeout(function(){
          window.location.replace('profile'); 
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
        <li><a href="../user/"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>
        <li><a href="pengaduan"><i class="fa fa-plus"></i> <span>Buat Pengaduan</span></a></li>
        <li class="active"><a href="#"><i class="fa fa-user"></i> <span>Profile</span></a></li>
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
        <i class="fa fa-user"></i> Profile
		<small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href=""><i class="fa fa-user"></i> Profile</a></li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
      <div class="row">
      <?php
        $nik = $_SESSION['logged'];
        $sql = mysqli_query($con, "SELECT * FROM masyarakat WHERE nik='$nik'");
        $row = mysqli_fetch_array($sql);
      ?>
    	<div class="col-md-4">
         <div class="box box-widget">
          <div class="box-body">
            <img class="profile-user-img img-responsive img-circle" src="images/<?php echo $logged['image']; ?>" alt="User profile picture">

              <h3 class="profile-username text-center"><?php echo ucwords($row['nama']); ?></h3>

              <p class="text-muted text-center">Masyarakat</p>

              <ul class="list-group list-group-unbordered text-center">
                <li class="list-group-item">
                  <b><span class="fa fa-newspaper-o"></span></b> - <?php echo $row['nik']; ?>
                </li>
                <li class="list-group-item">
                  <b><span class="fa fa-envelope"></span></b> - <?php echo $row['email']; ?>
                </li>
                <li class="list-group-item">
                  <b><span class="fa fa-phone"></span></b> - <?php echo $row['telp']; ?>
                </li>
                <li class="list-group-item">
                  <b><span class="fa fa-asterisk"></span></b> Bergabung Tanggal <?php echo $row['tgl']; ?>
                </li>
              </ul>

              <button class="btn btn-success btn-block" data-toggle="modal" data-target="#myModal">Ganti Password</button>
            </div>
          </div>
      </div>
      <div class="col-md-8">
        <div class="box box-widget">
          <div class="box-header with-border">
            <h3><span class="fa fa-edit"></span> Edit Profile</h3>
          </div>
          <div class="box-body">
            <form method="POST" enctype="multipart/form-data">
              <label>NIK</label>
              <input type="number" name="nik" class="form-control" maxlength="16" id="nk" value="<?php echo $row['nik']; ?>" required/>
              <div id="pesan"></div><br>
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" maxlength="35" value="<?php echo $row['nama']; ?>" required/><br>
              <label>Email</label>
              <input type="email" name="email" class="form-control" maxlength="25" value="<?php echo $row['email']; ?>" required/><br>
              <label>Telp</label>
              <input type="number" name="telp" class="form-control" maxlength="13" value="<?php echo $row['telp']; ?>" required/><br>
              <label>Ganti Foto</label>
              <div class="thumb"><img id="gambar_nodin" style="max-height: 100px;" src="images/<?php echo $logged['image']; ?>"></div>
               <input type="file" name="image" accept="image/*" id="preview_gambar" class="filestyle" data-icon="false" data-classButton="btn btn-default" data-classInput="form-control inline input-s">
               <input name="x" type="hidden" id="x" value="<?php echo $row['image']; ?>"><br>
          </div>
          <div class="box-footer">
            <input type="submit" name="edit" class="btn btn-primary" id="btn" value="Submit">
            </form>
          </div>
        </div>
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

<!-- Ganti Password -->
<div id="myModal" class="modal fade" role="dialog">
   <div class="modal-dialog">
  <!-- konten modal-->
  <div class="modal-content">
    <!-- heading modal -->
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal">&times;</button>
      <h4 class="modal-title">Ganti Password</h4>
    </div>
    <!-- body modal -->
    <div class="modal-body">
      <form method="POST">
        <label>Password Lama</label>
        <input type="password" name="passl" class="form-control" maxlength="35" placeholder="Masukkan Password Lama Anda" required/>
        <br><label>Password Baru</label>
        <input type="password" name="passb" class="form-control" maxlength="35" placeholder="Masukkan Password Baru Anda" required/>
    </div>
    <!-- footer modal -->
    <div class="modal-footer">
      <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
      <button type="submit" name="gp" class="btn btn-primary">Submit</button>
    </form>
    </div>
  </div>
   </div>
</div>
<?php 
  //Ganti Password
  if(isset($_POST['gp'])){
    $nik = $_SESSION['logged'];
    $password = $row['password'];
    $passl = mysqli_real_escape_string($con, md5($_POST['passl']));
    $passb = mysqli_real_escape_string($con, md5($_POST['passb']));

    if($passl == $password){
      $q = mysqli_query($con, "UPDATE masyarakat SET password='$passb' WHERE nik='$nik'");

      if($q){ ?>
        <script type="text/javascript">
        setTimeout(function () { swal({ 
          title: 'Success', 
          text: 'Password Berhasil Diganti', 
          type: 'success', 
          timer: 3000, 
          showConfirmButton: false }); },10);
          window.setTimeout(function(){
            window.location.replace('profile'); 
          } ,3000);
      </script>
      <?php }else{ ?>
        <script type="text/javascript">
        setTimeout(function () { swal({ 
          title: 'Error', 
          text: 'Gagal Mengubah Password, Silahkan Ulangi!', 
          type: 'error', 
          timer: 3000, 
          showConfirmButton: false }); },10);
          window.setTimeout(function(){
            window.location.replace('profile'); 
          } ,3000);
      </script>
      <?php }

    }else{ ?>
       <script type="text/javascript">
        setTimeout(function () { swal({ 
          title: 'Error', 
          text: 'Password Anda Salah, Silahkan Ulangi!', 
          type: 'error', 
          timer: 3000, 
          showConfirmButton: false }); },10);
          window.setTimeout(function(){
            window.location.replace('profile'); 
          } ,3000);
      </script>
    <?php }

  }
?>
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

$('#nk').keyup(function(){
        var nik = $(this).val();

        $.ajax({
          type  : 'POST',
          url   : '../login/cek.php',
          data  : 'nk='+nik,
          success : function(data){
             if(data > 0){
               document.getElementById("btn").disabled = true;
               document.getElementById("nk").style.border = 'solid 1px red';
               $('#pesan').html('NIK Sudah Digunakan!');
             }else{
               document.getElementById("nk").style.border = 'solid 1px green';
               document.getElementById("btn").disabled = false;
               $('#pesan').html('');
             }
          }
        })

      })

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
