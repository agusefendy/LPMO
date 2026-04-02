 <link rel="stylesheet" href="css/bootstrap.min.css">
 <style type="text/css">
    .thumbnail {
      position:relative;
      overflow:hidden;
  }
   
  .caption {
      position:absolute;
      top:0;
      right:0;
      background:rgba(66, 139, 202, 0.75);
      width:100%;
      height:100%;
      padding:2%;
      display: none;
      text-align:center;
      color:#fff !important;
      z-index:2;
  }
 </style>
 <?php
 include "../login/include/config.php";
    if(isset($_GET['pid'])){
      $idp = $_GET['pid'];
    }
    $q = mysqli_query($con, "SELECT * FROM gambar WHERE idpengaduan='$idp'");
    $s = mysqli_num_rows($q);
    
    if($s > 0){
      while($l = mysqli_fetch_array($q)){
  ?>
  <div class="col-md-4">            
      <div class="thumbnail">
          <div class="caption">
              <p><br><br><br><button onclick="hapus(<?php echo $l['idgambar']; ?>)" type="button" class="btn btn-danger">Hapus</button></p>
          </div>
          <img style="max-height: 479px;" src="tmp/<?php echo $l['gambar']; ?>" alt="...">
      </div>
  </div>   
  <?php } } ?>  
<script src="js/jquery.min.js"></script>
  <script type="text/javascript">
     $( document ).ready(function() {
      $('.thumbnail').hover(
          function(){
              $(this).find('.caption').slideDown(250); //.fadeIn(250)
          },
          function(){
              $(this).find('.caption').slideUp(250); //.fadeOut(205)
          }
      ); 
  });
  </script>