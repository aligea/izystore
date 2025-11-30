<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $nama	 			= cegahInject($_POST["nama"]);
  $status	 		= cegahInject($_POST["status"]);
  $description		= cegahInject(urldecode($_POST["description"]));

  $sql="INSERT INTO tb_kurir(nama,status,keterangan) VALUES('$nama','$status', '$description')"; 
  $qry = mysql_query($sql) or die(mysql_error());
?>
