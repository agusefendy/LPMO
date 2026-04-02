<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Buat Akun</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="images/icons/favicon.ico"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/AdminLTE.css">
	<link rel="stylesheet" type="text/css" href="css/sweetalert2.min.css">
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
	<link rel="stylesheet" href="css/green.css">
	<script src="js/sweetalert2.min.js"></script>
<!--===============================================================================================-->
</head>
<body>
<?php
	if(isset($_POST['buat'])){
		include "include/config.php";
		
		$nik = $_POST['nik'];
		$nama = $_POST['nama'];
		$telp = $_POST['telp'];
		$email = $_POST['email'];
		$password = md5($_POST['pass']);
		date_default_timezone_set('Asia/Jakarta');
		$now = date('Y-m-d');

		$sql = mysqli_query($con, "INSERT INTO masyarakat(nik,nama,email,password,telp,image,tgl) VALUES ('$nik','$nama','$email','$password','$telp','avatar_default.jpg','$now')");

		if($sql){ ?>
			<script>
				swal({
				  type: 'success',
				  title: 'Success',
				  text: 'Akun Anda Berhasil Dibuat',
				  footer: '<a href="../login/">Login</a>'
				})
			</script>
		<?php }else{ ?>
			<script>
				swal({
				  type: 'error',
				  title: 'Oops...',
				  text: 'Akun Anda Gagal Dibuat, Silahkan Ulangi'
				})
			</script>
		<?php }
	}
?>
	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100">
				<div class="login100-pic js-tilt" data-tilt>
					<img src="images/img-01.png" alt="IMG">
				</div>

				<form method="POST" class="login100-form validate-form">
					<span class="login100-form-title">
						Buat Akun
					</span>

					<div class="wrap-input100 validate-input" data-validate = "NIK Tidak Boleh Kosong">
						<input class="input100" type="number" id="nk" name="nik" placeholder="NIK" maxlength="16">
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<i class="fa fa-newspaper-o" aria-hidden="true"></i>
						</span>
					</div>
					<div id="pesan"></div>

					<div class="wrap-input100 validate-input" data-validate = "Nama Tidak Boleh Kosong">
						<input class="input100" type="text" name="nama" placeholder="Nama" maxlength="35">
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<i class="fa fa-user" aria-hidden="true"></i>
						</span>
					</div>

					<div class="wrap-input100 validate-input" data-validate = "Telp Tidak Boleh Kosong">
						<input class="input100" type="number" name="telp" placeholder="Telp" maxlength="13">
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<i class="fa fa-phone" aria-hidden="true"></i>
						</span>
					</div>

					<div class="wrap-input100 validate-input" data-validate = "Valid email is required: ex@abc.xyz">
						<input class="input100" type="text" name="email" id="mail" placeholder="Email" maxlength="50">
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<i class="fa fa-envelope" aria-hidden="true"></i>
						</span>
					</div>
					<div id="mailmessage"></div>

					<div class="wrap-input100 validate-input" data-validate = "Password Tidak Boleh Kosong">
						<input class="input100" type="password" name="pass"  id="pw1" placeholder="Password" maxlength="50" onchange="checkpass()">
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<i class="fa fa-lock" aria-hidden="true"></i>
						</span>
					</div>

					<div class="wrap-input100 validate-input" data-validate = "Password Tidak Boleh Kosong">
						<input class="input100" type="password" id="pw2" placeholder="Re-Type Password" maxlength="50" onchange="checkpass()">
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<i class="fa fa-lock" aria-hidden="true"></i>
						</span>
					</div>

					<div class="container-login100-form-btn">
						<button type="submit" name="buat" id="btn" class="login100-form-btn">
							Buat
						</button>
					</div>

					<div class="text-center p-t-136">
						<a class="txt2" href="../login/">
							login
							<i class="fa fa-long-arrow-right m-l-5" aria-hidden="true"></i>
						</a>
					</div>
				</form>
			</div>
		</div>
	</div>
	
	

	
<!--===============================================================================================-->	
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/select2/select2.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/tilt/tilt.jquery.min.js"></script>
	<script >
		$('.js-tilt').tilt({
			scale: 1.1
		})
	</script>
<!--===============================================================================================-->
	<script src="js/main.js"></script>
	<script src="js/icheck.min.js"></script>
	<script type="text/javascript">
            window.onload = function () {
                document.getElementById("pw1").onchange = validatePassword;
                document.getElementById("pw2").onchange = validatePassword;
            }
            function validatePassword(){
                var pass2=document.getElementById("pw2").value;
                var pass1=document.getElementById("pw1").value;
                if(pass1!=pass2)
                    document.getElementById("pw2").setCustomValidity("Passwords Tidak Sama, Coba Lagi");
                else
                    document.getElementById("pw2").setCustomValidity('');
            }
        </script>
	<script>

		$('#mail').keyup(function(){
        var email = $(this).val();

        $.ajax({
          type  : 'POST',
          url   : 'mail.php',
          data  : 'email='+email,
          success : function(data){
             if(data > 0){
              $('#mailmessage').html('<div class="alert alert-danger">Email Sudah Digunakan</div>');
               document.getElementById("btn").style.display = 'none';
             }else{
                $('#mailmessage').html('');
               document.getElementById("btn").style.display = 'block';
             }
          }
        })

      })


		$('#nk').keyup(function(){
        var nik = $(this).val();

        $.ajax({
          type  : 'POST',
          url   : 'cek.php',
          data  : 'nk='+nik,
          success : function(data){
             if(data > 0){
              $('#pesan').html('<div class="alert alert-danger">NIK Sudah Digunakan</div>');
               document.getElementById("btn").style.display = 'none';
             }else{
                $('#pesan').html('');
               document.getElementById("btn").style.display = 'block';
             }
          }
        })

      })


	


	  $(function () {
	    $('input').iCheck({
	      checkboxClass: 'icheckbox_square-green',
	      radioClass: 'iradio_square-green',
	      increaseArea: '20%' /* optional */
	    });
	  });
	</script>

</body>
</html>