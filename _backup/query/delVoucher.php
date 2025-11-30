<?php  

  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
include "../Connections/dbconn.php";
include "../class/module.php";
require_once("../class/json.php");


//hapus voucher
$subtotal = $_POST['subtotal'];
$jlh_discount = $_POST['jlh_discount'];

$totaltanpadiscount = $subtotal + $jlh_discount;

echo $totaltanpadiscount;

?>