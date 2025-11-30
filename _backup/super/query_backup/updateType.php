<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $path		 		= cegahInject($_POST["path"]);
  $id	 			= cegahInject($_POST["id"]);

  $sql="INSERT INTO tb_type (kategori,proid, type, jenis) VALUES ( 'kategori$id','$path','Isi type','text' )";
  $qry = mysql_query($sql) or die(mysql_error());  

  $sql="select id from tb_type order by id desc limit 0,1";
  $qry=mysql_query($sql);
  $row=mysql_fetch_array($qry);
  
?>
