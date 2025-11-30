<?php 
session_start();
require_once("class/module.php");
require_once("../Connections/dbconn.php");




$sqllogout = "update tb_user set sessid='', launch_time=0 where email='".$_SESSION['session_emailAdmin']."'";
$qrylogout = mysql_query($sqllogout);

$_SESSION['session_emailAdmin']="";
$_SESSION['session_namaAdmin']="";
$_SESSION['session_grupuserAdmin']="";
session_unregister("session_emailAdmin");
session_unregister("session_namaAdmin");
session_unregister("session_grupuserAdmin");



redirect("index.php");
?>