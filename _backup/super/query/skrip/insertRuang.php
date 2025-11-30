<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $sekolah		= cegahInject($_POST["sekolah"];
  $ruang		= cegahInject($_POST["ruang"];
  $peserta		= cegahInject($_POST["peserta"];
  $sisa			= cegahInject($_POST["peserta"];

  $sql="INSERT INTO tb_ruang(sekolah, ruang, qty, sisa) VALUES('$sekolah', '$ruang', '$peserta', '$sisa')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
