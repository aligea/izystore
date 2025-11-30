<?php
session_start();
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
require_once("../Connections/dbconn.php");
//require_once("../class/json.php");
require_once("../class/module.php");

$newsletter		= $_POST['newsletter'];		


$sql = "INSERT into tb_newletter (email,group) values ('".$newsletter."','0')";
$qry = mysql_query($sql);

echo $sql;
?>