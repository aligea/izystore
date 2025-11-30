<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id		= cegahInject($_POST["id"]);
  $nama		= cegahInject($_POST["nama"]);
  $alamat	= cegahInject($_POST["alamat"]);
  $telp		= cegahInject($_POST["telp"]);
  $fax		= cegahInject($_POST["fax"]);
  $email	= cegahInject($_POST["email"]);
  $pic		= cegahInject(urldecode($_POST["pic"]));
  $hp		= cegahInject($_POST["hp"]);
  $emailpic	= cegahInject($_POST["emailpic"]);

  $sql="UPDATE tb_dealer SET nama='".$nama."', alamat='".$alamat."', telp='".$telp."', fax='".$fax."', email='".$email."', pic='".$pic."', hp='".$hp."', emailpic='".$emailpic."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
?>
