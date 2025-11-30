<?php /* Smarty version Smarty-3.0.8, created on 2015-11-19 10:09:14
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/menu/edit-menu.tpl" */ ?>
<?php /*%%SmartyHeaderCode:9639564d3d5a2b9990-76283484%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '109b604eea4f75ab10a520ccdc912a4e6de8fbb9' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/menu/edit-menu.tpl',
      1 => 1447827657,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '9639564d3d5a2b9990-76283484',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/user/validate">
<input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <fieldset class="well">
  <p class="f_legend">Edit Menu</p>

  <div class="row-fluid">
    <div class="span6">
        <div class="control-group">
          <label for="parentid" class="control-label">Sub-menu</label>
          <div class="controls">
            <select name="parentid" id="parentid">
              <option value="">--Pilih Submenu</option>
            <?php  $_smarty_tpl->tpl_vars['data_menu'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('dataparentmenu')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data_menu']->key => $_smarty_tpl->tpl_vars['data_menu']->value){
?>  
              <option  <?php if ($_smarty_tpl->getVariable('data')->value['parent_id']==$_smarty_tpl->tpl_vars['data_menu']->value['id']){?> selected="selected" <?php }?> value="<?php echo $_smarty_tpl->tpl_vars['data_menu']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['data_menu']->value['name'];?>
</option>
            <?php }} ?>
            </select>
          </div>
        </div>
        
        <div class="control-group">
          <label for="name" class="control-label">Nama Menu</label>
          <div class="controls">
            <input type="text" id="name" name="name" value="<?php echo $_smarty_tpl->getVariable('data')->value['name'];?>
" class="validate[required]" />
          </div>
        </div>

        <div class="control-group">
          <label for="url" class="control-label">url</label>
          <div class="controls">
            <input type="text" id="url" name="url" value="<?php echo $_smarty_tpl->getVariable('data')->value['url'];?>
"  />
          </div>
        </div>

        <div class="control-group">
          <label for="urutan" class="control-label">Urutan</label>
          <div class="controls">
            <input type="text" id="urutan" name="urutan" value="<?php echo $_smarty_tpl->getVariable('data')->value['urut'];?>
" />
          </div>
        </div>
        
        <div class="control-group">
          <label for="status" class="control-label">Status</label>
          <div class="controls">
            <select name="status" id="status" class="validate[required]">
              <option <?php if ($_smarty_tpl->getVariable('data')->value['status']==1){?> selected="selected" <?php }?> value="1">Aktif</option>
              <option <?php if ($_smarty_tpl->getVariable('data')->value['status']==0){?> selected="selected" <?php }?> value="0">Tidak Aktif</option>
            </select>
          </div>
        </div>

      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/menu', 'Data Menu')" title="View Data"><i class="splashy-view_list"></i></button>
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
/menu/query-update',	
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

