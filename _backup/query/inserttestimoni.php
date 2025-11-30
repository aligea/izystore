<?php
session_start();
include("../securimage.php");
require_once('../Connections/dbconn.php'); 
require_once('../class/module.php');

$tanggal=date("Y-m-d");
$nama=$_POST['nama'];
$kota = $_POST["kota"];
$pesan=$_POST['pesan'];
$email=$_POST['email'];
$captcha=$_POST['captcha'];



if($_SESSION['securimage_code_value']==$captcha){
$captchaValue = true;
}else{
$captchaValue = false;
}

if($captchaValue == true) {
mysql_select_db($database_dbconn, $dbconn);
$sql2="INSERT INTO tb_testi(tanggal,nama,pesan,email, kota) values ('".$tanggal."','".$nama."','".$pesan."','".$email."', '" . $kota . "')";
$qry2 = mysql_query($sql2) or die(mysql_error());
echo($sql2);
} else {
}





?>