<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $kodelayout	= cegahInject($_POST["kodelayout"]);
  $namalayout	= cegahInject($_POST["namalayout"]);
  $widthsize	= cegahInject($_POST["widthsize"]);
  $hightsize	= cegahInject($_POST["hightsize"]);


  $sql="INSERT INTO tb_imgsize(kodelayout,namalayout,widthsize,hightsize) VALUES('$kodelayout', '$namalayout','$widthsize', '$hightsize')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
