<div class="blog-post-area">
  <h2 class="title text-center">Confirm Payment</h2>

<!-- isi konten page -->
<div class="single-blog-post">
{if $is_login == true}
<p>
<h4 class="robotoCondensed">Faktur Pembelian <button class="btn btn-xs" onclick="$('#show-faktur').toggle()" type="button">Show/hide</button></h4> 
<div id="show-faktur" style="display:none;">
<table class="table">
  <tr>
    <td width="15%">Tanggal</td>
    <td width="1">:</td>
    <td>{date('l, d-m-Y', strtotime($data_headtrans.tanggal))}</td>
  </tr>
  <tr>
    <td>Kepada</td>
    <td>:</td>
    <td>{$data_headtrans.atas_nama}</td>
  </tr>
  <tr>
    <td>Alamat</td>
    <td>:</td>
    <td>{$data_headtrans.alamat}</td>
  </tr>
  <tr>
    <td>Kode Pos</td>
    <td>:</td>
    <td>{$data_headtrans.kodepos}</td>
  </tr>
  <tr>
    <td>Tlp.</td>
    <td>:</td>
    <td>{$data_headtrans.telepon}</td>
  </tr>
  <!--<tr>
    <td>Keterangan</td>
    <td>:</td>
    <td>{$data_headtrans.keterangan}</td>
  </tr> -->
  <tr>
    <td>No. Invoice</td>
    <td>:</td>
    <td><strong>{$data_headtrans.nofak}</strong></td>
  </tr>
</table>

<table class="table table-bordered table-hover">
  <thead>
    <tr>
      <th width="1">No.</th>
      <th style="text-align:center;">Product</th>
      <th style="text-align:center;">Price</th>
      <th style="text-align:center;">Qty</th>
      <th style="text-align:center;">Total</th>
    </tr>
  </thead>
  <tbody>
  
  {$no = 0}
  {foreach from = $data_detailtrans item = data}
  	{$no = $no + 1}
    <tr>
      <td>{$no}</td>
      <td>{$data.product_name}</td>
      <td style="text-align:right;">Rp. {number_format($data.harga)}</td>
      <td style="text-align:right;">{number_format($data.qty)}</td>
      <td style="text-align:right;">Rp. {number_format($data.total)}</td>
    </tr>
  {/foreach}
  </tbody>
  <tfoot>
    <tr>
      <td colspan="4">Subtotal</td>
      <td style="text-align:right;">Rp. {number_format($data_headtrans.total)}</td>
    </tr>
    <tr>
      <td colspan="4">Ongkos Kirim</td>
      <td style="text-align:right;">Rp. {number_format($data_headtrans.ongkir)}</td>
    </tr>
    <tr style="font-weight:bold;">
      <td colspan="4">Grand Total</td>
      <td style="text-align:right;">Rp. {number_format($data_headtrans.grandtotal)}</td>
    </tr>
  </tfoot>
</table>

</div>
</p>
<hr />

