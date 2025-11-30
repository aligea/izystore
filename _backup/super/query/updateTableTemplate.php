<?php
	include("../koneksi/koneksi.php");
	
	$id = $_POST["id"];
	$field = $_POST["field"];
	$urut = $_POST["urut"];
	$sql = "UPDATE tb_detemplate SET name_field = '" . $field . "', urut = '" . $urut . "' WHERE id = " . $id;
	mysql_query($sql);
	echo($sql);
?>