<?php
//-- router
$app->get('/product', 'getview')->name('product-view');
$app->post('/product', 'postview')->name('product-view');

$app->get('/product/export', 'exportdata')->name('product-view');

$app->get('/product/add', 'getadd')->name('product-insert');
$app->post('/product/add', 'postadd')->name('product-insert');

$app->get('/product/edit/:id', 'getedit')->name('product-update');
$app->post('/product/edit/:id', 'postedit')->name('product-update');

$app->post('/product/data', 'fetchdata')->name('product-view-query');
$app->post('/product/validate', 'validate')->name('novalidate');
$app->post('/product/query-insert', 'insertdata')->name('product-insert-query');
$app->post('/product/query-update', 'updatedata')->name('product-update-query');
$app->post('/product/query-delete', 'deletedata')->name('product-delete-query');

$app->get('/product/upload', 'getupload')->name('product-insert');
$app->post('/product/upload', 'postupload')->name('product-insert');
$app->get('/product/uploadedfile', 'showuploadedfile')->name('product-insert');
$app->post('/product/query-saveuploaded', 'saveuploadedfile')->name('product-insert-query');
$app->post('/product/query-upload', 'uploadfile')->name('product-insert-query');

$app->get('/product/browse', 'getview_browse')->name('product-view');
$app->post('/product/query-delete-selected-items', 'deleteSelectedItems')->name('room-delete-query');

