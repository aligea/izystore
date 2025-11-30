<?php
$app->map('/cart.html', 'viewcart')->via('POST', 'GET'); //--  tampilkan halaman cart
$app->post('/cart/add', 'add_item_cart');//-- url untuk post data id barang yg di tambahkan ke cart
$app->post('/cart/update', 'update_item_cart');//-- update item di cart
$app->post('/cart/reset', 'resetCart');//-- reset data cart
$app->post('/cart/delete', 'delete_item_cart');//-- delete item di cart

$app->get('/cart/checkout.html', 'view_checkout');
$app->post('/cart/data-price-location', 'json_price_location');
$app->post('/cart/submit', 'submit_cart');


//-- controller
function submit_cart(){
	//-- deklarasi variabel umum
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$idkurir = $request->params('idkurir');
	$idtarif = $request->params('idtarif');

	$carts = fetchCart();
	$login_customer = $_SESSION['login_customer'];

	$kurir = izy::load('tb_kurir', $idkurir);
	$tarif = izy::load('tb_tarif', $idtarif);

	$last_headtrans = izy::getRow('SELECT nofak FROM tb_headtrans ORDER BY id DESC LIMIT 1');
	$nofak = 'FKT'.(intval(str_replace('FKT', '', $last_headtrans['nofak'])) + 1);

	$headtrans = izy::dispense('tb_headtrans');
	$headtrans->username = $login_customer['username'];
	$headtrans->email = $login_customer['email'];
	$headtrans->nofak = $nofak;
	$headtrans->tanggal = date('Y-m-d');
	$headtrans->waktu = date("Y-m-d G:i:s");
	$headtrans->totalberat = $carts['headcart']['totalberat_cart'];
	$headtrans->total = $carts['headcart']['subtotal'];
	$headtrans->ongkir = intval(ceil($headtrans->totalberat) * $tarif->hargaok);
	$headtrans->grandtotal = $headtrans->total + $headtrans->ongkir;
	$headtrans->status = 'pending'; //-- status = pending, processing, confirm, done, rejected
	$headtrans->kulirservice = $kurir->nama;
	$headtrans->alamat = $request->params('alamat');
	$headtrans->kodepos = $request->params('kodepos');
	$headtrans->atas_nama = $request->params('nama');
	$headtrans->telepon = $request->params('telepon');
	$headtrans->kota = $tarif->daerah.", ".$tarif->provinsi;

	$data_detailtrans = array();
	foreach ($carts['detailcart'] as $detailcart) {
		$detailtrans = izy::dispense('tb_detailtrans');
		$detailtrans->nofak = $headtrans->nofak;
		$detailtrans->email = $headtrans->email;
		$detailtrans->qty = $detailcart['qty_item'];
		$detailtrans->barang = $detailcart['product_id'];
		$detailtrans->harga = $detailcart['product_price'];
		$detailtrans->disc = $detailcart['diskon_item'];
		$detailtrans->disc_perc = $detailcart['disc'];
		$detailtrans->totalharga = $detailcart['totalharga_item'];
		$detailtrans->info = json_encode($detailcart);

		$data_detailtrans[] = $detailtrans;
	}
	
	izy::begin();
	try {
		//-- simpan headtrans
		izy::store($headtrans);

		//-- simpan detailtrans
		foreach ($data_detailtrans as $detailtrans) {
			izy::store($detailtrans);
		}

		//-- hapus cart di database
		$basketsession = session_id();
		izy::exec("DELETE FROM tb_carts WHERE basketsession=?", array($basketsession));

		//-- hapus cart session
		unset($_SESSION['carts']);
		$_SESSION['carts'] = array();


		kirim_notifikasi_email_transaksi($headtrans->nofak);

		izy::commit();
		$result = 'berhasil';
	}catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}
