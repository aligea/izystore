<?php
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
require_once("../koneksi/koneksi.php");
require_once("../class/module.php");
  
// Ambil variabel pada $_POST
$id				= $_POST["id"];
$menutab		= $_POST["menutab"];
 
$sqlmenu = "UPDATE tb_menu set tab='$menutab' WHERE id ='$id'";
mysql_query($sqlmenu);
?>
