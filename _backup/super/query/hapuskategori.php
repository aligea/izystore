<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id 		= cegahInject($_POST["id"]);

  $sql="delete from tb_type where kategori='$id'";
  $qry=mysql_query($sql);
  
  $sql="delete from tb_kategoritype where id='$id'";
  $qry=mysql_query($sql);
  
  echo $sql;
?>