function kirim_notifikasi_email_transaksi($nofak){
	$headtrans = izy::findOne('tb_headtrans', 'nofak=?',  array($nofak));
	$data_detailtrans = izy::find('tb_detailtrans', 'nofak=?', array($nofak));
	$customer = izy::findOne('tb_customer', 'email=?', array($headtrans->email));
	$emailtemplate = izy::findOne('tb_pages', "page='email-faktur'");
	$setting = izy::findOne('tb_setting');

	//-- setel output detail tabel transaksi
	$no = 1;
	$total_item = 0;
	$tbody = "";
	foreach ($data_detailtrans as $detailtrans) {
		$product = izy::load('tb_products', $detailtrans->barang);
		$info = json_decode($detailtrans->info);
		$tbody .= "
		<tr>
			<td>$no.</td>
		    <td>".$product->name." $infodisc</td>
		    <td align=\"right\">".number_format($detailtrans->qty)."</td>
		    <td align=\"right\">Rp. ".number_format($detailtrans->harga)."</td>
		    <td align=\"right\">Rp. ".number_format($detailtrans->totalharga)."</td>
		</tr>
		";
		$no++;
		$total_item = $total_item + $detailtrans->qty;
	}

	$ket_ongkir = "$headtrans->kulirservice, $headtrans->totalberat Kg.";
	$tabeldetail = "<table cellpadding=\"2\" cellspacing=\"2\" border=\"1\">
	<thead>
	<tr>
		<th>No.</th>
	    <th>Nama Produk</th>
	    <th>Harga</th>
	    <th>Jumlah</th>
	    <th>Total Harga</th>
	</tr>
	</thead>
	<tbody>".$tbody."</tbody>
	<tfoot>
	<tr>
		<td colspan=\"3\">Total Belanja</td>
	    <td align=\"right\">".$total_item." item</td>
	    <td align=\"right\">".number_format($headtrans->total)."</td>
	</tr>
	<tr>
		<td colspan=\"3\">Ongkos Kirim</td>
	    <td align=\"right\">".$ket_ongkir."</td>
	    <td align=\"right\">".number_format($headtrans->ongkir)."</td>
	</tr>
	<tr style=\"font-weight:bold;\">
		<td colspan=\"4\">Grandtotal</td>
	    <td align=\"right\">Rp. ".number_format($headtrans->grandtotal)."</td>
	</tr>
	</tfoot>
	</table>
	";

	$subject = $emailtemplate->title . " $nofak";
	$message = $emailtemplate->content;
	$message = str_replace('{$nama_customer}', $headtrans->atas_nama, $message);
	$message = str_replace('{$no_faktur}', $headtrans->nofak, $message);
	$message = str_replace('{$tanggal_trans}', $headtrans->tanggal, $message);
	$message = str_replace('{$total_trans}', number_format($headtrans->grandtotal), $message);
	$message = str_replace('{$tabel_detail_trans}', $tabeldetail, $message);

	$headers  = "MIME-Version: 1.0" . "\r\n";
	$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
	//$headers .= "From: ".$setting->nama. "\r\n";


	//-- kirim email ke customer
	mail($customer->email, $subject, $message, $headers);

	//-- kirim email ke pemilik website
	mail($setting->email, $subject, $message, $headers);	
};
function json_price_location(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();
	$idkurir = $request->params('idkurir');

	$kurir = izy::load('tb_kurir', $idkurir);

	$tarifkurir = array();
	$tarifkurir['idkurir'] = $kurir->id;
	$tarifkurir['nama'] = $kurir->nama;
	$tarifkurir['data_tarif'] = izy::getAll("SELECT id, provinsi, daerah, hargaok FROM tb_tarif 
		WHERE idkurir=? ORDER BY provinsi ASC, daerah ASC", array($kurir->id));

	echo json_encode($tarifkurir);
};

function view_checkout(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	require_once basepath.'/modules/includes/meta.php';
  	require_once basepath.'/modules/common/catproducts.php';

  	if((int)$_SESSION['carts']['headcart']['jumlah_item'] == 0){
  		$app = \Slim\Slim::getInstance();
  		$app->redirect(baseurl.'/cart.html');
  	}
  	if($_SESSION['login_customer']['username'] == ""){
  		$smarty->display(basepath."/templates/$path_user/login_warning.tpl");
  		exit();
  	}
  	
  	$bank = izy::getAll('select * from tb_bank');
  	$datakurir = fetchKurir();

  	$smarty->assign('datakurir', $datakurir);
  	$smarty->assign('bank', $bank);
	$smarty->display(basepath."/templates/$path_user/checkout.tpl");
};

function viewcart(){
  require_once basepath.'/libraries/smarty/Smarty.class.php';
  require_once basepath.'/modules/includes/meta.php';
  require_once basepath.'/modules/common/catproducts.php';

  $smarty->display(basepath."/templates/$path_user/cart.tpl");
}
function resetCart(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	izy::begin();
	try {
		izy::exec("DELETE FROM tb_carts WHERE basketsession=?", array(session_id()));
		izy::commit();
		$result = 'berhasil';

	}catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}

	$carts = fetchCart();

  	echo json_encode($carts);
};

