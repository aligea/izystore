<?php
session_start();
require_once("../Connections/dbconn.php");
require_once("../class/module.php");


$numbering=numbering("tb_setting","nomor")+1;
$nofak=digitangka("FKT",$numbering,3);
$tanggal = date("Y-m-d");

$email			= $_SESSION['session_emailUser'];
$sex 			= $_SESSION['session_sexUser'];
$nama 			= $_SESSION['session_namaUser'];
$email 			= $_SESSION['session_emailUser'];
$alamat 		= $_SESSION['session_alamatUser'];
//$kabupaten		= $_SESSION["session_kabupatenUser"];
//$kecamatan 		= $_SESSION["session_kecamatanUser"];
$negara			= $_SESSION["session_negaraUser"];
$grupUser 		= $_SESSION['session_grupUser'];
$kodePosUser	= $_SESSION["session_kodeposUser"];
$kotaUser		= $_SESSION["session_kotaUser"];
$telponUser		= $_SESSION["session_telponUser"];
$hpUser			= $_SESSION["session_hpUser"];
$ymUser			= $_SESSION["session_ymUser"];

// simpan headtrans
$sqlcart="SELECT A.	product_id, A.basketsession, A.id, B.id,B.name,B.price, count(*) as totqty FROM tb_carts A INNER JOIN tb_products B ON A.product_id = B.id where basketsession='" .$_SESSION['PHPSESSID'] . "' group by A.product_id ";
$qrycart= mysql_query($sqlcart);
while($rowcart=mysql_fetch_array($qrycart)){ 
	$sql="INSERT INTO tb_detailtrans(nofak, email, qty, barang, harga) VALUES('".$nofak."','".$_SESSION['session_emailUser']."','".$rowcart['totqty']."','".$rowcart['product_id']."','".$rowcart['price']."')";
	mysql_query($sql);
	$subtotal 		+= $rowcart['totqty'] * $rowcart['price'];
}
//simpan dettrans


$sql="INSERT INTO tb_headtrans(email,nofak,tanggal,total,status,alamat, kota) VALUES('".$_SESSION["session_emailUser"]."','$nofak','$tanggal', '$subtotal', 'pending','".$_SESSION['alamat']."','".$_SESSION['kota']."')"; 
$qry=mysql_query($sql);


$sqldeletesession="DELETE from tb_carts where basketSession='" .$_SESSION['PHPSESSID'] . "'";
$qrydeletesession=mysql_query($sqldeletesession);

echo $sqlcart;
/*$to=$row_profil['email1']; // Kirim email ke Owner
$from=$_SESSION['cust_email'];
$nama=$_SESSION['cust_nama'];
$message="Transaksi dari " . $_SESSION['cust_nama'] ." dengan Nomor Faktur ". $nofak . " Sebesar ". $_SESSION['totalInvoice']  ;
email($from, $to, $nama, $message);
*/



unset($_SESSION['session_sexUser']);
unset($_SESSION['session_alamatUser']);
unset($_SESSION["session_kabupatenUser"]);
unset($_SESSION["session_kecamatanUser"]);
unset($_SESSION["session_negaraUser"]);
unset($_SESSION['session_grupUser']);
unset($_SESSION["session_kodeposUser"]);
unset($_SESSION["session_kotaUser"]);
unset($_SESSION["session_telponUser"]);
unset($_SESSION["session_hpUser"]);
unset($_SESSION["session_ymUser"]);

?>