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
include "common/center/post-bestseller.php";
include "common/center/post-news.php";
include "common/center/post-featuredproduct.php";
include "common/center/post-special.php";

include "common/side/side-leftright.php";

include "common/bottom/footer.php";

$smarty->assign("sessionnama", $sessionnama);

$i=0;
$sql_center	= "SELECT * FROM tb_layout WHERE posisi='center' AND status = 1 ORDER BY urut ASC";
$res_center	= mysql_query($sql_center);
while($ds_center = mysql_fetch_array($res_center)){
	$center[$i]["module"] = $ds_center["module"];
	$i++;
}

$smarty->assign("center", $center);
$smarty->display('template/' . $path_user . '/index.tpl');

ob_end_flush();
?>
