<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $name				= cegahInject($_POST["name"]);
  $module			= cegahInject($_POST["module"]);
  $posisi			= cegahInject($_POST["posisi"]);

  $sql="INSERT INTO tb_layout(name,module,posisi) VALUES('$name','$module','$posisi')"; 
  $qry = mysql_query($sql) or die(mysql_error());
  echo $sql;
  exit;
  
?>
