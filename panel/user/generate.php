<?php session_start();
ob_start();
include "../../login/include/config.php";
include "logged.php";
include "asset.php";
$thispage = "report";
if($level == 'petugas'){
  header('location:../user/');
}
?>

<?php
$report = $_POST['report'];
$tgl_awal = $_POST['tgl_awal'];
$tgl_akhir = $_POST['tgl_akhir'];
$type = $_POST['type'];

	if($report == 'Pengaduan' && $type == 'Excel'){
		echo "<script> alert('Laporan Tidak Dapat Generate Excel!'); window.location.href='report'; </script>";
	}

if($report == 'Pengaduan' && $type == 'Pdf'){ ?>
<?php
  $sql = mysqli_query($con, "SELECT * FROM pengaduan WHERE tglpengaduan BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY tglpengaduan ASC");
  $cek = mysqli_num_rows($sql);
  if($cek > 0){
?>
<!DOCTYPE html>
<html>
<head>
  <title><?php echo $data['title']; ?></title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
<div class="row">
  <div class="container">
    <div class="text-center">
      <h1> Laporan Data Pengaduan </h1>
      <p> <?= $data['brand'] ?> Application</p>
    </div>
    <hr>
<?php while($row = mysqli_fetch_array($sql)){ ?>
<div class="col-md-11">
	<?php $c = mysqli_query($con, "SELECT * FROM masyarakat WHERE nik='$row[nik]'");
	$d = mysqli_fetch_array($c); ?>
	<h3 class="text-primary"><?= $d['nama']; ?></h3>
      <div class="text-muted"><?= $row['tglpengaduan']; ?></div>
      <h4><?= $row['judul']; ?></h4>
  		<?= $row['isilaporan']; ?>
</div>
<?php $a = mysqli_query($con, "SELECT * FROM tanggapan WHERE idpengaduan='$row[idpengaduan]'");
	$b = mysqli_num_rows($a);
	if($b > 0){
 ?>
<h2 class="text-center"> Tanggapan</h2>
	<?php
	  	$e = mysqli_query($con, "SELECT * FROM petugas NATURAL JOIN tanggapan WHERE tanggapan.idpengaduan='$row[idpengaduan]'");
	  	while($f = mysqli_fetch_array($e)){
	  ?>
	<div class="col-md-11 pull-right">
      <h3 class="text-success"><?= $f['namapetugas']; ?> <small>(<?= $f['level']; ?>)</small></h3>
      <div class="text-muted"><?= $f['tgltanggapan']; ?></div>
      <?= $f['tanggapan']; ?>
    </div>
    <br><hr>
 <?php } } } ?>
  </div>

  <hr>
  <div class="container"><b>Dicetak :</b> Oleh <?= $logged['namapetugas'] ?> 2020-09-18<br>
  <b>Range :</b> <?= $tgl_awal ?> - <?= $tgl_akhir ?></div>
  <br><br>
</div>
</body>
</html>
<?php
$html = ob_get_contents();
ob_end_clean();
        
require_once('html2pdf/html2pdf.class.php');
$pdf = new HTML2PDF('P','A4','en');
$pdf->WriteHTML($html);
$pdf->Output('Laporan Pengaduan.pdf', 'D');
?>
<?php

	}else{
		echo "<script> alert('Tidak Ada Laporan Di Range Ini!'); window.location.href='report'; </script>";
	}
 }
//tutup pengaduan

 //masyarakat
 if($report == 'Masyarakat' && $type == 'Pdf'){ 

 	$g = mysqli_query($con, "SELECT * FROM masyarakat WHERE tgl BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY tgl ASC");
 	$h = mysqli_num_rows($g);
 	if($h > 0){
 	?>
 	<link rel="stylesheet" href="css/bootstrap.min.css">
 	<div class="container">
 	<h1> Laporan Data Masyarakat </h1>
    <p> <?= $data['brand'] ?> Application</p>
    <hr>
    <br>
    <table class="table">
    	<tr>
    		<th> No </th>
    		<th>NIK</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Telp</th>
            <th>Bergabung</th>
    	</tr>
    	<?php $no = 1; while($i = mysqli_fetch_array($g)){ ?>
    		<tr>
    			<td><?= $no; ?>.</td>
    			<td><?= $i['nik']; ?></td>
    			<td><?= $i['nama']; ?></td>
    			<td><?= $i['email']; ?></td>
    			<td><?= $i['telp']; ?></td>
    			<td><?= $i['tgl']; ?></td>
    		</tr>
    	<?php $no++; } ?>
    </table>
</div>	
<hr>
  <div class="container"><b>Dicetak :</b> Oleh <?= $logged['namapetugas'] ?> 2020-09-18<br>
  <b>Range :</b> <?= $tgl_awal ?> - <?= $tgl_akhir ?></div>
 <?php
$html = ob_get_contents();
ob_end_clean();
        
require_once('html2pdf/html2pdf.class.php');
$pdf = new HTML2PDF('P','A4','en');
$pdf->WriteHTML($html);
$pdf->Output('Laporan Masyarakat.pdf', 'D');
?>
 <?php }else{
 	echo "<script> alert('Tidak Ada Laporan Di Range Ini!'); window.location.href='report'; </script>";
 } }
