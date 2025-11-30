<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $nama	 			= cegahInject($_POST["nama"]);
  $status	 		= cegahInject($_POST["status"]);
  $symbol			= cegahInject($_POST["symbol"]);

  $sql="INSERT INTO tb_currency(nama,status,symbol) VALUES('$nama','$status', '$symbol')"; 
  $qry = mysql_query($sql) or die(mysql_error());
?>
