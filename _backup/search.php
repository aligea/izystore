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


$kat=$_GET['cat'];
$parentgrid=12;
$childgrid=4;
$data=6;
$statuspegination=1;
$url="Software";

$jumlahdata =$data;

$Paging = new PagedResults();
$Paging->ResultsPerPage = $jumlahdata;
$Paging->LinksPerPage = 6;
$Paging->PageVarName = "page";
$url_tambahan="&search=".cegahInject($_GET['search']);
if(cegahInject($_GET['page']) > 1){
$endoffset = (cegahInject($_GET['page']) - 1) * $Paging->ResultsPerPage;
}

$sqlproductsearch="SELECT
					a.name AS judul,
					a.id,
					a.images,
					a.tanggal,
					a.price,
					a.spesial,
					a.simple,
					a.description AS keterangan,
					c.id as catid,
					c.name AS kategori
					FROM
					tb_products AS a
					INNER JOIN tb_products_catproducts AS b ON a.id = b.product_id
					INNER JOIN tb_catproducts AS c ON b.category_id = c.id
					where a.name LIKE '%".cegahInject($_GET['search'])."%'
					";
					
$qryproductsearch=mysql_query($sqlproductsearch) or die(mysql_error());
$jlhcari = mysql_num_rows($qryproductsearch);

$sqlproductsearch_limit = sprintf("%s LIMIT %d, %d", $sqlproductsearch,  $endoffset, $Paging->ResultsPerPage);
$qryproductsearch=mysql_query($sqlproductsearch_limit) or die(mysql_error());

$Paging->TotalResults = mysql_num_rows(mysql_query($sqlproductsearch));
$InfoArray = $Paging->InfoArray();

$jumlahkolom=$parentgrid/$childgrid;


while($rowproductsearch=mysql_fetch_array($qryproductsearch)){

$tahun = pisahstring($rowproductsearch['tanggal'],"-",0); 
$bulan = pisahstring($rowproductsearch['tanggal'],"-",1);
$hari  = pisahstring($rowproductsearch['tanggal'],"-",2);
$namahari= hari($hari,$bulan,$tahun);

$productsearch[$rowproductsearch['id']]['cat'] = $rowproductsearch["catid"];
$productsearch[$rowproductsearch['id']]['id'] = $rowproductsearch["id"];
$productsearch[$rowproductsearch['id']]['judul'] =  $rowproductsearch["judul"];
$productsearch[$rowproductsearch['id']]['tanggal'] =  $rowproductsearch["tanggal"];
$productsearch[$rowproductsearch['id']]['simple'] =  $rowproductsearch["simple"];
if($rowproductsearch['price']==0){
$productsearch[$rowproductsearch['id']]['price'] =  "Call";
}else{
$productsearch[$rowproductsearch['id']]['price'] =  rupiah($rowproductsearch["price"]);
}
$productsearch[$rowproductsearch['id']]['spesial'] =  rupiah($rowproductsearch["spesial"]);
$productsearch[$rowproductsearch['id']]['keterangan'] =  $rowproductsearch["keterangan"];
$productsearch[$rowproductsearch['id']]['kategori'] =  $rowproductsearch["kategori"];
$productsearch[$rowproductsearch['id']]['namahari'] =  $namahari;
$productsearch[$rowproductsearch['id']]['simple'] =  $rowproductsearch["simple"];

if($rowproductsearch['images']!=""){
$productsearch[$rowproductsearch['id']]['images'] =  ganti_kata(array("../"),"",$rowproductsearch["images"]);
}else{
$productsearch[$rowproductsearch['id']]['images'] =  "images/no_images.jpg";
}
}


$smarty->assign("statuspagination", 1);
$smarty->assign("InfoArray", $InfoArray);
$smarty->assign("halaman", $halaman);
$smarty->assign("jlhcari", $jlhcari);
$smarty->assign("url_tambahan", $url_tambahan);
$smarty->assign("productsearch", $productsearch);
$smarty->display('template/' . $path_user . '/search.tpl');
ob_end_flush();
?>

