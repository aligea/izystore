<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
  $nama 			= cegahInject($_POST["nama"]);
  $email	 		= cegahInject($_POST["email"]);
  $pesan 			= cegahInject(urldecode($_POST["pesan"]));

  $sql="UPDATE tb_testi SET nama='".$nama."',email='".$email."',pesan='".$pesan."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
?>
