<?php
session_start();
require_once("../Connections/dbconn.php");
require_once("../class/module.php");
require_once("../class/PHPMailer/class.phpmailer.php");

/* 
penyesuaian. (hybrid-method) cart disimpan di db dan disimpan di dalam variabel session (cek query/update-cart.php).
Next project sebaiknya di simpan di variabel session saja. -ali

alamat	Jl. Besar Tembung Gg.Pendidikan No.9
color_product[1]	WHITE
color_product[3]	WHITE
delivery	9
grandtotal_cart	1140000
id_product[1]	1
id_product[3]	3
kodepos	20371
location	5
nama	Ali Bangun Gea
price_product[1]	30000
price_product[3]	10000
qty_product[1]	1
qty_product[3]	6
shippingfee_cart	300000
shippingfee_value	300000
size_product[1]	S
size_product[3]	S
subtotal_cart	90000
telepon	08566020716
totalshippingfee_cart	1050000
totalweight_cart	3.5
totalweight_product[1]	0.5
totalweight_product[3]	3
weight_product[1]	0.5
weight_product[3]	0.5
*/

cek_login_customer();


//-- deklarasi variabel umum/get/post
$numbering = numbering("tb_setting", "nomor") + 1;
$nofak = digitangka("FKT", $numbering, 3);
$tanggal = date("Y-m-d");
$waktu = date("Y-m-d G:i:s");
$email = $username = $_SESSION['login_customer']['email'];
$subtotal = cegahInject($_POST['subtotal_cart']);
$grandtotal = cegahInject($_POST['grandtotal_cart']);
$totalweight_cart = cegahInject($_POST['totalweight_cart']);
$location = cegahInject($_POST['location']);
$atas_nama = cegahInject($_POST['nama']);
$ongkir = cegahInject($_POST['totalshippingfee_cart']);
$totalberat = cegahInject($_POST['totalweight_cart']);
$status = 'pending';
$alamat = cegahInject($_POST['alamat']);
$kodepos = cegahInject($_POST['kodepos']);
$telepon = cegahInject($_POST['telepon']);


//-- ambil data setting 
$sql = "SELECT * FROM tb_setting ";
$qry = mysql_query($sql) or die(mysql_error());
$row_setting = mysql_fetch_array($qry);
mysql_free_result($qry);


//-- ambil data tarif pengiriman barang
$sql = "SELECT A.*, B.nama as kurirservice
FROM tb_tarif A INNER JOIN tb_kurir B ON A.idKurir = B.id
WHERE A.id = '$location'
";
$qry = mysql_query($sql) or die(mysql_error());
$row_tarifkurir = mysql_fetch_array($qry);
mysql_free_result($qry);

$kota = $row_tarifkurir['daerah'] . ", " . $row_tarifkurir['provinsi'];
$kulirservice = $row_tarifkurir['kurirservice'];

$ket_ongkir = "$kulirservice, $totalberat KG";

//-- simpan ke detailtrans
$no = 1;
foreach ($_POST['id_product'] as $key => $value) {
	$qty = cegahInject($_POST['qty_product'][$key]);
	$barang = cegahInject($_POST['id_product'][$key]);
	$harga = cegahInject($_POST['price_product'][$key]);
	$info = json_encode(array('color'=>cegahInject($_POST['color_product'][$key]), 'size'=>cegahInject($_POST['size_product'][$key]), 'weight'=>cegahInject($_POST['weight_product'][$key])));
	$sql = "INSERT INTO tb_detailtrans
	(nofak, email, qty, barang, harga, info)
	VALUES
	('$nofak', '$email', '$qty', '$barang', '$harga', '$info')
	";
	$qry = mysql_query($sql) or die(mysql_error());
	$total += ($qty * $harga);
	$total_qty += $qty;
	$tbody .= "
	<tr>
		<td>$no.</td>
	    <td>".$_SESSION[session_id()]['carts'][$key]['judul']."</td>
	    <td align=\"right\">Rp. ".number_format($harga)."</td>
	    <td align=\"right\">".number_format($qty)."</td>
	    <td align=\"right\"> ".number_format($qty * $harga)."</td>
	</tr>
	";
	$no++;
}
$tabel = "<table cellpadding=\"2\" cellspacing=\"2\" border=\"1\">
	<thead>
	<tr>
		<th>No.</th>
	    <th>Nama Produk</th>
	    <th>Harga</th>
	    <th>Jumlah</th>
	    <th>Total Harga</th>
	</tr>
	</thead>
	<tbody>".$tbody."</tbody>
	<tfoot>
	<tr>
		<td colspan=\"3\">Total Belanja</td>
	    <td align=\"right\">".$total_qty."</td>
	    <td align=\"right\">".number_format($subtotal)."</td>
	</tr>
	<tr>
		<td colspan=\"3\">Ongkos Kirim</td>
	    <td align=\"right\">".$ket_ongkir."</td>
	    <td align=\"right\">".number_format($ongkir)."</td>
	</tr>
	<tr style=\"font-weight:bold;\">
		<td colspan=\"4\">Grandtotal</td>
	    <td align=\"right\">Rp. ".number_format($grandtotal)."</td>
	</tr>
	</tfoot>
	</table>
";


//-- simpan ke headtrans
$sql="INSERT INTO tb_headtrans
(username, email, nofak, tanggal, waktu, total, grandtotal, ongkir, totalberat, status, alamat, kota, kulirservice, kodepos, atas_nama, telepon) 
VALUES
('$username', '$email', '$nofak', '$tanggal', '$waktu', '$subtotal', '$grandtotal', '$ongkir', '$totalberat', '$status', '$alamat', '$kota',  '$kulirservice', '$kodepos', '$atas_nama', '$telepon') 
";
$qry = mysql_query($sql) or die(mysql_error());



//-- hapus headcart
$sqldeleteheadcarts = "DELETE from tb_headcarts where session='" .session_id(). "'";
$qrydeleteheadcarts = mysql_query($sqldeleteheadcarts) or die(mysql_error());


//-- hapus cart
$sqldeletesession = "DELETE from tb_carts where basketSession='" .session_id(). "'";
$qrydeletesession = mysql_query($sqldeletesession) or die(mysql_error());


//-- ambil data page (template email)
$sql = "SELECT * FROM tb_pages WHERE page = 'email-faktur' ";
$qry = mysql_query($sql) or die(mysql_error() . '-5');
$row_page = mysql_fetch_array($qry);
mysql_free_result($qry);


//-- REPLACE variabel template di email
$subject = $row_page['title'] . " $nofak";
$message = $row_page['content'];
$message = str_replace('{$nama_customer}', $atas_nama, $message);
$message = str_replace('{$no_faktur}', $nofak, $message);
$message = str_replace('{$tanggal_trans}', $tanggal, $message);
$message = str_replace('{$total_trans}', number_format($grandtotal), $message);
$message = str_replace('{$tabel_detail_trans}', $tabel, $message);


//-- kirim ke email si customer
$headers  = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
//$headers .= "Reply-To: $to <$to>\r\n"; 
//$headers .= "Return-Path: $to <$to>\r\n"; 
$headers .= "From: ".$row_setting['nama']. "\r\n";
	
echo mail($_SESSION['login_customer']['email'], $subject, $message, $headers);
echo mail($row_setting['email'], $subject, $message, $headers);	




//-- unset session
unset($_SESSION[session_id()]);

die();
exit();
?>