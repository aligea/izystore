<?php
session_start();
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");

$folder = '../../';
include $folder.'koneksi/koneksi.php';
include $folder.'class/module.php';

// Heading
$datahead[] = "";

// Data
$dari_tanggal = yyyymmdd($_REQUEST['dari_tanggal']);
$sampai_tanggal = yyyymmdd($_REQUEST['sampai_tanggal']);
$status = cegahInject($_REQUEST['status']);

$sql_filter_status = ($status == "") ? "" : " AND A.status = '$status' ";
$sql_filter_tanggal = " AND A.tanggal >= '$dari_tanggal' AND A.tanggal <= '$sampai_tanggal' ";

$sql2 = "SELECT A.tanggal, A.nofak, A.status, B.barang as id_produk, B.qty, B.info, C.name as nama_produk,  C.price, (B.qty * C.price) as total
FROM tb_headtrans A INNER JOIN tb_detailtrans B ON A.nofak = B.nofak INNER JOIN tb_products C ON C.id = B.barang
WHERE A.id IS NOT NULL $sql_filter_tanggal $sql_filter_status
ORDER BY A.tanggal ASC, C.name ASC 
";
	
$qry2 = mysql_query($sql2) or die(mysql_error());

$i = 0;
while ($row3 = mysql_fetch_field($qry2)) {
	$kolom[$i] = $row3 -> name;
	$i++;
}

$grandtotal = $total_qty = 0;
while ($row2 = mysql_fetch_array($qry2)) {
	for ($k = 0; $k < count($kolom); $k++) {
		$dataJson[$i][$kolom[$k]] = $row2[$kolom[$k]];
	}
	$info = json_decode($row2['info'], true);
	$dataJson[$i]['tanggal'] = date('d-m-Y', strtotime($row2['tanggal']));
	$dataJson[$i]['price'] = number_format($row2['price']);
	$dataJson[$i]['warna'] = $info['color'];
	$dataJson[$i]['ukuran'] = $info['size'];
	$dataJson[$i]['total'] = number_format($row2['total']);
	$grandtotal += $row2['total'];
	$total_qty += $row2['qty'];
	$i++;
}

mysql_free_result($qry2);

// Pagination
$datasetting["grandtotal"] = number_format($grandtotal);
$datasetting['total_qty'] = number_format($total_qty);

$data2["datahead"] = $datahead;
$data2["databody"] = $dataJson;
$data2["datasetting"] = $datasetting;
$data2["kv"] = $kv;

echo json_encode($data2);	
die();
exit ;
?>
