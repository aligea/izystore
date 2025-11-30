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
include "common/center/post-cart.php";

include "common/center/post-home.php";
include "common/center/post-news.php";

include "common/side/side-banner.php";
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
if($_GET['page'] > 1){
$endoffset = ($_GET['page'] - 1) * $Paging->ResultsPerPage;
}

if(isset($_POST["urutproduk"])){
	$urutproduk = $_POST["urutproduk"];
}
else{
	$urutproduk = $_GET["urutproduk"];
}
switch ($urutproduk){
	case "new" 			:
		$order = "order by id desc ";
		break;
	case "old"			:
		$order = "order by id asc ";
		break;
	case "asc" 			:
		$order = "order by id desc ";
		break;
	case "a" 		:
		$order = "order by a.name asc ";
		break;
	case "z" 		:
		$order = "order by a.name desc ";
		break;
	case "expensive" 	:
		$order = "order by a.price desc ";
		break;
	case "cheap" 	:
		$order = "order by a.price asc ";
		break;
}
$url_tambahan="&cat=".$_GET['cat']."&urutproduk=" . $urutproduk;
if($kat!=''){
$sqlproductlist="SELECT A.id, A.name as judul,A.price ,A.spesial ,A.tanggal,A.description as keterangan,A.images,A.simple,A.add1,A.add2,A.add3, C.id as catid, C.name as kategori FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id=B.product_id inner join tb_catproducts C ON B.category_id=C.id WHERE C.id='".cegahInject($_GET['cat'])."' " . $order;
}else if (cegahInject($_POST['search'])!=""){
$sqlproductlist="SELECT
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
					where a.name LIKE '%".cegahInject($_POST['search'])."%'
					";
					
}else{
$sqlproductlist="SELECT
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
					";

}
$qryproductlist=mysql_query($sqlproductlist) or die(mysql_error());
$jlh = mysql_num_rows($qryproductlist);

$sqlproductlist_limit = sprintf("%s LIMIT %d, %d", $sqlproductlist,  $endoffset, $Paging->ResultsPerPage);
$qryproductlist=mysql_query($sqlproductlist_limit) or die(mysql_error());

$Paging->TotalResults = mysql_num_rows(mysql_query($sqlproductlist));
$InfoArray = $Paging->InfoArray();

$jumlahkolom=$parentgrid/$childgrid;


while($rowproductlist=mysql_fetch_array($qryproductlist)){

$tahun = pisahstring($rowproductlist['tanggal'],"-",0); 
$bulan = pisahstring($rowproductlist['tanggal'],"-",1);
$hari  = pisahstring($rowproductlist['tanggal'],"-",2);
$namahari= hari($hari,$bulan,$tahun);

$productlist[$rowproductlist['id']]['cat'] = $rowproductlist["catid"];
$productlist[$rowproductlist['id']]['id'] = $rowproductlist["id"];
$productlist[$rowproductlist['id']]['judul'] =  $rowproductlist["judul"];
$productlist[$rowproductlist['id']]['tanggal'] =  $rowproductlist["tanggal"];
$productlist[$rowproductlist['id']]['simple'] =  $rowproductlist["simple"];
if($rowproductlist['price']==0){
$productlist[$rowproductlist['id']]['price'] =  "Call";
}else{
$productlist[$rowproductlist['id']]['price'] =  rupiah($rowproductlist["price"]);
}
$productlist[$rowproductlist['id']]['spesial'] =  rupiah($rowproductlist["spesial"]);
$productlist[$rowproductlist['id']]['keterangan'] =  $rowproductlist["keterangan"];
$productlist[$rowproductlist['id']]['kategori'] =  $rowproductlist["kategori"];
$productlist[$rowproductlist['id']]['namahari'] =  $namahari;
$productlist[$rowproductlist['id']]['simple'] =  $rowproductlist["simple"];

if($rowproductlist['images']!=""){
$productlist[$rowproductlist['id']]['images'] =  ganti_kata(array("../"),"",$rowproductlist["images"]);
}else{
$productlist[$rowproductlist['id']]['images'] =  "images/no_images.jpg";
}
}

$smarty->assign("kategori","Product List");
$smarty->assign("urutproduk", $urutproduk);
$smarty->assign("urlbreadcrumb","product-list.php");
$smarty->assign("statuspagination", 1);
$smarty->assign("InfoArray", $InfoArray);
$smarty->assign("halaman", $halaman);
$smarty->assign("url_tambahan", $url_tambahan);
$smarty->assign("productlist", $productlist);
$smarty->display('template/' . $path_user . '/product-list.tpl');
ob_end_flush();
?>

