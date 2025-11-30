<?php /* Smarty version Smarty-3.0.8, created on 2016-01-07 15:04:21
         compiled from "E:\xampp-php5.4\htdocs\izystore\adminweb/modules/page/edit-page.tpl" */ ?>
<?php /*%%SmartyHeaderCode:19105568e1c05400807-82659520%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8351b08ea662d011b25304a20adcc5bbf26edd26' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\adminweb/modules/page/edit-page.tpl',
      1 => 1450428584,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '19105568e1c05400807-82659520',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Edit Pages</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/validate">
  <input type="hidden" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" id="id" />
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="page">Module Page</label>
        <div class="col-md-8 ">
          <input type="text" name="page" id="page" class="form-control validate[required]" value="<?php echo $_smarty_tpl->getVariable('data')->value['page'];?>
" placeholder="Page"/>
        </div>
      </div>

      <div class="form-group">
        <label class="col-md-4 control-label" for="title">Judul</label>
        <div class="col-md-8 ">
          <input type="text" name="title" id="title" placeholder="Judul" value="<?php echo $_smarty_tpl->getVariable('data')->value['title'];?>
" class="form-control validate[required]" />
        </div>
      </div>

      <div class="form-group">
        <label class="col-md-4 control-label" for="keyword">SEO Meta Keyword</label>
        <div class="col-md-8 ">
          <textarea name="keyword" id="keyword" class="form-control" placeholder=""><?php echo $_smarty_tpl->getVariable('data')->value['keyword'];?>
</textarea>
          <span class="help-block">Gunakan koma (',') sebagai pemisah</span> </div>
      </div>

    </div>

    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="description">SEO Meta Description</label>
        <div class="col-md-8 ">
          <textarea name="description" id="description" class="form-control" placeholder=""><?php echo $_smarty_tpl->getVariable('data')->value['description'];?>
</textarea>
        </div>
      </div>

    </div>


  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page', 'Data Page')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <p><span class="label label-inverse">Tulis isi halaman disini : </span></p>
      <textarea name="content" id="content" cols="30" rows="10" class="summernote"><?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['content']);?>
</textarea>
    </div>
  </div>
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
/page/query-update',	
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
		//$('#content').cleditor()[0].clear();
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

