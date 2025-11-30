<?php
$sqlpages = "select * from tb_pages where page='wellcome'";
$qrypages = mysql_query($sqlpages);
$rowpages = mysql_fetch_array($qrypages);
$smarty->assign("content", ganti_kata(array("../"),"",$rowpages['content']));
$smarty->assign("title", $rowpages['title']);
$smarty->assign("page", $rowpages['page']);
?>