<?php
require_once('../Connections/dbconn.php'); 
require_once('../class/module.php');
include("../securimage.php");

$img = new Securimage();
$valid = $img->check($_POST['code']);

if($valid == true) {
mysql_select_db($database_dbconn, $dbconn);
$sql0 = "SELECT * FROM dbmahasiswa WHERE username='".$_POST['txtusername']."'";
$qry0 = mysql_query($sql0);
$nrow0= mysql_num_rows($qry0);

if($nrow0 > 0){
	redirect("../?mod=error&status=6");	
}

$sql1 = "SELECT max(id) as nid FROM dbmahasiswa"; 
$qry1 = mysql_query($sql1);
$row1 = mysql_fetch_assoc($qry1);

// Always set content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";

// More headers Email ke admin
$headers .= 'From: <'.$_POST['txtusername'].'>' . "\r\n";
$toadmin =  'info@itmi.ac.id';
$subjectadmin  ="Message from " .  $_POST['txtnama'];
$pesan = "";
mail($toadmin, $subjectadmin, $pesan, $headers);	// kirim untuk vendor 

$txtpesanadmin='';

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";

// More headers Email ke admin
$headers .= 'From: <'.$_POST['txtusername'].'>' . "\r\n";
$toadmin =  $_POST['txtusername'];
$subjectadmin  ="Message from ITMI ";
mail($toadmin, $subjectadmin, $txtpesanadmin, $headers);	// kirim untuk vendor 




$sql2="INSERT INTO dbmahasiswa(id,username,nama, alamat, kota, telpon, email,password) VALUES ('".$nid1."','".$_POST['txtusername']."','".$_POST['txtnama']."','".$_POST['txtalamat']."','".$_POST['txtkota']."','".$_POST['txtphone']."','".$_POST['txtusername']."','".$_POST['txtpassword1']."')";
$qry2 = mysql_query($sql2);
redirect("../?mod=success");
echo $sql2;exit;
} else {
    redirect("../?mod=error&status=3");
}

?>