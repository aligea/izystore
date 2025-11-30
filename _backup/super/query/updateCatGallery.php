<?php
	include("../koneksi/koneksi.php");
	
	$sql = "UPDATE tb_catgallery SET name = '" . $_POST["namaCat"] . "', name = '" . $_POST["namaCat"] . "' WHERE id = " . $_POST["id"];
	mysql_query($sql);
?>