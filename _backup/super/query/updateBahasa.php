<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
  $bahasa			= cegahInject($_POST["bahasa"]);
  $status			= cegahInject($_POST["status"]);
  $namafile			= cegahInject($_POST["namafile"]);

  $sql="UPDATE tb_bahasa set nama='".$bahasa."', image='".$namafile."', status='".$status."' where id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());
?>
