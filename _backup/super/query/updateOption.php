<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id		 		= cegahInject($_POST["id"]);
  $option	 		= cegahInject($_POST["option"]);

  $sql="UPDATE tb_option SET pilihan='$option' WHERE id='".cegahInject($_POST['id'])."'"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
