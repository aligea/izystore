<?php
date_default_timezone_set("Asia/Jakarta");
session_start();

$smarty = new Smarty;
$smarty -> caching = false;

//-- ambil data setting
$sqlsetting = "SELECT * FROM tb_setting";
$qrysetting = mysql_query($sqlsetting) or die;
$rowsetting = mysql_fetch_array($qrysetting);

if ($rowsetting['under']  == "offline") {
	header("location:under.php");
}

$path_user = $rowsetting['path_user'];
$google_analytics = $rowsetting['google_analytics'];

$smarty -> assign("path_user", $path_user);
$smarty -> assign("favico", ganti_kata(array("../"), "", $rowsetting['favico']));
$smarty -> assign("meta_keyword", $rowsetting['metakey']);
$smarty -> assign("meta_description", $rowsetting['metadesc']);
$smarty -> assign("meta_title", $rowsetting['metatitle']);
$smarty -> assign("google_analytics", stripcslashes($google_analytics));
$smarty->assign("datasetting", $rowsetting);
$smarty->assign("setting", $rowsetting);

//-- ambil data wallpapse
$sql_wallpaper = "SELECT * FROM tb_wallpaper WHERE status = 1";
$res_wallpaper = mysql_query($sql_wallpaper);
$ds_wallpaper = mysql_fetch_array($res_wallpaper);
$active_wallpaper = ganti_kata("../", "", $ds_wallpaper["namafile"]);
$smarty -> assign("active_wallpaper", $active_wallpaper);


//-- cek customer sudah login atau belum
$is_login = false;
if(isset($_SESSION['customer']) && $_SESSION['customer']['session_id'] == session_id()){
	$is_login = true;
}
$smarty->assign('login_customer', $_SESSION['customer']);
$smarty->assign('is_login', $is_login);

//-- ambil data page yang di butuhkan dinamis
//-- info pembayaran
$sql = "SELECT * FROM tb_pages WHERE page='info-pembayaran' ";
$qry = mysql_query($sql) or die(mysql_error());
$row_pembayaran = mysql_fetch_array($qry);
mysql_free_result($qry);
$smarty->assign('info_pembayaran', $row_pembayaran);

//-- ambil data bank
$sql = "SELECT * FROM tb_bank";
$qry = mysql_query($sql) or die(mysql_error());
$databank = array();
while($row = mysql_fetch_array($qry)){
	$databank[$row['id']]['id'] = $row['id'];
	$databank[$row['id']]['nama'] = $row['nama'];
	$databank[$row['id']]['rekening'] = $row['rekening'];
	$databank[$row['id']]['atas_nama'] = $row['atas_nama'];
	$databank[$row['id']]['jenis'] = $row['jenis'];
}

?>