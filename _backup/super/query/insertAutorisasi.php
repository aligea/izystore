<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  // Ambil variabel pada $_POST
  $grupuser 		= cegahInject($_POST["grupuser"];
  $idmenu 			= cegahInject($_POST["idmenu"];
  $tambah 			= cegahInject($_POST["tambah"];
  $ubah		 		= cegahInject($_POST["ubah"];
  $hapus		 	= cegahInject($_POST["hapus"];
  $tampil		 	= cegahInject($_POST["tampil"];
  $cetak		 	= cegahInject($_POST["cetak"];
  $sql1="select * from tb_menu where id=$idmenu";
  $qry1 = mysql_query($sql1) or die(mysql_error());
  $row=mysql_fetch_array($qry1);
  $linkmenu			=$row['linkmenu'];

  $sql="INSERT INTO tb_autorisasi(grupuser,idmenu, linkmenu,tambah,ubah,hapus,tampil,cetak) VALUES('$grupuser','$idmenu','$linkmenu','$tambah', '$ubah','$hapus','$tampil', '$cetak')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
