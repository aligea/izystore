<?php
	//echo("<h2>".get_setting("facebook")."</h2>");
	$smarty->assign("facebook", get_setting("facebook"));
	$smarty->assign("twitter", get_setting("twitter"));
?>