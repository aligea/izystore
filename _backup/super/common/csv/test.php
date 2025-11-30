<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  $sqlfield		="select * from tb_detailcsv";
  $qryfield		=mysql_query($sqlfield);
  $rowfield		=mysql_fetch_field($qryfield);
	echo $rowfield['name'];
?>