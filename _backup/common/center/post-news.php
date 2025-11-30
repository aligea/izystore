<?php
$sqlpostnews="SELECT A.id, A.name as judul, A.images,A.simple as ketsingkat,A.tanggal, A.description as keterangan, C.name as jenisberita FROM tb_content A INNER JOIN tb_content_catcontent B ON A.id=B.product_id inner join tb_catcontent C ON B.category_id=C.id WHERE C.name='News' order by A.tanggal DESC LIMIT 0,5";
$qrypostnews=mysql_query($sqlpostnews);

while($rowpostnews=mysql_fetch_array($qrypostnews)){

$postnews[$rowpostnews['id']]['id']				= $rowpostnews['id'];
$postnews[$rowpostnews['id']]['judul']			= $rowpostnews['judul'];
$postnews[$rowpostnews['id']]['simple']			= $rowpostnews['ketsingkat'];
$postnews[$rowpostnews['id']]['images']			= ganti_kata(array("../"),"",$rowpostnews['images']);
$postnews[$rowpostnews['id']]['keterangan']		= ganti_kata(array("<p>","</p>"),"",$rowpostnews['keterangan']);
$postnews[$rowpostnews['id']]['jenisberita']	= $rowpostnews['jenisberita'];

$tahun = pisahstring($rowpostnews['tanggal'],"-",0); 
$bulan = pisahstring($rowpostnews['tanggal'],"-",1);
$hari  = pisahstring($rowpostnews['tanggal'],"-",2);
$namahari= hari($hari,$bulan,$tahun);
$tanggal=$hari."/".$bulan."/".$tahun;

$postnews[$rowpostnews['id']]['tanggal']		= $tanggal;

}



$smarty->assign("postnews", $postnews);
?>

