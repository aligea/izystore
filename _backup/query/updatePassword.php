<?php
  session_start();

  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../Connections/dbconn.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $password2  		= $_POST["password2"];

  $sql="UPDATE tb_customer SET password='".$password2."' WHERE email='".$_SESSION['session_emailUser']."'"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  echo $sql;
?>
