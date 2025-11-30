<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id		 		= cegahInject($_POST["id"]);
  $simple	 		= cegahInject($_POST["simple"]);
  $description 		= urldecode($_POST["description"]);
  $judul	 		= cegahInject($_POST["judul"]);
  $status	 		= cegahInject($_POST["status"]);
  $image1	 		= cegahInject($_POST["image1"]);
  $inputDate 		= yyyymmdd($_POST['inputDate']);
  $ori		 		= cegahInject($_POST['ori']);
  $tag				= cegahInject($_POST['tag']);
  $title			= cegahInject($_POST['title']);
  $keyword			= cegahInject($_POST['keyword']);
  $metadesc			= cegahInject($_POST['metadesc']);

  $updateSQL = "UPDATE tb_content SET name='".$judul."',simple='".$simple."',description='".$description."',tanggal='".$inputDate."',images='".$image1."',status='".$status."', images_large ='".$ori."', tag = '" . $tag . "', title='" . $title . "', keyword='" . $keyword . "', metadesc='" . $metadesc . "' WHERE id='".$id."'"; 
 $Result1 = mysql_query($updateSQL) or die(mysql_error());
?>
