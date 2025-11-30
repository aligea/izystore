<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id	  		= $_GET["id"];
$sql="DELETE FROM tb_template WHERE id='".$id."'";
$qry = mysql_query($sql) or die(mysql_error());

$sql="DELETE FROM tb_detemplate WHERE id_temp='".$id."'";
$qry = mysql_query($sql) or die(mysql_error());

redirect("../?mod=viewtemplate&id=$id");
?>
