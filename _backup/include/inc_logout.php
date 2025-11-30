<?php 
session_start();
include "module.php";
$_SESSION['session_user']="";
$_SESSION['session_namauser']="";
redirect("index.php");
?>