function add_item_cart(){
	//-- deklarasi variabel
	$app = \Slim\Slim::getInstance();
	$request = $app->request();
	$id = $request->params('id');
	$carts = $_SESSION['carts'];

	//-- *** cegah agar qty yang sudah habis gak boleh di masukin ke cart

	izy::begin();
	try {
		//-- ambil data produk yang akan di insert ke tb_carts
		$product = izy::load('tb_products', $id);

		//-- insert produk tsb ke cart
	  	$cartObj = izy::dispense('tb_carts');
  		$cartObj->basketsession = session_id();
	  	$cartObj->product_id = $id;
	  	$cartObj->product_price = ($product->spesial > 0)? $product->spesial : $product->price;

	  	//-- cek punya atribut gak produk tsb, ada kondisi di produk punya atribut tapi gak dipilih atributnya.
	  	$atribut_cart = $atribut2_cart = array();
	  	if($product->atribut != ""){
	  		$atribut_product = json_decode($product->atribut, true);
	  		$data_atribut_product = explode(';', $atribut_product['data']);
	  		$atribut_cart['name'] = $atribut_product['name'];
	  		$atribut_cart['value'] = ($request->params('value_atribut'))? $request->params('value_atribut') : $data_atribut_product[0];
	  	}
	  	
	  	if($product->atribut2 != ""){
	  		$atribut2_product = json_decode($product->atribut2, true);
	  		$data_atribut2_product = explode(';', $atribut2_product['data']);
	  		$atribut2_cart['name'] = $atribut2_product['name'];
	  		$atribut2_cart['value'] = ($request->params('value_atribut2'))? $request->params('value_atribut2') : $data_atribut2_product[0];
	  	}

	  	$cartObj->atribut = json_encode($atribut_cart);
	  	$cartObj->atribut2 = json_encode($atribut2_cart);

	  	izy::store($cartObj);
					
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}


	$carts = fetchCart();

  	echo json_encode($carts);

};

