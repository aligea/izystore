<?php
	include("../koneksi/koneksi.php");
	include("../class/module.php");
	
	$sql = "UPDATE tb_option SET warna = '" . cegahInject($_POST["warna"]) . "' WHERE id = " . cegahInject($_POST["idOption"]);
	mysql_query($sql);
	echo($sql);
?>