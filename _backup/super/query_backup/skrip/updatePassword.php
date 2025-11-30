<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $password2  		= cegahInject($_POST["password2"];

  $sql="UPDATE tb_setting SET password='".$password2."' WHERE id='1'"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
