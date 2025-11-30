<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
 // $idproduk		= cegahInject($_POST["idproduk"]);
  $tglmulai		= cegahInject($_POST["tglmulai"]);
  $deskripsi	= cegahInject(urldecode($_POST["deskripsi"]));
  $solusi		= cegahInject($_POST["solusi"]);
  $pic			= cegahInject($_POST["pic"]);
  $note			= cegahInject($_POST["note"]);


  $sql="UPDATE tb_case SET deskripsi='".$deskripsi."', solusi='".$solusi."', pic='".$pic."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
?>
