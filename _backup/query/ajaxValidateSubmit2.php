<?php
session_start();
require("../securimage.php");
require("../Connections/dbconn.php");
require("../class/module.php.php");

$img = new Securimage();


/* RECEIVE VALUE */
$captchaValue=$_GET['txtcaptcha'];
$validateValue 	= $img->check($_POST['code']);;


$validateError= "This username is already taken";
$validateSuccess= "This username is available";



	/* RETURN VALUE */
	$arrayToJs = array();
	$arrayToJs[0] = array();
	$arrayToJs[1] = array();

if($captchaValue == $validateValue){		// validate??
	$arrayToJs[0][0] = 'txtcaptcha';
	$arrayToJs[0][1] = true;			// RETURN TRUE
	$arrayToJs[0][2] = "Captcha is ok";
			// RETURN ARRAY WITH success
}else{
	$arrayToJs[0][0] = 'txtcaptcha';
	$arrayToJs[0][1] = false;
	$arrayToJs[0][2] = "Captcha is not ok";
}




	echo json_encode($arrayToJs);

?>