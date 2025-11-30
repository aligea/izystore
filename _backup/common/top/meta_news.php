<?php
//session_start();
//$sessionuser=session_id();
/* tidak ada $sessionuser yang dikirim */

//require("Connections/dbconn.php");
//require("class/module.php");
//require("class/classpage.php");
//require('libs/Smarty.class.php');
require('class/whosonline.php');
require("class/count_visitors_class.php"); //classes is the map where the class file is stored


$smarty = new Smarty;
$smarty->caching = false;

$sqlsetting		= "select metakey,favico, metatitle, metadesc from tb_setting";
$qrysetting		= mysql_query($sqlsetting);
$rowsetting		= mysql_fetch_array($qrysetting);

/*
	<comment>
		<do>Retrieve wallpaper data for whole page</do>
		<attention>Now we are gonna use the user defined wallpaper for whole page</attention>
	</comment>
	<nowcode>
*/
$sql_wallpaper = "SELECT * FROM tb_wallpaper WHERE status = 1";
$res_wallpaper = mysql_query($sql_wallpaper);
$ds_wallpaper = mysql_fetch_array($res_wallpaper);
$active_wallpaper = ganti_kata("../", "", $ds_wallpaper["namafile"]);
/*
	</nowcode>
*/

$title = $rowsetting['metatitle'];
$keyword = $rowsetting['metakey'];
$metadesc = $rowsetting['metadesc'];

$sql_meta = "SELECT * FROM tb_content WHERE id = " . $_GET["id"];
$res_meta = mysql_query($sql_meta);
$ds_meta = mysql_fetch_array($res_meta);

$title .= " , " . $ds_meta["name"];
$keyword .= " , " . $ds_meta["keyword"];
$metadesc .= " , " . $ds_meta["metadesc"];

if(get_setting("under") == "offline")
	header("location:under.php");

$path_user		= get_setting("path_user");
$smarty->assign("path_user", $path_user);
$smarty->assign("favico", ganti_kata(array("../"),"",$rowsetting['favico']));
$smarty->assign("meta_keyword", $keyword);
$smarty->assign("meta_description", $metadesc);
$smarty->assign("meta_title", $title);
$smarty->assign("active_wallpaper", $active_wallpaper);

?>