<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/AdminLTE.min.css">
<?php error_reporting(0); session_start();
include "../../login/include/config.php";
include "logged.php";
include "timeago.php";
if(empty($thispage)){
  $thispage = $_POST['thispage'];
}

if($thispage == 'pengaduan'){
  $page = (isset($_POST['page'])) ? $_POST['page'] : 1;
    date_default_timezone_set('Asia/Jakarta');  
      //$nik = $_POST['nik'];
      $limit = 15;
      $noo = (($page - 1) * $limit) + 1;
      $limit_start = ($page - 1) * $limit;
      if(isset($_POST['keyword'])){
        $keyword = $_POST['keyword'];
        $s = mysqli_query($con, "SELECT * FROM masyarakat NATURAL JOIN pengaduan WHERE tglpengaduan LIKE '%$keyword%' OR judul LIKE '%$keyword%' OR isilaporan LIKE '%$keyword%' OR status LIKE '%$keyword%' OR nama LIKE '%$keyword%'");
        $sql = mysqli_query($con, "SELECT * FROM masyarakat NATURAL JOIN pengaduan WHERE tglpengaduan LIKE '%$keyword%' OR judul LIKE '%$keyword%' OR isilaporan LIKE '%$keyword%' OR status LIKE '%$keyword%' OR nama LIKE '%$keyword%' ORDER BY idpengaduan desc LIMIT $limit_start, $limit");
        $sqll = mysqli_query($con, "SELECT COUNT(*) AS jumlah FROM masyarakat NATURAL JOIN pengaduan WHERE tglpengaduan LIKE '%$keyword%' OR judul LIKE '%$keyword%' OR isilaporan LIKE '%$keyword%' OR status LIKE '%$keyword%' OR nama LIKE '%$keyword%'");
        $cek = mysqli_num_rows($sql);
        $get_jumlah = mysqli_fetch_array($sqll);
      }else{
        $s = mysqli_query($con, "SELECT * FROM masyarakat NATURAL JOIN pengaduan");
        $sql = mysqli_query($con, "SELECT * FROM masyarakat NATURAL JOIN pengaduan ORDER BY idpengaduan desc LIMIT $limit_start, $limit");
        $sqll = mysqli_query($con, "SELECT COUNT(*) AS jumlah FROM masyarakat NATURAL JOIN pengaduan");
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
                  		}else if($status == 'tolak'){
                        $s = 'Pengaduan Ditolak';
                        $bg = 'red';
                      }

                      //bg
                      if($status == 'tolak'){
                        $class = 'class="bg-danger"';
                      }else{
                        $class = "";
                      }

                  		${$no.'kalimat'} = $row['judul'];
						${$no.'huruf_maksimal'} = 40;

						${$no.'result'} =substr(${$no.'kalimat'}, 0, ${$no.'huruf_maksimal'});
                  ?>
                  <tr <?php echo $class; ?>>
                  	<td class="mailbox-star"><a href="#"><i class="fa fa-star-o text-yellow"></i></a></td>
                    <td class="mailbox-name"><a href="detail-<?php echo $row['idpengaduan']; ?>"><?php echo ucwords($row['nama']); ?></a></td>
                    <td class="mailbox-subject"><a  style="color:black;"><b><?php echo ${$no.'result'}; ?></b>...</a></td>
                    <td class="mailbox-name">
                      <?php if($status == '0'){ ?>
                        <form method="POST" action="pengaduan">
                          <input type="hidden" name="id" value="<?php echo $row['idpengaduan']; ?>">
                          <input type="submit" name="ver" class="btn btn-primary" value="Verifikasi">
                          <input type="submit" name="tol" class="btn btn-danger" value="Tolak">
                        </form>
                      <?php }else{ ?>
                        <small class="label pull-right bg-<?php echo $bg; ?>"><?php echo $s; ?></small>
                      <?php } ?>
                    </td>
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
			</center>
	<?php } ?>
  <script src="js/icheck.min.js"></script>
  <script type="text/javascript">
     $(function () {
    //Enable iCheck plugin for checkboxes
    //iCheck for checkbox and radio inputs
    $('.mailbox-messages input[type="checkbox"]').iCheck({
      checkboxClass: 'icheckbox_flat-blue',
      radioClass: 'iradio_flat-blue'
    });

    //Enable check and uncheck all functionality
    $(".checkbox-toggle").click(function () {
      var clicks = $(this).data('clicks');
      if (clicks) {
        //Uncheck all checkboxes
        $(".mailbox-messages input[type='checkbox']").iCheck("uncheck");
        $(".fa", this).removeClass("fa-check-square-o").addClass('fa-square-o');
      } else {
        //Check all checkboxes
        $(".mailbox-messages input[type='checkbox']").iCheck("check");
        $(".fa", this).removeClass("fa-square-o").addClass('fa-check-square-o');
      }
      $(this).data("clicks", !clicks);
    });

    //Handle starring for glyphicon and font awesome
    $(".mailbox-star").click(function (e) {
      e.preventDefault();
      //detect type
      var $this = $(this).find("a > i");
      var glyph = $this.hasClass("glyphicon");
      var fa = $this.hasClass("fa");

      //Switch states
      if (glyph) {
        $this.toggleClass("glyphicon-star");
        $this.toggleClass("glyphicon-star-empty");
      }

      if (fa) {
        $this.toggleClass("fa-star");
        $this.toggleClass("fa-star-o");
      }
    });
  });
  </script>

  <?php } ?>

  <?php if($thispage == 'petugas'){ 

    $page = (isset($_POST['page'])) ? $_POST['page'] : 1;
    date_default_timezone_set('Asia/Jakarta');  
      //$nik = $_POST['nik'];
      $limit = 10;
      $noo = (($page - 1) * $limit) + 1;
      $limit_start = ($page - 1) * $limit;
      if(isset($_POST['keyword'])){
        $keyword = $_POST['keyword'];
        $sql = mysqli_query($con, "SELECT * FROM petugas WHERE namapetugas LIKE '%$keyword%' OR email LIKE '%$keyword%' OR telp LIKE '%$keyword%' OR level LIKE '%$keyword%' ORDER BY level asc LIMIT $limit_start, $limit");
        $sqll = mysqli_query($con, "SELECT COUNT(*) AS jumlah FROM petugas WHERE namapetugas LIKE '%$keyword%' OR email LIKE '%$keyword%' OR telp LIKE '%$keyword%' OR level LIKE '%$keyword%' ORDER BY level asc");
        $get_jumlah = mysqli_fetch_array($sqll);
      }else{
        $sql = mysqli_query($con, "SELECT * FROM petugas ORDER BY level asc LIMIT $limit_start, $limit");
        $sqll = mysqli_query($con, "SELECT COUNT(*) AS jumlah FROM petugas ORDER BY level asc");
        $get_jumlah = mysqli_fetch_array($sqll);
      }
       $c = mysqli_num_rows($sql);
    ?>
    <div class="table-responsive">
    <table class="table table-striped">
            <thead>
              <tr>
                <th>Image</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Telp</th>
                <th>Level</th>
                <?php
                  if($level == 'admin'){ ?>
                    <th>Aksi</th>
                  <?php }
                ?>
              </tr>
            </thead>
            <tbody>
              <?php if($c > 0){ 
                $no = 0;
                while($row = mysqli_fetch_array($sql)){
                ?>
                  <tr>
                    <td><a href="images/<?php echo $row['image']; ?>" target="_blank" class="pull-left thumb avatar b-3x m-r"><img src="images/<?php echo $row['image']; ?>" style="max-height: 70px;" class="img-circle img-responsive"></a></td>
                    <td><?php echo ucwords($row['namapetugas']); ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['telp']; ?></td>
                    <td><?php echo ucwords($row['level']); ?></td>
                    <?php
                      if($level == 'admin'){ ?>
                        <td>
                          <form action="petugas" method="POST">
                            <button type="button" title="Edit" class="btn btn-success" data-toggle="modal" data-target="#dit<?= $no; ?>"><span class="fa fa-edit"></span></button>
                            <button type="button" title="Hapus" class="btn btn-danger" data-toggle="modal" data-target="#hps<?= $no; ?>"><span class="fa fa-trash"></span></button>
                            <input type="hidden" name="id" value="<?= $row['idpetugas']; ?>">
                            <button type="submit" name="reset" title="Reset Password" class="btn btn-warning"><span class="fa fa-key"></span></button>
                          </form>
                        </td>
                      <?php }
                    ?>
                  </tr>
                  <!-- modal hapus petugas -->
                  <div id="hps<?= $no; ?>" class="modal fade" role="dialog">
                     <div class="modal-dialog">
                    <!-- konten modal-->
                    <div class="modal-content">
                      <!-- heading modal -->
                      <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title"><span class="fa fa-trash"></span> Hapus</h4>
                      </div>
                      <form action="petugas" method="POST">
                      <!-- body modal -->
                      <div class="modal-body">
                        <input type="hidden" name="id" value="<?= $row['idpetugas']; ?>">
                        <label>Option</label>
                        <div class="form-group">
                          <input type="radio" name="option" value="login" checked> Hapus Login
                        </div>
                        <div class="form-group">
                          <input type="radio" name="option" value="data"> Hapus Semua Data
                        </div>
                      </div>
                      <!-- footer modal -->
                      <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <input type="submit" name="hapus" class="btn btn-primary" value="Submit">
                      </form>
                      </div>
                    </div>
                  </div>
                </div>

                  <div id="dit<?= $no; ?>" class="modal fade" role="dialog">
                    <div class="modal-dialog">
                    <!-- konten modal-->
                    <div class="modal-content">
                      <!-- heading modal -->
                      <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title"><span class="fa fa-edit"></span> Edit</h4>
                      </div>
                      <form action="petugas" method="POST" enctype="multipart/form-data">
                      <!-- body modal -->
                      <div class="modal-body">
                        <input type="hidden" name="id" value="<?= $row['idpetugas']; ?>">
                        <div class="form-group">
                          <label>Nama</label>
                          <input type="text" name="nama" class="form-control" maxlength="35" value="<?= $row['namapetugas']; ?>" placeholder="Nama.." required/>
                        </div>
                        <div class="form-group">
                          <label>Email</label>
                          <input type="email" name="email" class="form-control" maxlength="35" value="<?= $row['email']; ?>" placeholder="Email.." required/>
                        </div>
                        <div class="form-group">
                          <label>Telp</label>
                          <input type="number" name="telp" class="form-control" maxlength="13" value="<?= $row['telp']; ?>"  placeholder="Telp.." required/>
                        </div>
                      <div class="form-group">
                        <label>Level</label>
                        <select name="level" class="form-control">
                          <option><?= $row['level']; ?></option>
                          <option>petugas</option>
                          <option>admin</option>
                        </select>
                      </div>
                      <div class="form-group">
                        <label>Foto</label>
                          <div class="thumb"><img id="output<?= $no; ?>" style="max-height: 100px;" src="images/<?= $row['image']; ?>"></div>
                          <input type="file" name="image" accept="image/*" onchange="readURL<?= $no; ?>(event)" class="form-control">
                          <input type="hidden" name="x" value="<?= $row['image']; ?>">
                      </div>
                      <!-- footer modal -->
                      <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <input type="submit" name="edit" class="btn btn-primary" value="Submit">
                      </form>
                      </div>
                    </div>
                </div>
              </div>      
              <script type="text/javascript">
                   var readURL<?= $no; ?>= function(event) {
                        var input = event.target;

                        var reader = new FileReader();
                        reader.onload = function(){
                          var dataURL = reader.result;
                          var output = document.getElementById('output<?= $no; ?>');
                          output.src = dataURL;
                        };
                        reader.readAsDataURL(input.files[0]);
                      };
                  </script>                            
                <?php $no++; } ?>
            <?php }else{ ?>
              <tr>
                <td colspan="6"><b>Data Tidak Tersedia.</b></td>
              </tr>
            <?php } ?>
            </tbody>
          </table>
          <?php
            if($level == 'admin'){ ?>
              <div class="pull-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tbp"><span class="fa fa-plus"></span> Tambah</button>
              </div>
              <small class="text-danger">*Password Default : petugas</small>
            <?php }
          ?>
        </div>

  <!-- modal tambah petugas -->
  <div id="tbp" class="modal fade" role="dialog">
   <div class="modal-dialog">
  <!-- konten modal-->
  <div class="modal-content">
    <!-- heading modal -->
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal">&times;</button>
      <h4 class="modal-title"><span class="fa fa-plus"></span> Tambah</h4>
    </div>
    <form action="petugas" method="POST" enctype="multipart/form-data">
    <!-- body modal -->
    <div class="modal-body">
      <div class="form-group">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" maxlength="35" placeholder="Nama.." required/>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" id="mail" maxlength="35" placeholder="Email.." required/>
        <div id="mailmessage"></div>
      </div>
      <div class="form-group">
        <label>Telp</label>
        <input type="number" name="telp" class="form-control" maxlength="13" placeholder="Telp.." required/>
      </div>
    <div class="form-group">
      <label>Level</label>
      <select name="level" class="form-control">
        <option>petugas</option>
        <option>admin</option>
      </select>
    </div>
    <div class="form-group">
      <label>Foto</label>
      <div class="thumb"><img id="output" style="max-height: 100px;" src="images/avatar_default.jpg"></div>
       <input type="file" name="image" accept="image/*" onchange="readURL(event)" class="form-control">
    </div>
    <!-- footer modal -->
    <div class="modal-footer">
      <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
      <button type="submit" name="tambah" id="btntbp" class="btn btn-primary">Submit</button>
    </form>
    </div>
  </div>
</div></div></div>

<?php if($c > 0){ ?>
<!-- Pagination -->
  <ul class="pagination">
    <!-- LINK FIRST AND PREV -->
    <?php
    if($page == 1){ // Jika page adalah page ke 1, maka disable link PREV
    ?>
      <li class="disabled"><a href="#">First</a></li>
      <li class="disabled"><a href="#">&laquo;</a></li>
    <?php
    }else{ // Jika page bukan page ke 1
      $link_prev = ($page > 1)? $page - 1 : 1;
    ?>
      <li><a href="javascript:void(0);" onclick="Pagination(1)">First</a></li>
      <li><a href="javascript:void(0);" onclick="Pagination(<?php echo $link_prev; ?>)">&laquo;</a></li>
    <?php
    }
    ?>
    
    <!-- LINK NUMBER -->
    <?php
    $jumlah_page = ceil($get_jumlah['jumlah'] / $limit); // Hitung jumlah halamannya
    $jumlah_number = 3; // Tentukan jumlah link number sebelum dan sesudah page yang aktif
    $start_number = ($page > $jumlah_number)? $page - $jumlah_number : 1; // Untuk awal link number
    $end_number = ($page < ($jumlah_page - $jumlah_number))? $page + $jumlah_number : $jumlah_page; // Untuk akhir link number
    
    for($i = $start_number; $i <= $end_number; $i++){
      $link_active = ($page == $i)? ' class="active"' : '';
    ?>
      <li<?php echo $link_active; ?>><a href="javascript:void(0);" onclick="Pagination(<?php echo "$i"; ?>)"><?php echo $i; ?></a></li>
    <?php
    }
    ?>
    
    <!-- LINK NEXT AND LAST -->
    <?php
    // Jika page sama dengan jumlah page, maka disable link NEXT nya
    // Artinya page tersebut adalah page terakhir 
    if($page == $jumlah_page){ // Jika page terakhir
    ?>
      <li class="disabled"><a href="#">&raquo;</a></li>
      <li class="disabled"><a href="#">Last</a></li>
    <?php
    }else{ // Jika Bukan page terakhir
      $link_next = ($page < $jumlah_page)? $page + 1 : $jumlah_page;
    ?>
      <li><a href="javascript:void(0);" onclick="Pagination(<?php echo $link_next; ?>)">&raquo;</a></li>
      <li><a href="javascript:void(0);" onclick="Pagination(<?php echo $jumlah_page; ?>)">Last</a></li>
    <?php
    }
    ?>
  </ul>
<?php } ?>

  <?php } ?>


