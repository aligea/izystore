<?php /* Smarty version Smarty-3.0.8, created on 2015-11-02 16:45:03
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/page/add-page.tpl" */ ?>
<?php /*%%SmartyHeaderCode:161655637309f9a4c79-89348358%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '77cf598bc1636c5fbe0a1e9bb59f5f22d1debfa7' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/page/add-page.tpl',
      1 => 1439463943,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '161655637309f9a4c79-89348358',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/validate">
  <fieldset class="well">
  <p class="f_legend">Add Pages</p>
  <div class="row-fluid">
    <div class="span6">
      <div class="control-group">
        <label class="control-label" for="page">Module Page</label>
        <div class="controls">
          <input type="text" name="page" id="page" class="validate[required]"  placeholder="Page"/>
        </div>
      </div>
      <div class="control-group">
        <label class="control-label" for="title">Judul</label>
        <div class="controls">
          <input type="text" name="title" id="title" placeholder="Judul" class="validate[required]" />
        </div>
      </div>
      <div class="control-group">
        <label class="control-label" for="keyword">SEO Meta Keyword</label>
        <div class="controls">
          <textarea name="keyword" id="keyword" placeholder=""></textarea>
          <span class="help-block">Gunakan koma (',') sebagai pemisah</span> </div>
      </div>
    </div>
    <div class="span6">
      <div class="control-group">
        <label class="control-label" for="description">SEO Meta Description</label>
        <div class="controls">
          <textarea name="description" id="description" placeholder=""></textarea>
        </div>
      </div>
      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page', 'Data Page')" title="View Data"><i class="splashy-view_list"></i></button>
        </div>
      </div>
    </div>
  </div>
  
  <div class="row-fluid">
    <p><span class="label label-inverse">Tulis isi halaman disini : </span></p>
    <textarea name="content" id="content" cols="30" rows="10" class="summernote"></textarea>
  </div>
  </fieldset>
</form>

<script>
var activeEditor = {};
$(document).ready(function(){
  $('.summernote').summernote({
      height: 200,
	  onImageUpload: function(files) {
        sendFile(files[0], $(this));
      },
	  onFocus: function(event){
	    activeEditor = $(this);
	  }
  });
});
</script>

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
/page/query-insert',	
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
		$('.summernote').code('');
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

