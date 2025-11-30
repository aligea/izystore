<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
include "../Connections/dbconn.php";
include "../class/module.php";
require_once("../class/json.php");

$voucher	= $_POST['voucher'];
$tanggal	= date("Y-m-d");
$subtotal	= $_POST['subtotal'];

$sql = "select disc, tanggal_dari, tanggal_sampai, kode from tb_voucher where kode='".$voucher."' and tanggal_dari <='".$tanggal."' and tanggal_sampai >= '".$tanggal."' and status ='1'";
$qry = mysql_query($sql);
$row = mysql_fetch_array($qry);

if($row!=""){
$status = "berhasil";
}else {
$status = "gagal";
}

$totaldisc = ($subtotal*$row['disc']/100);
$totalbayar = ($subtotal-$totaldisc);
$dataJson = array();
$json = new Json();
$dataJson['totalcarts']=$totalcarts;
$dataJson['voucher']=$row['kode'];
$dataJson['diskon']='Discount ('.$row['disc'].'%)';
$dataJson['totaldiskon']=rupiah($totaldisc);
$dataJson['ttldisc']=$totaldisc;
$dataJson['totalbayar']=rupiah($totalbayar);
$dataJson['ttlbayar']=$totalbayar;
$dataJson['discount']=$row['disc'];
$dataJson['kode']=$row['kode'];
$dataJson['status']=$status;

echo $json->encode($dataJson);
die();

?>

XBMD-ZLKN-E3ZJ-IZH