<?php
//-- router
$app->get('/transaction', 'getview')->name('transaction-view');
$app->post('/transaction', 'postview')->name('transaction-view');

$app->get('/transaction/export', 'exportdata')->name('transaction-view');
$app->get('/transaction/detail/:id', 'viewdetail')->name('transaction-view');
$app->get('/transaction/print/:id', 'showprintdialog')->name('transaction-view');

$app->get('/transaction/add', 'getadd')->name('transaction-insert');
$app->post('/transaction/add', 'postadd')->name('transaction-insert');

$app->get('/transaction/edit/:id', 'getedit')->name('transaction-update');
$app->post('/transaction/edit/:id', 'postedit')->name('transaction-update');

$app->post('/transaction/data', 'fetchdata')->name('transaction-view-query');
$app->post('/transaction/validate', 'validate')->name('novalidate');
$app->post('/transaction/query-insert', 'insertdata')->name('transaction-insert-query');
$app->post('/transaction/query-update', 'updatedata')->name('transaction-update-query');
$app->post('/transaction/query-delete', 'deletedata')->name('transaction-delete-query');

$app->post('/transaction/update-status', 'update_status_transaksi')->name('transaction-view-query');

//-- controller
function viewdetail($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	

	$smarty = newSmarty();

	$transaksi = array();
	$transaksi['header'] = izy::load('tb_headtrans', $id)->export();
	$transaksi['detail'] = izy::getAll("SELECT A.tanggal, A.nofak, A.email, A.status, 
		B.qty, B.harga, B.disc, B.totalharga, B.barang, B.id, 
		C.name as nama_barang, C.alias
		FROM tb_headtrans A INNER JOIN tb_detailtrans B ON A.nofak = B.nofak
		INNER JOIN tb_products C ON B.barang = C.id
		WHERE A.nofak=?
		ORDER BY C.name ASC", array($transaksi['header']['nofak']));

	

	$smarty->assign('transaksi', $transaksi);
	$smarty->display(basepath.'/modules/transaction/view-transaction-detail.tpl');
};
function showprintdialog($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	

	$smarty = newSmarty();

	 //-- ambil data setting
    $setting = izy::getRow('SELECT * FROM tb_setting');
    $allsettings = json_decode($setting['allsettings'], true);

	$transaksi = array();
	$transaksi['header'] = izy::load('tb_headtrans', $id)->export();
	$transaksi['detail'] = izy::getAll("SELECT A.tanggal, A.nofak, A.email, A.status, 
		B.qty, B.harga, B.disc, B.totalharga, B.barang, B.id, 
		C.name as nama_barang, C.alias
		FROM tb_headtrans A INNER JOIN tb_detailtrans B ON A.nofak = B.nofak
		INNER JOIN tb_products C ON B.barang = C.id
		WHERE A.nofak=?
		ORDER BY C.name ASC", array($transaksi['header']['nofak']));

	
	$smarty->assign("allsettings", $allsettings);
	$smarty->assign('transaksi', $transaksi);
	$smarty->display(basepath.'/modules/transaction/view-transaction-print.tpl');
};
function exportdata(){
	require_once basepath.'/libraries/class/export-xls.class.php';

	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$filterdata = $request->params('pilihfilter');
	$cari = $request->params('cari');
	$jenis = $request->params('jenis');

	$filter_status = $request->params('filter_status');
	$sql_filter_status = ($filter_status == "")? ""  : " AND A.status = '$filter_status' ";

	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

	//--filter tanggal, yang di kirim pake format dd-mm-yyyy sehingga di ubah jadi format sql yyyy-mm-dd
	$filter_tanggal = "";
	$tglmulai  = date('Y-m-d', strtotime($request->params('tglmulai')));
	$tglakhir  = date('Y-m-d', strtotime($request->params('tglakhir')));
	if($_REQUEST['tglmulai'] != "" && $_REQUEST['tglakhir'] != ""){
		$filter_tanggal = " AND A.tanggal >='$tglmulai' AND A.tanggal <='$tglakhir' ";
	}

	$sql = "SELECT A.tanggal as 'Tgl.', A.nofak as Nofak, A.username as Email, A.kota as Kota, A.kulirservice as 'pengiriman', A.grandtotal as total, A.status as status
	FROM tb_headtrans A
	WHERE A.id IS NOT NULL $filter_query $sql_filter_status $filter_tanggal
	ORDER BY A.id DESC ";

	if($jenis == 'detail'){
		$sql = "SELECT A.tanggal as 'Tgl.', A.nofak as Nofak, A.email as Email,
		 C.name as 'Nama Barang',B.qty as Qty, B.totalharga as 'Total Harga', 
		A.status as Status
		FROM tb_headtrans A INNER JOIN tb_detailtrans B ON A.nofak = B.nofak
		INNER JOIN tb_products C ON B.barang = C.id
		WHERE A.id IS NOT NULL $filter_query $sql_filter_status $filter_tanggal
		ORDER BY A.tanggal DESC, A.nofak DESC, C.name ASC ";
	}
	
	$db = mysqliConnection();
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
function update_status_transaksi(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$headtrans = izy::load('tb_headtrans', $request->params('id'));
	$headtrans->status = $request->params('status');

	izy::begin();
	$result = array();
	try {
		izy::store($headtrans);
		
		izy::commit();
		$result['status'] = 'berhasil';
		$result['message'] = "Status $headtrans->nofak berhasil di ubah. ";
	} catch(Exception $e) {
		izy::rollback();
		$result['status'] = 'gagal';
		$result['message'] = $e->getMessage();
	}
	
	echo json_encode($result);
};
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$data['header'] =  izy::findOne('tb_headtrans', 'id=?', array($id));

	if ($data['header'] != "") {
		$data['detail'] = izy::getAll("SELECT A.nofak, A.email, A.status, DATE_FORMAT(A.tanggal,'%d-%m-%Y') as tanggal, DATE_FORMAT(A.delivered_date,'%d-%m-%Y') as delivered_date,   
			B.qty, B.harga, B.disc, B.totalharga, B.barang, B.id, 
			C.name as nama_barang, C.alias
			FROM tb_headtrans A INNER JOIN tb_detailtrans B ON A.nofak = B.nofak
			INNER JOIN tb_products C ON B.barang = C.id
			WHERE A.nofak=?
			ORDER BY C.name ASC", array($data['header']->nofak));
		$data['user'] = izy::findOne('tb_customer', 'email=?', array($data['header']->email));
		$data['confpayment'] = izy::findOne('tb_confirm', 'inv_no = ?', array($data['header']->email));
	}

	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/transaction/edit-transaction.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data['header'] =  izy::findOne('tb_headtrans', 'id=?', array($id));

	if ($data['header'] != "") {
		$data['detail'] = izy::getAll("SELECT A.nofak, A.email, A.status, DATE_FORMAT(A.tanggal,'%d-%m-%Y') as tanggal, DATE_FORMAT(A.delivered_date,'%d-%m-%Y') as delivered_date,   
			B.qty, B.harga, B.disc, B.totalharga, B.barang, B.id, 
			C.name as nama_barang, C.alias
			FROM tb_headtrans A INNER JOIN tb_detailtrans B ON A.nofak = B.nofak
			INNER JOIN tb_products C ON B.barang = C.id
			WHERE A.nofak=?
			ORDER BY C.name ASC", array($data['header']->nofak));
		$data['user'] = izy::findOne('tb_customer', 'email=?', array($data['header']->email));
		$data['confpayment'] = izy::findOne('tb_confirm', 'inv_no = ?', array($data['header']->email));
	}

	// d($data);

	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/transaction/edit-transaction.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_transactions where id=?', array($dataid));	
		izy::exec('delete from tb_transactions_cattransactions where transaction_id=?', array($dataid));
		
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

	$obj = izy::dispense('tb_transactions');
	$obj->name = $request->params('name');
	$obj->merek = $request->params('merek');
	$obj->tanggal = date('Y-m-d', strtotime($request->params('tanggal')));
	$obj->simple = $request->params('simple');
	$obj->description = str_replace(baseurlroot, '[baseurlroot]', $request->params('description'));
	$obj->price = $request->params('price');
	$obj->spesial = $request->params('special');
	$obj->images = str_replace(baseurlroot, '[baseurlroot]', $request->params('images'));
	$obj->images_large = str_replace(baseurlroot, '[baseurlroot]', $request->params('images'));
	$obj->status = $request->params('status');
	$obj->disc = $request->params('disc');
	$obj->new = ($request->params('new') == "")? 'N' : $request->params('new');
	$obj->terlaris = ($request->params('terlaris') == "")? '0' : $request->params('terlaris');
	$obj->featured = ($request->params('featured') == "")? 'N' : $request->params('featured');
	$obj->berat = $request->params('berat');
	$obj->tag = $request->params('tag');
	$obj->atribut = json_encode(array(
		'name'=>$request->params('atribut_name'),
		'data'=>$request->params('atribut_data')
		));
	$obj->atribut2 = json_encode(array(
		'name'=>$request->params('atribut2_name'),
		'data'=>$request->params('atribut2_data')
		));
	$obj->alias = friendlyString($obj->name);

	//-- setel gambar additional (masukkan juga sebagai add1, add2, add3)
	$additional = $request->params('imgadd');
	$images_additional = array();
	if(count($request->params('imgadd')) > 0){
		$index = 1;
		foreach ($additional as $key => $value) {
			$images = str_replace(baseurlroot, '[baseurlroot]', $value);
			if($index == 1){
				$obj->add1 = $images;
			}
			if($index == 2){
				$obj->add2 = $images;
			}
			if($index == 3){
				$obj->add3 = $images;
			}
			$images_additional[] = $images;
			$index++;
		}
		$obj->images_additional = json_encode($images_additional);
	}

	$result = "";
	izy::begin();
	try {
		$transaction_id = izy::store($obj);

		izy::exec("INSERT INTO tb_transactions_cattransactions(transaction_id, category_id) VALUES (:transaction_id, :category_id)", 
			array('transaction_id'=>$transaction_id, 'category_id'=>$request->params('category_id')));
		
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
	$tanggal = explode('-', $request->params('delivered_date'));

	$obj = izy::load('tb_headtrans', $request->params('id'));
	$obj->delivered_date = $tanggal[2].'-'.$tanggal[1].'-'.$tanggal[0];
  	$obj->ongkir = $request->params('ongkir');
  	$obj->is_delivered = $request->params('is_delivered');
  	$obj->catatan = $request->params('catatan');
  	$obj->tracking = $request->params('tracking');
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
	
	$row = izy::findOne('tb_headtrans', 'id=?', array($request->params('id')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'nofak';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This faktur number is not exist.!";
	}else{
		$arrayToJs[$i][0] = 'nofak';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->assign('datacategory', fetchCategory());
	$smarty->assign('dataatribut', fetchAttributeData());
	$smarty->display(basepath.'/modules/transaction/add-transaction.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('datacategory', fetchCategory());
	$smarty->assign('dataatribut', fetchAttributeData());
	$smarty->assign('content', basepath.'/modules/transaction/add-transaction.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$barisdiinginkan = $request->params('jumlahbaris');
	$filterdata = $request->params('pilihfilter');
	$halaman = $request->params('halaman');
	$cari = $request->params('cari');
	$jenis = $request->params('jenis');

	$filter_status = $request->params('filter_status');
	$sql_filter_status = ($filter_status == "")? ""  : " AND A.status = '$filter_status' ";
	
	$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
	$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

	//--filter tanggal, yang di kirim pake format dd-mm-yyyy sehingga di ubah jadi format sql yyyy-mm-dd
	$filter_tanggal = "";
	$tglmulai  = date('Y-m-d', strtotime($request->params('tglmulai')));
	$tglakhir  = date('Y-m-d', strtotime($request->params('tglakhir')));
	if($_REQUEST['tglmulai'] != "" && $_REQUEST['tglakhir'] != ""){
		$filter_tanggal = " AND A.tanggal >='$tglmulai' AND A.tanggal <='$tglakhir' ";
	}

	$db = mysqliConnection();

	$sql = "SELECT A.id, A.tanggal, A.username, A.email, A.nofak, A.grandtotal, A.kulirservice, A.kota, A.status, A.kota
	FROM tb_headtrans A
	WHERE A.id IS NOT NULL $filter_query $sql_filter_status $filter_tanggal
	ORDER BY A.id DESC ";

	if($jenis == 'detail'){
		$sql = "SELECT A.tanggal, A.nofak, A.email, A.status, 
		B.qty, B.harga, B.disc, B.totalharga, B.barang, B.id, 
		C.name as nama_barang
		FROM tb_headtrans A INNER JOIN tb_detailtrans B ON A.nofak = B.nofak
		INNER JOIN tb_products C ON B.barang = C.id
		WHERE A.id IS NOT NULL $filter_query $sql_filter_status $filter_tanggal
		ORDER BY A.tanggal DESC, A.nofak DESC, C.name ASC ";
	}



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

	
	$smarty->display(basepath.'/modules/transaction/view-transaction.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->assign('content', basepath.'/modules/transaction/view-transaction.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchCategory(){
	return izy::getAll("SELECT A.id, A.name, A.parent_id, CONCAT(B.name, ' - ') as parentcategory
		FROM tb_cattransactions A LEFT JOIN tb_cattransactions B ON A.parent_id = B.id
		WHERE (SELECT COUNT(C.id) FROM tb_cattransactions C WHERE A.id = C.parent_id ) = 0
		ORDER BY B.name ASC, A.name ASC");
}

function fetchAttributeData(){
	return array('Warna', 'Ukuran', 'Kelas');
}
?>