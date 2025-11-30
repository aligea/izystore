<?php /* Smarty version Smarty-3.0.8, created on 2015-12-16 10:12:13
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/customer/edit-customer.tpl" */ ?>
<?php /*%%SmartyHeaderCode:292585670d68d590580-06205825%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '81505d3090bddcfe8a1d269434e8536eea3e2964' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/customer/edit-customer.tpl',
      1 => 1438589853,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '292585670d68d590580-06205825',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/validate">
<input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
"  />
  <fieldset class="well">
  <p class="f_legend">Edit Customer</p>
  <div class="row-fluid">
    <div class="span6">
      <div class="control-group">
        <label class="control-label" for="username">Username/Email</label>
        <div class="controls">
          <input type="text" name="username" id="username" placeholder="" class="validate[required, custom[email]]" value="<?php echo $_smarty_tpl->getVariable('data')->value['username'];?>
" />
        </div>
      </div>    

        <div class="control-group">
          <label for="password" class="control-label">Password</label>
          <div class="controls">
            <input type="password" id="password" name="password" class="validate[required, minSize[6]]" value="<?php echo $_smarty_tpl->getVariable('data')->value['password'];?>
" />
          </div>
        </div>
        
        <div class="control-group">
          <label for="password2" class="control-label">Re-type Password</label>
          <div class="controls">
            <input type="password" id="password2" name="password2" class="validate[required, equals[password]]" value="<?php echo $_smarty_tpl->getVariable('data')->value['password'];?>
" />
          </div>
        </div>

      <div class="control-group">
        <label class="control-label" for="nama">Nama</label>
        <div class="controls">
          <input type="text" name="nama" id="nama" placeholder="" class="validate[required]" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama'];?>
" />
        </div>
      </div>    

      <div class="control-group">
        <label class="control-label" for="telpon">Telp</label>
        <div class="controls">
          <input type="text" name="telpon" id="telpon" placeholder="" class="validate[]" value="<?php echo $_smarty_tpl->getVariable('data')->value['telpon'];?>
" />
        </div>
      </div>    
          
    </div>
    
    
    <div class="span6">
    
      <div class="control-group">
        <label class="control-label" for="kota">Kota</label>
        <div class="controls">
          <input type="text" name="kota" id="kota" placeholder="" class="validate[required]" value="<?php echo $_smarty_tpl->getVariable('data')->value['kota'];?>
" />
        </div>
      </div>    

      <div class="control-group">
        <label class="control-label" for="alamat">Alamat</label>
        <div class="controls">
          <textarea id="alamat" name="alamat" class="validate[required]"><?php echo $_smarty_tpl->getVariable('data')->value['alamat'];?>
</textarea>
        </div>
      </div>
    
      <div class="control-group">
        <label class="control-label" for="kodepos">Kode Pos</label>
        <div class="controls">
          <input type="text" name="kodepos" id="kodepos" placeholder="" class="validate[required]" value="<?php echo $_smarty_tpl->getVariable('data')->value['kodepos'];?>
" />
        </div>
      </div>    
    
      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer', 'Data Customer')" title="View Data"><i class="splashy-view_list"></i></button>
          <span id="loader-form" style="display:none;">Loading, please wait...</span>
        </div>
      </div>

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
/customer/query-update',	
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

