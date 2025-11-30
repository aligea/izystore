<?php session_start(); ?>
<?php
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
include "common/side/side-leftright.php";
include "common/bottom/footer.php";
include "common/bottom/bottombanner.php";

$sql_setting		= "select setadd from tb_setting";
$qry_setting		= mysql_query($sql_setting);
$row_setting		= mysql_fetch_array($qry_setting);
$addimages			= $row_setting['setadd'];

if($addimages==0){
$display	= 'style="display:none;"';
}else{
$display	= '';
}

$sqldetproduct="SELECT A.id, A.tag as tag, A.name as judul,A.price ,A.spesial ,A.tanggal,A.description as keterangan,A.images,A.simple,A.add1,A.add2,A.add3, C.id as catid, C.name as kategori FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id=B.product_id inner join tb_catproducts C ON B.category_id=C.id WHERE A.id='".cegahInject($_GET['id'])."'";
$qrydetproduct=mysql_query($sqldetproduct) or die(mysql_error());
$rowdetproduct=mysql_fetch_array($qrydetproduct);
$tahun = pisahstring($rowdetproduct['tanggal'],"-",0); 
$bulan = pisahstring($rowdetproduct['tanggal'],"-",1);
$hari  = pisahstring($rowdetproduct['tanggal'],"-",2);
$namahari= hari($hari,$bulan,$tahun);

$detproduct['cat'] = $rowdetproduct["catid"];
$detproduct['id'] = $rowdetproduct["id"];
$detproduct['judul'] =  $rowdetproduct["judul"];
$detproduct['add1'] =  $rowdetproduct["add1"];
$detproduct['add2'] =  $rowdetproduct["add2"];
$detproduct['add3'] =  $rowdetproduct["add3"];
$detproduct['tanggal'] =  $rowdetproduct["tanggal"];
$detproduct['simple'] =  $rowdetproduct["simple"];
$detproduct['price'] =  rupiah($rowdetproduct["price"]);
$detproduct['spesial'] =  rupiah($rowdetproduct["spesial"]);
$detproduct['keterangan'] =  $rowdetproduct["keterangan"];
$detproduct['kategori'] =  $rowdetproduct["kategori"];
$detproduct['namahari'] =  $namahari;
$detproduct['simple'] =  $rowdetproduct["simple"];
$detproduct['tag'] =  explode(";", $rowdetproduct["tag"]);
$detproduct['adatag'] = (empty($rowdetproduct["tag"])) ? 0 : 1;

	if($rowdetproduct['add1']!=""){
	$detproduct['add1'] =  ganti_kata(array("../"),"",$rowdetproduct["add1"]);
	}else{
	$detproduct['add1'] = "images/no_images.jpg";
	}

	if($rowdetproduct['add2']!=""){
	$detproduct['add2'] =  ganti_kata(array("../"),"",$rowdetproduct["add2"]);
	}else{
	$detproduct['add2'] = "images/no_images.jpg";
	}

	if($rowdetproduct['add3']!=""){
	$detproduct['add3'] =  ganti_kata(array("../"),"",$rowdetproduct["add3"]);
	}else{
	$detproduct['add3'] = "images/no_images.jpg";
	}


	if($rowdetproduct['images']!=""){
	$detproduct['images'] =  ganti_kata(array("../"),"",$rowdetproduct["images"]);
	}else{
	$detproduct['images'] =  "images/no_images.jpg";
	}

$smarty->assign("twitter", get_setting("twitter"));	
$smarty->assign("ket_title", " Product List - ". $rowdetproduct['judul']);
$smarty->assign("judul",  $rowdetproduct["judul"]);
$smarty->assign("kategori",  $rowdetproduct["kategori"]);
$smarty->assign("detproduct", $detproduct);
$smarty->assign("display", $display);
$smarty->assign("id", $_GET["id"]);
$smarty->assign("urlbreadcrumb",  "product-list.php?cat=".$rowdetproduct["catid"]);
$smarty->display('template/' . $path_user . '/detailproduct.tpl');
?>