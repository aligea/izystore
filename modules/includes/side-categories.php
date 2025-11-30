<?php
$sqlcategories="SELECT A.id, A.name as judul,A.tanggal,A.images,A.simple,A.description as kategori, A.alias 
FROM tb_catproducts A 
WHERE A.parent_id='0' 
";
$datacat = izy::getAll($sqlcategories);
$jlh = count($datacat);

foreach ($datacat as $rowcategories) {
	/*
	$tahun = pisahstring($rowcategories['tanggal'],"-",0); 
	$bulan = pisahstring($rowcategories['tanggal'],"-",1);
	$hari  = pisahstring($rowcategories['tanggal'],"-",2);
	$namahari= hari($hari,$bulan,$tahun);
	*/

	$categories[$rowcategories['id']]['id'] = $rowcategories["id"];
	$categories[$rowcategories['id']]['simple'] =  $rowcategories["simple"];
	$categories[$rowcategories['id']]['judul'] =  $rowcategories["judul"];
	$categories[$rowcategories['id']]['tanggal'] =  $rowcategories["tanggal"];
	$categories[$rowcategories['id']]['price'] =  $rowcategories["price"];
	$categories[$rowcategories['id']]['keterangan'] =  $rowcategories["keterangan"];
	//$categories[$rowcategories['id']]['namahari'] =  $namahari;
	$categories[$rowcategories['id']]['kategori'] =  $rowcategories["kategori"];
	$categories[$rowcategories['id']]['alias'] =  $rowcategories["alias"];
	//$categories[$rowcategories['id']]['images'] =  ganti_kata(array("../"),"",$rowcategories["images"]);

	$sqlcat	= "select * from tb_catproducts where parent_id = '".$rowcategories['id']."'";
	$datarowcat = izy::getAll($sqlcat);
	$jlhcat = count($datarowcat);
	$categories[$rowcategories['id']]['jlhcat']= $jlhcat;

	$arrcat= array();
	$nocat=0;
	foreach ($datarowcat as $rowcat) {
		/*
		if ($rowcat['url']!=""){
			$arrcat[$nocat] = array($rowcat['name'], $rowcat['url'], $jlhcat);
		}else if($rowcat['url'] == ""){
			$arrcat[$nocat] = array($rowcat['name'],'product-list.php?cat='.$rowcat['id'],$jlhcat);
		}
		*/
		$arrcat[$nocat] = array($rowcat['name'], baseurl."/product-list/".$rowcat['alias'], $jlhcat);
		$nocat++;
	}
	$categories[$rowcategories['id']]['arrcat']= $arrcat;
}

unset($datacat);
$smarty->assign("categories", $categories);

?>

