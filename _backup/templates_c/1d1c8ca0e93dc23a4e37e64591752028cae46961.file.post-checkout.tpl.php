<?php /* Smarty version Smarty-3.0.8, created on 2015-03-04 17:00:58
         compiled from "template/001/common/post-checkout.tpl" */ ?>
<?php /*%%SmartyHeaderCode:106136593554f6d7da324740-75085005%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1d1c8ca0e93dc23a4e37e64591752028cae46961' => 
    array (
      0 => 'template/001/common/post-checkout.tpl',
      1 => 1425457452,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '106136593554f6d7da324740-75085005',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_smarty_tpl->getVariable('is_login')->value==true){?>
<form name="frm1" id="frm1" action="query/validate-cart-step1.php" method="post">
<input type="hidden" id="shippingfee_value" name="shippingfee_value" value="<?php echo $_smarty_tpl->getVariable('datasetting')->value['shippingfee'];?>
" />  

	<section id="do_action" >
		<div class="container">
			<div class="heading">
				<h3>What would you like to do next?</h3>
				<p>Please fill this form information.</p>
			</div>
			<div class="row">
				<div class="col-sm-6">
					<div class="chose_area">
                    	<div class="" style="margin-left:10px;">
                        	<div class="form-group">
                            	<label for="delivery">Delivery by.</label>
                            	<select name="delivery" id="delivery">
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
                            	<label for="location">Location.</label>
                                <select name="location" id="location" class="validate[required]"><option value="">--Select city--</option></select>
                            </div>
                            <div class="form-group">
                            	<label for="email" class="">EMAIL.</label>
                                <input type="text" class="form-control" value="<?php echo $_smarty_tpl->getVariable('login_customer')->value['email'];?>
" readonly="readonly" disabled="disabled" />
                            </div>
                            <div class="form-group">
                            	<label for="alamat">Name.</label>
                                <input type="text" class="validate[required] form-control" id="nama" name="nama" value="<?php echo $_smarty_tpl->getVariable('login_customer')->value['nama'];?>
"/>
                            </div>
                            <div class="form-group">
                            	<label for="alamat">Address.</label>
                                <input type="text" class="form-control validate[required]" id="alamat" name="alamat" value="<?php echo $_smarty_tpl->getVariable('login_customer')->value['alamat'];?>
" />
                            </div>
                            <div class="form-group">
                            	<label for="kodepos">Postal Code.</label>
                                <input type="text" class="form-control validate[required]" id="kodepos" name="kodepos" value="<?php echo $_smarty_tpl->getVariable('login_customer')->value['kodepos'];?>
" maxlength="5" style="width:25%;" />
                            </div>
                            <div class="form-group">
                            	<label for="telepon">Phone.</label>
                                <input type="text" class="form-control validate[required]" id="telepon" name="telepon" style="width:50%;" value="<?php echo $_smarty_tpl->getVariable('login_customer')->value['telpon'];?>
" />
                            </div>

                        </div>
					</div>
				</div>
				<div class="col-sm-6">
					<div class="total_area">
						<ul>
							<li>
                            	Cart Sub Total. 
                            	<span class="angka" id="subtotal_cart_display"><?php echo number_format(0);?>
</span>
                                <input type="hidden" id="subtotal_cart" name="subtotal_cart" value="80000" />
            				</li>
							<li>
                            	Total Weight. 
                            	<span class="angka" id="totalweight_cart_display">0</span> (KG)
                                <input type="hidden" id="totalweight_cart" name="totalweight_cart" value="0" />
                            </li>
							<li>
                            	Shipping Fee / 1000 GR 
                                <span class="angka" id="shippingfee_cart_display">0</span>
                                <input type="hidden" name="shippingfee_cart" id="shippingfee_cart" value="0" />
                            </li>
							<li>
                            	Total Shipping Fee. 
                                <span class="angka" id="totalshippingfee_cart_display">0</span>
                                <input type="hidden" name="totalshippingfee_cart" id="totalshippingfee_cart" value="0" />
                            </li>
                            <li>
                            	Grandtotal.
                                <span class="angka" id="grandtotal_cart_display">0</span>
                                <input type="hidden" name="grandtotal_cart" id="grandtotal_cart" value="0" />
                            </li>
						</ul>
							<a class="btn btn-default update" href="cart.php">Back to cart</a>
                            <button type="submit" id="simpan" class="btn btn-primary check_out">Confirm Check Out</button>
					</div>
				</div>
			</div>
		</div>
    </section><!--/#do_action-->

	<section id="cart_items">
		<div class="container">
            <h3>Review cart</h3>
			<div class="table-responsive cart_info">
				<table class="table table-condensed">
					<thead>
						<tr class="cart_menu">
							<td class="image">Item</td>
							<td class="description"></td>
							<td class="price">Price</td>
							<td class="quantity">Quantity</td>
							<td class="total">Total</td>
							<td></td>
						</tr>
					</thead>
					<tbody>
                    <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('cart')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
						<tr id="row_<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
" class="row_cart" data-id="<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
">
							<td class="cart_product">
                                <input type="hidden" id="id_product_<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
" name="id_product[<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
]" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
" />
                                <input type="hidden" id="weight_product_<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
" name="weight_product_[<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
]" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['berat'];?>
" />
                                <input type="hidden" id="totalweight_product_<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
" name="totalweight_product[<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
]" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['berat'];?>
" />
								<img src="<?php echo $_smarty_tpl->tpl_vars['data']->value['images'];?>
">
							</td>
							<td class="cart_description">
								<h4><?php echo $_smarty_tpl->tpl_vars['data']->value['judul'];?>
</h4>
							</td>
							<td class="cart_price">
                            	<input type="hidden" id="price_product_<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
" name="price_product[<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
]" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['harga'];?>
" />
								<p><?php echo number_format($_smarty_tpl->tpl_vars['data']->value['harga']);?>
</p>
							</td>
							<td class="cart_quantity">
								<div class="cart_quantity_button">                       
									<input type="text" size="2" autocomplete="off" name="qty_product[<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
]" id="qty_product_<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
" class="cart_quantity_input validate[required, min[1], custom[integer]] numeric" min="1" value="<?php echo $_smarty_tpl->tpl_vars['data']->value['jlhProduk'];?>
" onchange="updateItemCart(<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
, this.value)" readonly="readonly" />                                  	
                                    
								</div>
                                
							</td>
							<td class="cart_total">
								<p class="cart_total_price">
                                	<span class="angka" id="total_price_display_<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
"><?php ob_start();?><?php echo $_smarty_tpl->tpl_vars['data']->value['subtotal'];?>
<?php $_tmp1=ob_get_clean();?><?php echo number_format($_tmp1);?>
</span>
                                </p>
							</td>
							
						</tr>
                    <?php }} ?>
					</tbody>
				</table>
			</div>
			
        </div>
	</section> <!--/#cart_items-->

</form>

<?php }else{ ?>
	<section id="do_action" >
		<div class="container">
            <p>You must <a href="signin.php">signin</a> to continue. If you're not registered, please signup first.</p>
        </div>
    </section>    
<?php }?>


<script>
$(document).ready(function(){
	$("#frm1").validationEngine({
		ajaxFormValidation: true,
		onAjaxFormComplete: ajaxValidationCallbackCart,
		onBeforeAjaxFormValidation : disable,
	});

	$('.numeric').number(true,0);
	
	$('#delivery').change(function(e){
		getLocationList();
	});
	
	$('#location').change(function(data){
		updateLocation();
	});
		
	getLocationList();
	updateLocation();
	calculateCart();
});

function ajaxValidationCallbackCart(status, form, json, options){
	enable();
	if(status == true){
		var konfirm = confirm('are you sure want to check out this cart ?');
			if(konfirm){
				disable();
				$.post('query/proses-cart.php', form.serialize(), function(data){
					var result = $.trim(data);
					alert("Your cart have been submited. Please check your email.");
					window.location = 'index.php';
				});
			}
	}
}
	

function disable(){
	if(jqxhr != null){
		//jqxhr.abort();
	}
	$('#izy-loader').show();
	$('#submit-loader').show();
	$('#simpan').attr('disabled', 'disabled');
}

function enable(){
	$('#izy-loader').hide();
	$('#submit-loader').hide();
	$('#simpan').removeAttr('disabled', 'disabled');
}

function deleteItemCart(id){
	jConfirm("are you sure want to delete this item ?", "Confirmation", function(konfirm) {
		if(konfirm){
			disable();
			jqxhr = $.post('query/delBarang.php', {'productID' : id}, function(data){
				var result = JSON.parse(data);
				
				//-- check if item in cart empty
				if(parseInt(result.jlh) == 0){
					window.location.reload();
				}
								
				$('#jlhbarang').html(result.jlh);
				$('#row_'+id).remove();
				calculateCart();
				enable();
			});
		}
	});
}

function calculateCart(){
	//-- declare variable
	var grandtotal_cart = 0;
	var totalshippingfee_cart = 0;
	var shippingfee_cart = parseInt($('#shippingfee_value').val());
	var totalweight_cart = 0;
	var subtotal_cart = 0;
	
	//-- calculate detail cart
	$.each($('.row_cart'), function(k, v){
		var id = $(this).attr('data-id');
		var price = parseInt($('#price_product_'+id).val());
		var qty = parseInt($('#qty_product_'+id).val());
		var weight = parseFloat($('#weight_product_'+id).val());
		var total_price = qty * price;
		var totalweight_product = weight * qty;
		
		subtotal_cart = subtotal_cart + total_price;
		totalweight_cart = parseFloat(totalweight_cart + totalweight_product);

		//-- display output detail cart
		$('#totalweight_product_'+id).val(totalweight_product);
		$('#total_price_display_'+id).html(numeral(total_price).format('0,0'));	
	});
	
	//-- calculate head cart, perlu pembutalan gak ya ???
	totalweight_cart = totalweight_cart;
	totalshippingfee_cart = parseInt(Math.ceil(totalweight_cart) * shippingfee_cart);
	grandtotal_cart = subtotal_cart + totalshippingfee_cart;
	
	
	//-- display output headcart
	$('#subtotal_cart').val(subtotal_cart);
	$('#subtotal_cart_display').html(numeral(subtotal_cart).format('0,0'));
	
	$('#totalweight_cart').val(totalweight_cart);
	$('#totalweight_cart_display').html(numeral(totalweight_cart).format('0,0.00'));
	
	$('#shippingfee_cart').val(shippingfee_cart);
	$('#shippingfee_cart_display').html(numeral(shippingfee_cart).format('0,0'));
	
	$('#totalshippingfee_cart').val(totalshippingfee_cart);
	$('#totalshippingfee_cart_display').html(numeral(totalshippingfee_cart).format('0,0'));
	
	$('#grandtotal_cart').val(grandtotal_cart);
	$('#grandtotal_cart_display').html(numeral(grandtotal_cart).format('0,0'));
}

function updateItemCart(id){
	disable();
	jqxhr = $.post('query/updateBarang.php', {'productID' : id, 'qty' : $('#qty_prouct_'+id).val()}, function(data){
		var result = JSON.parse(data);
		
		$('#jlhbarang').html(result.jlh);
		calculateCart();
		enable();
	});
}

function getLocationList(){
	disable();
	var id = $('#delivery').val();
	jqxhr = $.post('query/get-location.php',{'idKurir' : id}, function(data){
		var result = data;
		$('#location').html('');
		$('#location').append(data);
		updateLocation();
	});
}

function updateLocation(){
	disable();
	var fee = parseInt($('#location').find(':selected').attr('data-shippingprice'));
	$('#shippingfee_value').val(fee);
	calculateCart();
	enable();
}

</script>
