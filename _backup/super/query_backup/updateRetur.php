<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $nomor			= $_POST["nomor"];
  $inputDate 		= yyyymmdd($_POST["inputDate"]);
  $keterangan 		= $_POST["keterangan"];

  $sql="UPDATE tb_nomorcantik SET tgl_retur='".$inputDate."',status='', keterangan='".$keterangan."' WHERE nomor='".$nomor."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
?>
