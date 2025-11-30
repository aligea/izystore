{if $is_login == true}
<form name="frm1" id="frm1" action="query/validate-cart-step1.php" method="post">
<input type="hidden" id="shippingfee_value" name="shippingfee_value" value="{$datasetting.shippingfee}" />  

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
                                {foreach from=$datakurir item=kurir}
                                	<option value="{$kurir.id}">{$kurir.nama}</option>
                                {/foreach}
                                </select>
                            </div>
                            <div class="form-group">
                            	<label for="location">Location.</label>
                                <select name="location" id="location" class="validate[required]"><option value="">--Select city--</option></select>
                            </div>
                            <div class="form-group">
                            	<label for="email" class="">EMAIL.</label>
                                <input type="text" class="form-control" value="{$login_customer.email}" readonly="readonly" disabled="disabled" />
                            </div>
                            <div class="form-group">
                            	<label for="alamat">Name.</label>
                                <input type="text" class="validate[required] form-control" id="nama" name="nama" value="{$login_customer.nama}"/>
                            </div>
                            <div class="form-group">
                            	<label for="alamat">Address.</label>
                                <input type="text" class="form-control validate[required]" id="alamat" name="alamat" value="{$login_customer.alamat}" />
                            </div>
                            <div class="form-group">
                            	<label for="kodepos">Postal Code.</label>
                                <input type="text" class="form-control validate[required]" id="kodepos" name="kodepos" value="{$login_customer.kodepos}" maxlength="5" style="width:25%;" />
                            </div>
                            <div class="form-group">
                            	<label for="telepon">Phone.</label>
                                <input type="text" class="form-control validate[required]" id="telepon" name="telepon" style="width:50%;" value="{$login_customer.telpon}" />
                            </div>

                        </div>
					</div>
				</div>
				<div class="col-sm-6">
					<div class="total_area">
						<ul>
							<li>
                            	Cart Sub Total. 
                            	<span class="angka" id="subtotal_cart_display">{number_format(0)}</span>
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
                    {foreach from=$cart item=data}
						<tr id="row_{$data.id}" class="row_cart" data-id="{$data.id}">
							<td class="cart_product">
                                <input type="hidden" id="id_product_{$data.id}" name="id_product[{$data.id}]" value="{$data.id}" />
                                <input type="hidden" id="weight_product_{$data.id}" name="weight_product_[{$data.id}]" value="{$data.berat}" />
                                <input type="hidden" id="totalweight_product_{$data.id}" name="totalweight_product[{$data.id}]" value="{$data.berat}" />
								<img src="{$data.images}">
							</td>
							<td class="cart_description">
								<h4>{$data.judul}</h4>
							</td>
							<td class="cart_price">
                            	<input type="hidden" id="price_product_{$data.id}" name="price_product[{$data.id}]" value="{$data.harga}" />
								<p>{number_format($data.harga)}</p>
							</td>
							<td class="cart_quantity">
								<div class="cart_quantity_button">                       
									<input type="text" size="2" autocomplete="off" name="qty_product[{$data.id}]" id="qty_product_{$data.id}" class="cart_quantity_input validate[required, min[1], custom[integer]] numeric" min="1" value="{$data.jlhProduk}" onchange="updateItemCart({$data.id}, this.value)" readonly="readonly" />                                  	
                                    
								</div>
                                
							</td>
							<td class="cart_total">
								<p class="cart_total_price">
                                	<span class="angka" id="total_price_display_{$data.id}">{number_format({$data.subtotal})}</span>
                                </p>
							</td>
							
						</tr>
                    {/foreach}
					</tbody>
				</table>
			</div>
			
        </div>
	</section> <!--/#cart_items-->

</form>

{else}
	<section id="do_action" >
		<div class="container">
            <p>You must <a href="signin.php">signin</a> to continue. If you're not registered, please signup first.</p>
        </div>
    </section>    
{/if}

{literal}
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
{/literal}