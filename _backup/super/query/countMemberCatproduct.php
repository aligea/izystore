<?php
	include("../koneksi/koneksi.php");
	include("../class/module.php");
	
	$sql = "SELECT 
			(SELECT COUNT(*) FROM tb_catproducts WHERE parent_id = Z.id) AS 'jumlah_subcat',
			(
				SELECT COUNT(*)
				FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
				WHERE B.category_id = Z.id
			) AS 'jumlah_product'
			FROM tb_catproducts Z
			WHERE id = " . $_POST["id"];
	$res = mysql_query($sql);
	$ds = mysql_fetch_array($res);
	$subcat = $ds["jumlah_subcat"];
	$product = $ds["jumlah_product"];
	$total = $subcat + $product;
	echo($total);
?>