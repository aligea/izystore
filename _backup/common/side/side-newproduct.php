<?php
$sqlsidenewproduct="SELECT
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
					WHERE a.new = 'Y'
					order by a.id desc
					LIMIT 0,1
					";

$qrysidenewproduct=mysql_query($sqlsidenewproduct) or die(mysql_error());
$jlh = mysql_num_rows($qrysidenewproduct);

$qrysidenewproduct=mysql_query($sqlsidenewproduct) or die(mysql_error());

while($rowsidenewproduct=mysql_fetch_array($qrysidenewproduct)){
	$sidenewproduct[$rowsidenewproduct['id']]['id'] 		=  $rowsidenewproduct["id"];
	$sidenewproduct[$rowsidenewproduct['id']]['nama'] 	=  $rowsidenewproduct["judul"];
	$sidenewproduct[$rowsidenewproduct['id']]['tanggal'] 	=  $rowsidenewproduct["tanggal"];
	$sidenewproduct[$rowsidenewproduct['id']]['simple'] 	=  $rowsidenewproduct["simple"];
	$sidenewproduct[$rowsidenewproduct['id']]['keterangan'] =  $rowsidenewproduct["keterangan"];
	$sidenewproduct[$rowsidenewproduct['id']]['kategori'] =  $rowsidenewproduct["kategori"];
	$sidenewproduct[$rowsidenewproduct['id']]['simple']	=  $rowsidenewproduct["simple"];
	$sidenewproduct[$rowsidenewproduct['id']]['gambar']	=  ganti_kata(array("../"),"",$rowsidenewproduct["images"]);
}

$smarty->assign("sidenewproduct", $sidenewproduct);
?>

