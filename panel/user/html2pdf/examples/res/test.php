<?php session_start();
include "../../../../../login/include/config.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title><?php echo $data['title']; ?></title>
  <link rel="stylesheet" href="../../../css/bootstrap.min.css">
</head>
<body>
<?php
  $sql = mysqli_query($con, "SELECT * FROM masyarakat NATURAL JOIN pengaduan WHERE pengaduan.idpengaduan='5'");
?>
<div class="row">
  <div class="container">
    <div class="text-center">
      <h1> Laporan Data Pengaduan </h1>
      <p> L P M O Application</p>
    </div>
    <hr>
    <div class="col-md-11">
      <h3>Test</h3>
      <div class="text-muted">2020-02-96</div>
      <h4>Lorem Ipsum dolor sit amet, consectetur adipiscing elit,</h4>
      <p>

Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.

<br></p>
    </div>
    <h2 class="text-center"> Tanggapan</h2>
    <div class="col-md-11 pull-right">
      <h3>Test</h3>
      <div class="text-muted">2020-02-96</div>
      <h4>Lorem Ipsum dolor sit amet, consectetur adipiscing elit,</h4>
      <p>

Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.

<br></p>
    </div>
      </div>
      <hr>
      <div class="container">
        <div class="col-md-11">
      <h3>Test</h3>
      <div class="text-muted">2020-02-96</div>
      <h4>Lorem Ipsum dolor sit amet, consectetur adipiscing elit,</h4>
      <p>

Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.

<br></p>
</div>
<h2 class="text-center"> Tanggapan</h2>
    <div class="col-md-11 pull-right">
      <h3>Test</h3>
      <div class="text-muted">2020-02-96</div>
      <h4>Lorem Ipsum dolor sit amet, consectetur adipiscing elit,</h4>
      <p>

Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.

<br></p>
    </div>
    <div class="col-md-11 pull-right">
      <h3>Test</h3>
      <div class="text-muted">2020-02-96</div>
      <h4>Lorem Ipsum dolor sit amet, consectetur adipiscing elit,</h4>
      <p>

Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.

<br></p>
    </div>
  </div>
  <hr>
  <div class="container"><b>Dicetak :</b> Oleh Agus 2020-09-18<br>
  <b>Range :</b> 2020-07-12 - 2020-09-13</div>
  <br><br>
</div>
</body>
</html>