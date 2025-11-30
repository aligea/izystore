<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $nama 	= cegahInject($_POST["nama"];
  $kode		= cegahInject($_POST["kode"];
  $pendidikan	= cegahInject($_POST["pendidikan"];

  $sql="INSERT INTO tb_jabatan(nama, kode, pendidikan) VALUES('$nama','$kode','$pendidikan')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
