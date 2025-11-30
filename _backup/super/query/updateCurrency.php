<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id	 			= cegahInject($_POST["id"]);
  $nama	 			= cegahInject($_POST["nama"]);
  $status	 		= cegahInject($_POST["status"]);
  $symbol			= cegahInject($_POST["symbol"]);

  $sql="update tb_currency set nama='".$nama."', status='".$status."', symbol='".$symbol."' where id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());
?>
