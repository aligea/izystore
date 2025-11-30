<?php /* Smarty version Smarty-3.0.8, created on 2015-11-06 14:42:15
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/confpayment/edit-confpayment.tpl" */ ?>
<?php /*%%SmartyHeaderCode:30670563c59d7b3bad1-89871896%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b5c784e9992fc8ee45735d972f694083e79136ab' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/confpayment/edit-confpayment.tpl',
      1 => 1446795548,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '30670563c59d7b3bad1-89871896',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/confpayment/validate">
<input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
<input type="hidden" id="hidden_nofak"  value="<?php echo $_smarty_tpl->getVariable('data')->value['inv_no'];?>
" name="nofak" />
  <fieldset class="well">
  <p class="f_legend">Edit Payment Confirmation</p>
  <div class="row-fluid">
    <div class="span6">

       <div class="control-group">
          <label for="nofak" class="control-label">No Faktur</label>
          <div class="controls">
            <input type="text" id="nofak" value="<?php echo $_smarty_tpl->getVariable('data')->value['inv_no'];?>
" name="nofak" class="validate[required]"  disabled>
          </div>
        </div>

        <div class="control-group">
          <label for="bank_tujuan" class="control-label">Rek.tujuan transfer</label>
          <div class="controls">
            <select id="bank_tujuan" name="bank_tujuan" class="validate[required]">
              <?php  $_smarty_tpl->tpl_vars['data_bank'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('databank')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data_bank']->key => $_smarty_tpl->tpl_vars['data_bank']->value){
?>
              <option value="<?php echo $_smarty_tpl->tpl_vars['data_bank']->value['id'];?>
"  <?php if ($_smarty_tpl->getVariable('data')->value['bank_tujuan']==$_smarty_tpl->tpl_vars['data_bank']->value['id']){?> selected="selected" <?php }?> ><?php echo $_smarty_tpl->tpl_vars['data_bank']->value['nama'];?>
, <?php echo $_smarty_tpl->tpl_vars['data_bank']->value['rekening'];?>
 a/n <?php echo $_smarty_tpl->tpl_vars['data_bank']->value['atas_nama'];?>
</option>
              <?php }} ?>
            </select>
          </div>
        </div>

        <div class="control-group">
          <label for="email" class="control-label">Username</label>
          <div class="controls">
            <input type="text" class="validate[required] form-control" name="email"  value="<?php echo $_smarty_tpl->getVariable('data')->value['email'];?>
" id="email" disabled>
          </div>
        </div>

        <div class="control-group">
          <label for="tanggal" class="control-label">Tanggal Bayar/transfer</label>
          <div class="controls">
            <input type="text" id="tanggal" name="tanggal"  value="<?php echo $_smarty_tpl->getVariable('data')->value['tanggal'];?>
" placeholder="Format : dd-mm-yyyy" class="validate[] datepickers" />
          </div>
        </div>
        
        <div class="control-group">
          <label for="bank" class="control-label">Nama Bank</label>
          <div class="controls">
            <input type="text" class="validate[required] form-control" name="bank"  value="<?php echo $_smarty_tpl->getVariable('data')->value['bank'];?>
" id="bank" placeholder="Cth : BCA, Mandiri, BII, BRI, Danamon, dll." />
          </div>
        </div>

        
        <div class="control-group">
          <label for="name" class="control-label">Nama Pemilik Rekening</label>
          <div class="controls">
            <input type="text" class="validate[required] form-control" name="name"  value="<?php echo $_smarty_tpl->getVariable('data')->value['name'];?>
" id="name" />
          </div>
        </div>

        
        <div class="control-group">
          <label for="no_rekening" class="control-label">No. Rekening</label>
          <div class="controls">
            <input type="text" class="validate[required] form-control" name="no_rekening"  value="<?php echo $_smarty_tpl->getVariable('data')->value['no_rekening'];?>
" id="no_rekening"/>
          </div>
        </div>

        
        

      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/confpayment', 'Payment confirmation')" title="View Data"><i class="splashy-view_list"></i></button>
          <span id="loader-form" style="display:none;">Loading, please wait...</span>
        </div>
      </div>
   
    </div>
    <div class="span6">
      
        <div class="control-group">
          <label for="total" class="control-label">Jumlah Bayar / Transfer</label>
          <div class="controls">
            <input type="text" class="validate[required] form-control" name="total"  value="<?php echo $_smarty_tpl->getVariable('data')->value['total'];?>
" id="total"/>
          </div>
        </div>

        <div class="control-group">
          <label for="keterangan" class="control-label">Keterangan Pengiriman</label>
          <div class="controls">
            <textarea class="form-control" name="keterangan" id="keterangan"  rows="3" ><?php echo $_smarty_tpl->getVariable('data')->value['keterangan'];?>
</textarea>
          </div>
        </div>

        <div class="control-group">
          <label for="status" class="control-label">Status</label>
          <div class="controls">
            <select id="status" name="status" class="validate[required]">
              <option value="0" <?php if ($_smarty_tpl->getVariable('data')->value['status']==0){?> selected="selected" <?php }?> >Belum dikonfirmasi</option>
              <option value="1" <?php if ($_smarty_tpl->getVariable('data')->value['status']==1){?> selected="selected" <?php }?> >Terkonfirmasi</option>
              <option value="2" <?php if ($_smarty_tpl->getVariable('data')->value['status']==2){?> selected="selected" <?php }?> >Ditolak</option>
            </select>
          </div>
        </div>

    </div>
  </div>
  
  </fieldset>
</form>
<script>
$(document).ready(function(){
  
  $('.datepickers').datepicker({dateFormat : "dd-mm-yy"});
  
  $("#inputform").validationEngine({
    ajaxFormValidation : true,
	onBeforeAjaxFormValidation : function(formElm){
	  disableThisForm(formElm);
	},
	onAjaxFormComplete : function(status, form, json, options){
	  activateThisForm(form);
	  if(status === true){
	    submitForm(form);
	  }
	}
  });
  //$('#berat').number(true, 2);
  //$('#disc').number(true, 2);
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/confpayment/query-update',	
    type:'POST',
	data : $(formElm).serialize(),
	beforeSend : function(){
	  disableThisForm(formElm);
	},
	complete : function(){
	  activateThisForm(formElm);
	},
	error : function(response){
	  toastr["error"](response.statusText);
	},
	success: function(response){
	  var result = $.trim(response);
	  if(result == 'berhasil'){
	    toastr["success"]("Berhasil disimpan.");
		//$(formElm)[0].reset();
	  }else{
	  	toastr["error"](response);
	  }
	}
  });
}
function disableThisForm(formElm){
	var btnsave = $(formElm).find("[type=submit]");
	btnsave.attr('disabled', 'disabled');
	$('#loader-form').show();
}
function activateThisForm(formElm){
	var btnsave = $(formElm).find("[type=submit]");
	btnsave.removeAttr('disabled', 'disabled');
	$('#loader-form').hide();
}
</script>

