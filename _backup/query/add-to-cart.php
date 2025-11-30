<?php
session_start();
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
require_once("../Connections/dbconn.php");
require_once("../class/json.php");
require_once("../class/module.php");

//-- deklarasi variabel umum/get/post
$id = cegahInject($_POST['productID']);
$qty = cegahInject($_POST['qty']);
$color = cegahInject($_POST['color']);
$size = cegahInject($_POST['size']);
$sessid = $sessionuser = session_id();
$info = json_encode(array('color'=>$color, 'size'=>$size));

// Cek Harga dan nama Produk
$sql1 = "SELECT * from tb_products where id='$id'";
$qry1 = mysql_query($sql1);
$row1 = mysql_fetch_array($qry1);

// Masukkan Produk yang dibeli di Cart System
for ($i=0; $i < $qty; $i++) { 
	$sql2 = "INSERT INTO tb_carts
	(basketsession, product_id, product_price, info) 
	VALUES
	('$sessionuser', '$id', '".$row1['price']."', '$info')
	";
	$qry2 = mysql_query($sql2) or die(mysql_error());
}


// Hitung jumlah qty 
$sql3 = "SELECT A.product_id, B.name, B.price, count(A.product_id) as jlhProduk, B.price * count(A.product_id)as subtotal 
FROM `tb_carts` A inner join tb_products B ON A.product_id = B.id  
where basketsession='$sessionuser' AND product_id='$id' group by product_id";
$qry3=mysql_query($sql3);
$row3=mysql_fetch_array($qry3);
$jlhproduk=$row3['jlhProduk'];

// Hitung jumlah invoice 
$sql4 = "SELECT basketsession, product_id as id, count(id) as jlhproduk, product_price, count(id) * product_price as subtotal from tb_carts  where basketsession='$sessionuser' group by product_id";
$qry4=mysql_query($sql4);
$totalcarts=0;
while($row4=mysql_fetch_array($qry4)){
$totalcarts+=$row4['subtotal'];
}

//Hitung jumlah barang pada cart
$sqljlh= "select count(id)as jlh from tb_carts where basketsession='".session_id()."'";
$qryjlh=mysql_query($sqljlh);
$rowjlh=mysql_fetch_array($qryjlh);
$total = $rowjlh['jlh'];

unset($dataJson);
$dataJson = array();
$json = new Json();
$dataJson['id']=$row1['id'];
$dataJson['nama']=substr($row1['name'],0,9)."..";
$dataJson['qty']=$jlhproduk;
$dataJson['harga']=$row1['price'];
$dataJson['subtotal']=$row3["subtotal"];
$dataJson['totalcarts']=$totalcarts;
$dataJson['jlh']=$total;

echo $json->encode($dataJson);
die();

?>