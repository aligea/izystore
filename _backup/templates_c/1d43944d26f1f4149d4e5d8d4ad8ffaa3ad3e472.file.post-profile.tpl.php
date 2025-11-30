<?php /* Smarty version Smarty-3.0.8, created on 2015-02-24 11:36:32
         compiled from "template/001/common/post-profile.tpl" */ ?>
<?php /*%%SmartyHeaderCode:72713400554ebffd09f5609-25172197%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1d43944d26f1f4149d4e5d8d4ad8ffaa3ad3e472' => 
    array (
      0 => 'template/001/common/post-profile.tpl',
      1 => 1423525196,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '72713400554ebffd09f5609-25172197',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="blog-post-area">
  <h2 class="title text-center">Update Your Profile</h2>

<!-- isi konten page -->
<div class="single-blog-post">
  <form action="query/ajaxValidateCaptcha.php" id="form1" name="form1" class="form-horizontal">

  <div class="form-group">
    <label for="nama" class="col-sm-2 control-label">Full Name.</label>
    <div class="col-sm-10">
      <input type="text" name="nama" id="nama" class="validate[required] form-control" value="<?php echo $_smarty_tpl->getVariable('profile')->value['nama'];?>
"/>
    </div>
  </div>
  <div class="form-group">
    <label for="username" class="col-sm-2 control-label">Email Address.</label>
    <div class="col-sm-10">
      <input type="text" name="username" id="username" class="validate[required, custom[email]] form-control" value="<?php echo $_smarty_tpl->getVariable('profile')->value['email'];?>
" readonly="readonly" disabled="disabled"/>
    </div>
  </div>
  <div class="form-group">
    <label for="alamat" class="col-sm-2 control-label">Address.</label>
    <div class="col-sm-10">
      <input type="text" name="alamat" id="alamat" class="validate[required] form-control" value="<?php echo $_smarty_tpl->getVariable('profile')->value['alamat'];?>
" />
    </div>
  </div>
  <div class="form-group">
    <label for="kota" class="col-sm-2 control-label">Town.</label>
    <div class="col-sm-10">
      <input type="text" name="kota" id="kota" class="validate[required] form-control" value="<?php echo $_smarty_tpl->getVariable('profile')->value['kota'];?>
" >
    </div>
  </div>
  <div class="form-group">
    <label for="kodepos" class="col-sm-2 control-label">Postal Code.</label>
    <div class="col-sm-10">
      <input type="text" name="kodepos" id="kodepos" class="validate[required] " value="<?php echo $_smarty_tpl->getVariable('profile')->value['kodepos'];?>
" />
    </div>
  </div>
  <div class="form-group">
    <label for="phone" class="col-sm-2 control-label">Phone.</label>
    <div class="col-sm-10">
      <input type="text" name="phone" id="phone" class="validate[required] form-control" value="<?php echo $_smarty_tpl->getVariable('profile')->value['telpon'];?>
" />
    </div>
  </div>

  <div class="form-group">
    <label for="password" class="col-sm-2 control-label">Password.</label>
    <div class="col-sm-10">
      <input type="password" name="password" id="password" class="validate[required, minSize[6]] form-control" value="<?php echo $_smarty_tpl->getVariable('profile')->value['password'];?>
" />
    </div>
  </div>
  <div class="form-group">
    <label for="inputPassword3" class="col-sm-2 control-label">Confirm Password</label>
    <div class="col-sm-10">
      <input type="password" name="password2" id="password2" class="validate[required, equals[password]] form-control" value="<?php echo $_smarty_tpl->getVariable('profile')->value['password'];?>
" />
    </div>
  </div>

  <div class="form-group">
    <div class="col-sm-offset-2 col-sm-10">
		<button type="submit" name="simpan" id="simpan" value="simpan" class="btn btn-primary">Submit</button>
        <span id="izy-loader" style="display:none;"> please wait ...</span>
    </div>
  </div>

</form>
</div>

</div>


<script type="text/javascript" >
var jqxhr = null;
$(document).ready(function(){
	$("#form1").validationEngine({
		ajaxFormValidation: true,
		onAjaxFormComplete: ajaxValidationCallback,
		onBeforeAjaxFormValidation : disableForm,
	});
});

function disableForm(){
	if(jqxhr != null){
		jqxhr.abort();
	}
	document.querySelector("#izy-loader").style.display = "block";
	document.querySelector('#simpan').disabled = 'disabled';
	document.querySelector('#simpan').style.display = 'none';
}

function enableForm(){
	document.querySelector("#izy-loader").style.display = "none";
	document.querySelector('#simpan').disabled = '';
	document.querySelector('#simpan').style.display = 'block';
}

function ajaxValidationCallback(status, form, json, options){
	if (status == true){
		var konfirm = confirm("Are you sure to save this data?");
		if(konfirm){
			jqxhr = $.post('query/update-profile.php', form.serialize(), function(data){
				var result = $.trim(data);
				if(result == 'berhasil'){
					//alert("Data have been saved.");
					noty({
						text	: 'Data have been saved.',
						layout	: "topCenter",
						type	: "success",
						easing	: 'swing'
					});
				}
			});
			jqxhr.always(function(){enableForm();});
		}else{
			enableForm();	
		}
	}else{
		enableForm();
	}
	return false;
}
</script>


