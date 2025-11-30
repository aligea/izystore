<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $nama		= cegahInject($_POST["nama"];
  $id		= cegahInject($_POST["id"];
  $idcamat	= cegahInject($_POST["idcamat"];

  $sql="UPDATE tb_kelurahan SET nama='".$nama."', idcamat='".$idcamat."'  WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
