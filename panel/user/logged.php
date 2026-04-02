<?php
	if(isset($_SESSION['logged'])){
		$logged = $_SESSION['logged'];

		$a = mysqli_query($con, "SELECT * FROM petugas WHERE idpetugas='$logged'");
		$b = mysqli_num_rows($a);

		if($b == 0){
			header('location:logout');
		}else{
			$logged = mysqli_fetch_array($a);
			$level = $logged['level'];

			if($level == ''){
				header('location:logout');
			}
		}

	}else{
		header('location:logout');
	}
?>