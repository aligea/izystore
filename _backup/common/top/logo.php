<?php
	$sql_logo	= "SELECT logo FROM tb_setting WHERE id = 1";
	$res_logo	= mysql_query($sql_logo);
	$ds_logo	= mysql_fetch_array($res_logo);
	$logo		= ganti_kata(array("../"), "", $ds_logo['logo']);
	
	$smarty->assign("logo", $logo);
?>