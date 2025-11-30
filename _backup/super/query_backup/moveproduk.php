<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  $id	  		= $_GET["id"];
  $p			= $_GET["p"];
  $path			= $_GET["path"];
  
  $insertSQL = "UPDATE tb_categories SET parent_id='".$_GET['selcat']."' WHERE id='".$_GET['id']."'";
  $Result1 = mysql_query($insertSQL) or die(mysql_error());

?>