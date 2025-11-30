<?php
	require_once("../koneksi/koneksi.php");
	require_once("../class/module.php");
	
	$sql = "DELETE FROM tb_products WHERE id = " . $_POST["id"];
	//echo($sql);
	mysql_query($sql);
	
	$sql2 = "DELETE FROM tb_products_catproducts WHERE product_id = " . $_POST["id"];
	mysql_query($sql2);
?>