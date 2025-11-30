<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $title			= cegahInject($_POST["title"]);
  $jenis			= cegahInject($_POST["jenis"]);
  $namafile			= cegahInject($_POST["namafile"]);
  $link				= cegahInject($_POST["link"]);
  $keterangan		= cegahInject(urldecode($_POST["keterangan"]));

  $sql="INSERT INTO tb_banner(title,link,jenis,keterangan,banner) VALUES('$title','$link','$jenis','$keterangan','$namafile')"; 
  $qry = mysql_query($sql) or die(mysql_error());
?>