//-- controller
function deleteSelectedItems(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();
	izy::begin();
	try {
		$dataid = $request->params('dataid');
		foreach ($dataid as $key => $value) {
			izy::exec('delete from tb_products where id=?', array($value));	
			izy::exec('delete from tb_products_catproducts where product_id=?', array($value));
		}
		
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}
function uploadFile(){
	$target_dir = basepath.DIRECTORY_SEPARATOR."uploads";
	if(!is_dir($target_dir)){
		mkdir($target_dir);
	}

	$target_file = $target_dir.'/product-sample-form.xls';
	if(move_uploaded_file($_FILES["myfile"]["tmp_name"], $target_file)){
		echo 'berhasil';
	}else{
		echo "Sorry, there was an error uploading your file.";
	}
}

function showuploadedfile(){
	require_once basepath.'/libraries/spreadsheet-reader-master/php-excel-reader/excel_reader2.php';
	require_once basepath.'/libraries/spreadsheet-reader-master/SpreadsheetReader.php';

	$file = basepath.DIRECTORY_SEPARATOR.'uploads/product-sample-form.xls';
	$dataexcel = new Spreadsheet_Excel_Reader($file);

	$jumlahdata = $dataexcel->rowcount(0) - 1;

	//-- row pertama di dalam excel adalah header nya.
	$i = 2;
	$dataJson = array();
	for ($j = 1; $j <= $jumlahdata; $j++) {
	    //$data->val($row,$col,$sheet_index);
	    $dataJson[$i]['no'] = $dataexcel->value($i, 'A', 0);
	    $dataJson[$i]['category'] = $dataexcel->value($i, 'B', 0);
	    $dataJson[$i]['nama'] = $dataexcel->value($i, 'C', 0);
	    $dataJson[$i]['merek'] = $dataexcel->value($i, 'D', 0);
	    $dataJson[$i]['ringkasan'] = $dataexcel->value($i, 'E', 0);
	    $dataJson[$i]['harga'] = $dataexcel->value($i, 'F', 0);
	    $dataJson[$i]['harga_spesial'] = $dataexcel->value($i, 'G', 0);
	    $dataJson[$i]['berat'] = $dataexcel->value($i, 'H', 0);
	    $dataJson[$i]['diskon'] = $dataexcel->value($i, 'I', 0);
	    $dataJson[$i]['qty'] = $dataexcel->value($i, 'J', 0);
	    $dataJson[$i]['deskripsi'] = $dataexcel->value($i, 'K', 0);
	    $dataJson[$i]['gambar_utama'] = $dataexcel->value($i, 'L', 0);
	    $dataJson[$i]['gambar_tambahan'] = $dataexcel->value($i, 'M', 0);
	    $dataJson[$i]['atribut1'] = $dataexcel->value($i, 'N', 0);
	    $dataJson[$i]['data_atribut1'] = $dataexcel->value($i, 'O', 0);
	    $dataJson[$i]['atribut2'] = $dataexcel->value($i, 'P', 0);
	    $dataJson[$i]['data_atribut2'] = $dataexcel->value($i, 'Q', 0);
	    $dataJson[$i]['tag'] = $dataexcel->value($i, 'R', 0);
	    $dataJson[$i]['status_tampilkan'] = $dataexcel->value($i, 'S', 0);
	    $dataJson[$i]['new_product'] = $dataexcel->value($i, 'T', 0);
	    $dataJson[$i]['feature_product'] = $dataexcel->value($i, 'U', 0);
	    $dataJson[$i]['best_seller'] = $dataexcel->value($i, 'V', 0);
	    $i++;
	}

	unset($dataexcel);
	echo json_encode($dataJson);
}

function saveuploadedfile(){
	require_once basepath.'/libraries/spreadsheet-reader-master/php-excel-reader/excel_reader2.php';
	require_once basepath.'/libraries/spreadsheet-reader-master/SpreadsheetReader.php';

	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$file = basepath.DIRECTORY_SEPARATOR.'uploads/product-sample-form.xls';
	$dataexcel = new Spreadsheet_Excel_Reader($file);
	$dataproduct = array();
	$datacat = array();

	$jumlahdata = $dataexcel->rowcount(0) - 1;
	//-- row pertama di dalam excel adalah header nya.

	$i = 2;
	$dataJson = array();
	for ($j = 1; $j <= $jumlahdata; $j++) {
		$nama_product = $dataexcel->value($i, 'C', 0);
		$alias = friendlyString($dataexcel->value($i, 'C', 0));
		$row = izy::getRow('SELECT id FROM tb_products WHERE alias=?', array($alias));

		$product = izy::load('tb_products', $row['id']);
		$product->alias = $alias;
		$product->tanggal = date("Y-m-d");
	    //$product->no = $dataexcel->value($i, 'A', 0);

	    // -- gimana cara cocokin kategori nya.
	  
	    $category = $dataexcel->value($i, 'B', 0);
	    $alias_category = friendlyString($category);
	    $row_category = izy::getRow('SELECT id FROM tb_catproducts WHERE alias=?', array($alias_category));
	    /*
	    if ($row_category=="") {

	    	$obj_cat = izy::dispense('tb_catproducts');
			$obj_cat->tanggal = date("Y-m-d");
			$obj_cat->name = $category;
			$obj_cat->folder = $alias_category;
			$obj_cat->alias = $alias_category;

	    	//-- create folder tsb jika belum ada
			if(!is_dir('../images/products')){
				mkdir('../images/products');
			}
			if(!is_dir('../images/products/'.$alias_category)){
				mkdir('../images/products/'.$alias_category);
			}

			$result = "";
			izy::begin();
			try {
				$id_cat = izy::store($obj_cat);
				izy::commit();
			    $row_category = izy::getRow('SELECT id FROM tb_catproducts WHERE alias=?', array($alias_category));
			} catch(Exception $e) {
				izy::rollback();
				$result = $e->getMessage();
			}
	    }
		*/

	    $product->name = $dataexcel->value($i, 'C', 0);
	    $product->merek = $dataexcel->value($i, 'D', 0);
	    $product->simple = $dataexcel->value($i, 'E', 0);
	    $product->price = $dataexcel->value($i, 'F', 0);
	    $product->spesial = $dataexcel->value($i, 'G', 0);
	    $product->berat = $dataexcel->value($i, 'H', 0);
	    $product->disc = $dataexcel->value($i, 'I', 0);
	    $product->qty = $dataexcel->value($i, 'J', 0);
	    $product->description = $dataexcel->value($i, 'K', 0);
	    $product->images_large = str_replace(baseurlroot, '[baseurlroot]', $dataexcel->value($i, 'L', 0));
	    // images addtional ";" delimiter
	    $additional_img = array();
	    if ($dataexcel->value($i, 'M', 0)!="") {
	    	foreach (explode(";", $dataexcel->value($i,'M',0)) as $key => $value) {
	    		$images = str_replace(baseurlroot, '[baseurlroot]', $value);
	    		$additional_img [] = $images;
	    	}
	    }
	    $product->images_additional = $additional_img;

	   	// atribut
	    $product->atribut = "";
	    if($dataexcel->value($i, 'N', 0)!= "" && $dataexcel->value($i, 'O', 0)!= "" ){
		    $product->atribut = json_encode(array(
				'name'=>ucfirst(strtolower($dataexcel->value($i, 'N', 0))),
				'data'=>$dataexcel->value($i, 'O', 0)
				));
	    }
	    $product->atribut2 = "";
	    if($dataexcel->value($i, 'P', 0)!= "" && $dataexcel->value($i, 'Q', 0)!= "" ){
			$product->atribut2 = json_encode(array(
				'name'=>ucfirst(strtolower($dataexcel->value($i, 'P', 0))),
				'data'=>$dataexcel->value($i, 'Q', 0)
				));
		}

	    $product->tag = $dataexcel->value($i, 'R', 0);
	    //status tampilkan
	    $product->status = $dataexcel->value($i, 'S', 0);
	    // terbaru, terlaris, terjual
	    $product->new = ($dataexcel->value($i, 'T', 0) == "")? 'N' : $dataexcel->value($i, 'T', 0);
	    $product->featured = ($dataexcel->value($i, 'U', 0) == "")? 'N' : $dataexcel->value($i, 'U', 0);
	    $product->terlaris = ($dataexcel->value($i, 'V', 0) == "")? '0' : $dataexcel->value($i, 'V', 0);

	    $datacat[$product->alias] = $row_category['id'];
	    $dataproduct[] = $product;
	    $i++;
	}

	unset($dataexcel);
	
	$result = "";
	izy::begin();
	try {
		foreach ($dataproduct as $product) {
			//lakukan insert category
			$product_alias = $product->alias;
			$id_product = izy::store($product);
			/*
			if (!empty($datacat[$product_alias])) {
				array_push($datacat[$product_alias],$id_product);
			}
			*/

			izy::exec("DELETE FROM tb_products_catproducts WHERE product_id=?", array($id_product));
			izy::exec("INSERT INTO tb_products_catproducts(product_id, category_id) VALUES (:product_id, :category_id)", 
			array('product_id'=>$id_product, 'category_id'=>$datacat[$product_alias][0]));
		}
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}


	/*
	if (!empty($datacat)) {
		$result = "";
		$cat_insert = array();
		foreach ($datacat as $key => $value) {
			if ($value[0]!="" && $value[1]!="") {
				$cat_new_product = izy::dispense('tb_products_catproducts');
				$cat_new_product->product_id = $value[1];
				$cat_new_product->category_id = $value[0];
				$cat_insert[] = $cat_new_product;
				try{
					foreach ($cat_insert as $kategori) {
						$die = izy::store($kategori);
					}
					d($die);
					izy::commit();
					$result = 'berhasil';
				} catch(Exception $e){
					izy::rollback();
					$result = $e->getMessage();
				}
			}
		}
	}
	d($datacat);
	*/
	echo $result;
}

function postupload(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->display(basepath.'/modules/product/upload-productdata.tpl');
}

function getupload(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('content', basepath.'/modules/product/upload-productdata.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}
function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$data = izy::load('tb_products', $id);
	$row = izy::getRow('SELECT category_id FROM tb_products_catproducts WHERE product_id=?', array($data->id));


	$smarty->assign('category_id', $row['category_id']);
	$smarty->assign('data', $data);
	$smarty->assign('datacategory', fetchCategory());
	$smarty->assign('dataatribut', fetchAttributeData());
	$smarty->display(basepath.'/modules/product/edit-product.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_products', $id);
	$row = izy::getRow('SELECT category_id FROM tb_products_catproducts WHERE product_id=?', array($data->id));
	$smarty->assign('category_id', $row['category_id']);
	$smarty->assign('data', $data);
	$smarty->assign('datacategory', fetchCategory());
	$smarty->assign('dataatribut', fetchAttributeData());
	$smarty->assign('content', basepath.'/modules/product/edit-product.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_products where id=?', array($dataid));	
		izy::exec('delete from tb_products_catproducts where product_id=?', array($dataid));
		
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

	$obj = izy::dispense('tb_products');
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
		$product_id = izy::store($obj);

		izy::exec("INSERT INTO tb_products_catproducts(product_id, category_id) VALUES (:product_id, :category_id)", 
			array('product_id'=>$product_id, 'category_id'=>$request->params('category_id')));
		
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

	$obj = izy::load('tb_products', $request->params('id'));
	$obj->name = $request->params('name');
	$obj->merek = $request->params('merek');
	$obj->tanggal = date('Y-m-d', strtotime($request->params('tanggal')));
	$obj->simple = $request->params('simple');
	$obj->description = $request->params('description');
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
		$product_id = izy::store($obj);

		izy::exec("DELETE FROM tb_products_catproducts WHERE product_id=?", array($product_id));
		izy::exec("INSERT INTO tb_products_catproducts(product_id, category_id) VALUES (:product_id, :category_id)", 
			array('product_id'=>$product_id, 'category_id'=>$request->params('category_id')));
		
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
	
	$row = izy::findOne('tb_products', 'name=?', array($request->params('id')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'name';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This name is already taken.!";
	}else{
		$arrayToJs[$i][0] = 'name';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->assign('datacategory', fetchCategory());
	$smarty->assign('dataatribut', fetchAttributeData());
	$smarty->display(basepath.'/modules/product/add-product.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('datacategory', fetchCategory());
	$smarty->assign('dataatribut', fetchAttributeData());
	$smarty->assign('content', basepath.'/modules/product/add-product.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$barisdiinginkan = $request->params('jumlahbaris');
	$filterdata = $request->params('pilihfilter');
	$halaman = $request->params('halaman');
	$cari = $request->params('cari');
	$featured = $request->params('featured');
	$new = $request->params('new');
	$terlaris = $request->params('terlaris');
	$active = $request->params('dd_active');

	
	if($active=='active') {
		$whr_active = " AND A.status = 'Y' ";
	}elseif ($active == 'nonactive') {
		$whr_active = " AND A.status = 'N' ";
	}else{
		$whr_active = "";
	}
	
	//checkbox filter
	$whr_featured = !empty($featured) ? " AND A.featured = 1 " : "";
	$whr_new = !empty($new) ? " AND A.new = 'Y' " : "";
	$whr_terlaris = !empty($terlaris) ? " AND A.terlaris = 1 " : "";
	$filter_checkbox = $whr_featured.$whr_new.$whr_terlaris.$whr_active;
	

	$catid = $request->params('category');
	$filter_kategory = "";
	if($catid != ''){
		$filter_kategory = " AND C.id = '$catid' ";
	}


	$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
	$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
	if ($filterdata == "A.name") {
		$filter_query = " AND $filterdata  LIKE  '%$cari%' "; 		
	}elseif ($filterdata == "qty_lt") {
		$filter_query = " AND A.qty  <= '$cari' ";
	}elseif ($filterdata == "qty_gt") {
		$filter_query = " AND A.qty  >= '$cari' ";
	}else{
		$filter_query = " ";
	}



	$db = mysqliConnection();
	$sql = "SELECT A.price, A.name, A.id, C.name as categoryname, A.new, A.featured, A.terlaris, A.qty, A.status
	FROM tb_products A LEFT JOIN tb_products_catproducts B ON A.id = B.product_id LEFT JOIN tb_catproducts C ON B.category_id = C.id
	WHERE A.id IS NOT NULL $filter_query $filter_kategory $filter_checkbox 
	ORDER BY C.name ASC, A.name ASC ";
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
	// print_r("$filter_checkbox");
	// die();
}

function exportdata(){
	require_once basepath.'/libraries/class/export-xls.class.php';

	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$barisdiinginkan = $request->params('jumlahbaris');
	$filterdata = $request->params('pilihfilter');
	$halaman = $request->params('halaman');
	$cari = $request->params('cari');
	$featured = $request->params('featured');
	$new = $request->params('new');
	$terlaris = $request->params('terlaris');
	$active = $request->params('dd_active');

	
	if($active=='active') {
		$whr_active = " AND A.status = 'Y' ";
	}elseif ($active == 'nonactive') {
		$whr_active = " AND A.status = 'N' ";
	}else{
		$whr_active = "";
	}
	
	//checkbox filter
	$whr_featured = !empty($featured) ? " AND A.featured = 1 " : "";
	$whr_new = !empty($new) ? " AND A.new = 'Y' " : "";
	$whr_terlaris = !empty($terlaris) ? " AND A.terlaris = 1 " : "";
	$filter_checkbox = $whr_featured.$whr_new.$whr_terlaris.$whr_active;
	

	$catid = $request->params('category');
	$filter_kategory = "";
	if($catid != ''){
		$filter_kategory = " AND C.id = '$catid' ";
	}


	$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
	$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
	if ($filterdata == "A.name") {
		$filter_query = " AND $filterdata  LIKE  '%$cari%' "; 		
	}elseif ($filterdata == "qty_lt") {
		$filter_query = " AND A.qty  <= '$cari' ";
	}elseif ($filterdata == "qty_gt") {
		$filter_query = " AND A.qty  >= '$cari' ";
	}else{
		$filter_query = " ";
	}

	$sql = "SELECT 1 as no, C.name as category, A.name as nama, A.merek as merek, A.simple as ringkasan,
			A.price as harga, A.spesial as 'Harga Spesial', A.berat as berat, A.disc as diskon, A.qty as qty, A.description as Deskripsi,
			A.images_large as 'Gambar Utama', A.images_additional as 'Gambar Tambahan', atribut as Atribut1, 1 as 'Data Atribut 1', atribut2 as Atribut2, 1 as 'Data Atribut 2',
			A.tag as Tag, IF(A.status='Y','1','0') as 'Status Tampilkan', IF(A.new='Y','1','0') as 'New Products', IF(A.featured=1,'1','0') as 'Featured Product', IF(A.terlaris=1,'1','0') as 'Best Seller'
	FROM tb_products A LEFT JOIN tb_products_catproducts B ON A.id = B.product_id LEFT JOIN tb_catproducts C ON B.category_id = C.id
	WHERE A.id IS NOT NULL $filter_query $filter_kategory $filter_checkbox";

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
		
		// $xls-> addRow($data[$j]);
		$j++;
	}

	$k = 1;
	foreach ($data as $key => $value) {
		// disini tempat edit semua - benyamin
		$data[$key]['no'] = $k;
		if ($value['Atribut1'] != "") {
			$attribut1 = json_decode($value['Atribut1']);
			$data[$key]['Atribut1'] = $attribut1->name;
			$data[$key]['Data Atribut 1'] = $attribut1->data;
		}
		if ($value['Atribut2'] != "") {
			$attribut2 = json_decode($value['Atribut2']);
			$data[$key]['Atribut2'] = $attribut2->name;
			$data[$key]['Data Atribut 2'] = $attribut2->data;
		}

		$data[$key]['gambar_utama'] = str_replace('[baseurlroot]', baseurlroot, $value['gambar_utama']);
		$data[$key]['gambar_tambahan'] = str_replace('[baseurlroot]', baseurlroot, $value['gambar_tambahan']);
		
		$data[$key]['Deskripsi'] = htmlentities($value['Deskripsi']);

		$k++;
	}

	// d($data);
	// data dimasukan kedalam excel
	$masukan_data = array();
	$i = $j = 0;
	foreach ($data as $key => $value) {
		for ($i = 0; $i < count($kolom); $i++) {
			$masukan_data[$j][$kolom[$i]] = $value[$kolom[$i]];
		}
		// d($masukan_data[$j],0);
		$xls-> addRow($masukan_data[$j]);
		$j++;
	}


	$db = $rs = null;

	//-- output
	$xls -> sendFile();
}


function postview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$datacategory = fetchCategory();
	$smarty->assign('datacategory', $datacategory);
	$smarty->display(basepath.'/modules/product/view-product.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$datacategory = fetchCategory();
	$smarty->assign('datacategory', $datacategory);

	$smarty->assign('content', basepath.'/modules/product/view-product.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchCategory(){
	return izy::getAll("SELECT A.id, A.name, A.parent_id, CONCAT(B.name, ' - ') as parentcategory
		FROM tb_catproducts A LEFT JOIN tb_catproducts B ON A.parent_id = B.id
		WHERE (SELECT COUNT(C.id) FROM tb_catproducts C WHERE A.id = C.parent_id ) = 0
		ORDER BY B.name ASC, A.name ASC");
}

function fetchAttributeData(){
	return array('Warna', 'Ukuran', 'Kelas');
}


function getview_browse(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$datacategory = fetchCategory();
	$smarty->assign('datacategory', $datacategory);

	$smarty->display(basepath.'/modules/product/browse-product.tpl');
}

?>