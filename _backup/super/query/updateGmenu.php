<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
  $groupmenu 		= cegahInject($_POST["groupmenu"]);
  $keterangan 		= cegahInject(urldecode($_POST["keterangan"]));
  $status	 		= cegahInject($_POST["status"]);
  $urut		 		= cegahInject($_POST["urut"]);
  $url		 		= cegahInject($_POST["url"]);
  $namafile	 		= cegahInject($_POST["namafile"]);

  $sql="UPDATE tb_gmenu SET namafile='".$namafile."', groupmenu='".$groupmenu."', keterangan='".$keterangan."',urut='".$urut."', status='".$status."', images='".$images."', url='".$url."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
  
?>
