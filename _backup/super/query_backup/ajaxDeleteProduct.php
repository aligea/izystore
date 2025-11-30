<?php
	include("../koneksi/koneksi.php");
	
	mysql_query("DELETE FROM tb_products WHERE id = " . $_POST["id"]);
	mysql_query("DELETE FROM tb_products_catproducts WHERE product_id = " . $_POST["id"]);
?>