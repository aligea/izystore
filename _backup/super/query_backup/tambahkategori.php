<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id 		= cegahInject($_POST["id"]);


  $sql="INSERT INTO tb_kategoritype(nama,proid) VALUES('Model Type', '$id')"; 
  $qry = mysql_query($sql) or die(mysql_error());
  
  $sql="select * from tb_kategoritype order by id desc";
  $qry=mysql_query($sql);
  $row=mysql_fetch_array($qry);
  
  echo $row['id'];
?>
