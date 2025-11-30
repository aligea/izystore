<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $page = cegahInject($_POST["page"];
  $title= cegahInject($_POST["title"];
  $content= cegahInject($_POST["content"];
  $publikasi= cegahInject($_POST["publikasi"];

  $sql="INSERT INTO tb_pages(page, title, content, status) VALUES('$page','$title','$content','$publikasi')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
