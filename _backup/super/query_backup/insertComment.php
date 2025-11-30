<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $idnews	= cegahInject($_POST["idnews"]);
  $inputDate= yyyymmdd($_POST["inputDate"]);
  $nama		= cegahInject($_POST["nama"]);
  $email	= cegahInject($_POST["email"]);
  $website	= cegahInject($_POST["website"]);
  $comment	= cegahInject(urldecode($_POST["comment"]));
  $status	= cegahInject($_POST["status"]);


  $sql="INSERT INTO tb_comment(id_news,tanggal,nama,email,website,comment,status) VALUES('$idnews','$inputDate','$nama','$email','$website', '$comment','$status')"; 
  $qry = mysql_query($sql) or die(mysql_error());
?>
