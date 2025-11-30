<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $email			= cegahInject($_POST["email"]);
  $grupuser			= cegahInject($_POST["grupuser"]);
  $nama				= cegahInject($_POST["nama"]);
  $ym				= cegahInject($_POST["ym"]);
  $password			= cegahInject($_POST["password"]);
  $alamat			= cegahInject($_POST["alamat"]);
  $telp				= cegahInject($_POST["telp"]);
  $sex				= cegahInject($_POST["sex"]);


  $sql="INSERT INTO tb_user(email,ym,grupuser,nama,password,alamat,telp,sex) VALUES('$email','$ym','$grupuser', '$nama', '$password','$alamat', '$telp', '$sex')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
