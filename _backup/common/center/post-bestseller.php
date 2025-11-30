<?php
$sqlterlaris="SELECT
					a.name AS judul,
					a.id,
					a.images,
					a.price,
					a.tanggal,
					a.simple,
					a.description AS keterangan,
					c.id as catid,
					c.name AS kategori
					FROM
					tb_products AS a
					INNER JOIN tb_products_catproducts AS b ON a.id = b.product_id
					INNER JOIN tb_catproducts AS c ON b.category_id = c.id 
					WHERE a.terlaris > 0 LIMIT 0, 6
					";
$resterlaris	= mysql_query($sqlterlaris);
$i=0;
while($dsterlaris = mysql_fetch_array($resterlaris)){
	$terlaris[$i]['id'] 			=  $dsterlaris["id"];
	$terlaris[$i]['nama'] 		=  $dsterlaris["judul"];
	$terlaris[$i]['tanggal'] 	=  $dsterlaris["tanggal"];
	$terlaris[$i]['simple'] 		=  $dsterlaris["simple"];
	if($dsterlaris['price']==0){
		$terlaris[$i]['harga'] 	= "Call";
	}else{
		$terlaris[$i]['harga'] 	= rupiah($dsterlaris["price"]);
	}
	$terlaris[$i]['keterangan'] 	=  $dsterlaris["keterangan"];
	$terlaris[$i]['kategori'] 	=  $dsterlaris["kategori"];
	$terlaris[$i]['simple']		=  $dsterlaris["simple"];
	$terlaris[$i]['gambar']		=  ganti_kata(array("../"),"",$dsterlaris["images"]);
	$i++;
}
$smarty->assign("terlaris", $terlaris);
?>