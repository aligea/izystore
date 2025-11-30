<?php

$sqldetnews="SELECT A.id, A.name as judul,A.tanggal,A.viewed,A.oleh,A.description as keterangan,A.images,A.simple, A.tag, C.id as idberita, C.name as jenisberita FROM tb_content A INNER JOIN tb_content_catcontent B ON A.id=B.product_id inner join tb_catcontent C ON B.category_id=C.id WHERE A.id='".$_GET['id']."'";
$qrydetnews=mysql_query($sqldetnews) or die(mysql_error());
$rowdetnews=mysql_fetch_array($qrydetnews);
$tahun = pisahstring($rowdetnews['tanggal'],"-",0); 
$bulan = pisahstring($rowdetnews['tanggal'],"-",1);
$hari  = pisahstring($rowdetnews['tanggal'],"-",2);
$tanggal=$hari."/".$bulan."/".$tahun;
$detnews['id']=$rowdetnews['id'];


$detnews['adatag'] = 0;
if($rowdetnews['tag'] != ""){
	$detnews['adatag'] = 1;
	$tagging = explode(";", $rowdetnews['tag']);
	$ctrtag = 0;
	foreach($tagging as $tg){
		$detnews["tag"][$ctrtag] = $tg;
		$ctrtag++;
	}
}
$detnews["adaimage"] = 0;
if($rowdetnews['images'] != ""){
	$detnews["adaimage"] = 1;
}



$smarty->assign("judul",  $rowdetnews["judul"]);
$smarty->assign("tanggal",  tanggal_indonesia($rowdetnews["tanggal"]));
$smarty->assign("images",  ganti_kata(array("../"),"",$rowdetnews["images"]));
$smarty->assign("keterangan",  ganti_kata(array("../"),"",$rowdetnews["keterangan"]));



$smarty->assign("morenews", $morenews);
$smarty->assign("kategori", "all news");
$smarty->assign("urlbreadcrumb", "news.php");
$smarty->assign("detnews", $detnews);
$smarty->assign("idnews",  $_GET["id"]);

?>