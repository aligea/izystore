<?php
session_start();
$sessionuser = session_id();
$sqlcart="SELECT D.name as cat_name, B.tag, B.atribut, B.images, B.name as judul, B.simple, B.spesial, A.product_id, count(A.product_id) as jlhProduk, (case when B.spesial <= 0 then (count(A.product_id) * A.product_price) else (count(A.product_id) * B.spesial) end) as subtotal, B.berat , (case when B.spesial <= 0 then A.product_price else B.spesial end) as harga 
FROM tb_carts A INNER JOIN tb_products B ON A.product_id = B.id INNER JOIN tb_products_catproducts C ON B.id = C.product_id INNER JOIN tb_catproducts D ON C.category_id = D.id
WHERE A.basketsession = '$sessionuser' GROUP BY A.product_id
";

$datacart = izy::getAll($sqlcart);
$jlh = count($datacart);

$totalcarts = 0;
$totalberat = 0;
$cart = array();
foreach ($datacart as $rowcart) {
	$cart[$rowcart['product_id']]['jlhProduk'] = $rowcart["jlhProduk"];
	$cart[$rowcart['product_id']]['berat'] =  $rowcart["berat"];
	$cart[$rowcart['product_id']]['subtotal'] = ($rowcart["subtotal"]);
	$cart[$rowcart['product_id']]['harga'] =  ($rowcart["harga"]);
	$cart[$rowcart['product_id']]['spesial'] =  ($rowcart["spesial"]);
	$cart[$rowcart['product_id']]['id'] =  $rowcart["product_id"];
	
	$cart[$rowcart['product_id']]['judul'] =  $rowcart["judul"];
	$cart[$rowcart['product_id']]['simple'] =  $rowcart["simple"];
	$cart[$rowcart['product_id']]['cat_name'] =  $rowcart["cat_name"];

	//-- sebagai pilihan warna
	$cart[$rowcart['product_id']]['color'] = explode(';', $rowcart["atribut"]);
	
	//-- sebagai pilihan size
	$cart[$rowcart['product_id']]['size'] = explode(';', $rowcart["tag"]);

	if($rowcart['images'] != ""){
		$images = str_replace('../', '', $rowcart['images']);
		$cart[$rowcart['product_id']]['images'] =  ganti_kata(array("../"),"",$rowcart["images"]);
	}else{
		$cart[$rowcart['product_id']]['images'] =  "images/no_images.jpg";
	}

	
	$totalcarts+=$rowcart["subtotal"];
	$totalberat+=$rowcart["berat"];
}
unset($datacart);

//-- penyesuaian, sebaiknya cart jangan di masukkan ke database. cukup di simpan sebagai variabel $_SESSION saja - ali
$_SESSION[session_id()]['carts'] = $cart;

$s	= "SELECT id FROM tb_carts WHERE basketsession = '" . $sessionuser . "'";
$rows = izy::getAll($s);
$jlhitem = count($rows);
unset($rows);

$smarty->assign("jlh", $jlhitem);
$smarty->assign("diskon", $diskon);
$smarty->assign("kurir", $kurir);
$smarty->assign("totalcarts", ($totalcarts));
$smarty->assign("ttlcarts", $totalcarts);
$smarty->assign("subtotal",$totalcarts);
$smarty->assign("totalberat", ($totalberat));
$smarty->assign("cart", $cart);

?>