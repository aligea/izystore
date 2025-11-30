<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
  $groupmenu 		= cegahInject($_POST["groupmenu"]);
  $setting	 		= cegahInject($_POST["setting"]);
  $namamenu 		= cegahInject($_POST["namamenu"]);
  $keterangan 		= cegahInject($_POST["keterangan"]);
  $namamodule 		= cegahInject($_POST["namamodule"]);
  $linkmenu 		= cegahInject($_POST["linkmenu"]);
  $status 			= cegahInject($_POST["status"]);
  $urut 			= cegahInject($_POST["urut"]);
  $namafile	 		= cegahInject($_POST["namafile"]);

  $sql="UPDATE tb_menu SET idgroup='".$groupmenu."',namafile='".$namafile."', namamenu='".$namamenu."', setting='".$setting."', keterangan='".$keterangan."', namamodule='".$namamodule."', linkmenu='".$linkmenu."', status='".$status."', urut='".$urut."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
  echo $sql;
?>
