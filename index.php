<?php
  include "login/include/config.php";

  $sql = mysqli_query($con, "SELECT * FROM assethome WHERE id='1'");
  $data = mysqli_fetch_array($sql);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <title><?php echo "$data[brand]"; ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">
    
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/ionicons.min.css">

    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.timepicker.css">

    
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
    	.btn {
		  box-sizing: border-box;
		  -webkit-appearance: none;
		     -moz-appearance: none;
		          appearance: none;
		  background-color: transparent;
		  border: 2px solid #e74c3c;
		  border-radius: 0.6em;
		  color: #e74c3c;
		  cursor: pointer;
		  display: flex;
		  align-self: center;
		  font-size: 1rem;
		  font-weight: 400;
		  line-height: 1;
		  margin: 20px;
		  padding: 1.2em 2.8em;
		  text-decoration: none;
		  text-align: center;
		  text-transform: uppercase;
		  font-family: 'Montserrat', sans-serif;
		  font-weight: 700;
		}
		.btn:hover, .btn:focus {
		  color: #fff;
		  outline: 0;
		}
		.fourth {
		  border-color: #fff;
		  color: #fff;
		  background-image: linear-gradient(45deg, #9ea5ff 50%, transparent 50%);
		  background-position: 100%;
		  background-size: 400%;
		  transition: background 300ms ease-in-out;
		}
		.fourth:hover {
		  background-position: 0;
		}
	</style>
  </head>
  <body>
    
	  <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
	    <div class="container">
	      <a class="navbar-brand" href=""></a>
	      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
	        <span class="oi oi-menu"></span> Menu
	      </button>

	      <div class="collapse navbar-collapse" id="ftco-nav">
	        <ul class="navbar-nav ml-auto">
	          <li class="nav-item active"><a href="" class="nav-link">Home</a></li>
	          <li class="nav-item"><a href="login/" class="nav-link">Login</a></li>

	        </ul>
	      </div>
	    </div>
	  </nav>
    <!-- END nav -->
    
    <div class="hero-wrap js-fullheight" style="background-image: url('images/bg_1.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-start" data-scrollax-parent="true">
          <div class="col-xl-10 ftco-animate" data-scrollax=" properties: { translateY: '70%' }">
            <h1 class="mb-4" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"> <?php echo "$data[brand]" ?> <br><span><?php echo "$data[minibrand]"; ?></span></h1>
            <p class="mb-4" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><?php echo $data['deskripsi'] ?></p>
           
        </div>
      </div>
    </div>

    <section class="ftco-section services-section bg-light">

      <div class="container">
      	<h1> Cara Penggunaan</h1><br>
        <div class="row d-flex">
          <div class="col-md-2 d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services d-block">
              <div class="icon "><img src="images/icon/login.png"></div>
              <div class="media-body">
                <h3 class="heading mb-3">Step 1</h3>
                <p> Login/Registrasi </p>
              </div>
            </div>      
          </div>
          <div class="col-md-2 d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services d-block">
              <div class="icon"><img src="images/icon/Pengaduan.png"></div>
              <div class="media-body">
                <h3 class="heading mb-3">Step 2</h3>
                <p> Buat Pengaduan </p>
              </div>
            </div>    
          </div>
          <div class="col-md-2 d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services d-block">
              <div class="icon"><img src="images/icon/menunggu.png"></div>
              <div class="media-body">
                <h3 class="heading mb-3">Step 3</h3>
                <p> Menunggu Verifikasi </p>
              </div>
            </div>      
          </div>
          <div class="col-md-2 d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services d-block">
              <div class="icon"><img src="images/icon/proses.png"></div>
              <div class="media-body">
                <h3 class="heading mb-3">Step 4</h3>
                <p> Diverifikasi Admin </p>
              </div>
            </div>      
          </div>
          <div class="col-md-2 d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services d-block">
              <div class="icon"><img src="images/icon/verifikasi.png"></div>
              <div class="media-body">
                <h3 class="heading mb-3">Step 5</h3>
                <p>Tanggapan </p>
              </div>
            </div>      
          </div>
          <div class="col-md-2 d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services d-block">
              <div class="icon"><img src="images/icon/selesai.png"></div>
              <div class="media-body">
                <h3 class="heading mb-3">Step 6</h3>
                <p>Selesai</p>
              </div>
            </div>      
          </div>
        </div>
      </div>
    </section>
   	
    <section class="ftco-counter img" id="section-counter">
    	<div class="container">
    		<div class="row d-flex">
    			<div class="col-md-6 d-flex">
    				<div class="img d-flex align-self-stretch" style="background-image:url(images/bg_2.jpg);"></div>
    			</div>
    			<div class="col-md-6 pl-md-5 py-5">
    				<div class="row justify-content-start pb-3">
		          <div class="col-md-12 heading-section ftco-animate">
		          	<span class="subheading">Data Kami</span>
		            <h2 class="mb-4"><span>Data</span> Kami</h2>
		          </div>
		        </div>
		    		<div class="row">
		          <div class="col-md-6 justify-content-center counter-wrap ftco-animate">
		            <div class="block-18 text-center py-4 bg-light mb-4">
		              <div class="text">
		              	<div class="icon d-flex justify-content-center align-items-center">
		              		<span class="flaticon-guest"></span>
		              	</div>
                    <?php
                      $g = mysqli_query($con, "SELECT * FROM petugas");
                      $h = mysqli_num_rows($g);
                    ?>
		                <strong class="number" data-number="<?php echo $h; ?>">0</strong>
		                <span>Petugas</span>
		              </div>
		            </div>
		          </div>
		          <div class="col-md-6 justify-content-center counter-wrap ftco-animate">
		            <div class="block-18 text-center py-4 bg-light mb-4">
		              <div class="text">
		              	<div class="icon d-flex justify-content-center align-items-center">
		              		<span class="flaticon-handshake"></span>
		              	</div>
                    <?php 
                      include "login/include/config.php";
                      $a = mysqli_query($con, "SELECT * FROM masyarakat");
                      $b = mysqli_num_rows($a);
                    ?>
		                <strong class="number" data-number="<?php echo $b; ?>">0</strong>
		                <span>Masyarakat</span>
		              </div>
		            </div>
		          </div>
		          <div class="col-md-6 justify-content-center counter-wrap ftco-animate">
		            <div class="block-18 text-center py-4 bg-light mb-4">
		              <div class="text">
		              	<div class="icon d-flex justify-content-center align-items-center">
		              		<img src="images/icon/pdn.png">
		              	</div>
                    <?php
                      $c = mysqli_query($con, "SELECT * FROM pengaduan");
                      $d = mysqli_num_rows($c);
                    ?>
		                <strong class="number" data-number="<?php echo $d; ?>">0</strong>
		                <span>Pengaduan</span>
		              </div>
		            </div>
		          </div>
		          <div class="col-md-6 justify-content-center counter-wrap ftco-animate">
		            <div class="block-18 text-center py-4 bg-light mb-4">
		              <div class="text">
		              	<div class="icon d-flex justify-content-center align-items-center">
		              		<span class="flaticon-idea"></span>
		              	</div>
                    <?php
                      $e = mysqli_query($con, "SELECT * FROM tanggapan");
                      $f = mysqli_num_rows($e);
                    ?>
		                <strong class="number" data-number="<?php echo $f; ?>">0</strong>
		                <span>Tanggapan</span>
		              </div>
		            </div>
		          </div>
		        </div>
	        </div>
        </div>
    	</div>
    </section>		
	
	<section class="ftco-section-parallax">
      <div class="parallax-img d-flex align-items-center">
        <div class="container">
          <div class="row d-flex justify-content-center">
            <div class="col-md-7 text-center heading-section heading-section-white ftco-animate">
              <h2>Ingin Membuat Pengaduan?</h2>
              <p>Silahkan Login!</p>
                <div class="col-md-12">
                    <center><button onclick="window.location.href='login/'" class="btn fourth">Login</button></center>
                </div>
            </div>
          </div>
        </div>
      </div>
    </section>		

    <footer class="ftco-footer ftco-bg-dark ftco-section">
      <div class="container">
        <div class="row mb-5">
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2"><?php echo "$data[brand]" ?></h2>
              <p><?php echo "$data[deskripsi]"; ?></p>
              <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
                <li class="ftco-animate"><a href="<?php echo $data['twitter']; ?>"><span class="icon-twitter"></span></a></li>
                <li class="ftco-animate"><a href="<?php echo $data['facebook']; ?>"><span class="icon-facebook"></span></a></li>
                <li class="ftco-animate"><a href="<?php echo $data['instagram']; ?>"><span class="icon-instagram"></span></a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
            	<h2 class="ftco-heading-2">Ada Pertanyaan?</h2>
            	<div class="block-23 mb-3">
	              <ul>
	                <li><span class="icon icon-map-marker"></span><span class="text"><?php echo $data['alamat']; ?></span></li>
	                <li><a href="#"><span class="icon icon-phone"></span><span class="text"><?php echo $data['telp']; ?></span></a></li>
	                <li><a href="#"><span class="icon icon-envelope"></span><span class="text"><?php echo $data['email']; ?></span></a></li>
	              </ul>
	            </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 text-center">

            <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
  Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved </p>
          </div>
        </div>
      </div>
    </footer>
    
  

  <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>


  <script src="js/jquery.min.js"></script>
  <script src="js/jquery-migrate-3.0.1.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/jquery.easing.1.3.js"></script>
  <script src="js/jquery.waypoints.min.js"></script>
  <script src="js/jquery.stellar.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/jquery.magnific-popup.min.js"></script>
  <script src="js/aos.js"></script>
  <script src="js/jquery.animateNumber.min.js"></script>
  <script src="js/bootstrap-datepicker.js"></script>
  <script src="js/jquery.timepicker.min.js"></script>
  <script src="js/scrollax.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="js/google-map.js"></script>
  <script src="js/main.js"></script>
    
  </body>
</html>