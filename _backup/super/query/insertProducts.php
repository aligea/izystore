<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $description 		= cegahInject($_POST["description"]);
  $nama	 			= cegahInject($_POST["nama"]);
  $harga	 		= cegahInject($_POST["harga"]);
  $status	 		= cegahInject($_POST["status"]);
  $simple	 		= cegahInject($_POST["simple"]);
  $image	 		= cegahInject($_POST["image"]);
  $add1		 		= cegahInject($_POST["add1"]);
  $add2		 		= cegahInject($_POST["add2"]);
  $add3		 		= cegahInject($_POST["add3"]);
  $path		 		= cegahInject($_POST["path"]);
  $disc		 		= cegahInject($_POST["disc"]);
  $special		 	= cegahInject($_POST["special"]);
  $hargaspecial		= cegahInject($_POST["hargaspecial"]);
  $newproduct		= cegahInject($_POST["newproduct"]);
  $merek	 		= cegahInject($_POST["merek"]);
  $berat	 		= cegahInject($_POST["berat"]);
  $qty		 		= cegahInject($_POST["qty"]);
  $ori		 		= cegahInject($_POST["ori"]);
  $inputDate 		= yyyymmdd($_POST['inputDate']);
  $tag				= cegahInject($_POST["tag"]);
  $featured			= cegahInject($_POST["featured"]);
  $terlaris			= cegahInject($_POST["terlaris"]);
  $atribut			= cegahInject($_POST["atribut"]);

  $insertSQL = "INSERT INTO tb_products
  (merek,name,description,tanggal,simple,images, images_large,status,disc,price,spesial,new,add1,add2,add3, berat, qty, tag, featured, terlaris, atribut)
  VALUES
  ('".$merek."','".$nama."', '".$description."', '".$inputDate."','".$simple."','".$image."','".$ori."','".$status."','".$disc."','".$harga."','".$hargaspecial."','".$newproduct."','".$add1."','".$add2."','".$add3."','".$berat."','".$qty."', '" . $tag . "', '" . $featured . "', '" . $terlaris . "', '$atribut')";
  $Result1 = mysql_query($insertSQL) or die(mysql_error());
  echo($insertSQL);

  $insertSQL2 = "INSERT INTO tb_products_catproducts(product_id, category_id) 
  					VALUES (
							(SELECT MAX(id) FROM tb_products)
							,
							'".$path."')";
  $result2 = mysql_query($insertSQL2) or die(mysql_error()); 
?>