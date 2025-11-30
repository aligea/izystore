<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $page = cegahInject($_POST["page"]);
  $title= cegahInject($_POST["title"]);
  $content= urldecode($_POST["content"]);
  $publikasi= cegahInject($_POST["publikasi"]);
  $tanggal = date("Y-m-d");
  $keyword = cegahInject($_POST["keyword"]);
  $description = cegahInject($_POST["description"]);

  $sql="INSERT INTO tb_pages(page, title, content, status,tanggal, keyword, description) VALUES('$page','$title','$content','$publikasi','$tanggal', '" . $keyword . "', '" . $description . "')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
