	<section id="cart_items">
		<div class="container">
			<div class="breadcrumbs">
				<ol class="breadcrumb" style="margin-bottom:0;">
				  <li><a href="#">Home</a></li>
				  <li class="active">Shopping Cart</li>
				</ol>
			</div>
            
            
            {if $jlh > 0}
            <div class="row" align="right">
                <a class="btn btn-default" href="product-list.php"> <i class="fa fa-shopping-cart"></i> Continue shopping</a>
            	<a class="btn btn-default" href="checkout.php"> <i class="fa fa-crosshairs"></i> Next Step</a>
            </div>
            
            <div class="row">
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
								<img src="query/crop.php?file={$data.images}&w=100">
                                <input type="hidden" id="weight_product_{$data.id}" name="weight_product_[{$data.id}]" value="{$data.berat}" />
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
                                    <a class="cart_quantity_up" href="javascript:plusQtyProduct({$data.id})"> + </a>
									<input type="text" size="2" autocomplete="off" name="qty_product[{$data.id}]" id="qty_product_{$data.id}" class="cart_quantity_input validate[required, min[1], custom[integer]] numeric" min="1" value="{$data.jlhProduk}" onchange="updateItemCart({$data.id}, this.value)" />
                                   	<a class="cart_quantity_down" href="javascript:minQtyProduct({$data.id})"> - </a>
                                    
								</div>
                                
							</td>
							<td class="cart_total">
								<p class="cart_total_price">
                                	<span class="angka" id="total_price_display_{$data.id}">{number_format({$data.subtotal})}</span>
                                </p>
							</td>
							<td class="cart_delete">
								<a class="cart_quantity_delete" href="javascript:deleteItemCart({$data.id})"><i class="fa fa-times"></i></a>
							</td>
						</tr>
                    {/foreach}
					
						<tr>
							<td colspan="4">&nbsp;</td>
							<td colspan="2">
								<table class="table table-condensed total-result">
									<tr>
										<td>Cart Sub Total.</td>
										<td>
                                        	<span class="angka" id="subtotal_cart_display">{number_format(800000)}</span>
                                            <input type="hidden" id="subtotal_cart" name="subtotal_cart" value="80000" />
                                        </td>
									</tr>
									<tr>
										<td>Total Weight.</td>
										<td>(Kg) <span class="angka" id="totalweight_cart_display">0</span>
            <input type="hidden" id="totalweight_cart" name="totalweight_cart" value="0" /></td>
									</tr>
									
								</table>
							</td>
						</tr>
                    </tbody>
				</table>
			
            </div>
            </div>
            
            {else}
            	<p style="padding-bottom:50px;"><strong>No item in cart.	</strong></p>
            {/if}
        </div>
	</section> <!--/#cart_items-->

{literal}
<script>
$(document).ready(function(){
	$("#frm1").validationEngine({
		ajaxFormValidation: true,
		onAjaxFormComplete: ajaxValidationCallbackCart,
		onBeforeAjaxFormValidation : disable,
	});

	$('.numeric').number(true,0);
	
	$('input[type=radio]').change(function(e){
		getLocationList();
	});
	
	$('#location').change(function(data){
		updateLocation();
	});
		
	calculateCart();
});

function ajaxValidationCallbackCart(status, form, json, options){
	if(status == true){
		$.post('query/update-cart.php', form.serialize(), function(data){
			var result = $.trim(data);
			form.slideUp(function(){
				window.location = 'checkout.php?sess='+result;
			});
			
		});
	}
}
	

function disable(){
	if(jqxhr != null){
		jqxhr.abort();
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
	var konfirm = confirm('are you sure want to delete this item ?');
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
}

function calculateCart(){
	//-- declare variable
	var grandtotal_cart = 0;
	var totalshippingfee_cart = 0;
	var shippingfee_cart = 0;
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
	totalshippingfee_cart = parseInt(totalweight_cart * shippingfee_cart);
	grandtotal_cart = subtotal_cart + totalshippingfee_cart;
	
	
	//-- display output headcart
	$('#subtotal_cart').val(subtotal_cart);
	$('#subtotal_cart_display').html(numeral(subtotal_cart).format('0,0'));

	$('#totalweight_cart').val(totalweight_cart);
	$('#totalweight_cart_display').html(numeral(totalweight_cart).format('0,0.00'));
	
	/*
	
	$('#shippingfee_cart').val(shippingfee_cart);
	$('#shippingfee_cart_display').html(numeral(shippingfee_cart).format('0,0'));
	
	$('#totalshippingfee_cart').val(totalshippingfee_cart);
	$('#totalshippingfee_cart_display').html(numeral(totalshippingfee_cart).format('0,0'));
	
	$('#grandtotal_cart').val(grandtotal_cart);
	$('#grandtotal_cart_display').html(numeral(grandtotal_cart).format('0,0'));
	*/
}

function updateItemCart(id, qty){
	disable();
	jqxhr = $.post('query/updateBarang.php', {'productID' : id, 'qty' : qty}, function(data){
		var result = JSON.parse(data);
		
		$('#jlhbarang').html(result.jlh);
		calculateCart();
		enable();
	});
}

function getLocationList(){
	disable();
	var id = $('input[name=delivery]:checked').val();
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

function plusQtyProduct(id){
	var qty = parseInt(document.querySelector('#qty_product_'+id).value);
	var totalQty = document.querySelector('#qty_product_'+id).value = (qty) + 1;
	
	updateItemCart(id, totalQty);
}

function minQtyProduct(id){
	var qty = parseInt(document.querySelector('#qty_product_'+id).value);
	if(qty - 1 > 0){
		var totalQty = document.querySelector('#qty_product_'+id).value = qty - 1;
		updateItemCart(id, totalQty);
	}
}

</script>
{/literal}