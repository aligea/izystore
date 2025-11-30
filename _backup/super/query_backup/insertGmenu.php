<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $groupmenu 		= cegahInject($_POST["groupmenu"]);
  $url		 		= cegahInject($_POST["url"]);
  $images	 		= cegahInject($_POST["images"]);
  $keterangan 		= cegahInject(urldecode($_POST["keterangan"]));
  $status	 		= cegahInject($_POST["status"]);
  $namafile	 		= cegahInject($_POST["namafile"]);


  $sql="INSERT INTO tb_gmenu(groupmenu,namafile,keterangan,images,status,url) VALUES('$groupmenu','$namafile','$keterangan','$images','$status','$url')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
