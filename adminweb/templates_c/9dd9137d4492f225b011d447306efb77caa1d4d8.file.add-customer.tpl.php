<?php /* Smarty version Smarty-3.0.8, created on 2015-12-29 12:01:30
         compiled from "E:\xampp-php5.4\htdocs\izystore\adminweb/modules/customer/add-customer.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2741568213aa47dd10-76288607%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9dd9137d4492f225b011d447306efb77caa1d4d8' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\adminweb/modules/customer/add-customer.tpl',
      1 => 1450241575,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2741568213aa47dd10-76288607',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Add Customer</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/validate">
<div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="username">Username/Email</label>
        <div class="col-md-8">
          <input type="text" name="username" id="username" placeholder="" class="validate[required, custom[email]] form-control" />
        </div>
      </div> 

      <div class="form-group">
        <label for="password" class="col-md-4 control-label">Password</label>
        <div class="col-md-8">
          <input type="password" id="password" name="password" class="form-control validate[required, minSize[6]]" value="<?php echo $_smarty_tpl->getVariable('data')->value['password'];?>
" />
        </div>
      </div>

      <div class="form-group">
        <label for="password2" class="col-md-4 control-label">Re-type Password</label>
        <div class="col-md-8">
          <input type="password" id="password2" name="password2" class="validate[required, equals[password]] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['password'];?>
" />
        </div>
      </div>

      <div class="form-group">
        <label class="col-md-4 control-label" for="nama">Nama</label>
        <div class="col-md-8">
          <input type="text" name="nama" id="nama" placeholder="" class="form-control validate[required]" />
        </div>
      </div> 

      <div class="form-group">
        <label class="col-md-4 control-label" for="telpon">Telp</label>
        <div class="col-md-8">
          <input type="text" name="telpon" id="telpon" placeholder="" class="form-control validate[]" />
        </div>
      </div>
    </div>

    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="kota">Kota</label>
        <div class="col-md-8">
          <input type="text" name="kota" id="kota" placeholder="" class="form-control validate[required]" />
        </div>
      </div>

      <div class="form-group">
        <label class="col-md-4 control-label" for="alamat">Alamat</label>
        <div class="col-md-8">
          <textarea id="alamat" name="alamat" class="form-control validate[required]"></textarea>
        </div>
      </div>

      <div class="form-group">
        <label class="col-md-4 control-label" for="kodepos">Kode Pos</label>
        <div class="col-md-8">
          <input type="text" name="kodepos" id="kodepos" placeholder="" class="form-control validate[required]" />
        </div>
      </div>


    </div>

    <div class="row">
      <div class="col-md-12">
        <div class="box-footer" align="right">
            <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
            <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer', 'Data Kategori Item Jurnal')" title="View Data"><i class="fa fa-list"></i></button>
        </div>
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
/customer/query-insert',	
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

