<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
  $namefield		= cegahInject($_POST["namefield"]);
  $status	 		= cegahInject($_POST["status"]);
  $urut				= cegahInject($_POST["urut"]);
  $sql="UPDATE tb_detemplate set name_field='".$namefield."',status='".$status."', urut='".$urut."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());
?>
