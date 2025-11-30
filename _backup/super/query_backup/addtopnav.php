<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $sql="INSERT INTO tb_menu_top(parent_id, name, pageid, url, urut, status, page) VALUES('0','Navigasi topmenu', '','','','1','page')"; 
  $qry = mysql_query($sql) or die(mysql_error());
  
  $sql="select * from tb_menu_top order by id desc LIMIT 0,1";
  $qry=mysql_query($sql);
  $row=mysql_fetch_array($qry);
  
  echo $row['id'];
?>
