<?php
$sqlsidespecial="SELECT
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
					INNER JOIN tb_catproducts AS c ON b.category_id = c.id  where a.spesial > '0'
					";

$qrysidespecial=mysql_query($sqlsidespecial) or die(mysql_error());
$jlh = mysql_num_rows($qrysidespecial);

while($rowsidespecial=mysql_fetch_array($qrysidespecial)){
	$sidespecial[$rowsidespecial['id']]['id'] 		=  $rowsidespecial["id"];
	$sidespecial[$rowsidespecial['id']]['nama'] 	=  $rowsidespecial["judul"];
	$sidespecial[$rowsidespecial['id']]['tanggal'] 	=  $rowsidespecial["tanggal"];
	$sidespecial[$rowsidespecial['id']]['simple'] 	=  $rowsidespecial["simple"];
	$sidespecial[$rowsidespecial['id']]['keterangan'] =  $rowsidespecial["keterangan"];
	$sidespecial[$rowsidespecial['id']]['kategori'] =  $rowsidespecial["kategori"];
	$sidespecial[$rowsidespecial['id']]['simple']	=  $rowsidespecial["simple"];
	$sidespecial[$rowsidespecial['id']]['gambar']	=  ganti_kata(array("../"),"",$rowsidespecial["images"]);
}

$smarty->assign("jlhsidespecial", $jlh);
$smarty->assign("sidespecial", $sidespecial);
?>

