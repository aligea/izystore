<?php
	include("../Connections/dbconn.php");
	$email = $_POST["email"];
	
	$sql_cek = "SELECT * FROM tb_newsletter_receiver WHERE email = '" . $email . "'";
	$res_cek = mysql_query($sql_cek);
	if(mysql_num_rows($res_cek) == 0){
		$sql = "INSERT INTO tb_newsletter_receiver(email, iscustomer) VALUES('" . $email . "', 0)";
		mysql_query($sql);
	}
?>