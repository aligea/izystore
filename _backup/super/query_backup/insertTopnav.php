<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $path		 		= $_GET['id'];
  $status	 		= '1';
  $manual="#";

  $sql="INSERT INTO tb_menu_top (parent_id,name,description,images,status, url,urut,page) VALUES ('".
		$path."','Sub menu','','','1','".$manual."','1','Modulasi')"; 
  $qry = mysql_query($sql) or die(mysql_error());
  
  $sql="select * from tb_menu_top ORDER BY id DESC LIMIT 0,1";
  $qry = mysql_query($sql) or die(mysql_error());
  $row=mysql_fetch_array($qry);  
	
  echo $row['id'];
?>
