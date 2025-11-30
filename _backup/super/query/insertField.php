<?php
	require_once("../koneksi/koneksi.php");
  	require_once("../class/module.php");
  
	$sql = "INSERT INTO tb_detemplate(id_temp, name_field, status, urut) VALUES('" . $_POST["id_temp"] . "', '" . $_POST["name_field"] . "', 'yes', '" . $_POST["urut"] . "')";
	mysql_query($sql);
	echo($sql);
?>