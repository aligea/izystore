<?php
session_start();
include("../securimage.php");
require_once('../Connections/dbconn.php'); 
require_once('../class/module.php');


if(strtoupper($_SESSION['securimage_code_value'])==strtoupper($_GET['txtcaptcha'])){
$captchaValue = true;
}else{
$captchaValue = false;
}


$validateError= "Maaf, Kode Captcha salah";
$validateSuccess= "Kode Captcha sudah benar";



	/* RETURN VALUE */
	$arrayToJs = array();
	$arrayToJs[0] = array();
	$arrayToJs[1] = array();

if($captchaValue==true){		// validate??
	$arrayToJs[0][0] = 'txtcaptcha';
	$arrayToJs[0][1] = true;			// RETURN TRUE
	$arrayToJs[0][2] = "Kode Captcha valid";
			// RETURN ARRAY WITH success
}else{
	$arrayToJs[0][0] = 'txtcaptcha';
	$arrayToJs[0][1] = false;
	$arrayToJs[0][2] = "Kode Captcha salah";
}

	/* VALIDATING 'username' index 1 */
	$sql_username	= "SELECT * FROM tb_customer WHERE username = '" . $_GET["username"] . "'";
	$res_username	= mysql_query($sql_username);
	if(mysql_num_rows($res_username) == 0){
		$arrayToJs[1][0] = 'username';
		$arrayToJs[1][1] = false;
		//$arrayToJs[1][2] = "Username tidak ditemukan";
	}




	echo json_encode($arrayToJs);

?>