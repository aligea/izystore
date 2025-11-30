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

$dataterlaris = izy::getAll($sqlterlaris);
$i=0;
foreach ($dataterlaris as $dsterlaris) {
	$terlaris[$i]['id'] 			=  $dsterlaris["id"];
	$terlaris[$i]['nama'] 		=  $dsterlaris["judul"];
	$terlaris[$i]['tanggal'] 	=  $dsterlaris["tanggal"];
	$terlaris[$i]['simple'] 		=  $dsterlaris["simple"];
	if($dsterlaris['price']==0){
		$terlaris[$i]['harga'] 	= "Call";
	}else{
		$terlaris[$i]['harga'] 	= number_format($dsterlaris["price"]);
	}
	$terlaris[$i]['keterangan'] 	=  $dsterlaris["keterangan"];
	$terlaris[$i]['kategori'] 	=  $dsterlaris["kategori"];
	$terlaris[$i]['simple']		=  $dsterlaris["simple"];

	$gambar = str_replace('../', '', $dsterlaris["images"]);
	$gambar = str_replace('[baseurlroot]', baseurlroot, $gambar);

	//echo $gambar;
	$gambar = resizeImage($gambar, 150, 100);


	$terlaris[$i]['gambar']		=  $gambar;
	$i++;
}
$smarty->assign("terlaris", $terlaris);
?>