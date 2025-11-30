<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $namabox 			= cegahInject($_POST["namabox"]);
  $scriptfile 		= cegahInject($_POST["scriptfile"]);
  $namamodule 		= cegahInject($_POST["namamodule"]);
  $posisi 			= cegahInject($_POST["posisi"]);
  $status 			= cegahInject($_POST["status"]);
  $namafile 		= cegahInject($_POST["namafile"]);

  $sql="INSERT INTO tb_layout(name,module,posisi,image,status,scriptfile) VALUES('$namabox','$namamodule', '$posisi', '$namafile','$status','$scriptfile')"; 
  $qry = mysql_query($sql) or die(mysql_error());
?>
