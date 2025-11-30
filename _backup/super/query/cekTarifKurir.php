<?php
	include("../koneksi/koneksi.php");
	
	$sql = "SELECT * FROM tb_tarif WHERE idKurir = " . $_POST["idKurir"];
	$res = mysql_query($sql);
	echo(mysql_num_rows($res));
?>