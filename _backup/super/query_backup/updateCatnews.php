<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id		 		= cegahInject($_POST["id"]);
  $category 		= cegahInject($_POST["category"]);
  $keterangan 		= cegahInject($_POST["keterangan"]);
  $status	 		= cegahInject($_POST["status"]);
  $namafile	 		= cegahInject($_POST["namafile"]);
  $path		 		= cegahInject($_POST["path"]);
  $tanggal	 		= date("Y-m-d");


  $sql="UPDATE tb_catcontent SET name='".$category."', images='".$namafile."', description='".$keterangan."',parent_id='".$path."', status='".$status."', tanggal='".$tanggal."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
?>
