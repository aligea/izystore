<?php
session_start();

  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
include "../Connections/dbconn.php";
include "../class/module.php";
require_once("../class/json.php");


$email  		= $_POST['username'];
$session 		= session_id();
$bank			= $_POST['namaBank'];
$kurir			= $_POST['kurir'];
$disc			= $_POST['discount'];
$totalbayar		= $_POST['totalbayar'];
$totaldisc		= $_POST['totaldisc'];
$kota			= $_POST['kota'];
$alamat			= $_POST['alamat'];
$voucher		= $_POST['voucher'];
$nama			= $_POST['nama'];
$kodepos		= $_POST['kodepos'];
$telepon		= $_POST['telepon'];


$sql = "select * from tb_headcarts where session ='".$session."'";
$qry = mysql_query($sql);
$jlh = mysql_num_rows($qry);

if($jlh > 0){
$sqlheadcarts = "update tb_headcarts set email ='".$email."', session='".$session."', bank ='".$bank."', disc='".$disc."', kulir='".$kurir."', totalbayar='".$totalbayar."', totaldisc='".$totaldisc."', kota='".$kota."', alamat='".$alamat."', voucher='".$voucher."', atas_nama='" . $nama . "', kodepos='" . $kodepos . "', telepon='" . $telepon . "' where session ='$session'";
}else{
$sqlheadcarts = "insert into tb_headcarts (email,session,bank,kulir,disc,totalbayar,totaldisc,kota,alamat, voucher, atas_nama, kodepos, telepon) values ('".$email."','".$session."','".$bank."','".$kurir."','".$disc."','".$totalbayar."','".$totaldisc."','".$kota."','".$alamat."','".$voucher."', '" . $nama . "', '" . $kodepos . "', '" . $telepon . "')";
}
$qryheadcarts = mysql_query($sqlheadcarts);
?>
