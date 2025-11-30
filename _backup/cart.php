<?php
ob_start();
include "Connections/dbconn.php";
include "class/module.php";
include "class/classpage.php";
require('libs/Smarty.class.php');

include "common/top/meta.php";
include "common/top/topnav.php";
include "common/top/logo.php";
include "common/top/topbanner.php";

include "common/center/post-home.php";
include "common/center/post-news.php";
include "common/center/post-cart.php";
include "common/side/side-leftright.php";
include "common/bottom/footer.php";

include 'common/center/post-kurir.php';

$sqlstepbank = "SELECT id, nama, rekening, atas_nama, logo, url from tb_bank where jenis = 'bank' order by nama asc";
$qrystepbank = mysql_query($sqlstepbank);
while($rowstepbank=mysql_fetch_array($qrystepbank)){

$stepbank[$rowstepbank['id']]['id']			= $rowstepbank['id'];
$stepbank[$rowstepbank['id']]['nama']		= $rowstepbank['nama'];
$stepbank[$rowstepbank['id']]['rekening']	= $rowstepbank['rekening'];
$stepbank[$rowstepbank['id']]['atas_nama']	= $rowstepbank['atas_nama'];
$stepbank[$rowstepbank['id']]['gambar']		= ganti_kata(array("../"),"",$rowstepbank['logo']);
$stepbank[$rowstepbank['id']]['url']		= $rowstepbank['url'];
}

$smarty->assign("stepbank", $stepbank);
$smarty->display('template/' . $path_user . '/cart.tpl');
ob_end_flush();
?>

