<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
  $title			= cegahInject($_POST["title"]);
  $banner			= cegahInject($_POST["banner"]);
  $jenis			= cegahInject($_POST["jenis"]);
  $link				= cegahInject($_POST["link"]);
  $keterangan		= cegahInject(urldecode($_POST["keterangan"]));

  $sql="UPDATE tb_banner SET banner='".$banner."',title='".$title."',link='".$link."',jenis='".$jenis."',keterangan='".$keterangan."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
?>
