<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $nama  		= cegahInject($_POST["nama"];
  $alamat		= cegahInject($_POST["alamat"];
  $email 		= cegahInject($_POST["email"]; 
  $kota			= cegahInject($_POST["kota"];
  $telpon	 	= cegahInject($_POST["telpon"];
  $validasi		= cegahInject($_POST["validasi"];
  $format	 	= cegahInject($_POST["format"];
  $digit	 	= cegahInject($_POST["digit"];

  $sql="UPDATE tb_setting SET nama='".$nama."', alamat='".$alamat."', email='".$email."', kota='".$kota."', telpon='".$telpon."', validasi='".$validasi."', format='".$format."', digit='".$digit."' WHERE id='1'"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
