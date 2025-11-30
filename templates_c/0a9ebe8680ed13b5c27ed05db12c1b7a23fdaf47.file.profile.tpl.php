<?php /* Smarty version Smarty-3.0.8, created on 2015-12-03 04:52:59
         compiled from "E:\xampp-php5.4\htdocs\izystore/templates/eshopper/profile.tpl" */ ?>
<?php /*%%SmartyHeaderCode:7655565fcaab4bd164-85481598%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0a9ebe8680ed13b5c27ed05db12c1b7a23fdaf47' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore/templates/eshopper/profile.tpl',
      1 => 1449118334,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '7655565fcaab4bd164-85481598',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
<body>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/top-body.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<!-- validation engine -->
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/js/jquery.validationEngine.js"></script>
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/js/languages/jquery.validationEngine-en.js"></script>
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/css/validationEngine.jquery.css">

<script>
$(document).ready(function(){
initUpdateForm();
});

function initUpdateForm(){
  $("#formUpdate").validationEngine({
    ajaxFormValidation : true,
	ajaxFormValidationMethod : 'POST',
	onBeforeAjaxFormValidation : function(formElm){
	  disableThisForm(formElm);
	},
	onAjaxFormComplete : function(status, form, json, options){
	  activateThisForm(form);
	  
	  //-- tampilkan pesan error nya.
	  $.each(json, function(key, value){
	  	if(value[1] == false){
		  toastr["error"](value[2]);
		}
	  });
	  
	  if(status === true){
      toastr["success"]('Akun anda berhasil diperbaharui.');
		// window.location = baseurl;
	  }
	}
  });
}


</script>

<div class="container">
  <div class="row">
    <div class="col-md-3"> 
    	<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/side-body-left-memberarea.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?> 
    </div>
    <div class="col-md-9 padding-right">
    	<div class="blog-post-area">
		  <h2 class="title text-center">Update Your Profile</h2>

			<!-- isi konten page -->
			<div class="single-blog-post">
			  <form action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/update" id="formUpdate" name="formUpdate" class="form-horizontal">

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
			      <input type="text" name="kodepos" id="kodepos" class="validate[required] form-control" value="<?php echo $_smarty_tpl->getVariable('profile')->value['kodepos'];?>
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
			    </div>
			  </div>

			</form>
		</div>

	</div>


    </div>
  </div>
</div>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/bottom-body.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

</body>
</html>
