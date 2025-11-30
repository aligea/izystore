<?php
ob_start();
include "Connections/dbconn.php";
include "class/module.php";
include "class/classpage.php";
require('libs/Smarty.class.php');

include "common/top/meta_news.php";
include "common/top/topnav.php";
include "common/top/logo.php";
include "common/top/topbanner.php";
include "common/center/post-cart.php";

include "common/center/post-home.php";
include "common/center/post-news.php";
include "common/center/post-comment.php";
include "common/center/post-detnews.php";

include "common/side/side-leftright.php";

include "common/bottom/footer.php";

$smarty->display('template/' . $path_user . '/detailnews.tpl');
ob_end_flush();
?>

