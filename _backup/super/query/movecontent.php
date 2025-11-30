<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  $id	  		= cegahInject($_POST["id"]);
  $path			= cegahInject($_POST["path"]);
  
  if($path!=""){
  $updateSQL = "UPDATE tb_content_catcontent SET category_id='$path' WHERE product_id='$id'";
  $Result1 = mysql_query($updateSQL) or die(mysql_error());
  }

?>