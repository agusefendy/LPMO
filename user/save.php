<?php
if (!empty($_FILES)) {
	include "../login/include/config.php";
	$targetDir = "tmp/";
	 $namaFile = $_FILES['file']['name'];
	 $filename = pathinfo($namaFile, PATHINFO_FILENAME);
	 $targetFile = $targetDir.$namaFile;

	 if(isset($_POST['idpg'])){
	 	$d = $_POST['idpg'];
	 }else{
		 $a = mysqli_query($con, "SELECT MAX(idpengaduan) as maxid FROM pengaduan");
		 $b = mysqli_fetch_array($a);
		 $c = $b['maxid'];
		 $d = $c + 1;
	}

	 if(move_uploaded_file($_FILES['file']['tmp_name'],$targetFile)){
	 	$sql = mysqli_query($con, "INSERT INTO gambar(idpengaduan,gambar) VALUES ('$d','$namaFile')");
	 }
}
?>