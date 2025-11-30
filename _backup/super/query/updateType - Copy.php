<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $kategori 		= cegahInject($_POST["kategori"]);
  $type		 		= cegahInject($_POST["type"]);
  $id	 			= cegahInject($_POST["id"]);

  $sql="UPDATE tb_type SET kategori='".$kategori."',type='".$type."',jenis='text' WHERE id='".$id."'";
  $qry = mysql_query($sql) or die(mysql_error());  
	echo $sql;  
  $sql="select id from tb_type order by id desc limit 0,1";
  $qry=mysql_query($sql);
  $row=mysql_fetch_array($qry);
  echo $row['id'];
  
?>
