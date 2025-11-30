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

if(empty($_GET["sideusername"])){		// validate??
	$arrayToJs[0][0] = 'sideusername';
	$arrayToJs[0][1] = false;			// RETURN TRUE
	$arrayToJs[0][2] = "Kode Captcha valid";
			// RETURN ARRAY WITH success
}
if(empty($_GET["sidepassword"])){
	$arrayToJs[1][0] = 'sidepassword';
	$arrayToJs[1][1] = false;
	$arrayToJs[1][2] = "Kode Captcha salah";
}




	echo json_encode($arrayToJs);

?>