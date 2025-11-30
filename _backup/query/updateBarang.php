<?php
session_start();
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
require_once("../Connections/dbconn.php");
require_once("../class/json.php");
require_once("../class/module.php");
//require_once("../class/module.php");

$id				= intval(cegah_inject($_POST['productID']));
$qty		 	= intval(cegah_inject($_POST["qty"]));
$sessionuser 	= session_id();


// select dulu produk dan session (hitung qty)
$sql1="SELECT B.name as judul, B.simple, B.spesial, A.product_id, count(A.product_id) as jlhProduk, (case when B.spesial <= 0 then (count(A.product_id) * A.product_price) else (count(A.product_id) * B.spesial) end) as subtotal, count(A.product_id) * B.berat as berat, (case when B.spesial <= 0 then A.product_price else B.spesial end) as harga from tb_carts A inner join tb_products B on A.product_id = B.id where basketsession = '$sessionuser' AND product_id='$id' group by A.product_id";

//$sql1 = "SELECT B.name as judul, B.simple, A.product_id, count(A.product_id) as jlhProduk, count(A.product_id) * A.product_price as subtotal, count(A.product_id) * B.berat as berat, A.product_price as harga from tb_carts A inner join tb_products B on A.product_id = B.id where basketsession = '$sessionuser' AND product_id='$id' group by A.product_id";
$qry1=mysql_query($sql1);
$row1=mysql_fetch_array($qry1);
$harga = $row1['harga'];

if(is_int($id) && is_int($qty) && $id > 0 && $qty >0){
// hapus semua session dan produk
$sql2="DELETE FROM tb_carts where basketsession='$sessionuser' AND product_id='$id'";
$qry2=mysql_query($sql2);

// insert ulang
for($i=1; $i<=$qty; $i++){
$sql3="INSERT INTO tb_carts(product_id, basketsession, product_price) VALUES  ('".$id."', '".$sessionuser."', '".$harga."')";
$Result1 = mysql_query($sql3) or die(mysql_error());
}


// Hitung jumlah invoice 
$sql4 = "SELECT B.name as judul, B.simple, A.product_id, count(A.product_id) as jlhProduk, count(A.product_id) * A.product_price as subtotal, count(A.product_id) * B.berat as berat, A.product_price as harga from tb_carts A inner join tb_products B on A.product_id = B.id where basketsession = '$sessionuser' group by A.product_id";
$qry4=mysql_query($sql4);
$totalcarts=0;
$totalberat=0;
while($row4=mysql_fetch_array($qry4)){
$totalcarts+=$row4['subtotal'];
$totalberat+=$row4['berat'];
}


$sql5 = "SELECT B.name as judul, count(A.product_id) * B.berat as berat, count(A.product_id) * A.product_price as subtotal from tb_carts A inner join tb_products B on A.product_id = B.id where basketsession = '$sessionuser' AND product_id='$id' group by A.product_id";
$qry5=mysql_query($sql5);
$row5=mysql_fetch_array($qry5);
$status=1;
}else{
$status=0;
}

$disc = $_POST['disc'];
$totaldisc= ($totalcarts*$disc/100);
$totalbayar = ($totalcarts-$totaldisc);


//Hitung jumlah barang pada cart
$sqljlh= "select count(id)as jlh from tb_carts where basketsession='".session_id()."'";
$qryjlh=mysql_query($sqljlh);
$rowjlh=mysql_fetch_array($qryjlh);
$total = $rowjlh['jlh'];


unset($dataJson);
$dataJson = array();
$json = new Json();
$dataJson['nama']=substr($row1['name'],0,9)."..";
$dataJson['status']=$status;
$dataJson['qty']=$jlhproduk;
$dataJson['berat']=$row5['berat'];
$dataJson['harga']=$row1['price'];
$dataJson['subtotal']=$row5["subtotal"];
$dataJson['totalberat']=$totalberat;
$dataJson['totalcarts']=$totalcarts;
$dataJson['totaldisc']=$totaldisc;
$dataJson['totalbayar']=$totalbayar;
$dataJson['jlh']=$total;

echo $json->encode($dataJson);
die();

?>