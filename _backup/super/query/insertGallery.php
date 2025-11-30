<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $nama 		= cegahInject($_POST["nama"]);
  $zoom1 		= cegahInject($_POST["zoom1"]);
  $resize 		= cegahInject($_POST["resize"]);
  $urut 		= cegahInject($_POST["urut"]);
  $images 		= cegahInject($_POST["images"]);
  $keterangan	= cegahInject($_POST["keterangan"]);
  $tanggal		= cegahInject(date('Y-m-d'));


  $sql="INSERT INTO tb_gallery(name,images,images_large,tanggal) VALUES('".$nama."', '".$images."', '" . $images . "', '".$tanggal."')"; 
  $qry = mysql_query($sql) or die(mysql_error());
  $sql2 = "INSERT INTO tb_gallery_catgallery(category_id, gallery_id) VALUES('" . $_POST["parent_id"] . "', (SELECT MAX(id) FROM tb_gallery))";
  mysql_query($sql2);
  
?>
