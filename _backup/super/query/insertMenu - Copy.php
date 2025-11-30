<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $groupmenu 		= cegahInject($_POST["groupmenu"]);
  $namamenu 		= cegahInject($_POST["namamenu"]);
  $namamodule 		= cegahInject($_POST["namamodule"]);
  $linkmenu 		= cegahInject($_POST["linkmenu"]);
  $status 			= cegahInject($_POST["status"]);
  $tambah 			= cegahInject($_POST["tambah"]);
  $ubah		 		= cegahInject($_POST["ubah"]);
  $hapus		 	= cegahInject($_POST["hapus"]);
  $tampil		 	= cegahInject($_POST["tampil"]);
  $cetak		 	= cegahInject($_POST["cetak"]);
  $namafile	 		= cegahInject($_POST["namafile"]);

  $sql="INSERT INTO tb_menu(namamenu,idgroup,linkmenu,namamodule,status,tambah,ubah,hapus,tampil,cetak,namafile) VALUES('$namamenu','$groupmenu','$linkmenu', '$namamodule', '$status','$tambah', '$ubah','$hapus','$tampil', '$cetak','$namafile')"; 
  echo $sql; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
