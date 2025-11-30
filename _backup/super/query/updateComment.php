<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id		= cegahInject($_POST["id"]);
  $idnews	= cegahInject($_POST["idnews"]);  
  $inputDate= yyyymmdd($_POST["inputDate"]);
$nama		= cegahInject($_POST["nama"]);
  $email	= cegahInject($_POST["email"]);
  $website	= cegahInject($_POST["website"]);
  $comment	= cegahInject(urldecode($_POST["comment"]));
  $status	= cegahInject($_POST["status"]);

  $sql="UPDATE tb_comment SET id_news='".$idnews."',tanggal='".$inputDate."',nama='".$nama."',email='".$email."',website='".$website."', comment='".$comment."', status='".$status."' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
?>
