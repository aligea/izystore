<?php 
session_start(); 
include "Connections/dbconn.php";
include "class/module.php";
include "class/classpage.php";
require('libs/Smarty.class.php');

$smarty = new Smarty;

//$smarty->force_compile = true;
//$smarty->debugging = true;
$smarty->caching = false;
//$smarty->cache_lifetime = 120;
include "common/top/meta_page.php";
include "common/top/topnav.php";
include "common/top/logo.php";
include "common/top/topbanner.php";
include "common/center/post-bank.php";
include "common/center/post-home.php";
include "common/center/post-news.php";
//--------
/*include "common/side/side-banner.php";
include "common/side/special.php";
include "common/side/side-cart.php";
include "common/side/side-testi.php";
include "common/side/side-account.php";
include "common/side/side-news.php";
include "common/side/side-newsletter.php";
include "common/side/side-categories.php";*/
include "common/side/side-leftright.php";
//--------
include "common/bottom/footer.php";

$content = cegahInject($_GET['content']);

$sql = "select * from tb_pages where page ='$content'";
$qry = mysql_query($sql) or die(mysql_error());
while($row = mysql_fetch_array($qry)){
$page['title']= $row['title'];
$page['content']= $row['content'];
$page['tanggal']= $row['tanggal'];
$page['page']= $row['page'];
$page['lan']= $row['lan'];
$page['status']= $row['status'];
$page['content'] =  ganti_kata(array("../"),"",$page["content"]);
}


$smarty->assign("page",$page);
$smarty->display('template/' . $path_user . '/page.tpl');
?>

