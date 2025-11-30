<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
 // $idproduk		= cegahInject($_POST["idproduk"]);
  $selcat			= cegahInject($_POST["selcat"]);

  $sql = "UPDATE tb_products_catproducts SET category_id='".$selcat."' WHERE product_id='".$id."'";
  $qry = mysql_query($sql) or die(mysql_error());  
?>
