<?php /* Smarty version Smarty-3.0.8, created on 2015-11-02 17:04:44
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/ym/edit-ym.tpl" */ ?>
<?php /*%%SmartyHeaderCode:104015637353c4af745-05019442%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '66afb668a56fc26e97855befdb600d06a3e0af7a' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/ym/edit-ym.tpl',
      1 => 1446458545,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '104015637353c4af745-05019442',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/ym/validate">
  <input type="hidden" name="id" id="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
">
  <fieldset class="well">
    <p class="f_legend">Add User</p>
    <div class="row-fluid">
      <div class="span6">
        <div class="control-group">
          <label for="nama" class="control-label">Nama</label>
          <div class="controls">
            <input type="text" id="nama" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama'];?>
" name="nama" class="validate[required]" />
          </div>
        </div>
        <div class="control-group">
          <label for="ymid" class="control-label">ymid</label>
          <div class="controls">
            <input type="text" id="ymid" name="ymid" value="<?php echo $_smarty_tpl->getVariable('data')->value['ymid'];?>
" class="validate[required]" />
          </div>
        </div>
        <div class="control-group">
          <label class="control-label" for="gambar_on">Gambar on</label>
          <div class="controls">
            <input type="text" name="gambar_on" class="form-control validate[]" value="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['gambar_on']);?>
" id="gambar_on" placeholder="url gambar" >
            <a class="btn btn-small" href="javascript:browseImage('gambar_on')" title="Browse Image"><i class="splashy-image_cultured"></i></a>
          </div>
        </div>
        
        <div class="control-group">
          <label class="control-label" for="gambar_off">Gambar off</label>
          <div class="controls">
            <input type="text" name="gambar_off" class="form-control validate[]" value="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['gambar_off']);?>
" id="gambar_off" placeholder="url gambar" >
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
/ym/query-update',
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