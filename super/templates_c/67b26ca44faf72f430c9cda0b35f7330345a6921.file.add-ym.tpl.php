<?php /* Smarty version Smarty-3.0.8, created on 2015-11-09 11:05:03
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/ym/add-ym.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3256856401b6fc6b512-88374476%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '67b26ca44faf72f430c9cda0b35f7330345a6921' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/ym/add-ym.tpl',
      1 => 1447041900,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '3256856401b6fc6b512-88374476',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/ym/validate">
  <fieldset class="well">
  <p class="f_legend">Add User</p>
  <div class="row-fluid">
    <div class="span6">
      <div class="control-group">
        <label for="nama" class="control-label">Nama</label>
        <div class="controls">
          <input type="text" id="nama" name="nama" class="validate[required]" />
        </div>
      </div>

      <div class="control-group">
        <label for="ymid" class="control-label">ymid</label>
        <div class="controls">
          <input type="text" id="ymid" name="ymid" class="validate[required]" />
        </div>
      </div>

      <div class="control-group">
        <label class="control-label" for="gambar_on">Gambar on</label>
        <div class="controls">
          <input type="text" name="gambar_on" class="form-control validate[]" id="gambar_on" placeholder="url gambar" >
          <a class="btn btn-small" href="javascript:browseImage('gambar_on')" title="Browse Image"><i class="splashy-image_cultured"></i></a>
        </div>
      </div>


      <div class="control-group">
        <label class="control-label" for="gambar_off">Gambar off</label>
        <div class="controls">
          <input type="text" name="gambar_off" class="form-control validate[]" id="gambar_off" placeholder="url gambar" >
          <a class="btn btn-small" href="javascript:browseImage('gambar_off')" title="Browse Image"><i class="splashy-image_cultured"></i></a>
        </div>
      </div>


      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/ym', 'Data YM')" title="View Data"><i class="splashy-view_list"></i></button>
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
/ym/query-insert',	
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

