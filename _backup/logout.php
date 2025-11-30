<?php 
session_start();
require_once("class/module.php");
require_once("Connections/dbconn.php");

$tgllogin=date("Y-m-d H:i:s");


$sqllogout = "update tb_customer set  tgllogin='$tgllogin' where email='".$_SESSION['session_emailUser']."'";
$qrylogout = mysql_query($sqllogout);

$_SESSION['session_emailUser']="";
$_SESSION['session_namaUser']="";
$_SESSION['session_grupuserUser']="";

unset($_SESSION['session_emailUser']);
unset($_SESSION['session_namaUser']);
unset($_SESSION['session_grupuserUser']);

unset($_SESSION['customer']);
unset($_SESSION['login_customer']);

redirect("index.php");
?>