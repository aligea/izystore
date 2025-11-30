<?php
$sqlsidenews="SELECT A.id, A.name as judul,A.simple as ketsingkat,A.tanggal, A.description as keterangan, C.name as jenisberita FROM tb_content A INNER JOIN tb_content_catcontent B ON A.id=B.product_id inner join tb_catcontent C ON B.category_id=C.id WHERE C.name='News' AND A.status = 'Y' order by A.id DESC LIMIT 0,3";
$qrysidenews=mysql_query($sqlsidenews);

while($rowsidenews=mysql_fetch_array($qrysidenews)){

$sidenews[$rowsidenews['id']]['id']				= $rowsidenews['id'];
$sidenews[$rowsidenews['id']]['judul']			= $rowsidenews['judul'];
$sidenews[$rowsidenews['id']]['simple']			= $rowsidenews['ketsingkat'];
$sidenews[$rowsidenews['id']]['keterangan']		= ganti_kata(array("<p>","</p>"),"",$rowsidenews['keterangan']);
$sidenews[$rowsidenews['id']]['jenisberita']	= $rowsidenews['jenisberita'];

$tahun = pisahstring($rowsidenews['tanggal'],"-",0); 
$bulan = pisahstring($rowsidenews['tanggal'],"-",1);
$hari  = pisahstring($rowsidenews['tanggal'],"-",2);
$namahari= hari($hari,$bulan,$tahun);
$tanggal=$hari."/".$bulan."/".$tahun;

$news[$rownews['id']]['tanggal']		= $tanggal;

}



$smarty->assign("sidenews", $sidenews);
?>