function update_item_cart(){
	//-- ambil dulu data product yang akan masuk ke cart
	//-- deklarasi variabel
	$app = \Slim\Slim::getInstance();
	$request = $app->request();
	$id = $request->params('id');
	$qty = $request->params('qty');
	$carts = $_SESSION['carts'];

	//-- *** cegah agar qty yang sudah habis gak boleh di masukin ke cart

	izy::begin();
	try {
		//-- ambil data produk yang akan di insert ke tb_carts
		$product = izy::load('tb_products', $id);

		// hapus 
		izy::exec("DELETE FROM tb_carts WHERE product_id=? AND basketsession=?", array($id, session_id()));

		//add itemcart sesuai dengan qty
		for ($i=0; $i < $qty ; $i++) { 
			# code...

			//-- insert produk tsb ke cart
		  	$cartObj = izy::dispense('tb_carts');
	  		$cartObj->basketsession = session_id();
		  	$cartObj->product_id = $id;
		  	$cartObj->product_price = ($product->spesial > 0)? $product->spesial : $product->price;

		  	//-- cek punya atribut gak produk tsb, ada kondisi di produk punya atribut tapi gak dipilih atributnya.
		  	$atribut_cart = $atribut2_cart = array();
		  	if($product->atribut != ""){
		  		$atribut_product = json_decode($product->atribut, true);
		  		$data_atribut_product = explode(';', $atribut_product['data']);
		  		$atribut_cart['name'] = $atribut_product['name'];
		  		$atribut_cart['value'] = ($request->params('value_atribut'))? $request->params('value_atribut') : $data_atribut_product[0];
		  	}
		  	
		  	if($product->atribut2 != ""){
		  		$atribut2_product = json_decode($product->atribut2, true);
		  		$data_atribut2_product = explode(';', $atribut2_product['data']);
		  		$atribut2_cart['name'] = $atribut2_product['name'];
		  		$atribut2_cart['value'] = ($request->params('value_atribut2'))? $request->params('value_atribut2') : $data_atribut2_product[0];
		  	}

		  	$cartObj->atribut = json_encode($atribut_cart);
		  	$cartObj->atribut2 = json_encode($atribut2_cart);

		  	izy::store($cartObj);
		}
					
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}


	$carts = fetchCart();

  	echo json_encode($carts);

};
function delete_item_cart(){
	//-- deklarasi variabel
	$app = \Slim\Slim::getInstance();
	$request = $app->request();
	$product_id = $request->params('product_id');
	
	izy::begin();
	try {
		izy::exec("DELETE FROM tb_carts WHERE product_id=? AND basketsession=?", array($product_id, session_id()));
					
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}


	$carts = fetchCart();
	$carts['status'] = $result;

  	echo json_encode($carts);
};

function fetchCart(){
	$headcart = $detailcart = array();
	$basketsession = session_id();
	$sql = "SELECT DISTINCT A.product_id, A.basketsession, A.product_price, A.info, A.atribut as atribut_cart, A.atribut2 as atribut2_cart,
	  	B.name, B.qty, B.merek, B.simple, B.price, B.spesial, B.images, B.alias, B.disc, B.atribut, B.atribut2, B.berat,
	  	D.id as category_id, D.name as category_name, D.alias as category_alias,
	  	(SELECT COUNT(Z.id) FROM tb_carts Z WHERE Z.product_id = A.product_id AND A.basketsession = Z.basketsession) as qty_item
	  	FROM tb_carts A INNER JOIN tb_products B ON A.product_id = B.id
	  	INNER JOIN tb_products_catproducts C ON B.id = C.product_id
	  	INNER JOIN tb_catproducts D ON C.category_id = D.id
	  	WHERE A.basketsession = '$basketsession'
	";

	$detailcart = izy::getAll($sql);
	foreach ($detailcart as $key => $value) {
		$detailcart[$key]['totalberat_item'] = $detailcart[$key]['qty_item'] * $detailcart[$key]['berat'];
		$detailcart[$key]['diskon_item'] = ($detailcart[$key]['qty_item'] * $detailcart[$key]['product_price']) * ($detailcart[$key]['disc'] / 100);
		$detailcart[$key]['totalharga_item'] = ($detailcart[$key]['qty_item'] * $detailcart[$key]['product_price']) - $detailcart[$key]['diskon_item'];
	  	
		$headcart['subtotal'] += $detailcart[$key]['totalharga_item'];
		//-- sementara grandtotal = subtotal, nnt ada penambahan ongkir lagi.
		$headcart['grandtotal'] = $headcart['subtotal'];
		$headcart['totalberat_cart'] += $detailcart[$key]['totalberat_item'];
		$headcart['jumlah_item'] += $detailcart[$key]['qty_item'];
	}

	//-- update session cart
  	$_SESSION['carts']['headcart'] = $headcart;
  	$_SESSION['carts']['detailcart']	 = $detailcart;

  	return $_SESSION['carts'];
}

function fetchKurir(){
	return izy::getAll("SELECT * FROM tb_kurir ORDER BY nama ASC");
};

?>