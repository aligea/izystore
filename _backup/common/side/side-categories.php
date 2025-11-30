<?php

//$smarty->force_compile = true;
//$smarty->debugging = true;
$smarty->caching = false;
//$smarty->cache_lifetime = 120;
$kat=$_GET['cat'];
$parentgrid=12;
$childgrid=4;
$data=4;
$statuspegination=1;
$url="News";


$sqlcategories="SELECT A.id, A.name as judul,A.tanggal,A.images,A.simple,A.description as kategori FROM tb_catproducts A WHERE A.parent_id='0' ";
$qrycategories=mysql_query($sqlcategories) or die(mysql_error());
$jlh = mysql_num_rows($qrycategories);

while($rowcategories=mysql_fetch_array($qrycategories)){

$tahun = pisahstring($rowcategories['tanggal'],"-",0); 
$bulan = pisahstring($rowcategories['tanggal'],"-",1);
$hari  = pisahstring($rowcategories['tanggal'],"-",2);
$namahari= hari($hari,$bulan,$tahun);

$categories[$rowcategories['id']]['id'] = $rowcategories["id"];
$categories[$rowcategories['id']]['simple'] =  $rowcategories["simple"];
$categories[$rowcategories['id']]['judul'] =  $rowcategories["judul"];
$categories[$rowcategories['id']]['tanggal'] =  $rowcategories["tanggal"];
$categories[$rowcategories['id']]['price'] =  $rowcategories["price"];
$categories[$rowcategories['id']]['keterangan'] =  $rowcategories["keterangan"];
$categories[$rowcategories['id']]['namahari'] =  $namahari;
$categories[$rowcategories['id']]['kategori'] =  $rowcategories["kategori"];
$categories[$rowcategories['id']]['images'] =  ganti_kata(array("../"),"",$rowcategories["images"]);

$sqlcat	= "select * from tb_catproducts where parent_id = '".$rowcategories['id']."'";
$qrycat	= mysql_query($sqlcat);
$jlhcat = mysql_num_rows($qrycat);
$categories[$rowcategories['id']]['jlhcat']= $jlhcat;

$arrcat= array();
$nocat=0;
while ($rowcat= mysql_fetch_array($qrycat)){
	if ($rowcat['url']!=""){
		$arrcat[$nocat] = array($rowcat['name'],$rowcat['url'],$jlhcat);
	}else if($rowcat['url']==""){
		$arrcat[$nocat] = array($rowcat['name'],'product-list.php?cat='.$rowcat['id'],$jlhcat);
	}
	$nocat++;
}
$categories[$rowcategories['id']]['arrcat']= $arrcat;



}

$smarty->assign("categories", $categories);

?>

