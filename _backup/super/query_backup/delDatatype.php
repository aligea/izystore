<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id	  		= $_GET["id"];
  $p			= $_GET["p"];
  $path			= $_GET["path"];
  $idurl		= $_GET["idurl"];

$sql="DELETE FROM tb_".$p." WHERE id='".$id."'";
$qry = mysql_query($sql) or die(mysql_error());

redirect("../?mod=view".$p."&id=$idurl&path=$path");
  
?>
