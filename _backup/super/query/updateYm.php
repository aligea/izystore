<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
  $nama				= cegahInject($_POST["nama"]);
  $ymid				= cegahInject($_POST["ymid"]);
  $jabatan 			= cegahInject($_POST["jabatan"]);
  $namafile			= cegahInject($_POST["namafile"]);
  $namafile2		= cegahInject($_POST["namafile2"]);

  $sql="UPDATE tb_ym SET nama='".$nama."', ymid='".$ymid."',jabatan='".$jabatan."',gambar_on='".$namafile2."',gambar_off='".$namafile."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
?>