<?php if($thispage == 'masyarakat'){ 

    $page = (isset($_POST['page'])) ? $_POST['page'] : 1;
    date_default_timezone_set('Asia/Jakarta');  
      //$nik = $_POST['nik'];
      $limit = 10;
      $noo = (($page - 1) * $limit) + 1;
      $limit_start = ($page - 1) * $limit;
      if(isset($_POST['keyword'])){
        $keyword = $_POST['keyword'];
        $sql = mysqli_query($con, "SELECT * FROM masyarakat WHERE nama LIKE '%$keyword%' OR email LIKE '%$keyword%' OR telp LIKE '%$keyword%' ORDER BY nama asc LIMIT $limit_start, $limit");
        $sqll = mysqli_query($con, "SELECT COUNT(*) AS jumlah FROM masyarakat WHERE nama LIKE '%$keyword%' OR email LIKE '%$keyword%' OR telp LIKE '%$keyword%' ORDER BY nama asc");
        $get_jumlah = mysqli_fetch_array($sqll);
      }else{
        $sql = mysqli_query($con, "SELECT * FROM masyarakat ORDER BY nama asc LIMIT $limit_start, $limit");
        $sqll = mysqli_query($con, "SELECT COUNT(*) AS jumlah FROM masyarakat ORDER BY nama asc");
        $get_jumlah = mysqli_fetch_array($sqll);
      }
      $c = mysqli_num_rows($sql);
    ?>
    <div class="table-responsive">
    <table class="table table-striped">
            <thead>
              <tr>
                <th>Image</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Telp</th>
                <th>Bergabung</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if($c > 0){ 
                $no = 0;
                while($row = mysqli_fetch_array($sql)){
                ?>
                  <tr>
                    <td><a href="../../user/images/<?php echo $row['image']; ?>" target="_blank" class="pull-left thumb avatar b-3x m-r"><img src="../../user/images/<?php echo $row['image']; ?>" style="max-height: 70px;" class="img-circle img-responsive"></a></td>
                    <td><?php echo $row['nik']; ?></td>
                    <td><?php echo ucwords($row['nama']); ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['telp']; ?></td>
                    <td><?php echo $row['tgl']; ?></td>
                    <td> 
                      <form action="masyarakat" method="POST">
                      <button type="button" title="Edit" class="btn btn-success" data-toggle="modal" data-target="#edit<?= $no; ?>"><span class="fa fa-edit"></button>
                      <button type="button" title="Hapus" class="btn btn-danger" data-toggle="modal" data-target="#hapus<?= $no; ?>"><span class="fa fa-trash"></button>
                        <input type="hidden" name="id" value="<?= $row['nik']; ?>">
                        <button type="submit" name="reset" title="Reset Password" class="btn btn-warning"><span class="fa fa-key"></span></button>
                      </form>
                    </td>
                  </tr>
                  <!-- Modal Edit -->
                  <div id="edit<?= $no; ?>" class="modal fade" role="dialog">
                     <div class="modal-dialog">
                    <!-- konten modal-->
                    <div class="modal-content">
                      <!-- heading modal -->
                      <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title"><span class="fa fa-edit"></span> Edit</h4>
                      </div>
                      <form method="POST" action="masyarakat" enctype="multipart/form-data">
                      <!-- body modal -->
                      <div class="modal-body">
                        <div class="form-group">
                          <label>Nik</label>
                          <input type="hidden" name="nikp" class="form-control" value="<?= $row['nik']; ?>" maxlength="25" required/>
                          <input type="text" name="nik" class="form-control" value="<?= $row['nik']; ?>" maxlength="25" required/>
                        </div>
                        <div class="form-group">
                          <label>Nama</label>
                          <input type="text" name="nama" class="form-control" value="<?= $row['nama']; ?>" maxlength="35" required/>
                        </div>
                        <div class="form-group">
                          <label>Email</label>
                          <input type="email" name="email" class="form-control" value="<?= $row['email']; ?>" maxlength="35" required/>
                        </div>
                        <div class="form-group">
                          <label>Telp</label>
                          <input type="number" name="telp" class="form-control" value="<?= $row['telp']; ?>" maxlength="15" required/>
                        </div>
                        <div class="form-group">
                          <label>Foto</label>
                          <div class="thumb"><img id="output<?= $no; ?>" style="max-height: 100px;" src="../../user/images/<?= $row['image']; ?>"></div>
                          <input type="file" name="image" accept="image/*" onchange="readURL<?= $no; ?>(event)" class="form-control">
                          <input name="x" type="hidden" id="x" value="<?php echo $row['image']; ?>">
                        </div>
                      </div>
                      <!-- footer modal -->
                      <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <input type="submit" name="edit" class="btn btn-primary" value="Submit">
                      </form>
                      </div>
                    </div>
                     </div>
                  </div>
                 <script type="text/javascript">
                   var readURL<?= $no; ?>= function(event) {
                        var input = event.target;

                        var reader = new FileReader();
                        reader.onload = function(){
                          var dataURL = reader.result;
                          var output = document.getElementById('output<?= $no; ?>');
                          output.src = dataURL;
                        };
                        reader.readAsDataURL(input.files[0]);
                      };
                  </script>

                  <!-- Modal Hapus -->
                  <div id="hapus<?= $no; ?>" class="modal fade" role="dialog">
                     <div class="modal-dialog">
                    <!-- konten modal-->
                    <div class="modal-content">
                      <!-- heading modal -->
                      <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title"><span class="fa fa-trash"></span> Hapus</h4>
                      </div>
                      <form action="masyarakat" method="POST">
                      <!-- body modal -->
                      <div class="modal-body">
                        <input type="hidden" name="nik" value="<?= $row['nik']; ?>">
                        <label>Option</label>
                        <div class="form-group">
                          <input type="radio" name="option" value="login" checked> Hapus Login
                        </div>
                        <div class="form-group">
                          <input type="radio" name="option" value="data"> Hapus Semua Data
                        </div>
                      </div>
                      <!-- footer modal -->
                      <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <input type="submit" name="hapus" class="btn btn-primary" value="Submit">
                      </form>
                      </div>
                    </div>
                     </div>
                  </div>

                <?php $no++;  } ?>
            <?php }else{ ?>
              <tr>
                <td colspan="6"><b>Data Tidak Tersedia.</b></td>
              </tr>
            <?php } ?>
            </tbody>
          </table>
          <div class="pull-right">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tambah"><span class="fa fa-plus"></span> Tambah</button>
          </div>
          <small class="text-danger">*Password Default : masyarakat</small>
        </div>

        <?php if($c > 0){ ?>
<!-- Pagination -->
  <ul class="pagination">
    <!-- LINK FIRST AND PREV -->
    <?php
    if($page == 1){ // Jika page adalah page ke 1, maka disable link PREV
    ?>
      <li class="disabled"><a href="#">First</a></li>
      <li class="disabled"><a href="#">&laquo;</a></li>
    <?php
    }else{ // Jika page bukan page ke 1
      $link_prev = ($page > 1)? $page - 1 : 1;
    ?>
      <li><a href="javascript:void(0);" onclick="Pagination(1)">First</a></li>
      <li><a href="javascript:void(0);" onclick="Pagination(<?php echo $link_prev; ?>)">&laquo;</a></li>
    <?php
    }
    ?>
    
    <!-- LINK NUMBER -->
    <?php
    $jumlah_page = ceil($get_jumlah['jumlah'] / $limit); // Hitung jumlah halamannya
    $jumlah_number = 3; // Tentukan jumlah link number sebelum dan sesudah page yang aktif
    $start_number = ($page > $jumlah_number)? $page - $jumlah_number : 1; // Untuk awal link number
    $end_number = ($page < ($jumlah_page - $jumlah_number))? $page + $jumlah_number : $jumlah_page; // Untuk akhir link number
    
    for($i = $start_number; $i <= $end_number; $i++){
      $link_active = ($page == $i)? ' class="active"' : '';
    ?>
      <li<?php echo $link_active; ?>><a href="javascript:void(0);" onclick="Pagination(<?php echo "$i"; ?>)"><?php echo $i; ?></a></li>
    <?php
    }
    ?>
    
    <!-- LINK NEXT AND LAST -->
    <?php
    // Jika page sama dengan jumlah page, maka disable link NEXT nya
    // Artinya page tersebut adalah page terakhir 
    if($page == $jumlah_page){ // Jika page terakhir
    ?>
      <li class="disabled"><a href="#">&raquo;</a></li>
      <li class="disabled"><a href="#">Last</a></li>
    <?php
    }else{ // Jika Bukan page terakhir
      $link_next = ($page < $jumlah_page)? $page + 1 : $jumlah_page;
    ?>
      <li><a href="javascript:void(0);" onclick="Pagination(<?php echo $link_next; ?>)">&raquo;</a></li>
      <li><a href="javascript:void(0);" onclick="Pagination(<?php echo $jumlah_page; ?>)">Last</a></li>
    <?php
    }
    ?>
  </ul>
<?php } ?>

  <?php } ?>

  <!-- Modal Tambah masyarakat -->