<div class="row">
<h2 class="page-header">Pembayaran</h2>
<form action="query/ajaxValidateConfirm.php" id="frmconfirm" name="frmconfirm" class="form-horizontal" >
<input type="hidden" name="nofak" id="nofak" value="{$data_headtrans.nofak}" />
<input type="hidden" name="bank_tujuan" id="bank_tujuan" value="{$data_headtrans.bank}" />


  <div class="form-group">
    <label for="no_invoice" class="col-sm-2 control-label">No. Invoice</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="no_invoice" value="{$data_headtrans.nofak}" readonly="readonly" disabled="disabled">
    </div>
  </div>

  <div class="form-group">
    <label for="banktujuan" class="col-sm-2 control-label">Rek.tujuan transfere</label>
    <div class="col-sm-10">
    	<select id="banktujuan" name="banktujuan" class="validate[required]">
        {foreach from=$databank item=data}
        	<option value="{$data.id}" {if $data_headtrans.bank == $data.id} selected="selected" {/if}>{$data.nama}, {$data.rekening} a/n {$data.atas_nama}</option>	
        {/foreach}
        </select>
    </div>
  </div>

  <div class="form-group">
    <label for="tanggal" class="col-sm-2 control-label">Tanggal Bayar/transfer</label>
    <div class="col-sm-10">
      <input type="text" name="tanggal" id="tanggal" class="validate[required] form-control datepicker" size="10" placeholder="Format : dd-mm-yyyy" value="{if $count_confirm > 0}{date('d-m-Y', strtotime($data_confirm.tanggal))}{/if}" />
    </div>
  </div>

  <div class="form-group">
    <label for="bank" class="col-sm-2 control-label">Nama Bank</label>
    <div class="col-sm-10">
      <input type="text" class="validate[required] form-control" name="bank" id="bank" value="{$data_confirm.bank}" placeholder="Cth : BCA, Mandiri, BII, BRI, Danamon, dll." />
    </div>
  </div>

  <div class="form-group">
    <label for="name" class="col-sm-2 control-label">Nama Pemilik Rekening</label>
    <div class="col-sm-10">
      <input type="text" class="validate[required] form-control" name="name" id="name" value="{$data_confirm.name}" />
    </div>
  </div>

  <div class="form-group">
    <label for="no_rekening" class="col-sm-2 control-label">No.Rekening</label>
    <div class="col-sm-10">
      <input type="text" class="validate[required] form-control" name="no_rekening" id="no_rekening" value="{$data_confirm.no_rekening}" />
    </div>
  </div>

  <div class="form-group">
    <label for="total" class="col-sm-2 control-label">Jumlah Bayar/transfer</label>
    <div class="col-sm-10">
      <input type="text" class="validate[required] form-control" name="total" id="total" value="{$data_confirm.total}" />
    </div>
  </div>

  <div class="form-group">
    <label for="keterangan" class="col-sm-2 control-label">Keterangan Pengiriman</label>
    <div class="col-sm-10">
      <textarea class="form-control" name="keterangan" id="keterangan"  rows="3" >{$data_confirm.keterangan}</textarea>
    </div>
  </div>

  <div class="form-group">
    <label for="keterangan" class="col-sm-2 control-label"><a onclick="document.getElementById('siimage').src = 'securimage_show.php?sid=' + Math.random(); this.blur(); return false" href="#" title="Click to refresh"><img src="securimage_show.php?sid={md5(uniqid(time()))}" id="siimage"></a></label>
    <div class="col-sm-10">
      <input class="validate[required] form-control" type="text" name="txtcaptcha" id="txtcaptcha" value="" placeholder="Captcha" />
    </div>
  </div>

    	{if $data_headtrans.status == 'prosessing' || $data_headtrans.status == 'pending'}
        	{if $count_confirm > 0}
            	<strong>Menunggu konfirmasi ..</strong>
            {else}
              <div class="form-group">
                <div class="col-sm-offset-2 col-sm-10">
                  <button type="submit" class="btn btn-default" name="simpan" id="simpan">Kirim</button>
                </div>
              </div>
            {/if}               
        {/if}
        
        <span id="loadbar" class="loader" style="display:none;">
        	<img src="images/icon/busy.gif" align="absmiddle" /> 
            loading...
        </span>


</div>
</form>

<span style="display:none;" id="pesan">Konfirmasi anda telah disimpan. Terima kasih</span>

{else} 
	<p>You must <a href="#modal-login" data-toggle="modal" data-target="#modal-login">signin</a> to continue. If you're not registered, please <a href="registration.php">signup</a> first.</p>
{/if} 
</div>

</div>

{literal}
<script type="text/javascript" >
var jqxhr = null;	

$(document).ready(function(){
	$("#frmconfirm").validationEngine({
		ajaxFormValidation: true,
		onAjaxFormComplete: ajaxValidationCallback,
		onBeforeAjaxFormValidation:disableSubmit,
	});
	$('.datepicker').datepicker({dateFormat : "dd-mm-yy"});
	$('#total').number(true, 0);
});

function disableSubmit(){
	if(jqxhr != null){
		jqxhr.abort();
	}
	$('[type=submit]').attr('disabled', 'disabled');
	$('.loader').show();
}

function enableSubmit(){
	$('[type=submit]').removeAttr('disabled', 'disabled');
	$('.loader').hide();
}


function ajaxValidationCallback(status, form, json, options){
	if(status == true){
		var konfirm = confirm('Apakah data yakin data sudah benar ?');
			if(konfirm){
				var form = $('#frmconfirm');
				jqxhr = $.post('query/insert-confirm.php', form.serialize(), function(data){
					var result = $.trim(data);
					if(result == 'berhasil'){
						form.slideUp('fast');
						$('#pesan').show();
						alert("Data berhasil disimpan.");
						window.location = 'invoice.php';
					}
				});	
			}else{
				enableSubmit();
			}
		
	}else{
		enableSubmit();
	}
}


</script>
{/literal}
