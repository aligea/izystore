<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $thumbwidth  		= cegahInject($_POST["thumbwidth"]);
  $thumbheight		= cegahInject($_POST["thumbheight"]);
  $thumbcolumn 		= cegahInject($_POST["thumbcolumn"]); 
  $thumbtotal		= cegahInject($_POST["thumbtotal"]);
  $thumbmargin		= cegahInject($_POST["thumbmargin"]);



  $sql="UPDATE tb_setting SET thumb_width='".$thumbwidth."', thumb_height='".$thumbheight."',thumb_margin='".$thumbmargin."', thumb_total='".$thumbtotal."', thumb_column='".$thumbcolumn."' WHERE id='1'"; 
  $qry = mysql_query($sql) or die(mysql_error());

?>
