<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $groupmenu 		= cegahInject($_POST["groupmenu"]);
  $setting	 		= cegahInject($_POST["setting"]);
  $namamenu 		= cegahInject($_POST["namamenu"]);
  $namamodule 		= cegahInject($_POST["namamodule"]);
  $linkmenu 		= cegahInject($_POST["linkmenu"]);
  $status 			= cegahInject($_POST["status"]);
  $urut 			= cegahInject($_POST["urut"]);
  $namafile	 		= cegahInject($_POST["namafile"]);

  $sql="INSERT INTO tb_menu(namamenu,setting,idgroup,linkmenu,namamodule,status,urut,namafile) VALUES('$namamenu','$setting','$groupmenu','$linkmenu', '$namamodule', '$status', '$urut','$namafile')"; 
  echo $sql; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
