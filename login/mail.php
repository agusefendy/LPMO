<?php
	include "include/config.php";

		$email = $_POST['email'];
		$query = mysqli_query($con, "SELECT * FROM masyarakat WHERE email='$email'");
		$cek = mysqli_num_rows($query);
		echo $cek;
	
?>