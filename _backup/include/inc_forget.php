<?php
require_once('../Connections/dbconn.php'); 
require_once('../class/module.php');
include("../securimage.php");

$img = new Securimage();
$valid = $img->check($_POST['code']);

if($valid == true) {
mysql_select_db($database_dbconn, $dbconn);
$sql0 = "SELECT * FROM dbmahasiswa WHERE username='".$_POST['txtnim']."'";
$qry0 = mysql_query($sql0);
$nrow0= mysql_num_rows($qry0);
if($nrow0 > 0){
	$row0=mysql_fetch_array($qry0);
	if($row0['username']==$_POST['txtnim'] AND $row0['email']==$_POST['txtemail']){

		// Always set content-type when sending HTML email
		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
		
		// More headers Email ke admin
		$headers .= 'From: < ITMI >' . "\r\n";
		$toadmin =  'info@itmi.ac.id';
		$subjectadmin  ="Message from Portal ITMI";
		$pesan = "<p>Salam,</p>
				  <p>Berikut adalah password anda untuk mengakses ke website ITMI, Silahkan di simpan dengan benar atau diganti password dengan yang mudah diingat oleh anda sendiri. Terima kasih.<br>". $row0['password'] ."
				  </p><p>Hormat kami,</p><p>ITMI administrator</p>";
		mail($toadmin, $subjectadmin, $pesan, $headers);	// kirim untuk vendor 
		redirect("../?mod=success");
}else{
	redirect("?mod=error&amp;id=7");
}


?>