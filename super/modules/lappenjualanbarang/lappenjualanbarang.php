<?php
//-- router
$app->get('/lappenjualanbarang', 'get_lappenjualanbarang')->name('lappenjualanbarang-view');
$app->post('/lappenjualanbarang', 'post_lappenjualanbarang')->name('lappenjualanbarang-view');
$app->map('/lappenjualanbarang/fetch', 'fetch_lappenjualanbarang')->name('lappenjualanbarang-view')->via('POST', "GET");
$app->map('/lappenjualanbarang/print', 'print_lappenjualanbarang')->name('lappenjualanbarang-view')->via('POST', "GET");
$app->map('/lappenjualanbarang/export', 'export_lappenjualanbarang')->name('lappenjualanbarang-view')->via('POST', "GET");

//-- controller
function post_lappenjualanbarang(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->display(basepath.'/modules/lappenjualanbarang/view-lappenjualanbarang.tpl');
}
function get_lappenjualanbarang(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('content', basepath.'/modules/lappenjualanbarang/view-lappenjualanbarang.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}
function export_lappenjualanbarang(){
	require_once basepath.'/libraries/class/export-xls.class.php';
	require_once basepath.'/libraries/smarty/Smarty.class.php';

	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$jenis_status = $request->params('jenis_status');
	$tglakhir = $request->params('tglakhir');
	$tglmulai = $request->params('tglmulai');
	$type = $request->params('type');

	$where_between = "";
	if ($tglmulai != "" && $tglakhir != "") {
		$temp = explode("-", $tglmulai);
		$tglmulai = $temp[2]."-".$temp[1]."-".$temp[0];
		$temp = explode("-", $tglakhir);
		$tglakhir = $temp[2]."-".$temp[1]."-".$temp[0];
		
		$where_between = " AND B.tanggal BETWEEN '$tglmulai' AND '$tglakhir' ";
	}

	$where_status = "";
	if($jenis_status == "1") {
		$where_status = " AND B.status = 'done' ";
	}elseif ($jenis_status == "0") {
		$where_status = " AND B.status != 'done' ";
	}

	
	$smarty = newSmarty();
	$db = mysqliConnection();
	$sql = "SELECT A.barang, C.name , sum(A.qty) as jumlah, sum(A.totalharga) as total  
			FROM tb_detailtrans A 
			INNER JOIN tb_headtrans B ON B.nofak = A.nofak INNER JOIN tb_products C ON A.barang=C.id 
			WHERE A.barang IS NOT NULL $where_between $where_status
			GROUP BY A.barang
			ORDER BY C.name";

	$rs = $db->query($sql) or die($db->error);

	$filename = $request->params('namafile');
	$filename = ($filename == "") ? "export.xls" : $filename.'.xls';
	$xls = new ExportXLS($filename);
	$kolom = array();

	$i = 0;
	while ($rowfield = $rs->fetch_field()) {
		$kolom[$i] = $rowfield->name;
		$i++;
	}

	//-- head
	$xls -> addHeader($kolom);

	//-- body/data
	$data = array();
	$i = $j = 0;
	while ($rowdata = $rs->fetch_assoc()) {
		for ($i = 0; $i < count($kolom); $i++) {
			$data[$j][$kolom[$i]] = $rowdata[$kolom[$i]];
		}
		

		$xls-> addRow($data[$j]);
		$j++;
	}

	$db = $rs = null;

	//-- output
	$xls -> sendFile();
}
function fetch_lappenjualanbarang(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';

	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$jenis_status = $request->params('jenis_status');
	$tglakhir = $request->params('tglakhir');
	$tglmulai = $request->params('tglmulai');
	$type = $request->params('type');

	$where_between = "";
	if ($tglmulai != "" && $tglakhir != "") {
		$temp = explode("-", $tglmulai);
		$tglmulai = $temp[2]."-".$temp[1]."-".$temp[0];
		$temp = explode("-", $tglakhir);
		$tglakhir = $temp[2]."-".$temp[1]."-".$temp[0];
		
		$where_between = " AND B.tanggal BETWEEN '$tglmulai' AND '$tglakhir' ";
	}

	$where_status = "";
	if($jenis_status == "1") {
		$where_status = " AND B.status = 'done' ";
	}elseif ($jenis_status == "0") {
		$where_status = " AND B.status != 'rejected' ";
	}

	
	$smarty = newSmarty();

	$sql = "SELECT A.barang, C.name , sum(A.qty) as jumlah, sum(A.totalharga) as total  
			FROM tb_detailtrans A 
			INNER JOIN tb_headtrans B ON B.nofak = A.nofak INNER JOIN tb_products C ON A.barang=C.id 
			WHERE A.barang IS NOT NULL $where_between $where_status
			GROUP BY A.barang
			ORDER BY C.name";

	$datalaporan = izy::getAll($sql);

	$smarty->assign('datalaporan', $datalaporan);
	$smarty->display(basepath.'/modules/lappenjualanbarang/post-lappenjualanbarang.tpl');
}
function print_lappenjualanbarang(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	$smarty = newSmarty();

	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$jenis_status = $request->params('jenis_status');
	$tglakhir = $request->params('tglakhir');
	$tglmulai = $request->params('tglmulai');
	$type = $request->params('type');

	$where_between = "";
	if ($tglmulai != "" && $tglakhir != "") {
		$temp = explode("-", $tglmulai);
		$tglmulai_query = $temp[2]."-".$temp[1]."-".$temp[0];
		$temp = explode("-", $tglakhir);
		$tglakhir_query = $temp[2]."-".$temp[1]."-".$temp[0];
		
		$where_between = " AND B.tanggal BETWEEN '$tglmulai_query' AND '$tglakhir_query' ";
	}

	$where_status = "";
	if($jenis_status == "1") {
		$where_status = " AND B.status = 'done' ";
	}elseif ($jenis_status == "0") {
		$where_status = " AND B.status != 'done' ";
	}

	
	$smarty = newSmarty();

	$sql = "SELECT A.barang, C.name , sum(A.qty) as jumlah, sum(A.totalharga) as total  
			FROM tb_detailtrans A 
			INNER JOIN tb_headtrans B ON B.nofak = A.nofak INNER JOIN tb_products C ON A.barang=C.id 
			WHERE A.barang IS NOT NULL $where_between $where_status
			GROUP BY A.barang
			ORDER BY C.name";

	$datalaporan = izy::getAll($sql);


	 //-- ambil data setting
    $setting = izy::getRow('SELECT * FROM tb_setting');
    $allsettings = json_decode($setting['allsettings'], true);

	$smarty->assign("tglmulai", $tglmulai);
	$smarty->assign("tglakhir", $tglakhir);
	$smarty->assign("allsettings", $allsettings);
	$smarty->assign('datalaporan', $datalaporan);
	$smarty->display(basepath.'/modules/lappenjualanbarang/print-lappenjualanbarang.tpl');
}
?>