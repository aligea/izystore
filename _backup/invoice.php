<?php
session_start();
include "Connections/dbconn.php";
include "class/module.php";
include "class/classpage.php";
require('libs/Smarty.class.php');

$sessionuser = session_id();

$smarty = new Smarty;
$smarty->caching = false;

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


//-- cek jika belum login gmn ??


//-- ambil data faktur si customer di headtrans
$username = $_SESSION['login_customer']['username'];
$sql = "SELECT * FROM tb_headtrans WHERE username = '$username' ORDER BY id DESC";
$qry = mysql_query($sql) or die(mysql_error());
$datafaktur = array();
while($row_headtrans = mysql_fetch_array($qry)){
	$datafaktur[$row_headtrans['id']]['id'] = $row_headtrans['id'];
	$datafaktur[$row_headtrans['id']]['nofak'] = $row_headtrans['nofak'];
	$datafaktur[$row_headtrans['id']]['tanggal'] = date("d/m/Y", strtotime($row_headtrans['waktu']));
	$datafaktur[$row_headtrans['id']]['grandtotal'] = $row_headtrans['grandtotal'];
	$datafaktur[$row_headtrans['id']]['total'] = $row_headtrans['total'];
	$datafaktur[$row_headtrans['id']]['status'] = $row_headtrans['status'];
	$datafaktur[$row_headtrans['id']]['tracking'] = $row_headtrans['tracking'];
}

$smarty->assign('datafaktur', $datafaktur);
$smarty->display('template/' . $path_user . '/invoice.tpl');
?>

