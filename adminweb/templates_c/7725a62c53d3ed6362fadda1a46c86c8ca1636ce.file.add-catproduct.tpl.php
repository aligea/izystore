<?php /* Smarty version Smarty-3.0.8, created on 2015-12-29 12:35:31
         compiled from "E:\xampp-php5.4\htdocs\izystore\adminweb/modules/catproduct/add-catproduct.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1063856821ba3a6df15-80532773%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7725a62c53d3ed6362fadda1a46c86c8ca1636ce' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\adminweb/modules/catproduct/add-catproduct.tpl',
      1 => 1450676707,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1063856821ba3a6df15-80532773',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Add Category Product</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/catproduct/validate">
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4" for="jenis">Subkategory dari</label>
        <div class="col-md-8">
          <select name="parent" id="parent" class="form-control">
			      <option value="0" selected="selected">-</option>
            <?php  $_smarty_tpl->tpl_vars['parent'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('parentdata')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['parent']->key => $_smarty_tpl->tpl_vars['parent']->value){
?>
              <option value="<?php echo $_smarty_tpl->tpl_vars['parent']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['parent']->value['name'];?>
</option>
            <?php }} ?>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-4" for="name">Nama Kategori</label>
        <div class="col-md-8">
          <input type="text" name="name" id="name" placeholder="" class="form-control validate[required]" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-4" for="description">Deskripsi</label>
        <div class="col-md-8">
          <textarea id="description" name="description" class="form-control"></textarea>
        </div>
      </div>

    </div>

    <div class="col-md-6">
    </div>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/catproduct', 'Data Kategori Produk')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>
  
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
/catproduct/query-insert',	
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

