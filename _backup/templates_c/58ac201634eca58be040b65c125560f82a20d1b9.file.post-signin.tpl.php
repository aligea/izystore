<?php /* Smarty version Smarty-3.0.8, created on 2015-10-15 12:27:22
         compiled from "template/001/common/post-signin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:47816807054ebfdc05ac409-08945745%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '58ac201634eca58be040b65c125560f82a20d1b9' => 
    array (
      0 => 'template/001/common/post-signin.tpl',
      1 => 1424752052,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '47816807054ebfdc05ac409-08945745',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="row" style="padding-bottom:50px;">
		<div class="container">
			<div class="row">
				<div class="col-sm-4 col-sm-offset-1">
					<div class="login-form"><!--login form-->
						<h2>Login to your account</h2>
						<form action="query/ajaxValidateLogin.php" id="frmlogin" name="frmlogin"  method="post">
							<input type="email" class="validate[required, custom[email]]" name="username" id="login_username" placeholder="Email Address / Username" />
                            <input type="password" class="form-control validate[required]" id="password" name="password"  placeholder="Password" />
							
							<button type="submit" class="btn btn-default">Login</button>
                            
						</form>
					</div><!--/login form-->
				
                	<div class="login-form" style="padding-top:50px;">
                    	<h2>Forgot Password</h2>
                        <form action="query/ajaxValidateForgot.php" id="frm-forgot" name="frm-forgot"  method="post">
                        	<input type="text" class="form-control validate[required, custom[email]]" name="username" id="forgot_username" placeholder="Endter your email address">
                        	<button type="submit" class="btn btn-default">Submit</button>
                        </form>
                    </div>
                </div>
				<div class="col-sm-1">
					<h2 class="or">OR</h2>
				</div>
				<div class="col-sm-4">
					<div class="signup-form"><!--sign up form-->
						<h2>New User Signup!</h2>
						<form action="query/ajaxValidateRegister.php" id="frmregister" name="frmregister">
							<input type="text" name="nama" id="nama" class="validate[required] txtinput" placeholder="Full Name"/>
							<input type="text" name="username" id="username" class="validate[required, custom[email]] txtinput" placeholder="Email address" />
                            <input type="text" name="alamat" id="alamat" class="validate[required] txtinput" placeholder="Address"/>
                            <input type="text" name="kota" id="kota" class="validate[required] txtinput" placeholder="Town">
                            <input type="text" name="kodepos" id="kodepos" class="validate[required] txtinput" placeholder="Postal Code" />
                            <input type="text" name="phone" id="phone" class="validate[required] txtinput" placeholder="Telephone" />
                            <input type="password" name="password" id="password" class="validate[required, minSize[6]] txtinput" placeholder="Password"/>
                            <input type="password" name="password2" id="password2" class="validate[required] txtinput" placeholder="Confirm Password"/>
							<button type="submit" class="btn btn-default" id="simpan">Signup</button>
                            <span id="izy-loader" style="display:none;"><img src="images/icon/busy.gif" /> please wait ...</span>
						</form>
					
                        <fieldset id="registrasiSukses" class="robotoCondensed" style="display:none;">
                          <strong>Thank you,</strong> your registration successfully. Our systems have been sent notification to your email address.
                          </fieldset>
                    </div><!--/sign up form-->
				</div>
			</div>
		</div>
</div>



<script type="text/javascript" >
$(document).ready(function() {
	$("#frmlogin").validationEngine({
		ajaxFormValidation: true,
		onAjaxFormComplete: ajaxValidationLoginModal,
	});
	
	$("#frmregister").validationEngine({
		ajaxFormValidation: true,
		onAjaxFormComplete: ajaxValidationCallback,
		onBeforeAjaxFormValidation : disableForm,
	});
	
	$("#frm-forgot").validationEngine({
		ajaxFormValidation: true,
		onAjaxFormComplete: ajaxValidationForgot,
	});
});

function ajaxValidationLoginModal(status, form, json, options){
	if(status == true){
		jqxhr = $.post('include/inc_login.php', form.serialize(), function(data){
			var result = $.trim(data);
			if(result == 'berhasil'){
				window.location.reload();
			}else{
				//$('#errorMsg').show();
				alert("Incorect password or username");
			}
		});
	}
}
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
		jqxhr = $.post('query/insertCustomer.php', form.serialize(), function(data){
			var result = $.trim(data);
			$('#frmregister').fadeOut("slow");
			$('#registrasiSukses').fadeIn("slow");
			$('html, body').animate({scrollTop:0}, 'slow');
		});
		
	}else{
		enableForm();
	}
	return false;
}
function ajaxValidationForgot(status, form, json, options){
	if(status == true){
		jqxhr = $.post('query/forgotPassword.php', form.serialize(), function(data){
			alert("Password have been sent to your email.");
		});
	}else{
		alert('username not found.!');
	}
}
</script>
 
