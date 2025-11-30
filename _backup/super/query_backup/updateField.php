<?php
	require_once("../koneksi/koneksi.php");
  	require_once("../class/module.php");
	
	$sql = "UPDATE tb_detemplate SET name_field='" . $_POST["name_field"] . "', urut='" . $_POST["urut"] . "' WHERE id='" . $_POST["id"] . "'";
	mysql_query($sql);
	echo($sql);
?>