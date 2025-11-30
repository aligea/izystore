<?php
//-- router
$app->get('/ym', 'getview')->name('ym-view');
$app->post('/ym', 'postview')->name('ym-view');
$app->get('/ym/add', 'getadd')->name('ym-insert');
$app->post('/ym/add', 'postadd')->name('ym-insert');
$app->get('/ym/edit/:id', 'getedit')->name('ym-update');
$app->post('/ym/edit/:id', 'postedit')->name('ym-update');
$app->post('/ym/data', 'fetchdata')->name('ym-view-query');
$app->post('/ym/validate', 'validate')->name('novalidate');
$app->post('/ym/query-insert', 'insertdata')->name('ym-insert-query');
$app->post('/ym/query-update', 'updatedata')->name('ym-update-query');
$app->post('/ym/query-delete', 'deletedata')->name('ym-delete-query');
$app->post('/ym/query-delete-selected-items', 'deleteSelectedItems')->name('room-delete-query');

//-- controller
function deleteSelectedItems(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();
	izy::begin();
	try {
		$dataid = $request->params('dataid');
		foreach ($dataid as $key => $value) {
			izy::exec('delete from tb_ym where id=?', array($value));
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
	$data = izy::load('tb_ym', $id);
	
	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/ym/edit-ym.tpl');
}
function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$data = izy::load('tb_ym', $id);
	
	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/ym/edit-ym.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}
function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();
	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
			izy::exec('delete from tb_ym where id=?', array($dataid));
		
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
	$obj = izy::dispense('tb_ym');
	$obj->nama = $request->params('nama');
	$obj->ymid = $request->params('ymid');
	$obj->gambar_off = str_replace(baseurlroot, '[baseurlroot]', $request->params('gambar_off'));
	$obj->gambar_on = str_replace(baseurlroot, '[baseurlroot]', $request->params('gambar_on'));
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
	$obj = izy::load('tb_ym', $request->params('id'));
	$obj->nama = $request->params('nama');
	$obj->ymid = $request->params('ymid');
	$obj->gambar_off = str_replace(baseurlroot, '[baseurlroot]', $request->params('gambar_off'));
	$obj->gambar_on = str_replace(baseurlroot, '[baseurlroot]', $request->params('gambar_on'));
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
	
	$row = izy::findOne('tb_ym', 'ymid=?', array($request->params('ymid')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'ymid';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "YM id ini sudah terdaftar sebelumnya.!";
	}else{
		$arrayToJs[$i][0] = 'ymid';
		$arrayToJs[$i][1] = true;
	}
	
		echo json_encode($arrayToJs);
};
function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->display(basepath.'/modules/ym/add-ym.tpl');
}
function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('content', basepath.'/modules/ym/add-ym.tpl');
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
	$sql = "SELECT A.*
	FROM tb_ym A
	WHERE A.id IS NOT NULL $filter_query $filter_kategory
	ORDER BY A.nama ASC ";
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
	$smarty->display(basepath.'/modules/ym/view-ym.tpl');
}
function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('content', basepath.'/modules/ym/view-ym.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}
function fetchGrupym(){
	return izy::getAll("SELECT A.*
		FROM tb_grupym A
		ORDER BY A.grupym ASC");
}
?>