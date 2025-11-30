<?php
if (!$_POST)exit("Access is forbidden.");
?>
<?php
session_start();
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
require_once ("../koneksi/koneksi.php");
require_once ("../class/module.php");

//-- deklarasi variable umum/post/get
$id = cegahInject($_POST["id"]);
$nofak = cegahInject($_POST["nofak"]);
$email = cegahInject($_POST["email"]);
$tracking = cegahInject($_POST["tracking"]);
$status = cegahInject($_POST["status"]);
$kulirservice = cegahInject($_POST["kulirservice"]);
$gambar_shipping = cegahInject($_POST["image"]);
$ongkir = (int) cegahInject($_POST['ongkir']);
$total = (int) cegahInject($_POST['total']);
$catatan = cegahInject($_POST['catatan']);
$update_by = $_SESSION['session_emailAdmin'];
$update_on = date('Y-m-d G:i:s');

$is_delivered = cegahInject($_POST['is_delivered']);
$delivered_date = cegahInject($_POST['delivered_date']);

if ($status == 'pending') {
	$tracking = $tracking;
  $ongkir = 0;
  $kulirservice = '';
  $catatan = '';
}
$grandtotal = $ongkir + $total; 

$sql = "UPDATE tb_headtrans SET

status = '$status',
tracking ='$tracking', 
kulirservice ='$kulirservice', 
gambar_shipping ='$gambar_shipping',
ongkir = '$ongkir',
catatan = '$catatan',
update_by = '$update_by', 
update_on = '$update_on',
grandtotal = '$grandtotal',
is_delivered = '$is_delivered',
delivered_date = '$delivered_date'  

WHERE id = '$id'
";
$qry = mysql_query($sql) or die(mysql_error());

echo 'berhasil';
?>
