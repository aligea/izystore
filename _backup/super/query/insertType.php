<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $kategori 		= cegahInject($_POST["kategori"]);
  $type		 		= cegahInject($_POST["type"]);
  $jenis	 		= cegahInject($_POST["jenis"]);
  $namafile	 		= cegahInject($_POST["namafile"]);
  $color 			= cegahInject($_POST["color"]);
  $proid 			= cegahInject($_POST["proid"]);


  $sql="INSERT INTO tb_type(proid,kategori,type,jenis,namafile,color) VALUES('$proid','$kategori','$type','$jenis', '$namafile', '$color')"; 
  $qry = mysql_query($sql) or die(mysql_error());
 
  
?>
