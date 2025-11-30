<?php
session_start();
require_once("../Connections/dbconn.php");
require_once("../class/module.php");

/* cth :
color_product[1]	WHITE
color_product[3]	WHITE
delivery	9
grandtotal_cart	580000
id_product[1]	1
id_product[3]	3
location	7
price_product[1]	60000
price_product[3]	10000
qty_product[1]	2
qty_product[3]	1
shipping	Kpd. Ali Bangun Gea, Alamat : jln.Besar Tembung Gg.Pendidikan no.9 Tembung
shippingfee_cart	300000
shippingfee_value	300000
size_product[1]	S
size_product[3]	S
subtotal_cart	130000
telepon	0856020716
totalshippingfee_cart	450000
totalweight_cart	1.5
totalweight_product[1]	1
totalweight_product[3]	0.5
weight_product[1]	0.5
weight_product[3]	0.5
*/

//-- deklarasi variabel umum/get/post
$headcart = $_POST;
$detailcart = array();
$subtotal = 0;
$grandtotal = 0;
$totalweight_cart = 0;


//-- ambil data customer
$username = $_SESSION['login_customer']['username'];
$sql = "SELECT * FROM tb_customer WHERE username = '$username' ";
$qry = mysql_query($sql) or die(mysql_error());
$row_customer = mysql_fetch_array($qry);
mysql_free_result($qry);


//-- setel data detail cart - produk
foreach ($_POST['id_product'] as $key => $value) {
	$sql = "SELECT A.id, A.name as product_name, C.name as cat_name, A.berat, A.price, A.images
		FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id INNER JOIN tb_catproducts C ON B.category_id = C.id
		WHERE B.product_id = '$value'
	";
	$qry = mysql_query($sql) or die(mysql_error());
	$row_product = mysql_fetch_array($qry);
	mysql_free_result($qry);

	$detailcart[$key]['product_id'] = $value;
	$detailcart[$key]['product_name'] = $row_product['product_name'];
	$detailcart[$key]['cat_name'] = $row_product['cat_name'];
	$detailcart[$key]['color'] = cegahInject($_POST['color_product'][$key]);
	$detailcart[$key]['size'] = cegahInject($_POST['size_product'][$key]);
	$detailcart[$key]['weight'] = $row_product['berat'];
	$detailcart[$key]['price'] = cegahInject($_POST['price_product'][$key]);
	$detailcart[$key]['qty'] = cegahInject($_POST['qty_product'][$key]);
	$detailcart[$key]['total_price'] = $detailcart[$key]['qty'] * $detailcart[$key]['price'];
	$detailcart[$key]['total_weight'] = $detailcart[$key]['qty'] * $detailcart[$key]['weight'];
	$detailcart[$key]['images'] = str_replace('../', "", $row_product['images']);



	$subtotal += $detailcart[$key]['total_price'];
	$totalweight_cart += $detailcart[$key]['total_weight']; 
}

//-- ambil data tarif pengiriman barang
$sql = "SELECT A.*, B.nama as kurir
FROM tb_tarif A INNER JOIN tb_kurir B ON A.idKurir = B.id
WHERE A.id = '$location'
";
$qry = mysql_query($sql) or die(mysql_error());
$row_tarifkurir = mysql_fetch_array($qry);
mysql_free_result($qry);


//-- setel data headcart, penyesuaian
$headcart['location_name'] = $row['daerah'].', '.$row['provinsi'];
$headcart['delivery_name'] = $row_tarifkurir['kurir'];


//-- simpan ke dalam session saja
$_SESSION[session_id()]['headcart'] = $headcart;
$_SESSION[session_id()]['detailcart'] = $detailcart;

echo session_id();
?>