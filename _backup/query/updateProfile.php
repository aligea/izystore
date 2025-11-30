<?php
  session_start();

  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../Connections/dbconn.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $username  		= $_POST["username"];
  $nama		  		= $_POST["nama"];
  $sex		  		= $_POST["sex"];
  $alamat	  		= $_POST["alamat"];
  $kota		  		= $_POST["kota"];
  $negara	  		= $_POST["negara"];
  $kodepos	  		= $_POST["kodepos"];
  $phone	  		= $_POST["phone"];
  $hp		  		= $_POST["hp"];
  $ym		  		= $_POST["ym"];
  $subscribe		= $_POST["subscribe"];

  $sql="UPDATE tb_customer SET  nama ='".$nama."', sex='".$sex."', alamat = '".$alamat."', kota='".$kota."', negara='".$negara."', kodepos='".$kodepos."', telpon ='".$phone."', hp='".$hp."', ym='".$ym."' where email='".$username."'"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
	//=========================================== proses pemasukkan data untuk newsletter ================================================
	/* 1. Hapus data dia dari tb_newsletter_receiver */
	mysql_query("DELETE FROM tb_newsletter_receiver WHERE email = '" . $username . "'");
	echo("langg : " . $subscribe);
	/* 2. Tambahkan dia kedalam tb_newsletter_receiver dengan field iscustomer = 1, jika $subscribe = 1 */
	if($subscribe == 1)
		mysql_query("INSERT INTO tb_newsletter_receiver(email, iscustomer) VALUES('" . $username . "', '1')");
	//====================================================================================================================================
	
  //echo $sql;
?>
