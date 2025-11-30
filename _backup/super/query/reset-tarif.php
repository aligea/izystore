<?php
if(!$_POST) exit('Access denied.!');
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");

require_once("../koneksi/koneksi.php");
require_once("../class/module.php");

//-- deklarari variabel umum / get/post
$kurir_id = cegahInject($_POST['id']);

$sql = "DELETE FROM tb_tarif WHERE idKurir = '$kurir_id' ";
$qry = mysql_query($sql) or die(mysql_error());

echo 'berhasil';
?>
