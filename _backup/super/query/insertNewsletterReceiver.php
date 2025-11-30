<?php
	include("../koneksi/koneksi.php");
	$email = $_POST["email"];
	$iscustomer = 0;
	if(isset($_POST["iscustomer"]))
		$iscustomer = $_POST["iscustomer"];
		
	$sql_cek = "SELECT * FROM tb_newsletter_receiver WHERE email = '" . $email . "'";
	$res_cek = mysql_query($sql_cek);
	if(mysql_num_rows($res_cek) == 0){
		$sql = "INSERT INTO tb_newsletter_receiver(email, iscustomer) VALUES('" . $email . "', " . $iscustomer . ")";
		mysql_query($sql);
	}
?>