<?php 
ob_start();
session_start();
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

include "common/center/post-kurir.php";


//-- cek jika belum login gmn ??


//-- cek jika cart kosong gmn ??
if($jlhitem == 0){
	redirect("cart.php");
}


//-- ambil data customer
$username = $_SESSION['login_customer']['username'];
$sql = "SELECT * FROM tb_customer WHERE username = '$username' ";
$qry = mysql_query($sql) or die(mysql_error());
$row_customer = mysql_fetch_array($qry);
mysql_free_result($qry);
$smarty->assign('login_customer', $row_customer);

$sessiondata =  $_SESSION[session_id()];

//print_r($sessiondata['detailcart']);

$smarty->assign('sessiondata', $sessiondata);
$smarty->assign('customer', $customer);
$smarty->display('template/' . $path_user . '/checkout.tpl');
ob_end_flush();
?>

