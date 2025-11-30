<?php /* Smarty version Smarty-3.0.8, created on 2015-10-30 15:43:46
         compiled from "template/001/common/post-confirm.tpl" */ ?>
<?php /*%%SmartyHeaderCode:83949729754f7d066044e73-09587011%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '4d5f339579de467bd6b8d7c99997e9eb1fe4746c' => 
    array (
      0 => 'template/001/common/post-confirm.tpl',
      1 => 1425526622,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '83949729754f7d066044e73-09587011',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="blog-post-area">
  <h2 class="title text-center">Confirm Payment</h2>

<!-- isi konten page -->
<div class="single-blog-post">
<?php if ($_smarty_tpl->getVariable('is_login')->value==true){?>
<p>
<h4 class="robotoCondensed">Faktur Pembelian <button class="btn btn-xs" onclick="$('#show-faktur').toggle()" type="button">Show/hide</button></h4> 
<div id="show-faktur" style="display:none;">
<table class="table">
  <tr>
    <td width="15%">Tanggal</td>
    <td width="1">:</td>
    <td><?php echo date('l, d-m-Y',strtotime($_smarty_tpl->getVariable('data_headtrans')->value['tanggal']));?>
</td>
  </tr>
  <tr>
    <td>Kepada</td>
    <td>:</td>
    <td><?php echo $_smarty_tpl->getVariable('data_headtrans')->value['atas_nama'];?>
</td>
  </tr>
  <tr>
    <td>Alamat</td>
    <td>:</td>
    <td><?php echo $_smarty_tpl->getVariable('data_headtrans')->value['alamat'];?>
</td>
  </tr>
  <tr>
    <td>Kode Pos</td>
    <td>:</td>
    <td><?php echo $_smarty_tpl->getVariable('data_headtrans')->value['kodepos'];?>
</td>
  </tr>
  <tr>
    <td>Tlp.</td>
    <td>:</td>
    <td><?php echo $_smarty_tpl->getVariable('data_headtrans')->value['telepon'];?>
</td>
  </tr>
  <!--<tr>
    <td>Keterangan</td>
    <td>:</td>
    <td><?php echo $_smarty_tpl->getVariable('data_headtrans')->value['keterangan'];?>
</td>
  </tr> -->
  <tr>
    <td>No. Invoice</td>
    <td>:</td>
    <td><strong><?php echo $_smarty_tpl->getVariable('data_headtrans')->value['nofak'];?>
</strong></td>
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
  
  <?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable(0, null, null);?>
  <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('data_detailtrans')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
  	<?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable($_smarty_tpl->getVariable('no')->value+1, null, null);?>
    <tr>
      <td><?php echo $_smarty_tpl->getVariable('no')->value;?>
</td>
      <td><?php echo $_smarty_tpl->tpl_vars['data']->value['product_name'];?>
</td>
      <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->tpl_vars['data']->value['harga']);?>
</td>
      <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['data']->value['qty']);?>
</td>
      <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->tpl_vars['data']->value['total']);?>
</td>
    </tr>
  <?php }} ?>
  </tbody>
  <tfoot>
    <tr>
      <td colspan="4">Subtotal</td>
      <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->getVariable('data_headtrans')->value['total']);?>
</td>
    </tr>
    <tr>
      <td colspan="4">Ongkos Kirim</td>
      <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->getVariable('data_headtrans')->value['ongkir']);?>
</td>
    </tr>
    <tr style="font-weight:bold;">
      <td colspan="4">Grand Total</td>
      <td style="text-align:right;">Rp. <?php echo number_format($_smarty_tpl->getVariable('data_headtrans')->value['grandtotal']);?>
</td>
    </tr>
  </tfoot>
</table>

</div>
</p>
<hr />

<div class="row">
<h2 class="page-header">Pembayaran</h2>
<form action="query/ajaxValidateConfirm.php" id="frmconfirm" name="frmconfirm" class="form-horizontal" >
<input type="hidden" name="nofak" id="nofak" value="<?php echo $_smarty_tpl->getVariable('data_headtrans')->value['nofak'];?>
" />
<input type="hidden" name="bank_tujuan" id="bank_tujuan" value="<?php echo $_smarty_tpl->getVariable('data_headtrans')->value['bank'];?>
" />


  <div class="form-group">
    <label for="no_invoice" class="col-sm-2 control-label">No. Invoice</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="no_invoice" value="<?php echo $_smarty_tpl->getVariable('data_headtrans')->value['nofak'];?>
" readonly="readonly" disabled="disabled">
    </div>
  </div>

  <div class="form-group">
    <label for="banktujuan" class="col-sm-2 control-label">Rek.tujuan transfere</label>
    <div class="col-sm-10">
    	<select id="banktujuan" name="banktujuan" class="validate[required]">
        <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('databank')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
        	<option value="<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
" <?php if ($_smarty_tpl->getVariable('data_headtrans')->value['bank']==$_smarty_tpl->tpl_vars['data']->value['id']){?> selected="selected" <?php }?>><?php echo $_smarty_tpl->tpl_vars['data']->value['nama'];?>
, <?php echo $_smarty_tpl->tpl_vars['data']->value['rekening'];?>
 a/n <?php echo $_smarty_tpl->tpl_vars['data']->value['atas_nama'];?>
</option>	
        <?php }} ?>
        </select>
    </div>
  </div>

  <div class="form-group">
    <label for="tanggal" class="col-sm-2 control-label">Tanggal Bayar/transfer</label>
    <div class="col-sm-10">
      <input type="text" name="tanggal" id="tanggal" class="validate[required] form-control datepicker" size="10" placeholder="Format : dd-mm-yyyy" value="<?php if ($_smarty_tpl->getVariable('count_confirm')->value>0){?><?php echo date('d-m-Y',strtotime($_smarty_tpl->getVariable('data_confirm')->value['tanggal']));?>
<?php }?>" />
    </div>
  </div>

  <div class="form-group">
    <label for="bank" class="col-sm-2 control-label">Nama Bank</label>
    <div class="col-sm-10">
      <input type="text" class="validate[required] form-control" name="bank" id="bank" value="<?php echo $_smarty_tpl->getVariable('data_confirm')->value['bank'];?>
" placeholder="Cth : BCA, Mandiri, BII, BRI, Danamon, dll." />
    </div>
  </div>

  <div class="form-group">
    <label for="name" class="col-sm-2 control-label">Nama Pemilik Rekening</label>
    <div class="col-sm-10">
      <input type="text" class="validate[required] form-control" name="name" id="name" value="<?php echo $_smarty_tpl->getVariable('data_confirm')->value['name'];?>
" />
    </div>
  </div>

  <div class="form-group">
    <label for="no_rekening" class="col-sm-2 control-label">No.Rekening</label>
    <div class="col-sm-10">
      <input type="text" class="validate[required] form-control" name="no_rekening" id="no_rekening" value="<?php echo $_smarty_tpl->getVariable('data_confirm')->value['no_rekening'];?>
" />
    </div>
  </div>

  <div class="form-group">
    <label for="total" class="col-sm-2 control-label">Jumlah Bayar/transfer</label>
    <div class="col-sm-10">
      <input type="text" class="validate[required] form-control" name="total" id="total" value="<?php echo $_smarty_tpl->getVariable('data_confirm')->value['total'];?>
" />
    </div>
  </div>

  <div class="form-group">
    <label for="keterangan" class="col-sm-2 control-label">Keterangan Pengiriman</label>
    <div class="col-sm-10">
      <textarea class="form-control" name="keterangan" id="keterangan"  rows="3" ><?php echo $_smarty_tpl->getVariable('data_confirm')->value['keterangan'];?>
</textarea>
    </div>
  </div>

  <div class="form-group">
    <label for="keterangan" class="col-sm-2 control-label"><a onclick="document.getElementById('siimage').src = 'securimage_show.php?sid=' + Math.random(); this.blur(); return false" href="#" title="Click to refresh"><img src="securimage_show.php?sid=<?php echo md5(uniqid(time()));?>
" id="siimage"></a></label>
    <div class="col-sm-10">
      <input class="validate[required] form-control" type="text" name="txtcaptcha" id="txtcaptcha" value="" placeholder="Captcha" />
    </div>
  </div>

    	<?php if ($_smarty_tpl->getVariable('data_headtrans')->value['status']=='prosessing'||$_smarty_tpl->getVariable('data_headtrans')->value['status']=='pending'){?>
        	<?php if ($_smarty_tpl->getVariable('count_confirm')->value>0){?>
            	<strong>Menunggu konfirmasi ..</strong>
            <?php }else{ ?>
              <div class="form-group">
                <div class="col-sm-offset-2 col-sm-10">
                  <button type="submit" class="btn btn-default" name="simpan" id="simpan">Kirim</button>
                </div>
              </div>
            <?php }?>               
        <?php }?>
        
        <span id="loadbar" class="loader" style="display:none;">
        	<img src="images/icon/busy.gif" align="absmiddle" /> 
            loading...
        </span>


</div>
</form>

<span style="display:none;" id="pesan">Konfirmasi anda telah disimpan. Terima kasih</span>

<?php }else{ ?> 
	<p>You must <a href="#modal-login" data-toggle="modal" data-target="#modal-login">signin</a> to continue. If you're not registered, please <a href="registration.php">signup</a> first.</p>
<?php }?> 
</div>

</div>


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

