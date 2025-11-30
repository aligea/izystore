<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id		= cegahInject($_POST["id"]);
  $tanggal	= yyyymmdd($_POST["tanggal"]);
  $nama		= cegahInject($_POST["nama"]);
  $email	= cegahInject($_POST["email"]);
  $website	= cegahInject($_POST["website"]);
  $pesan	= cegahInject($_POST["pesan"]);
  $status	= cegahInject($_POST["status"]);

  $sql="UPDATE tb_guestbook SET tanggal='".$tanggal."',nama='".$nama."',email='".$email."',website='".$website."', pesan='".$pesan."', status='".$status."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
?>