//tutup masyarakat

//petugas
 if($report == 'Petugas' && $type == 'Pdf'){ 

 	$g = mysqli_query($con, "SELECT * FROM petugas WHERE tgl BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY tgl ASC");
 	$h = mysqli_num_rows($g);
 	if($h > 0){
 	?>
 	<link rel="stylesheet" href="css/bootstrap.min.css">
 	<div class="container">
 	<h1> Laporan Data Petugas </h1>
    <p> <?= $data['brand'] ?> Application</p>
    <hr>
    <br>
    <table class="table">
    	<tr>
    		<th> No </th>
    		<th>Nama</th>
            <th>Email</th>
            <th>Telp</th>
            <th>Level</th>
            <th>Bergabung</th>
    	</tr>
    	<?php $no = 1; while($i = mysqli_fetch_array($g)){ ?>
    		<tr>
    			<td><?= $no; ?>.</td>
    			<td><?= $i['namapetugas']; ?></td>
    			<td><?= $i['email']; ?></td>
    			<td><?= $i['telp']; ?></td>
    			<td><?= $i['level']; ?></td>
    			<td><?= $i['tgl']; ?></td>
    		</tr>
    	<?php $no++; } ?>
    </table>
</div>	
<hr>
  <div class="container"><b>Dicetak :</b> Oleh <?= $logged['namapetugas'] ?> 2020-09-18<br>
  <b>Range :</b> <?= $tgl_awal ?> - <?= $tgl_akhir ?></div>
 <?php
$html = ob_get_contents();
ob_end_clean();
        
require_once('html2pdf/html2pdf.class.php');
$pdf = new HTML2PDF('P','A4','en');
$pdf->WriteHTML($html);
$pdf->Output('Laporan Petugas.pdf', 'D');
?>
 <?php }else{
 	echo "<script> alert('Tidak Ada Laporan Di Range Ini!'); window.location.href='report'; </script>";
 } }
//tutup petugas

 //masyarakat excel
 if($report == 'Masyarakat' && $type == 'Excel'){ 
 	$g = mysqli_query($con, "SELECT * FROM masyarakat WHERE tgl BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY tgl ASC");
 	$h = mysqli_num_rows($g);
 	if($h > 0){
 	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Laporan Masyarakat.xls");
 	?>
 	<center><h1> Laporan Data Masyarakat </h1>
    <p> <?= $data['brand'] ?> Application</p>
  	</center>
    <br>
    <table border="1">
    	<tr>
    		<th> No </th>
    		<th>NIK</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Telp</th>
            <th>Bergabung</th>
    	</tr>
    	<?php $no = 1; while($i = mysqli_fetch_array($g)){ ?>
    		<tr>
    			<td><?= $no; ?>.</td>
    			<td><?= $i['nik']; ?></td>
    			<td><?= $i['nama']; ?></td>
    			<td><?= $i['email']; ?></td>
    			<td><?= $i['telp']; ?></td>
    			<td><?= $i['tgl']; ?></td>
    		</tr>
    	<?php $no++; } ?>
    </table>	
<br>
  <div class="container"><b>Dicetak :</b> Oleh <?= $logged['namapetugas'] ?> 2020-09-18<br>
  <b>Range :</b> <?= $tgl_awal ?> - <?= $tgl_akhir ?></div>

 <?php }else{
 	echo "<script> alert('Tidak Ada Laporan Di Range Ini!'); window.location.href='report'; </script>";
 } }
//tutup masyarakat

 //petugas excel
 if($report == 'Petugas' && $type == 'Excel'){ 

 	$g = mysqli_query($con, "SELECT * FROM petugas WHERE tgl BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY tgl ASC");
 	$h = mysqli_num_rows($g);
 	if($h > 0){
 	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Laporan Petugas.xls");
 	?>
 	<center><h1> Laporan Data Petugas </h1>
    <p> <?= $data['brand'] ?> Application</p>
	</center>
    <br>
    <table border="1">
    	<tr>
    		<th> No </th>
    		<th>Nama</th>
            <th>Email</th>
            <th>Telp</th>
            <th>Level</th>
            <th>Bergabung</th>
    	</tr>
    	<?php $no = 1; while($i = mysqli_fetch_array($g)){ ?>
    		<tr>
    			<td><?= $no; ?>.</td>
    			<td><?= $i['namapetugas']; ?></td>
    			<td><?= $i['email']; ?></td>
    			<td><?= $i['telp']; ?></td>
    			<td><?= $i['level']; ?></td>
    			<td><?= $i['tgl']; ?></td>
    		</tr>
    	<?php $no++; } ?>
    </table>
	
<br>
  <b>Dicetak :</b> Oleh <?= $logged['namapetugas'] ?> 2020-09-18<br>
  <b>Range :</b> <?= $tgl_awal ?> - <?= $tgl_akhir ?>
 <?php }else{
 	echo "<script> alert('Tidak Ada Laporan Di Range Ini!'); window.location.href='report'; </script>";
 } }
?>