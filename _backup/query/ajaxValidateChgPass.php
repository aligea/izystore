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

if($captchaValue==true){		// validate??
	$arrayToJs[0][0] = 'txtcaptcha';
	$arrayToJs[0][1] = true;			// RETURN TRUE
	$arrayToJs[0][2] = "";
			// RETURN ARRAY WITH success
}else{
	$arrayToJs[0][0] = 'txtcaptcha';
	$arrayToJs[0][1] = false;
	$arrayToJs[0][2] = "Kode Captcha salah " . $_GET["password3"];
}

	if($_GET["password3"] != $_GET["password2"]){
		$arrayToJs[1][0] = 'password3';
		$arrayToJs[1][1] = false;
		$arrayToJs[1][2] = "konfirmasi password harus sama dengan password baru";
	}
	else{
		$arrayToJs[1][0] = 'password3';
		$arrayToJs[1][1] = true;
		$arrayToJs[1][2] = "";
	}
	
	if(empty($_GET["password2"])){
		$arrayToJs[2][0] = 'password2';
		$arrayToJs[2][1] = false;
		$arrayToJs[2][2] = "Masukkan password baru";
	}




	echo json_encode($arrayToJs);

?>