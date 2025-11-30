<?php
//-- router
$app->get('/confpayment', 'getview')->name('confpayment-view');
$app->post('/confpayment', 'postview')->name('confpayment-view');

$app->get('/confpayment/add', 'getadd')->name('confpayment-insert');
$app->post('/confpayment/add', 'postadd')->name('confpayment-insert');

$app->get('/confpayment/edit/:id', 'getedit')->name('confpayment-update');
$app->post('/confpayment/edit/:id', 'postedit')->name('confpayment-update');

$app->post('/confpayment/data', 'fetchdata')->name('confpayment-view-query');
$app->post('/confpayment/validate', 'validate')->name('novalidate');
$app->post('/confpayment/query-insert', 'insertdata')->name('confpayment-insert-query');
$app->post('/confpayment/query-update', 'updatedata')->name('confpayment-update-query');
$app->post('/confpayment/query-delete', 'deletedata')->name('confpayment-delete-query');

//-- controller
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$data = izy::load('tb_confirm', $id);
	$databank = izy::getAll("SELECT * FROM tb_bank", array());
	
	$smarty->assign('data', $data);
	$smarty->assign('databank', $databank);
	$smarty->display(basepath.'/modules/confpayment/edit-confpayment.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$data = izy::load('tb_confirm', $id);
	$databank = izy::getAll("SELECT * FROM tb_bank", array());
	
	$smarty->assign('data', $data);
	$smarty->assign('databank', $databank);
	$smarty->assign('content', basepath.'/modules/confpayment/edit-confpayment.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_confirm where id=?', array($dataid));	
		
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

	// get email from nofak
	$row = izy::findOne('tb_headtrans', 'nofak=?', array($request->params('nofak')));
	$tanggal = explode('-', $request->params('tanggal'));

	$obj = izy::dispense('tb_confirm');
  	$obj->bank_tujuan = $request->params('bank_tujuan');
  	$obj->email = $row->email;
  	$obj->bank = $request->params('bank');
  	$obj->name = $request->params('name');
  	$obj->inv_no = $request->params('nofak');
  	$obj->tanggal = $tanggal[2].'-'.$tanggal[1].'-'.$tanggal[0];
  	$obj->total = $request->params('total');
  	$obj->keterangan = $request->params('keterangan');
  	$obj->no_rekening = $request->params('no_rekening');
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
	$tanggal = explode('-', $request->params('tanggal'));

	$obj = izy::load('tb_confirm', $request->params('id'));
	$obj->bank_tujuan = $request->params('bank_tujuan');
  	$obj->bank = $request->params('bank');
  	$obj->name = $request->params('name');
  	// $obj->inv_no = $request->params('nofak');
  	$obj->tanggal = $tanggal[2].'-'.$tanggal[1].'-'.$tanggal[0];
  	$obj->total = $request->params('total');
  	$obj->keterangan = $request->params('keterangan');
  	$obj->no_rekening = $request->params('no_rekening');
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
	
	$row = izy::findOne('tb_confirm', 'inv_no=?', array($request->params('nofak')));
	$row_trans = izy::findOne('tb_headtrans', 'nofak=?', array($request->params('nofak')));

	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'nofak';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This invoice number already submit.!";
	}elseif ($row_trans->id == '' && $row->id != $id) {
		$arrayToJs[$i][0] = 'nofak';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This invoice not registered.!";
	}
	else{
		$arrayToJs[$i][0] = 'nofak';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$databank = izy::getAll("SELECT * FROM tb_bank", array());

	$smarty->assign('databank',$databank);
	$smarty->display(basepath.'/modules/confpayment/add-confpayment.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$databank = izy::getAll("SELECT * FROM tb_bank", array());

	$smarty->assign('databank',$databank);
	$smarty->assign('content', basepath.'/modules/confpayment/add-confpayment.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$barisdiinginkan = $request->params('jumlahbaris');
	$filterdata = $request->params('pilihfilter');
	$halaman = $request->params('halaman');
	$status = $request->params('status');
	$cari = $request->params('cari');

	$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
	$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

	$filter_status = ($status != "") ? " AND A.status = $status " : "";

	$db = mysqliConnection();
	$sql = "SELECT  B.* ,A.*, IF(B.nama IS NOT NULL,CONCAT(B.nama,', ',B.rekening),' - ') as rekening_tujuan, format(A.total,0) as total
	FROM tb_confirm A LEFT JOIN  tb_bank B ON A.bank_tujuan = B.id
	WHERE A.id IS NOT NULL $filter_query $filter_status 
	ORDER BY A.tanggal ASC ";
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

	$smarty->display(basepath.'/modules/confpayment/view-confpayment.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('content', basepath.'/modules/confpayment/view-confpayment.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function email_konfirmasi_status(){

}


?>