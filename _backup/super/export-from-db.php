<?php
session_start();
include "koneksi/koneksi.php";
include "class/module.php";
include "class/export-xls.class.php";

//-- sisip ali (07-05-2014)
function exportMysqlToXls($filename, $sql) {
	$filename = ($filename == "") ? "export.xls" : $filename;
	$xls = new ExportXLS($filename);
	$qry = mysql_query($sql) or die(mysql_error());

	$kolom = array();
	$i = 0;
	while ($rowfield = mysql_fetch_field($qry)) {
		$kolom[$i] = $rowfield -> name;
		$i++;
	}

	//-- head
	$xls -> addHeader($kolom);

	//-- body/data
	$data = array();
	$i = $j = 0;
	while ($rowdata = mysql_fetch_array($qry)) {
		for ($i = 0; $i < count($kolom); $i++) {
			//-- fix string yg depannya pake angka 0
			$s = (substr($rowdata[$kolom[$i]], 0, 1) === "0") ? "'" : "";
			
			$data[$j][$kolom[$i]] = $s.$rowdata[$kolom[$i]];
		}

		$xls -> addRow($data[$j]);
		$j++;
	}

	//-- output
	$xls -> sendFile();
}

function exportMysqlToCsv_2($filename, $sql) {
	$csv_terminated = "\n";
	$csv_separator = ",";
	$csv_enclosed = '"';
	$csv_escaped = "\\";
	$sql_query = $sql;

	if ($filename == "") {
		$filename = "export.csv";
	}
	// Gets the data from the database
	$result = mysql_query($sql_query) or die(mysql_error());
	$fields_cnt = mysql_num_fields($result);
	$schema_insert = '';
	for ($i = 0; $i < $fields_cnt; $i++) {
		$l = $csv_enclosed . str_replace($csv_enclosed, $csv_escaped . $csv_enclosed, stripslashes(mysql_field_name($result, $i))) . $csv_enclosed;
		$schema_insert .= $l;
		$schema_insert .= $csv_separator;
	}// end for
	$out = trim(substr($schema_insert, 0, -1));
	$out .= $csv_terminated;
	// Format the data
	while ($row = mysql_fetch_array($result)) {
		$schema_insert = '';
		for ($j = 0; $j < $fields_cnt; $j++) {
			if ($row[$j] == '0' || $row[$j] != '') {
				if ($csv_enclosed == '') {
					$schema_insert .= $row[$j];
				} else {
					$schema_insert .= $csv_enclosed . str_replace($csv_enclosed, $csv_escaped . $csv_enclosed, $row[$j]) . $csv_enclosed;
				}
			} else {
				$schema_insert .= '';
			}
			if ($j < $fields_cnt - 1) {
				$schema_insert .= $csv_separator;
			}
		}// end for
		$out .= $schema_insert;
		$out .= $csv_terminated;
	}// end while
	header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
	header("Content-Length: " . strlen($out));
	// Output to browser with appropriate mime type, you choose ;)
	header("Content-type: text/x-csv");
	//header("Content-type: text/csv");
	//header("Content-type: application/csv");
	header("Content-Disposition: attachment; filename=$filename");
	echo $out;
	exit ;
}
//--

if(!isset($_SESSION['session_emailAdmin']) || $_SESSION['session_emailAdmin'] == ""){
	redirect('index.php');
}

//-- deklarasi variabel
$type = cegahInject($_REQUEST['type']);
$tb_name = cegahInject($_REQUEST['tb_name']);
$filename = cegahInject($_REQUEST['filename']);

if($type == 'xls'){
	$filename .= ".xls";
	if($tb_name == 'headtrans'){
		$sql = " SELECT A.waktu, A.nofak as faktur, A.email, A.status, A.total as subtotal, A.totalberat, A.ongkir, A.grandtotal, A.kulirservice as Delivery, A.tracking as no_tracking, A.atas_nama, A.alamat as alamat_pengiriman, A.kota as kota_pengiriman, A.kodepos, A.telepon
			FROM tb_headtrans A
			ORDER BY tanggal DESC
		";
		exportMysqlToXls($filename, $sql);
	}
}

?>