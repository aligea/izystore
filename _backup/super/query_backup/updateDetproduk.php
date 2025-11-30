<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
  $idproduk			= cegahInject($_POST["idproduk"]);
  $namalabel		= cegahInject($_POST["namalabel"]);
  $namafield		= cegahInject($_POST["namafield"]);
  $type				= cegahInject($_POST["type"]);
  $value			= cegahInject($_POST["value"]);
  $indexkey			= cegahInject($_POST["indexkey"]);
  $autoincrement	= cegahInject($_POST["autoincrement"]);
  $primarykey		= cegahInject($_POST["primarykey"]);

  $sql="UPDATE tb_detproduk SET namalabel='".$namalabel."', namafield='".$namafield."', type='".$type."', value='".$value."', indexkey='".$indexkey."', autoincrement='".$autoincrement."', primarykey='".$primarykey."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
?>
