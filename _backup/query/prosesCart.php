<?php
session_start();
require_once("../Connections/dbconn.php");
require_once("../class/module.php");


$numbering=numbering("tb_setting","nomor")+1;
$nofak=digitangka("FKT",$numbering,3);
$tanggal = date("Y-m-d");

//Mengambil data dari tb_headcarts
$sqlheadcarts		= "select * from tb_headcarts where session = '".session_id()."'";
$qryheadcarts		= mysql_query($sqlheadcarts);
$rowheadcarts		= mysql_fetch_array($qryheadcarts);

//================== GUNAKAN VARIABLE DI BAWAH UNTUK MENGIRIM EMAIL KONFIRMASI SESUAI DENGAN DATA YANG DIISI PADA STEP 2 ====================
$nama_to_send = $rowheadcarts['atas_nama'];
$alamat_to_send = $rowheadcarts['alamat'];
//===========================================================================================================================================


// simpan headtrans
$sqlcart="SELECT A.	product_id, A.basketsession, A.id, B.id,B.name,B.price, count(*) as totqty FROM tb_carts A INNER JOIN tb_products B ON A.product_id = B.id where basketsession='" .session_id() . "' group by A.product_id ";
$qrycart= mysql_query($sqlcart);
while($rowcart=mysql_fetch_array($qrycart)){ 
	$sql1="INSERT INTO tb_detailtrans(nofak, email, qty, barang, harga) VALUES('".$nofak."','".$_SESSION['session_emailUser']."','".$rowcart['totqty']."','".$rowcart['product_id']."','".$rowcart['price']."')";
	mysql_query($sql1);
	$subtotal 		+= $rowcart['totqty'] * $rowcart['price'];
}

$sqlvoucher = "update from tb_voucher set status='0' where kode ='".$voucher."'";
$qryvoucher = mysql_query($sqlvoucher);

//simpan dettrans


$sql="INSERT INTO tb_headtrans(email,nofak,tanggal,total,status,alamat, kota,bank,kulirservice, kodepos, atas_nama, telepon) VALUES('".$_SESSION["session_emailUser"]."','$nofak','$tanggal', '$subtotal', 'pending','".$rowheadcarts['alamat']."','".$rowheadcarts['kota']."','".$rowheadcarts['bank']."','".$rowheadcarts['kurir']."', '" . $rowheadcarts['kodepos'] . "', '" . $rowheadcarts['atas_nama'] . "', '" . $rowheadcarts['telepon'] . "')"; 
$qry=mysql_query($sql);


//Menonaktifkan voucher

$sqlvoucher = "update tb_voucher set status='0' where kode ='".$rowheadcarts['voucher']."'";
$qryvoucher	= mysql_query($sqlvoucher);

$sqldeleteheadcarts="DELETE from tb_headcarts where session='" .session_id(). "'";
$qrydeleteheadcarts=mysql_query($sqldeleteheadcarts);


$sqldeletesession="DELETE from tb_carts where basketSession='" .session_id(). "'";
$qrydeletesession=mysql_query($sqldeletesession);

/* KIRIM EMAIL KONFIRMASI */
$message		= "
				<h2>Confirmation of the purchasing products with the following details :</h2>
				<table border='1' style='border-collapse:collapse;' cellpadding='5' cellspacing='0'>
				<tr>
					<td>PRODUCT</td>
					<td>QTY</td>
				</tr>
				";
	//============================================= diganti dengan data yang diisi si step 2 ==================================================
	$sql_cika_cika		= "SELECT * FROM tb_customer WHERE username = '" . $_SESSION["session_emailUser"] . "'";
	$res_cika_cika		= mysql_query($sql_cika_cika);
	$ds					= mysql_fetch_array($res_cika_cika);
	//============================================ TIDAK DISUNAKAN LAGI, TAPI JANGAN DIHAPUS ==================================================
	
	$sql_table_pesanan	= "SELECT B.name AS name, A.qty AS qty
							FROM tb_detailtrans A, tb_products B
							WHERE A.barang = B.id AND A.nofak = '" . $nofak . "'";
	$res_table_pesanan	= mysql_query($sql_table_pesanan);
	while($ds_table_pesanan = mysql_fetch_array($res_table_pesanan)){
		$message	.= "<tr>";
		$message	.= "<td>" . $ds_table_pesanan['name'] . "</td>";
		$message	.= "<td>" . $ds_table_pesanan['qty'] . "</td>";
		$message	.= "</tr>";
	}
	$message		.= "</table>";
	$message		.= "<p>To : <b>" . $nama_to_send . "</b></p>";
	$message		.= "<p>Address : <b>" . $alamat_to_send . "</b></p>";
	$message		.= "<p>No. Invoice : <b>" . $nofak . "</b></p>";
	echo($nofak . "\n" . $message); /* digunakan untuk mengirimkan nomor faktur dari si pembeli untuk ditampilkan pada halaman thanks.php */
	kirim_email(get_setting("email"), "Confirmation of purchasing products", "<span>" . $message . "</span>", $_SESSION["session_emailUser"]);
	kirim_email($_SESSION["session_emailUser"], "Confirmation of purchasing products", "<span>" . $message . "</span>", get_setting("email"));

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