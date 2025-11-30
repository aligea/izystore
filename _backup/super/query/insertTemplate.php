<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $nametemp			= cegahInject($_POST["nama"]);
  $nametable		= cegahInject($_POST["nama_table"]);
  $ket		 		= cegahInject($_POST["keterangan"]);
  $sql="INSERT INTO tb_template(nama,nama_table,keterangan) VALUES('$nametemp','$nametable', '$ket')"; 
  echo($sql);
  $qry = mysql_query($sql) or die(mysql_error());
?>
