<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
	$id	  		= cegahInject($_POST["id"]);
	$idgroup	= cegahInject($_POST["idgroup"]);
	$hasilmenu	= cegahInject($_POST["hasilmenu"]);

	$sqlstatus="update tb_menu set idgroup='$idgroup', namamenu='$hasilmenu' where id='".$id."'";
	$qrystatus=mysql_query($sqlstatus);
	echo $sqlstatus;
?>
