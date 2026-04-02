<?php
	if(isset($_SESSION['logged'])){
		$logged = $_SESSION['logged'];

		$a = mysqli_query($con, "SELECT * FROM masyarakat WHERE nik='$logged'");
		$b = mysqli_num_rows($a);

		if($b == 0){
			header('location:logout');
		}else{
			$logged = mysqli_fetch_array($a);
		}

	}else{
		header('location:logout');
	}
?>