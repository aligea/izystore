<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id	  		= $_GET["id"];
  $p			= "module_kartu";
  $path			= $_GET['path'];
$sql="DELETE FROM tb_".$p." WHERE id='".$id."'";
$qry = mysql_query($sql) or die(mysql_error());

if (isset ($path)){
redirect("../?mod=viewseri&id=$id&path=$path");
}else{redirect("../?mod=viewseri&id=$id");
}
?>
