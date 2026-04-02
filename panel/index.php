<?php session_start(); 
include "../login/include/config.php";
  if(isset($_SESSION['logged'])){
    $id = $_SESSION['logged'];

    $q = mysqli_query($con, "SELECT * FROM petugas WHERE idpetugas='$id'");
    $s = mysqli_fetch_array($q);
    $l = mysqli_num_rows($q);

    if($l == 1){
      $_SESSION['logged'] = $s['idpetugas'];
      header('location:user/');
    }else{}
  }
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
	<title>Panel Area</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="icon" type="image/png" href="login/img/avatar.svg"/>
  <link rel="stylesheet" type="text/css" href="login/css/style.css">
	<link rel="stylesheet" type="text/css" href="user/css/font-awesome.min.css">
  <link rel="stylesheet" type="text/css" href="user/css/sweetalert2.min.css">
  <script src="user/js/sweetalert2.min.js"></script>
<body>
<?php

  if(isset($_POST['log'])){
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $pass = mysqli_real_escape_string($con, md5($_POST['pass']));

    $query = mysqli_query($con, "SELECT * FROM petugas WHERE email='$email' AND password='$pass'");
    $cek = mysqli_num_rows($query);
    $data = mysqli_fetch_array($query);
    $id = $data['idpetugas'];
    if($cek == 1){

        $_SESSION['logged'] = $id;
        echo "<script> window.location.href='user/' </script>";

    }else{ ?>
      <script>
        swal({
          type: 'error',
          title: 'Oops...',
          text: 'Data Tidak Tersedia',
        })  
      </script>
    <?php }
  }
 ?>
	<img class="wave" src="login/img/wave.png">
	<div class="container">
		<div class="img">
			<img src="login/img/bg.svg">
		</div>
		<div class="login-content">
			<form method="POST">
				<img src="login/img/avatar.svg">
				<h2 class="title">Panel Area</h2>
           		<div class="input-div one">
           		   <div class="i">
           		   		<i class="fa fa-envelope"></i>
           		   </div>
           		   <div class="div">
           		   		<h5>Email</h5>
           		   		<input type="email" class="input" name="email" maxlength="35" required/>
           		   </div>
           		</div>
           		<div class="input-div pass">
           		   <div class="i"> 
           		    	<i class="fa fa-lock"></i>
           		   </div>
           		   <div class="div">
           		    	<h5>Password</h5>
           		    	<input type="password" class="input" name="pass" maxlength="35" required/>
            	   </div>
            	</div>
            	<input type="submit" class="btn" name="log" value="Login">
              <br><a class="txt2" href="../"> <i class="fa fa-long-arrow-left m-l-5" aria-hidden="true"></i> Home</a>
            </form>
        </div>
    </div>
    <script type="text/javascript" src="login/js/main.js"></script>
</body>
</html>