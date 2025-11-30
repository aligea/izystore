<?php
	include("../koneksi/koneksi.php");
	include("../class/module.php");
	
	$matauang = cegahInject($_POST["matauang"]);
	$negara = cegahInject($_POST["negara"]);
	$rupiah = cegahInject($_POST["rupiah"]);
	
	$sql = "INSERT INTO tb_kurs(mata_uang, negara, rupiah) VALUES('" . $matauang . "', '" . $negara . "', '" . $rupiah . "')";
	mysql_query($sql);
	echo($sql);
?>