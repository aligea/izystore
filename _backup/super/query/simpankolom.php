<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
	$id	  		= cegahInject($_POST["id"]);
	$kolom	= cegahInject($_POST["kolom"]);
	$urutan	= cegahInject($_POST["urutan"]);
	$status	= cegahInject($_POST["status"]);

	$sqlstatus="update tb_detailcsv  set kolom='$kolom',urutan = '$urutan', status = '$status' where id='$id'";
	$qrystatus=mysql_query($sqlstatus);
?>
