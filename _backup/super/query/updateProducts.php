<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id		 		= cegahInject($_POST["id"]);
  $description 		= cegahInject(urldecode($_POST["description"]));
  $nama		 		= cegahInject($_POST["nama"]);
  $status	 		= cegahInject($_POST["status"]);
  $simple	 		= cegahInject($_POST["simple"]);
  $harga	 		= cegahInject($_POST["harga"]);
  $image	 		= cegahInject($_POST["image"]);
  $add1		 		= cegahInject($_POST["add1"]);
  $add2		 		= cegahInject($_POST["add2"]);
  $add3		 		= cegahInject($_POST["add3"]);
  $disc		 		= cegahInject($_POST["disc"]);
  $merek	 		= cegahInject($_POST["merek"]);
  $tanggal	 		= yyyymmdd($_POST['inputDate']);
  $special		 	= cegahInject($_POST["special"]);
  $hargaspecial		= cegahInject($_POST["hargaspecial"]);
  $newproduct		= cegahInject($_POST["newproduct"]);
  $ori				= cegahInject($_POST["ori"]);
  $tag				= cegahInject($_POST["tag"]);
  $featured			= cegahInject($_POST["featured"]);
  $terlaris			= cegahInject($_POST["terlaris"]);
  $atribut			= cegahInject($_POST["atribut"]);
  $berat = cegahInject($_REQUEST['berat']);
  

  $updateSQL = "UPDATE tb_products SET 
  name='".$nama."',
  description='".$description."',
  simple='".$simple."',
  tanggal='".$tanggal."',
  images='".$image."',
  disc='".$disc."',
  price='".$harga."',
  status='".$status."', 
  spesial='".$hargaspecial."', 
  new='".$newproduct."', 
  add1='".$add1."', 
  add2='".$add2."', 
  add3='".$add3."', 
  images_large='".$ori."', 
  merek='".$merek."', 
  tag='" . $tag . "', 
  featured='" . $featured . "', 
  terlaris='" . $terlaris . "',
  atribut = '$atribut',
  berat = '$berat' 
  
  
  WHERE id='".$id."'
  "; 
  
  $Result1 = mysql_query($updateSQL) or die(mysql_error());
?>
