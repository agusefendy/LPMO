<?php session_start();
include "../../login/include/config.php";
include "logged.php";
include "asset.php";
$thispage = "home";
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
  <?php include "sidebar.php"; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-dashboard"></i> Dashboard
		<small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href=""><i class="fa fa-dashboard"></i> Dashboard</a></li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
    	<!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <?php
                $a = mysqli_query($con, "SELECT * FROM masyarakat");
                $b = mysqli_num_rows($a);
              ?>
              <h3><?php echo $b; ?></h3>

              <p>Masyarakat</p>
            </div>
            <div class="icon">
              <i class="fa fa-group"></i>
            </div>
            <a href="masyarakat" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
              <?php
                $c = mysqli_query($con, "SELECT * FROM petugas");
                $d = mysqli_num_rows($c);
              ?>
              <h3><?php echo $d; ?></h3>

              <p>Petugas</p>
            </div>
            <div class="icon">
              <i class="fa fa-male"></i>
            </div>
            <a href="petugas" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <?php
                $e = mysqli_query($con, "SELECT * FROM pengaduan");
                $f = mysqli_num_rows($e);
              ?>
              <h3><?php echo $f; ?></h3>

              <p>Pengaduan</p>
            </div>
            <div class="icon">
              <i class="fa fa-bullhorn"></i>
            </div>
            <a href="pengaduan" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <?php
                $g = mysqli_query($con, "SELECT * FROM tanggapan");
                $h = mysqli_num_rows($g);
              ?>
              <h3><?php echo $h; ?></h3>

              <p>Tanggapan</p>
            </div>
            <div class="icon">
              <i class="fa fa-commenting-o"></i>
            </div>
            <a href="pengaduan" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
      </div>
      <!-- /.row -->
      <div class="row">
        <div class="col-md-12"><br>
          <div class="chart">
           <div id="contaner" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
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
<script type="text/javascript">
<?php 
  //categories
  $sql = mysqli_query($con, "SELECT DISTINCT year(tgl) AS hasil from masyarakat ORDER BY year(tgl) ASC");
  //pengaduan
  $e = mysqli_query($con, "SELECT DISTINCT year(tgl) AS hasil from masyarakat ORDER BY year(tgl) ASC");
  //tanggapan
  $f = mysqli_query($con, "SELECT DISTINCT year(tgl) AS hasil from masyarakat ORDER BY year(tgl) ASC");
  //masyarakat
  $c = mysqli_query($con, "SELECT DISTINCT year(tgl) AS hasil from masyarakat ORDER BY year(tgl) ASC");
?>
Highcharts.chart('contaner', {
    chart: {
        type: 'line'
    },
    title: {
        text: 'Statistics <?php echo "$data[brand]"; ?>'
    },
    subtitle: {
        text: '<?php echo "$data[brand]"; ?> Application'
    },
        xAxis: {
        categories: [
          <?php 
            while($row = mysqli_fetch_array($sql)){
              echo "$row[hasil], ";
            }
           ?>
        ]
    },
    yAxis: {
        title: {
            text: 'Jumlah'
        }
    },
    plotOptions: {
        line: {
            dataLabels: {
                enabled: true
            },
            enableMouseTracking: true
        }
    },
    series: [{
        name: 'Pengaduan',
        data: [
          <?php 
            while($g = mysqli_fetch_array($e)){
              $h = mysqli_query($con, "SELECT * FROM pengaduan WHERE year(tglpengaduan)='$g[hasil]' ORDER BY year(tglpengaduan) ASC");
              $i = mysqli_num_rows($h);
              echo "$i, ";
            }
          ?>
        ]
    },
         {
        name: 'Tanggapan',
        data: [
          <?php
            while($j = mysqli_fetch_array($f)){
              $k = mysqli_query($con, "SELECT * FROM tanggapan WHERE year(tgltanggapan)='$j[hasil]' ORDER BY year(tgltanggapan) ASC");
              $l = mysqli_num_rows($k);
              echo "$l, ";
            }
          ?>
        ]
    },
    {
       name: 'Masyarakat',
        data: [
          <?php 
            while($d = mysqli_fetch_array($c)){
              $a = mysqli_query($con, "SELECT * FROM masyarakat WHERE year(tgl)='$d[hasil]' ORDER BY year(tgl) ASC");
              $b = mysqli_num_rows($a);
              echo "$b, ";
            }
          ?>
        ]
    }]
});
</script>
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
