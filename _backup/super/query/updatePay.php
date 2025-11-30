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

  $sql="UPDATE tb_bank SET nama='".$name."',logo='".$namafile."',jenis='".$jenis."',rekening='".$nilai."',atas_nama='".$atas_nama."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
?>
