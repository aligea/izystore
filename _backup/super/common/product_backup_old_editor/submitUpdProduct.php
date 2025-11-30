<?php
	include("../../koneksi/koneksi.php");
	include("../../class/module.php");
	
	$id = $_POST["id"];
	$file = $_FILES["image"];
	$namaProduk = $_POST["namaProduk"];
	$simpleProduk = $_POST["simpleProduk"];
	$hargaProduk = $_POST["hargaProduk"];
	$tanggal = date("Y-m-d");
	//$imageDir	= "../../images/gallery/";
	
	if($file["name"] == ""){
		mysql_query("UPDATE tb_products SET name = '" . $namaProduk . "', price = '" . $hargaProduk . "', simple = '" . $simpleProduk . "' WHERE id = " . $id);
		echo("
				<script language=\"javascript\" type=\"text/javascript\">
					window.top.window.finish();
				</script> 
			");
		exit;
	}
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
	//$sql = "INSERT INTO tb_products(name, tanggal, images, images_large, simple, price) VALUES('" . $namaProduk . "', '" . $tanggal . "', '" . $file_dest_save . $file["name"] . "', '" . $file_dest_save . $file["name"] . "', '" . $simpleProduk . "', '" . $hargaProduk . "')";
	$sql = "UPDATE tb_products SET name = '" . $namaProduk . "', price = '" . $hargaProduk . "', simple = '" . $simpleProduk . "', images = '" . $file_dest_save . $file["name"] . "', images_large = '" . $file_dest_save . $file["name"] . "' WHERE id = " . $id;
	mysql_query($sql);
	// end 3. --------------
	
	// 4. call the finishing function
	echo("
		<script language=\"javascript\" type=\"text/javascript\">
			window.top.window.finish();
		</script> 
	");
	// end 4. -----------------------
?>
