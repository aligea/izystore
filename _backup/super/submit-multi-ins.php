<?php
	ob_start();
	require_once("koneksi/koneksi.php");
	require_once("class/module.php");
	
	$url_image_dir	= "../images/products/small";
	$jmlUpl = $_POST["jmlUpl"];
	$ctrUpl = 0;
	for($i=1; $i<=$jmlUpl; $i++){
		if(empty($_POST["nama" . $i])){
			continue;
		}else if($_FILES["image" . $i]["name"] == ""){
		$sql_insert	= "INSERT INTO tb_products(name, tanggal, price, spesial ) VALUES('" . $_POST["nama" . $i] . "', '" . date("Y-m-d") . "', '" . $_POST["harga" . $i] . "', '" . $_POST["spesial" . $i] . "' )";
		
		mysql_query($sql_insert);
		$sql_insert2 = "INSERT INTO tb_products_catproducts(product_id, category_id) 
  					VALUES (
							(SELECT MAX(id) FROM tb_products)
							,
							'".$_POST["kategori"]."')";
		mysql_query($sql_insert2);
		$ctrUpl++;
		}else{
		move_uploaded_file($_FILES["image" . $i]["tmp_name"], $url_image_dir . "/" . $_FILES["image" . $i]["name"]);
		$sql_insert	= "INSERT INTO tb_products(name, tanggal, price, spesial, images, images_large) VALUES('" . $_POST["nama" . $i] . "', '" . date("Y-m-d") . "', '" . $_POST["harga" . $i] . "', '" . $_POST["spesial" . $i] . "' ,'" . $url_image_dir . "/" . $_FILES["image" . $i]["name"] . "' ,'" . $url_image_dir . "/" . $_FILES["image" . $i]["name"] . "')";
		
		mysql_query($sql_insert);
		$sql_insert2 = "INSERT INTO tb_products_catproducts(product_id, category_id) 
  					VALUES (
							(SELECT MAX(id) FROM tb_products)
							,
							'".$_POST["kategori"]."')";
		mysql_query($sql_insert2);
		$ctrUpl++;
		//echo $sql_insert2;
		}
	}
	echo $sql_insert;
	echo("<h3>" . $ctrUpl . " Data telah selesai disimpan</h3>");
	echo("<input type='button' value='kembali' onclick='document.location.href=\"iframe-ins-product.php\";' />");
	ob_end_flush();
?>