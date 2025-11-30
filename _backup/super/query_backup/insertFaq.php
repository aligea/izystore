<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $tanya 		= cegahInject(urldecode($_POST["tanya"]));
  $jawab 		= cegahInject(urldecode($_POST["jawab"]));


  $sql="INSERT INTO tb_faq(tanya,jawab) VALUES('$tanya','$jawab')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
