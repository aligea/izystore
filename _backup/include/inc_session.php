<?php
session_start();
session_register("nama","alamat","kota","kabupaten","kecamatan","negara","session_kodepos","phone","hp","ym","namaBank");

$_SESSION['nama']		=$_POST['nama'];
$_SESSION['alamat']		=$_POST['alamat'];
$_SESSION['kota']		=$_POST['kota'];
$_SESSION['kabupaten']	=$_POST['kabupaten'];
$_SESSION['kecamatan']	=$_POST['kecamatan'];
$_SESSION['negara'] 	=$_POST['negara'];
$_SESSION['kodepos'] 	=$_POST['kodepos'];
$_SESSION['phone'] 		=$_POST['phone'];
$_SESSION['hp'] 		=$_POST['hp'];
$_SESSION['ym'] 		=$_POST['ym'];
$_SESSION['sex']		=$_POST['sex'];
$_SESSION['namaBank']	=$_POST['namaBank'];
$_SESSION['kurir']		=$_POST['kurir'];

exit;
echo $_SESSION['kurir'];
?>