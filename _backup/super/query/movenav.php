<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  $idnav	  	= cegahInject($_POST["idnav"]);
  $selpages		= cegahInject($_POST["selpages"]);
  $path			= cegahInject($_POST["path"]);
  
  $updateSQL = "UPDATE tb_menu_top SET parent_id='".$selpages."' WHERE id='".$idnav."'";
  $Result1 = mysql_query($updateSQL) or die(mysql_error());


?>