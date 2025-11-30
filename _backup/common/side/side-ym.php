<?php
$sqlsideym="SELECT id, nama, ymid, jabatan, gambar_off, gambar_on from tb_ym order by nama asc";
$qrysideym=mysql_query($sqlsideym);
while($rowsideym=mysql_fetch_array($qrysideym)){

$sideym[$rowsideym['id']]['id']				= $rowsideym['id'];
$sideym[$rowsideym['id']]['nama']			= $rowsideym['nama'];
$sideym[$rowsideym['id']]['ymid']			= str_replace("@yahoo.com", "", $rowsideym['ymid']);
$sideym[$rowsideym['id']]['jabatan']		= $rowsideym['jabatan'];
$sideym[$rowsideym['id']]['gambar_off']		= $rowsideym['gambar_off'];
$sideym[$rowsideym['id']]['gambar_on']		= $rowsideym['gambar_on'];
}



$smarty->assign("sideym", $sideym);
?>

