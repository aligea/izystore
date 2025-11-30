<?php
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
require_once("../koneksi/koneksi.php");
require_once("../class/module.php");
  
// Ambil variabel pada $_POST
  
if($_POST['action']=="updatetype"){
$id			= cegahInject($_POST["id"]);
$inputtype	= cegahInject($_POST["inputtype"]);

$sql="update tb_type set jenis='$inputtype' WHERE id='".$id."'";
$qry = mysql_query($sql) or die(mysql_error());
}else{
$id			= cegahInject($_POST["id"]);
$inputtype	= cegahInject($_POST["inputtype"]);

$sql="update tb_kategoritype set nama='$inputtype' WHERE id='".$id."'";
$qry = mysql_query($sql) or die(mysql_error());
}
?>
