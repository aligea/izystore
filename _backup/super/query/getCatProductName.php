<?php
	include("../koneksi/koneksi.php");
	
	$sql = "SELECT * FROM tb_catproducts WHERE id = " . $_POST["id"];
	$res = mysql_query($sql);
	$ds = mysql_fetch_array($res);
	echo($ds["name"]);
?>