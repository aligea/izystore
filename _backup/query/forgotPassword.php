<?php
	session_start();
	require_once("../Connections/dbconn.php");
	require_once("../class/module.php");
	
	$sql		= "SELECT password FROM tb_customer WHERE username = '" . $_POST["username"] . "'";
	$res		= mysql_query($sql);
	$ds			= mysql_fetch_array($res);
	$message	= "<p>Password anda adalah : <h3>" . $ds["password"] . "</h3></p>";
	//echo $message;
	kirim_email($_POST["username"], "Konfirmasi Lupa Password", "<span>" . $message . "</span>", get_setting("email"));
?>