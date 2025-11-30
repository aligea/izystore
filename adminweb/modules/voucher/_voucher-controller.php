<?php
//-- router
$app->get('/voucher', 'getview')->name('voucher-view');
$app->post('/voucher', 'postview')->name('voucher-view');

$app->get('/voucher/add', 'getadd')->name('voucher-insert');
$app->post('/voucher/add', 'postadd')->name('voucher-insert');

$app->get('/voucher/edit/:id', 'getedit')->name('voucher-update');
$app->post('/voucher/edit/:id', 'postedit')->name('voucher-update');

$app->post('/voucher/data', 'fetchdata')->name('voucher-view-query');
$app->post('/voucher/validate', 'validate')->name('novalidate');
$app->post('/voucher/query-insert', 'insertdata')->name('voucher-insert-query');
$app->post('/voucher/query-update', 'updatedata')->name('voucher-update-query');
$app->post('/voucher/query-delete', 'deletedata')->name('voucher-delete-query');
$app->post('/voucher/query-delete-selected-items', 'deleteSelectedItems')->name('room-delete-query');

//-- controller
function deleteSelectedItems(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();
	izy::begin();
	try {
		$dataid = $request->params('dataid');
		foreach ($dataid as $key => $value) {
			izy::exec('delete from tb_voucher where id=?', array($value));	
		}
		
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::getAll("SELECT A.* , DATE_FORMAT(tanggal_dari,'%d-%m-%Y') as tanggal_dari , DATE_FORMAT(tanggal_sampai,'%d-%m-%Y') as tanggal_sampai  
	FROM tb_voucher A where A.id = $id");
	
	$data = array_shift($data);

	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/voucher/edit-voucher.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::getAll("SELECT A.* , DATE_FORMAT(tanggal_dari,'%d-%m-%Y') as tanggal_dari , DATE_FORMAT(tanggal_sampai,'%d-%m-%Y') as tanggal_sampai  
	FROM tb_voucher A where A.id = $id");

	$data = array_shift($data);
	
	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/voucher/edit-voucher.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_voucher where id=?', array($dataid));	
		
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}

function insertdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$tanggal_dari = explode('-', $request->params('tanggal_dari'));
	$tanggal_sampai = explode('-', $request->params('tanggal_sampai'));

	$obj = izy::dispense('tb_voucher');
	$obj->nofak = $request->params('nofak');
	$obj->kode = strtoupper(substr( md5(time()),-8));
	$obj->nama = $request->params('nama');
	$obj->disc = $request->params('disc');
	$obj->price = $request->params('price');
	$obj->tanggal_dari = $tanggal_dari[2].'-'.$tanggal_dari[1].'-'.$tanggal_dari[0];
	$obj->tanggal_sampai = $tanggal_sampai[2].'-'.$tanggal_sampai[1].'-'.$tanggal_sampai[0];
	$obj->status = $request->params('status');

	$result = "";
	izy::begin();
	try {
		$data_id = izy::store($obj);

		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}

function updatedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$tanggal_dari = explode('-', $request->params('tanggal_dari'));
	$tanggal_sampai = explode('-', $request->params('tanggal_sampai'));

	$obj = izy::load('tb_voucher', $request->params('id'));
	$obj->nama = $request->params('nama');
	$obj->disc = $request->params('disc');
	$obj->price = $request->params('price');
	$obj->tanggal_dari = $tanggal_dari[2].'-'.$tanggal_dari[1].'-'.$tanggal_dari[0];
	$obj->tanggal_sampai = $tanggal_sampai[2].'-'.$tanggal_sampai[1].'-'.$tanggal_sampai[0];
	$obj->status = $request->params('status');

	$result = "";
	izy::begin();
	try {
		$data_id = izy::store($obj);

		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}

function validate(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$id = $request->params('id');


	$arrayToJs = array();
	$i = 0;
	
	$row = izy::findOne('tb_voucher', 'email=?', array($request->params('vouchername')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'kode';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "Kode Voucher sudah pernah ada.!";
	}else{
		$arrayToJs[$i][0] = 'kode';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->display(basepath.'/modules/voucher/add-voucher.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('content', basepath.'/modules/voucher/add-voucher.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$barisdiinginkan = $request->params('jumlahbaris');
	$filterdata = $request->params('pilihfilter');
	$halaman = $request->params('halaman');
	$cari = $request->params('cari');

	$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
	$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

	$db = mysqliConnection();
	$sql = "SELECT A.* , DATE_FORMAT(tanggal_dari,'%d-%m-%Y') as tanggal_dari , DATE_FORMAT(tanggal_sampai,'%d-%m-%Y') as tanggal_sampai  
	FROM tb_voucher A 
	WHERE A.id IS NOT NULL $filter_query $filter_kategory
	ORDER BY  A.id DESC ";
	$rs = $db->query($sql) or die($db->error);

	$jumlahdata = $rs->num_rows;
	$jumlahhalaman = ceil($jumlahdata / $barisdiinginkan);

	$databody = izy::getAll($sql.$limit_query);
	$datasetting["jumlahdata"] = $jumlahdata;
	$datasetting["jumlahhalaman"] = $jumlahhalaman;

	$result = array();
	$result['datahead'] = array();
	$result['databody'] = $databody;
	$result['datasetting'] = $datasetting;
	echo json_encode($result);
}

function postview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->display(basepath.'/modules/voucher/view-voucher.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('content', basepath.'/modules/voucher/view-voucher.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}
?>