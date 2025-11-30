<?php
	include("../koneksi/koneksi.php");
	include("../class/module.php");
	
	$matauang = cegahInject($_POST["matauang"]);
	$negara = cegahInject($_POST["negara"]);
	$rupiah = cegahInject($_POST["rupiah"]);
	$id = cegahInject($_POST["id"]);
	
	$sql = "UPDATE tb_kurs SET mata_uang = '" . $matauang . "', negara = '" . $negara . "', rupiah = '" . $rupiah . "' WHERE id = " . $id;
	mysql_query($sql);
	echo($sql);
?>