<div id="tambah" class="modal fade" role="dialog">
   <div class="modal-dialog">
  <!-- konten modal-->
  <div class="modal-content">
    <!-- heading modal -->
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal">&times;</button>
      <h4 class="modal-title"><span class="fa fa-plus"></span> Tambah</h4>
    </div>
    <!-- body modal -->
    <div class="modal-body">
      <form action="masyarakat" method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label>NIK</label>
          <input type="number" name="nik" id="nk" class="form-control" maxlength="16" placeholder="NIK.." required/>
          <div id="pesan"></div>
        </div>
        <div class="form-group">
          <label>Nama</label>
          <input type="text" name="nama" class="form-control" maxlength="35" placeholder="Nama.." required/>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" id="mailm" class="form-control" maxlength="25" placeholder="Email.." required/>
          <div id="mailmessagee"></div>
        </div>
        <div class="form-group">
          <label>Telp</label>
          <input type="number" name="telp" class="form-control" maxlength="13" placeholder="Telp.." required/>
        </div>
        
          <label>Foto</label>
          <div class="thumb"><img id="output" style="max-height: 100px;" src="images/avatar_default.jpg"></div>
          <input type="file" name="image" accept="image/*" onchange="readURL(event)" class="form-control">
        
    </div>
    <!-- footer modal -->
    <div class="modal-footer">
      <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
      <input type="submit" name="tambah" id="btnm" value="Submit" class="btn btn-primary">
    </form>
    </div>
  </div>
   </div>
