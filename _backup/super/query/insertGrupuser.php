<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $grupuser 		= cegahInject($_POST["grupuser"]);


  $sql="INSERT INTO tb_grupuser(grupuser) VALUES('$grupuser')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
