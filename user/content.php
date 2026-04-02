<?php
include "../login/include/config.php";
include "timeago.php";
  $page = (isset($_POST['page'])) ? $_POST['page'] : 1;
    date_default_timezone_set('Asia/Jakarta');  
      $nik = $_POST['nik'];
      $limit = 15;
      $noo = (($page - 1) * $limit) + 1;
      $limit_start = ($page - 1) * $limit;
      if(isset($_POST['keyword'])){
        $keyword = $_POST['keyword'];
        $s = mysqli_query($con, "SELECT * FROM masyarakat NATURAL JOIN pengaduan WHERE masyarakat.nik='$nik' AND (tglpengaduan LIKE '%$keyword%' OR judul LIKE '%$keyword%' OR isilaporan LIKE '%$keyword%' OR status LIKE '%$keyword%')");
        $sql = mysqli_query($con, "SELECT * FROM masyarakat NATURAL JOIN pengaduan WHERE masyarakat.nik='$nik' AND (tglpengaduan LIKE '%$keyword%' OR judul LIKE '%$keyword%' OR isilaporan LIKE '%$keyword%' OR status LIKE '%$keyword%') ORDER BY idpengaduan desc LIMIT $limit_start, $limit");
        $sqll = mysqli_query($con, "SELECT COUNT(*) AS jumlah FROM masyarakat NATURAL JOIN pengaduan WHERE masyarakat.nik='$nik' AND (tglpengaduan LIKE '%$keyword%' OR judul LIKE '%$keyword%' OR isilaporan LIKE '%$keyword%' OR status LIKE '%$keyword%')");
        $cek = mysqli_num_rows($sql);
        $get_jumlah = mysqli_fetch_array($sqll);
      }else{
        $s = mysqli_query($con, "SELECT * FROM masyarakat NATURAL JOIN pengaduan WHERE masyarakat.nik='$nik'");
        $sql = mysqli_query($con, "SELECT * FROM masyarakat NATURAL JOIN pengaduan WHERE masyarakat.nik='$nik' ORDER BY idpengaduan desc LIMIT $limit_start, $limit");
        $sqll = mysqli_query($con, "SELECT COUNT(*) AS jumlah FROM masyarakat NATURAL JOIN pengaduan WHERE masyarakat.nik='$nik'");
        $cek = mysqli_num_rows($sql);
        $get_jumlah = mysqli_fetch_array($sqll);
      }
          	
      $c = mysqli_num_rows($s);
          	if($cek > 0){
        ?>
    	<div class="row">
      <div class="col-md-12">
            <!-- /.box-header -->
                <table class="table table-striped">
                  <tbody>
                  <?php
                  	$no = 0;
                  	while($row = mysqli_fetch_array($sql)){
                  		$status = $row['status'];

                  		if($status == 'selesai'){
                  			$s = 'Selesai';
                  			$bg = 'green';
                  		}else if($status == 'proses'){
                  			$s = 'Proses';
                  			$bg = 'yellow';
                  		}else if($status == '0'){
                  			$bg = 'blue';
                  			$s = 'Menunggu Verifikasi';
                  		}else if($status == 'tolak'){
                        $bg = 'red';
                        $s = 'Pengaduan Ditolak';
                      }

                       //bg
                      if($status == 'tolak'){
                        $class = 'class="bg-red"';
                      }else{
                        $class = "";
                      }

                  		${$no.'kalimat'} = $row['judul'];
						${$no.'huruf_maksimal'} = 40;

						${$no.'result'} =substr(${$no.'kalimat'}, 0, ${$no.'huruf_maksimal'});
                  ?>
                  <tr <?php echo $class; ?>>
                  	<td class="mailbox-star"><a href="#"><i class="fa fa-star-o text-yellow"></i></a></td>
                    <td class="mailbox-subject"><a href="detail-<?php echo $row['idpengaduan']; ?>" style="color:black;"><b><?php echo ${$no.'result'}; ?></b>...<span class="fa fa-external-link"></span></a></td>
                    <td class="mailbox-name"><small class="label pull-right bg-<?php echo $bg; ?>"><?php echo $s; ?></small></td>
                    <td class="mailbox-date"><?php echo facebook_time_ago($row['tglpengaduan'].$row['tm']); ?></td>
                  </tr>
              	<?php $no++; } ?>
                  </tbody>
                </table>
                <!-- /.table -->
               <br>
                <div class="pull-right">
                  <?php
                    $k = ($cek - 1) + $noo;
                  ?>
                  <?php echo $noo; ?>-<?php echo $k; ?>/<?php echo $c; ?><br>
                  <div class="btn-group">
                    <?php
                      if($page == 1){}else{ $link_prev = ($page > 1)? $page - 1 : 1; ?>
                      <button onclick="Pagination(<?php echo $link_prev; ?>)" class="btn btn-default btn-sm"><i class="fa fa-chevron-left"></i></button>
                    <?php } ?>

                    <?php 
                      $jumlah_page = ceil($get_jumlah['jumlah'] / $limit);
                      if($page == $jumlah_page){}else{ 
                      $link_next = ($page < $jumlah_page)? $page + 1 : $jumlah_page;
                    ?>
                      <button onclick="Pagination(<?php echo $link_next; ?>)" class="btn btn-default btn-sm"><i class="fa fa-chevron-right"></i></button><br><br>
                    <?php } ?>
                  </div>
                  <!-- /.btn-group -->
                </div>
                <!-- /.pull-right -->
        </div>
        <!-- /.col -->
    </div>
	<?php }else{ ?>
		<center><img class="img-responsive" style="max-height: 300px;" src="asset/404.png">
			<h3 class="text-danger">Laporan Pengaduan Kosong.</h3>
			<button onclick="window.location.href='pengaduan'" class="btn btn-primary"><span class="fa fa-plus"></span> Buat Pengaduan</button></center>
	<?php } ?>