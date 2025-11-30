<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
  $namabox 			= cegahInject($_POST["namabox"]);
  $namamodule 		= cegahInject($_POST["namamodule"]);
  $posisi	 		= cegahInject($_POST["posisi"]);

  $sql="UPDATE tb_layout SET name='".$namabox."', module='".$namamodule."', posisi='".$posisi."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
  
?>
