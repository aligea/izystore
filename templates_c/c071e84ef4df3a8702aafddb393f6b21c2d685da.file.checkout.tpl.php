<?php /* Smarty version Smarty-3.0.8, created on 2016-01-05 07:12:33
         compiled from "E:\xampp-php5.4\htdocs\izystore/templates/eshopper/checkout.tpl" */ ?>
<?php /*%%SmartyHeaderCode:29959568b6ce19cb693-72286227%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c071e84ef4df3a8702aafddb393f6b21c2d685da' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore/templates/eshopper/checkout.tpl',
      1 => 1451976765,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '29959568b6ce19cb693-72286227',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<body>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/top-body.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<!-- validation engine -->
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/js/jquery.validationEngine.js"></script>
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/js/languages/jquery.validationEngine-en.js"></script>
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/css/validationEngine.jquery.css">


<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/chosen_v1.4.2/chosen.jquery.min.js"></script>
<link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/chosen_v1.4.2/chosen.min.css" type="text/css"/>

<script>
$(document).ready(function(){
	getPriceLocation($('#idkurir').val());
	$('#idkurir').change(function(){
		getPriceLocation($(this).val());
	});
	
  	$('.select_chosen').chosen({
		search_contains : true
  	});
	$("#idtarif").chosen().change(function(){
		calculateCart();
	});
  
  	$("#frm1").validationEngine({
		});

});

function submitCart(){
  	var konfirm = confirm("Yakin data sudah benar ?");
	if(!konfirm){
		return;
	}
	
  $.ajax({
    type : 'POST',
	url : baseurl + '/cart/submit',
	data : $('#frm1').serialize(),
	beforeSend : function(){
	  $('#loader').show();
	},
	complete : function(){
	  $('#loader').hide();
	},
	error : function(){},
	success : function(response){
		var result = $.trim(response);
		console.log(result);
		if(result == 'berhasil'){
			$('#section_cart').slideUp();
			$('#section_success').fadeIn();	
      $('#status_checkout').show();
		}else{
			alert('Terjadi gangguan teknis, halaman ini akan dimuat kembali');
			window.location.reload();
		}
	}
  });	
};
function loadPriceLocation(){
	$('#loader').show();
	$('#idtarif').html('');
	var tarifkurir = JSON.parse(sessionStorage['selected_tarifkurir']);
	$.each(tarifkurir.data_tarif, function(key, tarif){
		$('#idtarif').append('<option value="'+tarif.id+'">'+tarif.provinsi+', '+tarif.daerah+'</option>');
	});
	$('.select_chosen').trigger('chosen:updated');
  	//$('.select_chosen').trigger('chzn:updated');	
	$('#loader').hide();
	calculateCart();
};
function calculateCart(){
	var tarifkurir = JSON.parse(sessionStorage['selected_tarifkurir']);
	var tarif = {};
	var idtarif = $('#idtarif').val();
	$.each(tarifkurir.data_tarif, function(key, value){
		if(value.id == idtarif){
		  tarif = value;
		}
	});
	//-- total berat itungan harga nya 1, 1.5, 2
	var headcart_subtotal = parseInt($('#headcart_subtotal').val());
	var headcart_totalberat_cart = parseFloat($('#headcart_totalberat_cart').val());
	var headcart_tarif = tarif.hargaok;
	var headcart_ongkir = parseInt(Math.ceil(headcart_totalberat_cart) * headcart_tarif);//--perlu pembulatan gak ya ?
	var headcart_grandtotal = headcart_subtotal + headcart_ongkir;
	
	$('#headcart_tarif_display').html(numeral(headcart_tarif).format('0,0'));
	$('#headcart_ongkir_display').html(numeral(headcart_ongkir).format('0,0'));
	$('#headcart_grandtotal_display').html(numeral(headcart_grandtotal).format('0,0'));
	
};
</script>

<section id="section_cart">
<div class="container">
  <h3>Keranjang Belanja Anda</h3>
  <div class="table-responsive">
    <table class="table table-condensed table-bordered table-striped table-hover" id="table-cart">
      <thead>
        <tr class="">
          <th style="width:35px;">&nbsp;</th>
          <th>Item</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
      
      <?php $_smarty_tpl->tpl_vars['nomor'] = new Smarty_variable(1, null, null);?>
      <?php  $_smarty_tpl->tpl_vars['barang'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('carts')->value['detailcart']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['barang']->key => $_smarty_tpl->tpl_vars['barang']->value){
?>
      <tr class="row_cart" id="row_cart_<?php echo $_smarty_tpl->tpl_vars['barang']->value['product_id'];?>
" data-id="<?php echo $_smarty_tpl->tpl_vars['barang']->value['product_id'];?>
">
        <td><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->tpl_vars['barang']->value['alias'];?>
.html">
            <img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img.php?file=<?php echo $_smarty_tpl->tpl_vars['barang']->value['images'];?>
&h=50&w=50" class="img-responsive img-rounded" />
          </a></td>
        <td>
          <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->tpl_vars['barang']->value['alias'];?>
.html"><?php echo $_smarty_tpl->tpl_vars['barang']->value['name'];?>
</a>
          <?php if ($_smarty_tpl->tpl_vars['barang']->value['disc']>0){?> <span class="cart-disc">(Disc. <?php echo $_smarty_tpl->tpl_vars['barang']->value['disc'];?>
%)</span> <?php }?> </td>
        <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['barang']->value['product_price']);?>
</td>
        <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['barang']->value['qty_item']);?>
</td>
        <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['barang']->value['totalharga_item']);?>
</td>
      </tr>
        <?php $_smarty_tpl->tpl_vars['nomor'] = new Smarty_variable($_smarty_tpl->getVariable('nomor')->value+1, null, null);?>
      <?php }} ?>
        </tbody>
      
    </table>
  </div>
</div>
<form name="frm1" id="frm1" action="javascript:submitCart();" method="post">
  <div class="container">
    <div class="heading">
      <h3>Informasil biaya dan pengiriman</h3>
      <p>Pastikan kembali detil barang belanjaan Anda. Jika masih ada yang ingin diubah, silakan klik tombol Keranjang Belanja. Dan jika sudah yakin, lanjutkan dengan klik tombol Confirm Checkout untuk menyelesaikan transaksi Anda.</p>
    </div>
    <div class="row">
      <div class="col-sm-4">
          <div style="margin-left:10px;" class="">
            <div class="form-group">
              <label for="nama">Nama</label>
              <input type="text" value="<?php echo $_smarty_tpl->getVariable('login_customer')->value['nama'];?>
" name="nama" id="nama" class="validate[required] form-control">
            </div>
            <div class="form-group">
              <label for="alamat">Alamat</label>
              <input type="text" value="<?php echo $_smarty_tpl->getVariable('login_customer')->value['alamat'];?>
" name="alamat" id="alamat" class="form-control validate[required]">
            </div>
            <div class="form-group">
              <label for="kodepos">Kode Pos.</label>
              <input type="text" style="width:25%;" maxlength="5" value="<?php echo $_smarty_tpl->getVariable('login_customer')->value['kodepos'];?>
" name="kodepos" id="kodepos" class="form-control validate[required]">
            </div>
            <div class="form-group">
              <label for="telepon">Telp / Hp</label>
              <input type="text" value="<?php echo $_smarty_tpl->getVariable('login_customer')->value['telpon'];?>
" style="width:50%;" name="telepon" id="telepon" class="form-control validate[required]">
            </div>
            <div class="form-group">
              <label class="" for="email">Email</label>
              <input type="text" disabled="disabled" readonly="readonly" value="<?php echo $_smarty_tpl->getVariable('login_customer')->value['email'];?>
" class="form-control">
            </div>
          </div>
      </div>
      <div class="col-sm-4">
        <div class="chose_area">
          <div style="margin-left:10px;" class="">
            <div class="form-group">
              <label for="idkurir">Pilih Jasa Pengiriman.</label>
              <select id="idkurir" name="idkurir" class="validate[required] select_chosen">
              <?php  $_smarty_tpl->tpl_vars['kurir'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datakurir')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['kurir']->key => $_smarty_tpl->tpl_vars['kurir']->value){
?>
                <option value="<?php echo $_smarty_tpl->tpl_vars['kurir']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['kurir']->value['nama'];?>
</option>
              <?php }} ?>  
              </select>
            </div>
            <div class="form-group">
              <label for="idtarif">Pilih kota Pengiriman.</label>
              <select class="validate[required] select_chosen" id="idtarif" name="idtarif">
                
              </select>
            </div>

          </div>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="total_area">
          <ul>
            <li>Sub total belanja <span id="headcart_subtotal_display" class="angka"><?php echo number_format($_smarty_tpl->getVariable('carts')->value['headcart']['subtotal']);?>
</span>
              <input type="hidden" value="<?php echo $_smarty_tpl->getVariable('carts')->value['headcart']['subtotal'];?>
" name="headcart_subtotal" id="headcart_subtotal">
            </li>
            <li> Total berat. <span id="headcart_totalberat_cart_display" class="angka"><?php echo $_smarty_tpl->getVariable('carts')->value['headcart']['totalberat_cart'];?>
</span> (Kg)
              <input type="hidden" value="<?php echo $_smarty_tpl->getVariable('carts')->value['headcart']['totalberat_cart'];?>
" name="headcart_totalberat_cart" id="headcart_totalberat_cart">
            </li>
            <li> Ongkos kirim / Kg <span id="headcart_tarif_display" class="angka">0</span>
              <input type="hidden" value="0" id="headcart_tarif" name="headcart_tarif">
            </li>
            <li> Total ongkos kirim. <span id="headcart_ongkir_display" class="angka">0</span>
              <input type="hidden" value="0" id="headcart_ongkir" name="headcart_ongkir">
            </li>
            <li> Grand total yg dibayar. <span id="headcart_grandtotal_display" class="angka"><?php echo number_format($_smarty_tpl->getVariable('carts')->value['headcart']['subtotal']);?>
</span>
              <input type="hidden" value="<?php echo $_smarty_tpl->getVariable('carts')->value['headcart']['subtotal'];?>
" id="headcart_grandtotal" name="headcart_grandtotal">
            </li>
          </ul>
          <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/cart.html" class="btn btn-default update">Back to cart</a>
          <button class="btn btn-primary check_out" id="simpan" type="submit">Confirm Check Out</button>
        </div>
      </div>
    </div>
  </div>
</form>



 </section>

<section id="section_success">
<div class="container" id="status_checkout" style="min-height: 300px;display:none;">
  <h3>Terima kasih, Transaksi anda berhasil.</h3>
  <p>
    Anda telah berhasil melakukan checkout pemesanan dengan pembayaran transfer manual.
  </p>
  <p>
    Kami telah mengirim invoice ke email anda.<br>
    Agar pesanan Anda dapat diproses oleh penjual, ikuti langkah berikut ini:<br>
    1. Transfer sejumlah Rp <?php echo number_format($_smarty_tpl->getVariable('carts')->value['headcart']['subtotal']);?>
 ke salah satu nomor rekening izystore di bawah ini:<br>
        <table border="1">
          <thead>
            <tr>
              <th>bank</th>
              <th>atas nama</th>
              <th>rekening</th>
              <th>logo</th>
            </tr>
          </thead>
          <tbody>
            <?php  $_smarty_tpl->tpl_vars['rekening'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('bank')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['rekening']->key => $_smarty_tpl->tpl_vars['rekening']->value){
?>
            <tr>
              <td><?php echo $_smarty_tpl->tpl_vars['rekening']->value['nama'];?>
</td>
              <td><?php echo $_smarty_tpl->tpl_vars['rekening']->value['atas_nama'];?>
</td>
              <td><?php echo $_smarty_tpl->tpl_vars['rekening']->value['rekening'];?>
</td>
              <td><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['rekening']->value['logo'];?>
"></td>
            </tr>
            <?php }} ?>
          </tbody>
        </table><br>

    2. Setelah melakukan transfer, segera lakukan Konfirmasi Pembayaran. <br>
    3. Pembayaran tanpa melakukan konfirmasi tidak dapat kami proses lebih lanjut. <br>
    4. Pastikan Anda mengisi data yang tepat saat melakukan konfirmasi pembayaran.<br>
  </p>
</div>
</section>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/bottom-body.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
</body>
</html>
