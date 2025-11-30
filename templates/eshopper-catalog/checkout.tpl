<!DOCTYPE html>
<html lang="en">
<head>
{include file = "templates/$path_user/common/header.tpl"}
<body>
{include file = "templates/$path_user/common/top-body.tpl"}
<script>
$(document).ready(function(){
	getPriceLocation($('#delivery').val());
	$('#delivery').change(function(){
		getPriceLocation($(this).val());
	});
});
function loadPriceLocation(){
	$('#loader').show();
	$('#location').html('');
	var tarifkurir = JSON.parse(sessionStorage['selected_tarifkurir']);
	$.each(tarifkurir.data_tarif, function(key, tarif){
		$('#location').append('<option value="'+tarif.id+'">'+tarif.provinsi+', '+tarif.daerah+'</option>');
	});
	$('#loader').hide();
};
</script>
<section>
  <div class="container">
    <div class="heading">
      <h3>What would you like to do next?</h3>
      <p>Please fill this form information.</p>
    </div>
    <div class="row">
      <div class="col-sm-6">
        <div class="chose_area">
          <div style="margin-left:10px;" class="">
            <div class="form-group">
              <label for="delivery">Pilih Jasa Pengiriman.</label>
              <select id="delivery" name="delivery">
              {foreach from=$datakurir item=kurir}
                <option value="{$kurir.id}">{$kurir.nama}</option>
              {/foreach}  
              </select>
            </div>
            <div class="form-group">
              <label for="location">Pilih kota Pengiriman.</label>
              <select class="validate[required]" id="location" name="location">
                
              </select>
            </div>
            <div class="form-group">
              <label class="" for="email">EMAIL.</label>
              <input type="text" disabled="disabled" readonly="readonly" value="" class="form-control">
            </div>
            <div class="form-group">
              <label for="alamat">Name.</label>
              <input type="text" value="" name="nama" id="nama" class="validate[required] form-control">
            </div>
            <div class="form-group">
              <label for="alamat">Address.</label>
              <input type="text" value="" name="alamat" id="alamat" class="form-control validate[required]">
            </div>
            <div class="form-group">
              <label for="kodepos">Postal Code.</label>
              <input type="text" style="width:25%;" maxlength="5" value="" name="kodepos" id="kodepos" class="form-control validate[required]">
            </div>
            <div class="form-group">
              <label for="telepon">Phone.</label>
              <input type="text" value="" style="width:50%;" name="telepon" id="telepon" class="form-control validate[required]">
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-6">
        <div class="total_area">
          <ul>
            <li>Sub total belanja <span id="headcart_subtotal_display" class="angka">{number_format($carts.headcart.subtotal)}</span>
              <input type="hidden" value="{$carts.headcart.subtotal}" name="headcart_subtotal" id="headcart_subtotal">
            </li>
            <li> Total berat. <span id="headcart_totalberat_cart_display" class="angka">{$carts.headcart.totalberat_cart}</span> (Kg)
              <input type="hidden" value="{$carts.headcart.totalberat_cart}" name="headcart_totalberat_cart" id="headcart_totalberat_cart">
            </li>
            <li> Ongkos kirim / Kg <span id="headcart_tarif_display" class="angka">0</span>
              <input type="hidden" value="0" id="headcart_tarif" name="headcart_tarif">
            </li>
            <li> Total ongkos kirim. <span id="headcart_ongkir_display" class="angka">0</span>
              <input type="hidden" value="0" id="headcart_ongkir" name="headcart_ongkir">
            </li>
            <li> Grandtotal. <span id="headcart_grandtotal" class="angka">NaN</span>
              <input type="hidden" value="NaN" id="grandtotal_cart" name="grandtotal_cart">
            </li>
          </ul>
          <a href="{$baseurl}/cart.html" class="btn btn-default update">Back to cart</a>
          <button class="btn btn-primary check_out" id="simpan" type="submit">Confirm Check Out</button>
        </div>
      </div>
    </div>
  </div>
</section>
<section>
<div class="container">
  <h3>Review cart</h3>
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
      
      {$nomor = 1}
      {foreach from=$carts.detailcart item=barang}
      <tr class="row_cart" id="row_cart_{$barang.product_id}" data-id="{$barang.product_id}">
        <td><a href="{$baseurl}/product/{$barang.alias}.html">
            <img src="{$baseurl}/img.php?file={$barang.images}&h=50&w=50" class="img-responsive img-rounded" />
          </a></td>
        <td>
          <a href="{$baseurl}/product/{$barang.alias}.html">{$barang.name}</a>
          {if $barang.disc > 0} <span class="cart-disc">(Disc. {$barang.disc}%)</span> {/if} </td>
        <td>{number_format($barang.product_price)}</td>
        <td>{number_format($barang.qty_item)}</td>
        <td>{number_format($barang.totalharga_item)}</td>
      </tr>
        {$nomor = $nomor + 1}
      {/foreach}
        </tbody>
      
    </table>
  </div>
</div>
 </section>
{include file = "templates/$path_user/common/bottom-body.tpl"}
</body>
</html>
