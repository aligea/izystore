<?php if(!$_POST) exit('No direct script access allowed');?>
<?php
session_start();
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
require_once("../Connections/dbconn.php");
require_once("../class/module.php");

$sessionuser = session_id();

//-- hapus semua isi cart
$sql4 = "DELETE FROM tb_carts WHERE basketsession = '$sessionuser'	 ";
$qry4 = mysql_query($sql4) or die(mysql_error());
echo 'berhasil';
?>