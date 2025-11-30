<?php
	include("../koneksi/koneksi.php");
	
	$id = $_POST["id"];
	$ret = 0;
	
	// 1. if it has a subcategory
	$sql1 = "SELECT * FROM tb_catproducts WHERE parent_id = " . $id;
	$res1 = mysql_query($sql1);
	if(mysql_num_rows($res1) > 0)
		$ret += 1;
	// end 1. ---------------------
	
	// 2. if it has gallery inside it
	$sql2 = "SELECT * FROM tb_products_catproducts WHERE category_id = " . $id;
	$res2 = mysql_query($sql2);
	if(mysql_num_rows($res2) > 0)
		$ret += 2;
	// end 2. -----------------------
	
	echo($ret);
?>