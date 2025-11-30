<?php if(!$_POST) exit('No direct script access allowed');?>
<?php
session_start();
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
require_once("../Connections/dbconn.php");
require_once("../class/module.php");

cek_login_customer();

//-- deklarasi variabel umum/get/post
$username = $_SESSION['customer']['username'];
$nama = cegahInject($_POST['nama']);
$alamat = cegahInject($_POST['alamat']);
$kodepos = cegahInject($_POST['kodepos']);
$kota = cegahInject($_POST['kota']);
$password = cegahInject($_POST['password']);
$phone = $telpon = cegahInject($_POST['phone']);


$sql = "UPDATE tb_customer SET
nama = '$nama',
alamat = '$alamat',
kodepos = '$kodepos',
kota = '$kota',
password = '$password',
telpon = '$telpon'
WHERE username = '$username'
";
$qry = mysql_query($sql) or die(mysql_error());
echo 'berhasil';
?>
