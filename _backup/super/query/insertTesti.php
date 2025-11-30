<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $nama				= cegahInject($_POST["nama"]);
  $email			= cegahInject($_POST["email"]);
  $pesan			= cegahInject(urldecode($_POST["pesan"]));
  $tanggal			= date("Y-m-d");
  $sql="INSERT INTO tb_testi(nama,email,pesan,tanggal) VALUES('$nama','$email','$pesan','$tanggal')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
