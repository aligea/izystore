<?php
ob_start();
include "Connections/dbconn.php";
include "class/module.php";
include "class/classpage.php";
require('libs/Smarty.class.php');


include "common/top/meta.php";
include "common/top/topnav.php";
include "common/top/topbanner.php";
include "common/top/logo.php";
include "common/center/post-cart.php";

include "common/center/post-home.php";
include "common/center/post-news.php";
include "common/center/post-featuredproduct.php";

include "common/side/side-leftright.php";

include "common/bottom/footer.php";

$kat=$_GET['cat'];
$parentgrid=12;
$childgrid=4;
$data=6;
$statuspegination=1;

$jumlahdata =$data;

$Paging = new PagedResults();
$Paging->ResultsPerPage = $jumlahdata;
$Paging->LinksPerPage = 6;
$Paging->PageVarName = "page";
$url_tambahan="";
if($_GET['page'] > 1){
$endoffset = ($_GET['page'] - 1) * $Paging->ResultsPerPage;
}


$sqlarticlelist="SELECT A.id, A.name as judul,A.tanggal,A.viewed,A.oleh,A.images,A.simple,C.description, C.name as jenisberita FROM tb_content A INNER JOIN tb_content_catcontent B ON A.id=B.product_id inner join tb_catcontent C ON B.category_id=C.id WHERE C.name='News' AND A.status = 'Y' ORDER BY A.id DESC";

$qryarticlelist=mysql_query($sqlarticlelist) or die(mysql_error());
$jlh = mysql_num_rows($qryarticlelist);

$sqlarticlelist_limit = sprintf("%s LIMIT %d, %d", $sqlarticlelist,  $endoffset, $Paging->ResultsPerPage);
$qryarticlelist=mysql_query($sqlarticlelist_limit) or die(mysql_error());

$Paging->TotalResults = mysql_num_rows(mysql_query($sqlarticlelist));
$InfoArray = $Paging->InfoArray();

$jumlahkolom=$parentgrid/$childgrid;
while($rowarticlelist=mysql_fetch_array($qryarticlelist)){

$tahun = pisahstring($rowarticlelist['tanggal'],"-",0); 
$bulan = pisahstring($rowarticlelist['tanggal'],"-",1);
$hari  = pisahstring($rowarticlelist['tanggal'],"-",2);
$namahari= hari($hari,$bulan,$tahun);

$articlelist[$rowarticlelist['id']]['cat'] = $rowarticlelist["catid"];
$articlelist[$rowarticlelist['id']]['id'] = $rowarticlelist["id"];
$articlelist[$rowarticlelist['id']]['judul'] =  $rowarticlelist["judul"];
$articlelist[$rowarticlelist['id']]['tanggal'] =  tanggal_indonesia($rowarticlelist["tanggal"]);
$articlelist[$rowarticlelist['id']]['simple'] =  $rowarticlelist["simple"];
$articlelist[$rowarticlelist['id']]['keterangan'] =  $rowarticlelist["keterangan"];
$articlelist[$rowarticlelist['id']]['kategori'] =  $rowarticlelist["kategori"];
$articlelist[$rowarticlelist['id']]['namahari'] =  $namahari;

if($rowarticlelist['images']!=""){
$articlelist[$rowarticlelist['id']]['images'] =  ganti_kata(array("../"),"",$rowarticlelist["images"]);
}else{
$articlelist[$rowarticlelist['id']]['images'] =  "images/no_images.jpg";
}
}


$smarty->assign("statuspagination", 1);
$smarty->assign("InfoArray", $InfoArray);
$smarty->assign("halaman", $halaman);
$smarty->assign("url_tambahan", $url_tambahan);
$smarty->assign("articlelist", $articlelist);
$smarty->display('template/' . $path_user . '/news.tpl');
ob_end_flush();
?>

