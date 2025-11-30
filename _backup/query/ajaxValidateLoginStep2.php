<?php
session_start();
include("../securimage.php");
require_once('../Connections/dbconn.php'); 
require_once('../class/module.php');



	/* RETURN VALUE */
	$arrayToJs = array();
	$arrayToJs[0] = array();
	$arrayToJs[1] = array();

if(empty($_GET["username"])){		// validate??
	$arrayToJs[0][0] = 'username';
	$arrayToJs[0][1] = false;			// RETURN TRUE
	$arrayToJs[0][2] = "Username tidak boleh kosong";
			// RETURN ARRAY WITH success
}
if(empty($_GET["password"])){
	$arrayToJs[1][0] = 'password';
	$arrayToJs[1][1] = false;
	$arrayToJs[1][2] = "Password tidak boleh kosong";
}




	echo json_encode($arrayToJs);

?>