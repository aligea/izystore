<?php
include "common/side/side-banner.php";
include "common/side/side-cart.php";
include "common/side/side-ym.php";
include "common/side/side-bank.php";
include "common/side/side-testi.php";
include "common/side/side-special.php";
include "common/side/side-download.php";
include "common/side/side-tag.php";
include "common/side/side-newproduct.php";
include "common/side/side-account.php";
include "common/side/side-news.php";
include "common/side/side-social.php";

include "common/side/side-newsletter.php";
include "common/side/side-categories.php";
include "common/side/side-poll.php";
include "common/side/side-kurs.php";
include "common/side/side-info.php";
include "common/side/side-alexa.php";

$i=0;
$sql_sideleft	= "SELECT * FROM tb_layout WHERE posisi='left' AND status = 1 ORDER BY urut ASC";
$res_sideleft	= mysql_query($sql_sideleft);
$jlh_sideleft = mysql_num_rows($res_sideleft);
while($ds_sideleft = mysql_fetch_array($res_sideleft)){
	$sideleft[$i]["module"] = "template/" . $path_user . "/common/side/" . $ds_sideleft["module"];
	$i++;
}

$i=0;
$sql_sideright	= "SELECT * FROM tb_layout WHERE posisi='right' AND status = 1 ORDER BY urut ASC";
$res_sideright	= mysql_query($sql_sideright);
$jlh_sideright = mysql_num_rows($res_sideright);

while($ds_sideright = mysql_fetch_array($res_sideright)){
	$sideright[$i]["module"] = "template/" . $path_user . "/common/side/" . $ds_sideright["module"];
	$i++;
}

$smarty->assign("jlh_sideright", $jlh_sideright);
$smarty->assign("jlh_sideleft", $jlh_sideleft);
$smarty->assign("sideleft", $sideleft);
$smarty->assign("sideright", $sideright);
?>