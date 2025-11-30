<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POSTW
  $id_temp			= cegahInject($_POST["id_temp"]);
  $namefield		= cegahInject($_POST["namefield"]);
  $status			= cegahInject($_POST["status"]);
  $urut		 		= cegahInject($_POST["urut"]);
  $sql="INSERT INTO tb_detemplate(id_temp,name_field,status,urut) VALUES('$id_temp','$namefield', '$status', '$urut')"; 
  $qry = mysql_query($sql) or die(mysql_error());
?>
