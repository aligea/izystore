<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $idpoll	 		= cegahInject($_POST["idpoll"]);
  $opt1		 		= cegahInject($_POST["opt1"]);
  $opt2		 		= cegahInject($_POST["opt2"]);
  $opt3		 		= cegahInject($_POST["opt3"]);
  $opt4		 		= cegahInject($_POST["opt4"]);
  $opt5		 		= cegahInject($_POST["opt5"]);

  if($opt1!=""){
  $sql="INSERT INTO tb_option(pilihan,idpoll) VALUES('$opt1','$idpoll')"; 
  $qry = mysql_query($sql) or die(mysql_error());
  }
  
  if($opt2!=""){
  $sql="INSERT INTO tb_option(pilihan,idpoll) VALUES('$opt2','$idpoll')"; 
  $qry = mysql_query($sql) or die(mysql_error());
  }

  if($opt3!=""){
  $sql="INSERT INTO tb_option(pilihan,idpoll) VALUES('$opt3','$idpoll')"; 
  $qry = mysql_query($sql) or die(mysql_error());
  }
  
  if($opt4!=""){
  $sql="INSERT INTO tb_option(pilihan,idpoll) VALUES('$opt4','$idpoll')"; 
  $qry = mysql_query($sql) or die(mysql_error());
  }

  if($opt5!=""){
  $sql="INSERT INTO tb_option(pilihan,idpoll) VALUES('$opt5','$idpoll')"; 
  $qry = mysql_query($sql) or die(mysql_error());
  }
    
  
?>
