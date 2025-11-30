<?php
$sqlcenterbank="SELECT id, nama, rekening, atas_nama, logo, url from tb_bank order by nama asc";
$qrycenterbank=mysql_query($sqlcenterbank);
while($rowcenterbank=mysql_fetch_array($qrycenterbank)){

$centerbank[$rowcenterbank['id']]['id']			= $rowcenterbank['id'];
$centerbank[$rowcenterbank['id']]['nama']		= $rowcenterbank['nama'];
$centerbank[$rowcenterbank['id']]['rekening']	= $rowcenterbank['rekening'];
$centerbank[$rowcenterbank['id']]['atas_nama']	= $rowcenterbank['atas_nama'];
$centerbank[$rowcenterbank['id']]['gambar']		= ganti_kata(array("../"),"",$rowcenterbank['logo']);
$centerbank[$rowcenterbank['id']]['url']		= $rowcenterbank['url'];
}


$smarty->assign("centerbank", $centerbank);
?>

