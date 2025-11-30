<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
  $name				= cegahInject($_POST["name"]);
  $jenis			= cegahInject($_POST["jenis"]);
  $nilai			= cegahInject($_POST["nilai"]);
  $atas_nama		= cegahInject($_POST["atas_nama"]);
  $namafile			= cegahInject($_POST["namafile"]);

  $sql="INSERT INTO tb_bank(nama,jenis,rekening,atas_nama,logo) VALUES('$name','$jenis','$nilai','$atas_nama','$namafile')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
