<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
  $kartu	 		= cegahInject($_POST["kartu"]);
  $type		 		= cegahInject($_POST["type"]);
  $operator	 		= cegahInject($_POST["operator"]);
  $status	 		= cegahInject($_POST["status"]);
  $keterangan 		= cegahInject($_POST["keterangan"]);
  $namafile	 		= cegahInject($_POST["namafile"]);

  $sql="UPDATE tb_kartu SET kartu='".$kartu."',type='".$type."', keterangan='".$keterangan."', status='".$status."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
  echo $sql;
?>
