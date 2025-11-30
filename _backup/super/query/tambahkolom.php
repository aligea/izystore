<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id 		= cegahInject($_POST["id"]);

  $sql="INSERT INTO tb_detailcsv(kolom,urutan,status,csvid) VALUES('NAMA FIELD', '1', '1','$id')"; 
  $qry = mysql_query($sql) or die(mysql_error());
  
  $sql="select * from tb_detailcsv where csvid='$id' order by id desc  limit 0,1";
  $qry=mysql_query($sql);
  $row=mysql_fetch_array($qry);
  
  echo $row['id'];
?>
