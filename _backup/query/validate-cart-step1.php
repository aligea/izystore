<?php
session_start();
require_once('../Connections/dbconn.php'); 
require_once('../class/module.php');

//-- deklarasi variabel umum/get/post
$arrayToJs = array();

$arrayToJs[0] = "status";
$arrayToJs[1] = false;
$arrayToJs[2] = "OK";


//-- cek produk2 nya valid gak



//-- cek grandtotal ny gmn



//-- cek lokasi nya sesuai gak dengan data kurirnya


echo json_encode($arrayToJs);
?>