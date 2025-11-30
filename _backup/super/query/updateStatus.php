<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id			= cegahInject($_POST["id"]);
  $namastatus 		= cegahInject($_POST["namastatus"]);

  $sql="UPDATE tb_status SET namastatus='".$namastatus."'WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
?>
