<?php
if($_SESSION['session_emailUser']==""){
$loginaktif = "0";
}else{
$loginaktif = "1";
}

$smarty->assign("session_namaUser", $_SESSION['session_namaUser']);
$smarty->assign("loginaktif", $loginaktif);

?>