<?php
	$info = array();
	$info["alamat"]		= get_setting("alamat");
	$info["nama"]		= get_setting("nama");
	$info["email"]		= get_setting("email");
	$info["telpon"]		= get_setting("telpon");
	$info["facebook"]	= get_setting("facebook");
	$info["twitter"]	= get_setting("twitter");
	
	$smarty->assign("info", $info);
?>