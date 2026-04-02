<?php
	include "../login/include/config.php";
	if(isset($_POST['idg'])){
		$idg = $_POST['idg'];
		$a = mysqli_query($con, "SELECT * FROM gambar WHERE idgambar='$idg'");
		$b = mysqli_fetch_array($a);
		$gambar = $b['gambar'];

		@unlink('tmp/'.$gambar);

		$c = mysqli_query($con, "DELETE FROM gambar WHERE idgambar='$idg'");
	}
?>