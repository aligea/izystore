<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
 // Ambil variabel pada $_POST
  $tanggal	= yyyymmdd(cegahInject($_POST["tanggal"]);
  $nama		= cegahInject($_POST["nama"]);
  $email	= cegahInject($_POST["email"]);
  $website	= cegahInject($_POST["website"]);
  $pesan	= cegahInject($_POST["pesan"]);
  $status	= cegahInject($_POST["status"]);
	
  $sql="INSERT INTO tb_guestbook(tanggal,nama,email,website,pesan,status) VALUES('$tanggal','$nama','$email','$website', '$pesan','$status')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
