<?php
// NOT OK jika sudah validasi , tidak bole muncul
// Jika belum n hari tak bole validasi

  session_start();
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  $email=$_SESSION["session_email"];
  $level=$_SESSION["session_level"];
  
  if($level!="user"){
	  return false;
  }

ceknoform();
redirect("../?mod=page&p=okValid");
?>
