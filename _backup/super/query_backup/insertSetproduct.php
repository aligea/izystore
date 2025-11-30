<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $backcolor	= cegahInject($_POST["backcolor"]);
  $backposition	= cegahInject($_POST["backposition"]);
  $backrepeat	= cegahInject($_POST["backrepeat"]);
  $productlist	= cegahInject($_POST["productlist"]);
  $productrow	= cegahInject($_POST["productrow"]);

  $sql="INSERT INTO tb_setproduct(backcolor,backposition,backrepeat,productlist,productrow) VALUES('$backcolor', '$backposition','$backrepeat', '$productlist', '$productrow')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
