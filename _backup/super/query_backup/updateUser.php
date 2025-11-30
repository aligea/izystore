<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
  $email			= cegahInject($_POST["email"]);
  $ym				= cegahInject($_POST["ym"]);
  $grupuser			= cegahInject($_POST["grupuser"]);
  $nama				= cegahInject($_POST["nama"]);
  $password			= cegahInject($_POST["password"]);
  $alamat			= cegahInject($_POST["alamat"]);
  $telp				= cegahInject($_POST["telp"]);
  $sex				= cegahInject($_POST["sex"]);

  $sql="UPDATE tb_user SET email='".$email."', grupuser='".$grupuser."', ym='".$ym."', nama='".$nama."', password='".$password."', alamat='".$alamat."', telp='".$telp."', sex='".$sex."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
?>
