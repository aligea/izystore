<?php
$data=6;
$statuspegination=1;
$url="Software";

$jumlahdata =$data;

$Paging = new PagedResults();
$Paging->ResultsPerPage = $jumlahdata;
$Paging->LinksPerPage = 6;
$Paging->PageVarName = "page";
$url_tambahan="&cat=".$_GET['cat'];
if($_GET['page'] > 1){
$endoffset = ($_GET['page'] - 1) * $Paging->ResultsPerPage;
}

$sqlfeature="SELECT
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
					WHERE featured = 1
					";
$qryfeature=mysql_query($sqlfeature) or die(mysql_error());
$jlh = mysql_num_rows($qryfeature);

$Paging->TotalResults = $jlh;
$InfoArray = $Paging->InfoArray();



$sqlfeature_limit = sprintf("%s LIMIT %d, %d", $sqlfeature,  $endoffset, $Paging->ResultsPerPage);
$qryfeature=mysql_query($sqlfeature_limit) or die(mysql_error());

while($rowfeature=mysql_fetch_array($qryfeature)){


$feature[$rowfeature['id']]['id'] 		=  $rowfeature["id"];
$feature[$rowfeature['id']]['nama'] 	=  $rowfeature["judul"];
$feature[$rowfeature['id']]['tanggal'] 	=  $rowfeature["tanggal"];
$feature[$rowfeature['id']]['simple'] 	=  $rowfeature["simple"];
if($rowfeature['price']==0){
$feature[$rowfeature['id']]['harga'] 	= "Call";
}else{
$feature[$rowfeature['id']]['harga'] 	= rupiah($rowfeature["price"]);
}
$feature[$rowfeature['id']]['keterangan'] =  $rowfeature["keterangan"];
$feature[$rowfeature['id']]['kategori'] =  $rowfeature["kategori"];
$feature[$rowfeature['id']]['simple']	=  $rowfeature["simple"];
$feature[$rowfeature['id']]['gambar']	=  ganti_kata(array("../"),"",$rowfeature["images"]);
}


$smarty->assign("statuspagination", 1);
$smarty->assign("InfoArray", $InfoArray);
$smarty->assign("halaman", $halaman);
$smarty->assign("url_tambahan", $url_tambahan);

$smarty->assign("feature", $feature);
?>

