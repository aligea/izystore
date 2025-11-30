<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $nama				= cegahInject($_POST["nama"]);
  $ymid				= cegahInject($_POST["ymid"]);
  $jabatan 			= cegahInject($_POST["jabatan"]);
  $namafile			= cegahInject($_POST["namafile"]);
  $namafile2		= cegahInject($_POST["namafile2"]);

  $sql="INSERT INTO tb_ym(nama,ymid,jabatan,gambar_off,gambar_on) VALUES('$nama','$ymid','$jabatan','$namafile','$namafile2')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
