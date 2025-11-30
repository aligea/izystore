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

//-- ambil data headtrans
$nofak = cegahInject($_GET['nofak']);
$username = $_SESSION['customer']['username'];
$sql = "SELECT * FROM tb_headtrans WHERE username = '$username' AND nofak = '$nofak' ";
$qry = mysql_query($sql) or die(mysql_error());
$headtrans = mysql_fetch_array($qry);
mysql_free_result($qry);

//-- ambil data detailtrans
$sql = "SELECT A.*, B.name as product_name, B.images 
FROM tb_detailtrans A INNER JOIN tb_products B ON A.barang = B.id
WHERE A.nofak = '$nofak' AND A.email = '$username'
ORDER BY B.name ASC
";
$qry = mysql_query($sql) or die(mysql_error());
$detailtrans = array();
$i=0;
while ($row_detailtrans = mysql_fetch_array($qry)) {
	$detailtrans[$i]['id'] = $row_detailtrans['id'];
	$detailtrans[$i]['product_name'] = $row_detailtrans['product_name'];
	$detailtrans[$i]['harga'] = $row_detailtrans['harga'];
	$detailtrans[$i]['qty'] = $row_detailtrans['qty'];
	$detailtrans[$i]['info'] = json_decode($row_detailtrans['info'], true);
	$detailtrans[$i]['images'] = str_replace("../", "", $row_detailtrans['images']);
	$i++;
}

$smarty->assign('detailtrans', $detailtrans);
$smarty->assign('headtrans', $headtrans);
$smarty->display('template/' . $path_user . '/detinvoice.tpl');
?>

