<?php
	include "include/config.php";

		$nk = $_POST['nk'];
		$query = mysqli_query($con, "SELECT * FROM masyarakat WHERE nik='$nk'");
		$cek = mysqli_num_rows($query);
		echo $cek;
	
?>