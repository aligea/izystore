<?php
$sqlspesial="SELECT
					a.name AS judul,
					a.id,
					a.images,
					a.price,
					a.spesial,
					a.tanggal,
					a.simple,
					a.description AS keterangan,
					c.id as catid,
					c.name AS kategori
					FROM
					tb_products AS a
					INNER JOIN tb_products_catproducts AS b ON a.id = b.product_id
					INNER JOIN tb_catproducts AS c ON b.category_id = c.id 
					WHERE a.spesial > 0 LIMIT 0, 6
					";
$resspesial	= mysql_query($sqlspesial);
$i=0;
while($dsspesial = mysql_fetch_array($resspesial)){
	$spesial[$i]['id'] 			=  $dsspesial["id"];
	$spesial[$i]['nama'] 		=  $dsspesial["judul"];
	$spesial[$i]['tanggal'] 	=  $dsspesial["tanggal"];
	$spesial[$i]['simple'] 		=  $dsspesial["simple"];
	if($dsspesial['price']==0){
		$spesial[$i]['harga'] 	= "Call";
	}else{
		$spesial[$i]['harga'] 	= rupiah($dsspesial["price"]);
	}
	$spesial[$i]['spesial'] 	= rupiah($dsspesial["spesial"]);
	$spesial[$i]['keterangan'] 	=  $dsspesial["keterangan"];
	$spesial[$i]['kategori'] 	=  $dsspesial["kategori"];
	$spesial[$i]['simple']		=  $dsspesial["simple"];
	$spesial[$i]['gambar']		=  ganti_kata(array("../"),"",$dsspesial["images"]);
	$i++;
}
$smarty->assign("spesial", $spesial);
?>