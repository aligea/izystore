<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $page  		= cegahInject($_POST["page"]);
  $title		= cegahInject($_POST["title"]);
  $content 		= urldecode($_POST["content"]); 
  $status		= cegahInject($_POST["publikasi"]);
  $id			= cegahInject($_POST["id"]);
  $keyword		= cegahInject($_POST["keyword"]);
  $description	= cegahInject($_POST["description"]);

  $sql="UPDATE tb_pages SET page='$page', title='$title', content='$content', status='$status', keyword='" . $keyword . "', description='" . $description . "' WHERE id='$id'"; 
  $qry = mysql_query($sql) or die(mysql_error());
  
?>
