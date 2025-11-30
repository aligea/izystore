<?php
	include("../../koneksi/koneksi.php");
	include("../../class/module.php");
	
	$idParent = $_POST["idAyah"];
	$file = $_FILES["image"];
	$namaProduk = $_POST["namaProduk"];
	$simpleProduk = $_POST["simpleProduk"];
	$hargaProduk = $_POST["hargaProduk"];
	$tanggal = date("Y-m-d");
	//$imageDir	= "../../images/gallery/";
	
	if($file["name"] == "")
		exit;
	//echo("<h3>" . $idParent . "</h3>");
	
	// 1. Defenisikan yang kita butuhkan
	$file_dest		= "../../../images/products/small/";
	$file_dest_save	= "../images/products/small/";
	// end 1. ---------------------------
	
	// 2. Upload filenya terlebih dahulu
	echo($file["tmp_name"] . "<br>" . $file_dest . $file["name"]);
	move_uploaded_file($file["tmp_name"], $file_dest . $file["name"]);
	// end 2. --------------------------
	
	// 3. Simpan ke database
	$sql = "INSERT INTO tb_products(name, tanggal, images, images_large, simple, price) VALUES('" . $namaProduk . "', '" . $tanggal . "', '" . $file_dest_save . $file["name"] . "', '" . $file_dest_save . $file["name"] . "', '" . $simpleProduk . "', '" . $hargaProduk . "')";
	mysql_query($sql);
	
	$sql2 = "INSERT INTO tb_products_catproducts(product_id, category_id) VALUES((SELECT MAX(id) FROM tb_products), '" . $idParent . "')";
	echo($sql2);
	mysql_query($sql2);
	// end 3. --------------
	
	// 4. call the finishing function
	echo("
		<script language=\"javascript\" type=\"text/javascript\">
			window.top.window.finish();
		</script> 
	");
	// end 4. -----------------------
?>
