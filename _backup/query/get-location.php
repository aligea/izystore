<?php if(!$_POST) exit("No direct access script allowed.");?>
<?php
session_start();
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
require_once("../Connections/dbconn.php");
require_once("../class/module.php");

$idKurir = cegahInject($_POST['idKurir']);

$sql = "SELECT DISTINCT daerah, id, idKurir, provinsi, hargaok FROM tb_tarif WHERE idKurir = '$idKurir' ORDER BY provinsi ASC, daerah ASC";
$qry = mysql_query($sql) or die(mysql_error());
$options = '<option value="">--Select city--</option>';
while($row = mysql_fetch_array($qry)){
	$options .= '<option value="'.$row['id'].'" data-shippingprice="'.$row['hargaok'].'">'.$row['daerah'].', '.$row['provinsi'].'</option>'; 
};
echo $options;
die();
?>