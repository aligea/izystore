<?php
$sqlsidebank="SELECT id, nama, rekening, atas_nama, logo, url from tb_bank WHERE jenis = 'bank' ORDER BY nama asc";
$qrysidebank=mysql_query($sqlsidebank);
while($rowsidebank=mysql_fetch_array($qrysidebank)){

$sidebank[$rowsidebank['id']]['id']			= $rowsidebank['id'];
$sidebank[$rowsidebank['id']]['nama']		= $rowsidebank['nama'];
$sidebank[$rowsidebank['id']]['rekening']	= $rowsidebank['rekening'];
$sidebank[$rowsidebank['id']]['atas_nama']	= $rowsidebank['atas_nama'];
$sidebank[$rowsidebank['id']]['gambar']		= ganti_kata(array("../"),"",$rowsidebank['logo']);
$sidebank[$rowsidebank['id']]['url']		= $rowsidebank['url'];
}


$smarty->assign("sidebank", $sidebank);
?>

