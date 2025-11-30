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
include "common/center/post-bestseller.php";
include "common/center/post-news.php";
include "common/center/post-featuredproduct.php";
include "common/center/post-special.php";

include "common/side/side-leftright.php";

include "common/bottom/footer.php";

if($is_login == true){
	redirect('index.php');
}

$smarty->assign("center", $center);
$smarty->display('template/' . $path_user . '/signin.tpl');
ob_end_flush();
?>
