<?php
$sqljlh= "select count(id)as jlh from tb_carts where basketsession='".session_id()."'";
$qryjlh=mysql_query($sqljlh);
$rowjlh=mysql_fetch_array($qryjlh);
$total = $rowjlh['jlh'];

$smarty->assign("jlh", $total);
?>