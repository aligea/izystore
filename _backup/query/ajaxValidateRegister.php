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
if($captchaValue==true){		// validate??
	$arrayToJs[0][0] = 'txtcaptcha';
	$arrayToJs[0][1] = true;			// RETURN TRUE
	$arrayToJs[0][2] = "Captcha valid";
			// RETURN ARRAY WITH success
}else{
	$arrayToJs[0][0] = 'txtcaptcha';
	$arrayToJs[0][1] = false;
	$arrayToJs[0][2] = "Captcha Invalid";
}

	/* VALIDATING 'username' index 1 */
	if(empty($_GET["username"])){
		$arrayToJs[1][0] = 'username';
		$arrayToJs[1][1] = false;
		$arrayToJs[1][2] = "Username required";
	}
	else{
		$sql_username	= "SELECT * FROM tb_customer WHERE username = '" . $_GET["username"] . "'";
		$res_username	= mysql_query($sql_username);
		if(mysql_num_rows($res_username) > 0){
			$arrayToJs[1][0] = 'username';
			$arrayToJs[1][1] = false;
			$arrayToJs[1][2] = "Email/Username not available";
		}
		else{
			$arrayToJs[1][0] = 'username';
			$arrayToJs[1][1] = true;
			$arrayToJs[1][2] = "Email/Username available";
		}
	}
	
	/* VALIDATING 'password' & 'password2' index 2 */
	if(empty($_GET["password"])){
		$arrayToJs[2][0] = 'password';
		$arrayToJs[2][1] = false;
		$arrayToJs[2][2] = "password required";
	}
	else{
		if($_GET["password2"] != $_GET["password"]){
			$arrayToJs[2][0] = 'password2';
			$arrayToJs[2][1] = false;
			$arrayToJs[2][2] = "Konfirmasi password tidak sama";
		}
		else{
			$arrayToJs[2][0] = 'password2';
			$arrayToJs[2][1] = true;
			//$arrayToJs[2][2] = "ok";
		}
	}

	/* VALIDATING 'kodepos' index 3 */
	if(!is_numeric($_GET["kodepos"])){
		$arrayToJs[3][0] = 'kodepos';
		$arrayToJs[3][1] = false;
		$arrayToJs[3][2] = "kode pos harus angka";
	}

	echo json_encode($arrayToJs);

?>