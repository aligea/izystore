<?php
session_start();
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
require_once("../Connections/dbconn.php");
require_once("../class/json.php");
//require_once("../class/module.php");

$id	= $_POST['productID'];
$sessionuser = session_id();

// Cek Harga dan nama Produk
$sql1="select * from tb_products where id='$id'";
$qry1=mysql_query($sql1);
$row1=mysql_fetch_array($qry1);


// Hapus Produk yang dibeli di Cart System
$sql2="DELETE FROM tb_carts where product_id='$id'"; 
$qry2=mysql_query($sql2);

// Hitung jumlah invoice 
$sql4 = "SELECT basketsession, product_id, count(id) as jlhproduk, product_price, count(id) * product_price as subtotal from tb_carts  where basketsession='$sessionuser' group by product_id";
$qry4=mysql_query($sql4);
$totalcarts=0;
while($row4=mysql_fetch_array($qry4)){
$totalcarts+=$row4['subtotal'];
}

$disc = $_POST['disc'];

$totaldisc= ($totalcarts*$disc/100);
$totalbayar = ($totalcarts-$totaldisc);
$dataJson = array();
$json = new Json();
$dataJson['totalcarts']=$totalcarts;
$dataJson['totaldisc']=$totaldisc;
$dataJson['totalbayar']=$totalbayar;

echo $json->encode($dataJson);
die();
?>