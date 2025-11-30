<div class="blog-post-area">
  <h2 class="title text-center">{$headtrans.nofak} SHOPPING CART DETAIL</h2>

<!-- isi konten page -->
<div class="single-blog-post" style="padding:3%;">
{if $is_login == true}
<div id="cart">
  <table cellpadding="2" cellspacing="2" border="0" class="table table-hover">
  <thead>
  	<tr class="">
        <th>PRODUCT.</th>
        <th>QTY.</th>
        <th style="text-align:right;">@PRICE.</th>
        <th style="text-align:right">TOTAL PRICE.</th>
    </tr>
  </thead>
  
  <tbody>
{foreach from=$detailtrans item=data}
	<tr>
    	<td>{$data.product_name}</td>
        <td>{$data.qty}</td>
        <td style="text-align:right;">Rp. {$data.harga}</td>
        <td style="text-align:right;">Rp. {number_format($data.harga * $data.qty)}</td>
    </tr>
{/foreach}
  </tbody>
  <tfoot>
  	<tr>
    	<td colspan="3">Subtotal.</td>
        <td style="text-align:right;">Rp. {number_format($headtrans.total)}</td>
    </tr>
  	<tr>
    	<td colspan="3">Total Shipping Fee. ({$headtrans.totalberat} Kg)</td>
        <td style="text-align:right;">Rp. {number_format($headtrans.ongkir)}</td>
    </tr>
  	<tr>
    	<td colspan="3">Grandtotal.</td>
        <td style="text-align:right;">Rp. {number_format($headtrans.grandtotal)}</td>
    </tr>
  </tfoot>

  </table>

<table class="table">
	<tr>
    	<td width="20%">DELIVERY.</td>
        <td>: {$headtrans.kulirservice}</td>
    </tr>
	<tr>
    	<td>LOCATION.</td>
        <td>: {$headtrans.kota}</td>
    </tr>
	<tr>
    	<td width="20%">NAME.</td>
        <td>: {$headtrans.atas_nama}</td>
    </tr>
	<tr>
    	<td width="20%">SHIPPING ADDRESS.</td>
        <td>: {$headtrans.alamat}</td>
    </tr>
	<tr>
    	<td width="20%">POSTAL CODE.</td>
        <td>: {$headtrans.kodepos}</td>
    </tr>
	<tr>
    	<td width="20%">TELEPHONE.</td>
        <td>: {$headtrans.telepon}</td>
    </tr>
</table>

<hr />

    <div class="row">
    	<div class="col-md-4"><img src="{str_replace('../', '',$headtrans.gambar_shipping)}" alt="gambar paket kiriman" class="img-responsive img-thumbnail" /></div>
        <div class="col-md-8">
        	<div>
            	<label class="control-label">No. Tracking : </label> <br />
                {$headtrans.tracking} 0009123
            </div>
            <br />
            <div>
            	<label class="control-label">Info. :</label> <br />
                {$headtrans.catatan} baboi 
            </div>
        </div>
    </div>
</div>

{else}
    <p>You must <a href="#modal-login" data-toggle="modal" data-target="#modal-login">signin</a> to continue. If you're not registered, please <a href="registration.php">signup</a> first.</p>
{/if}
</div>

</div>
