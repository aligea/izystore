<?php
session_start();
require_once("class/module.php");

if(!isset($_SESSION['session_grupuserAdmin']) OR !isset($_SESSION['session_namaAdmin'])){
include "login.php";
}else{
include "main.php";
}

?>
