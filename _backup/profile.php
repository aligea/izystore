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
include "common/side/side-leftright.php";
include "common/bottom/footer.php";

if($_SESSION['session_emailUser']==""){
$loginaktif = "0";
}else{
$loginaktif = "1";
}

//-- cek jika belum login gak boleh akses
if($is_login == false && $_SESSION['customer']['session_id'] != session_id()){
	redirect('logout.php');
}

//-- ambil data customer yang login
$email = $_SESSION['customer']['email'];
$sql = "SELECT * FROM tb_customer WHERE email = '$email' ";
$qry = mysql_query($sql) or die(mysql_error());
$row_customer = mysql_fetch_array($qry);
mysql_free_result($qry);


$smarty->assign("profile", $row_customer);
$smarty->assign("loginaktif", $loginaktif);
$smarty->assign("session_namaUser", $_SESSION['session_namaUser']);
$smarty->assign("sessionid", $_SESSION['session_emailUser']);
$smarty->display('template/' . $path_user . '/profile.tpl');
ob_end_flush();
?>
