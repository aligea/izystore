<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id			= cegahInject($_POST["id"]);
  $kodelayout	= cegahInject($_POST["kodelayout"]);
  $namalayout	= cegahInject($_POST["namalayout"]);
  $widthsize	= cegahInject($_POST["widthsize"]);
  $hightsize= cegahInject($_POST["hightsize"]);

  $sql="UPDATE tb_imgsize SET kodelayout='".$kodelayout."', namalayout='".$namalayout."', widthsize='".$widthsize."', hightsize='".$hightsize."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
?>
