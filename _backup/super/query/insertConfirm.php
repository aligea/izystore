<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $email	= cegahInject($_POST["email"]); 
  $inputDate= yyyymmdd($_POST["inputDate"]);
$invoice	= cegahInject($_POST["invoice"]);
  $total	= cegahInject($_POST["total"]);


  $sql="INSERT INTO tb_confirm(email,inv_no,tanggal,total) VALUES('$email', '$invoice','$inputDate', '$total')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
