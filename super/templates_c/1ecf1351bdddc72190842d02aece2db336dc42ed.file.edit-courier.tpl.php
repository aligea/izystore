<?php /* Smarty version Smarty-3.0.8, created on 2015-12-17 15:46:38
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/courier/edit-courier.tpl" */ ?>
<?php /*%%SmartyHeaderCode:168655672766e8cc6b4-23905164%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1ecf1351bdddc72190842d02aece2db336dc42ed' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/courier/edit-courier.tpl',
      1 => 1438596241,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '168655672766e8cc6b4-23905164',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/courier/validate">
<input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <fieldset class="well">
  <p class="f_legend">Edit Courier</p>
  <div class="row-fluid">
    <div class="span6">
      
      <div class="control-group">
        <label class="control-label" for="nama">Nama</label>
        <div class="controls">
          <input type="text" name="nama" id="nama" placeholder="" class="validate[required]" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama'];?>
" />
        </div>
      </div>
      
      <div class="control-group">
        <label class="control-label" for="status">Status</label>
        <div class="controls">
          <select name="status" id="status">
            <option value="Y" <?php if ($_smarty_tpl->getVariable('data')->value['status']=='Y'){?> selected="selected" <?php }?>>Aktif</option>
            <option value="N" <?php if ($_smarty_tpl->getVariable('data')->value['status']=='N'){?> selected="selected" <?php }?>>Nonaktif</option>            
          </select>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label" for="keterangan">Keterangan</label>
        <div class="controls">
          <textarea name="keterangan" id="keterangan" class=""><?php echo $_smarty_tpl->getVariable('data')->value['keterangan'];?>
</textarea>
        </div>
      </div>
      
      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/courier', 'Data Courier')" title="View Data"><i class="splashy-view_list"></i></button>
          <span id="loader-form" style="display:none;">Loading, please wait...</span>
        </div>
      </div>

    </div>
    
    
    <div class="span6">

    </div>
  </div>
  
  
  </fieldset>
</form>

<script>
$(document).ready(function(){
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
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/courier/query-update',	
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

