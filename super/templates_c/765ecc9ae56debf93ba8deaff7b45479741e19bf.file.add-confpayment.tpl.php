<?php /* Smarty version Smarty-3.0.8, created on 2015-11-06 14:42:30
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/confpayment/add-confpayment.tpl" */ ?>
<?php /*%%SmartyHeaderCode:30447563c59e68d3017-32969830%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '765ecc9ae56debf93ba8deaff7b45479741e19bf' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/confpayment/add-confpayment.tpl',
      1 => 1446795483,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '30447563c59e68d3017-32969830',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/confpayment/validate">
  <fieldset class="well">
  <p class="f_legend">Add Payment Confirm</p>
  <div class="row-fluid">
    <div class="span6">
        
        <div class="control-group">
          <label for="nofak" class="control-label">No Faktur</label>
          <div class="controls">
            <input type="text" id="nofak" name="nofak" class="validate[required]" />
          </div>
        </div>

        <div class="control-group">
          <label for="bank_tujuan" class="control-label">Rek.tujuan transfer</label>
          <div class="controls">
            <select id="bank_tujuan" name="bank_tujuan" class="validate[required]">
              <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('databank')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
?>
              <option value="<?php echo $_smarty_tpl->tpl_vars['data']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['data']->value['nama'];?>
, <?php echo $_smarty_tpl->tpl_vars['data']->value['rekening'];?>
 a/n <?php echo $_smarty_tpl->tpl_vars['data']->value['atas_nama'];?>
</option>
              <?php }} ?>
            </select>
          </div>
        </div>

        <div class="control-group">
          <label for="tanggal" class="control-label">Tanggal Bayar/transfer</label>
          <div class="controls">
            <input type="text" id="tanggal" name="tanggal"  placeholder="Format : dd-mm-yyyy" class="validate[] datepickers" />
          </div>
        </div>
        
        <div class="control-group">
          <label for="bank" class="control-label">Nama Bank</label>
          <div class="controls">
            <input type="text" class="validate[required] form-control" name="bank" id="bank" placeholder="Cth : BCA, Mandiri, BII, BRI, Danamon, dll." />
          </div>
        </div>

        
        <div class="control-group">
          <label for="name" class="control-label">Nama Pemilik Rekening</label>
          <div class="controls">
            <input type="text" class="validate[required] form-control" name="name" id="name" />
          </div>
        </div>

        
        <div class="control-group">
          <label for="no_rekening" class="control-label">No. Rekening</label>
          <div class="controls">
            <input type="text" class="validate[required] form-control" name="no_rekening" id="no_rekening"/>
          </div>
        </div>

        
        

      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/confpayment', 'Data User')" title="View Data"><i class="splashy-view_list"></i></button>
          <span id="loader-form" style="display:none;">Loading, please wait...</span>
        </div>
      </div>
   
    </div>
    <div class="span6">

      <div class="control-group">
          <label for="total" class="control-label">Jumlah Bayar / Transfer</label>
          <div class="controls">
            <input type="text" class="validate[required] form-control" name="total" id="total"/>
          </div>
        </div>

        <div class="control-group">
          <label for="keterangan" class="control-label">Keterangan Pengiriman</label>
          <div class="controls">
            <textarea class="form-control" name="keterangan" id="keterangan"  rows="3" ></textarea>
          </div>
        </div>

        <div class="control-group">
          <label for="status" class="control-label">Status</label>
          <div class="controls">
            <select id="status" name="status" class="validate[required]">
              <option value="0">Belum dikonfirmasi</option>
              <option value="1">Terkonfirmasi</option>
              <option value="2">Ditolak</option>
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
/confpayment/query-insert',	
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
		$(formElm)[0].reset();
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

