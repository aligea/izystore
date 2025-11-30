<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
  // Ambil variabel pada $_POST  
  $inputDate		= yyyymmdd($_POST["inputDate"]);
  $namafile			= cegahInject($_POST["namafile"]);
  $status			= cegahInject($_POST["status"]);
  $keterangan		= cegahInject(urldecode($_POST["description"])); 
  $judul			= cegahInject($_POST["judul"]);
  $kategori			= cegahInject($_POST["kategori"]);

  $sql="UPDATE tb_download SET judul='".$judul."',status='".$status."',kategori='".$kategori."', keterangan='".$keterangan."', namafile='".$namafile."', tanggal='".$inputDate."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
  echo($sql);
?>