</div>
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap-filestyle.min.js"></script>
<script>
$("#preview_gambar").filestyle();

$('#mail').keyup(function(){
        var email = $(this).val();

        $.ajax({
          type  : 'POST',
          url   : '../../login/mailp.php',
          data  : {email: email},
          success : function(data){
             if(data > 0){
              $('#mailmessage').html('<br><div class="alert alert-danger">Email Sudah Digunakan</div>');
               document.getElementById("btntbp").disabled = true;
             }else{
                $('#mailmessage').html('');
               document.getElementById("btntbp").disabled = false;
             }
          }
        })

      })

$('#mailm').keyup(function(){
        var email = $(this).val();

        $.ajax({
          type  : 'POST',
          url   : '../../login/mail.php',
          data  : {email: email},
          success : function(data){
             if(data > 0){
              $('#mailmessagee').html('<br><div class="alert alert-danger">Email Sudah Digunakan</div>');
               document.getElementById("btnm").disabled = true;
             }else{
                $('#mailmessagee').html('');
               document.getElementById("btnm").disabled = false;
             }
          }
        })

      })

$('#nk').keyup(function(){
        var nik = $(this).val();

        $.ajax({
          type  : 'POST',
          url   : '../../login/cek.php',
          data  : 'nk='+nik,
          success : function(data){
             if(data > 0){
              $('#pesan').html('<br><div class="alert alert-danger">NIK Sudah Digunakan</div>');
               document.getElementById("btnm").disabled = true;
             }else{
                $('#pesan').html('');
               document.getElementById("btnm").disabled = false;
             }
          }
        })

      })

var readURL= function(event) {
    var input = event.target;

    var reader = new FileReader();
    reader.onload = function(){
      var dataURL = reader.result;
      var output = document.getElementById('output');
      output.src = dataURL;
    };
    reader.readAsDataURL(input.files[0]);
  };

</script>