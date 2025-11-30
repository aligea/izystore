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

//-- deklarasi variabel umum/post/post/get
$username = $_SESSION['customer']['username'];
$nofak = cegahInject($_REQUEST['nofak']);
$total = (int) cegahInject($_REQUEST['total']);
$tanggal = cegahInject($_REQUEST['tanggal']);
$tanggal = yyyymmdd($tanggal);

//-- ambil data transaksi di headtrans
$sql = "SELECT * FROM tb_headtrans WHERE nofak = '$nofak' ";
$qry = mysql_query($sql) or die(mysql_error());
$row = mysql_fetch_array($qry);



//-- validasi jumlah pembayaran
if((int)$row['grandtotal'] > $total){
	$arrayToJs[1][0] = 'total';
	$arrayToJs[1][1] = false;
	$arrayToJs[1][2] = 'Jumlah tidak valid';
}else{
	$arrayToJs[1][0] = 'total';
	$arrayToJs[1][1] = true;
	//$arrayToJs[1][2] = 'Jumlah  valid';
}


//-- validasi tanggal transfer
if(strtotime($row['tanggal']) > strtotime($tanggal)){
	$arrayToJs[2][0] = 'tanggal';
	$arrayToJs[2][1] = false;
	$arrayToJs[2][2] = 'Tanggal tidak valid';
}else{
	$arrayToJs[2][0] = 'tanggal';
	$arrayToJs[2][1] = true;
	//$arrayToJs[2][2] = 'Tanggal  valid';
}

echo json_encode($arrayToJs);
?>