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
	$arrayToJs[2] = array();
	$arrayToJs[3] = array();
	$arrayToJs[4] = array();
	$arrayToJs[5] = array();
	$arrayToJs[6] = array();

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
	
	if(empty($_GET["nama"])){
		$arrayToJs[1][0] = 'nama';
		$arrayToJs[1][1] = false;
		$arrayToJs[1][2] = "Nama required";
	}
	if(empty($_GET["email"])){
		$arrayToJs[2][0] = 'email';
		$arrayToJs[2][1] = false;
		$arrayToJs[2][2] = "Email required";
	}
	if(empty($_GET["alamat"])){
		$arrayToJs[3][0] = 'alamat';
		$arrayToJs[3][1] = false;
		$arrayToJs[3][2] = "Alamat required";
	}
	if(empty($_GET["phone"])){
		$arrayToJs[4][0] = 'phone';
		$arrayToJs[4][1] = false;
		$arrayToJs[4][2] = "Phone required";
	}
	if(empty($_GET["kota"])){
		$arrayToJs[5][0] = 'kota';
		$arrayToJs[5][1] = false;
		$arrayToJs[5][2] = "Kota required";
	}
	if(empty($_GET["message"])){
		$arrayToJs[6][0] = 'message';
		$arrayToJs[6][1] = false;
		$arrayToJs[6][2] = "Message required";
	}



	echo json_encode($arrayToJs);

?>