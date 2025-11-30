<?php
//-- router
$app->get('/rating', 'getview')->name('rating-view');
$app->post('/rating', 'postview')->name('rating-view');

$app->get('/rating/add', 'getadd')->name('rating-insert');
$app->post('/rating/add', 'postadd')->name('rating-insert');

$app->get('/rating/edit/:id', 'getedit')->name('rating-update');
$app->post('/rating/edit/:id', 'postedit')->name('rating-update');

$app->post('/rating/data', 'fetchdata')->name('rating-view-query');
$app->post('/rating/validate', 'validate')->name('novalidate');
$app->post('/rating/query-insert', 'insertdata')->name('rating-insert-query');
$app->post('/rating/query-update', 'updatedata')->name('rating-update-query');
$app->post('/rating/query-delete', 'deletedata')->name('rating-delete-query');
$app->post('/rating/query-delete-selected-items', 'deleteSelectedItems')->name('room-delete-query');

//-- controller
function deleteSelectedItems(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();
	izy::begin();
	try {
		$dataid = $request->params('dataid');
		foreach ($dataid as $key => $value) {
			izy::exec('delete from tb_rating where id=?', array($value));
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

	$data = izy::load('tb_rating', $id);
	$dataProduct = izy::load('tb_products', $data['id_produk']);
	$dataCustomer = izy::load('tb_customer', $data['id_user']);

	$smarty->assign('data', $data);
	$smarty->assign('produk', $dataProduct);
	$smarty->assign('customer', $dataCustomer);
	$smarty->display(basepath.'/modules/rating/edit-rating.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_rating', $id);
	$dataProduct = izy::load('tb_products', $data['id_produk']);
	$dataCustomer = izy::load('tb_customer', $data['id_user']);

	$smarty->assign('data', $data);
	$smarty->assign('produk', $dataProduct);
	$smarty->assign('customer', $dataCustomer);
	$smarty->assign('content', basepath.'/modules/rating/edit-rating.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_rating where id=?', array($dataid));	
		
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

	$obj = izy::dispense('tb_rating');
	$obj->id_produk = $request->params('kodeproduk');
	$obj->id_user = $request->params('kodecustomer');
	$obj->rating = $request->params('rating');
	$obj->title = $request->params('title');
	$obj->description = $request->params('description');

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

	$obj = izy::load('tb_rating', $request->params('id'));
	$obj->id_produk = $request->params('kodeproduk');
	$obj->id_user = $request->params('kodecustomer');
	$obj->rating = $request->params('rating');
	$obj->title = $request->params('title');
	$obj->description = $request->params('description');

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
	
	$row = izy::findOne('tb_rating', 'id_produk=? AND id_user = ? ', array($request->params('produk'),$request->params('user')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'produk';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "user cannot rating a product twice.!";
	}else{
		$arrayToJs[$i][0] = 'produk';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->display(basepath.'/modules/rating/add-rating.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('content', basepath.'/modules/rating/add-rating.tpl');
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
	$sql = "SELECT C.nama as nama_user, P.name as nama_produk, A.*
	FROM tb_rating A LEFT JOIN tb_customer C ON A.id_user = C.id LEFT JOIN tb_products P ON id_produk = P.id 
	WHERE A.id IS NOT NULL $filter_query
	ORDER BY A.time DESC ";
	$rs = $db->query($sql) or die($db->error);

	$jumlahdata = $rs->num_rows;
	$jumlahhalaman = ceil($jumlahdata / $barisdiinginkan);

	$databody = izy::getAll($sql.$limit_query);
	$datasetting["jumlahdata"] = $jumlahdata;
	$datasetting["jumlahhalaman"] = $jumlahhalaman;

	// d($sql);

	$result = array();
	$result['datahead'] = array();
	$result['databody'] = $databody;
	$result['datasetting'] = $datasetting;
	echo json_encode($result);
}

function postview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->display(basepath.'/modules/rating/view-rating.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('content', basepath.'/modules/rating/view-rating.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

?>