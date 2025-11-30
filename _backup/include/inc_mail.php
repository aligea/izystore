<?php 
require_once('../Connections/dbconn.php'); 
require_once('../class/module.php');

mysql_select_db($database_dbconn, $dbconn);
$query_recuser = "SELECT * FROM dbuser WHERE username= 'admin'";

$recuser = mysql_query($query_recuser, $dbconn) or die(mysql_error());
$row_recuser = mysql_fetch_assoc($recuser);


$email = $row_recuser['email1'];

// Always set content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";

// More headers
$headers .= 'From: <'.$_POST['txtemail'].'>' . "\r\n";
$toadmin =  $row_recuser['email1'];
$subjectadmin  ="Message from " .  $_POST['txtnama'];
mail($toadmin, $subjectadmin, $_POST['txtcomment'], $headers);	// kirim untuk vendor 
redirect("../?mod=sent");
?>