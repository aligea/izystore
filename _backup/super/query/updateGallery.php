<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id	 		= cegahInject($_POST["id"]);
  $nama 		= cegahInject($_POST["nama"]);
  $zoom1 		= cegahInject($_POST["zoom1"]);
  $resize 		= cegahInject($_POST["resize"]);
  $urut 		= cegahInject($_POST["urut"]);
  $images 		= cegahInject($_POST["images"]);
  $keterangan	= cegahInject($_POST["keterangan"]);
  $tanggal		= cegahInject(date('Y-m-d'));
  $sold		= cegahInject($_POST["sold"]);


 	if($_POST["tipe"] == "parent")
  		$sql = "UPDATE tb_catgallery SET name = '" . $nama . "', keterangan='".$keterangan."', images = '" . $images . "', sold = '" . $sold . "' WHERE id = " . $id;
	else
		$sql = "UPDATE tb_gallery SET name = '" . $nama . "', images = '" . $images . "', keterangan='".$keterangan."', images_large = '" . $images . "' WHERE id = " . $id;
	
  $qry = mysql_query($sql) or die(mysql_error());
?>
