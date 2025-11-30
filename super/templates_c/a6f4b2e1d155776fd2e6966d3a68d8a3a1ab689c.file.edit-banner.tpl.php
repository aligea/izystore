<?php /* Smarty version Smarty-3.0.8, created on 2015-10-24 16:33:43
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/banner/edit-banner.tpl" */ ?>
<?php /*%%SmartyHeaderCode:10730562b5077426ea3-05006126%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a6f4b2e1d155776fd2e6966d3a68d8a3a1ab689c' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/banner/edit-banner.tpl',
      1 => 1439289022,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '10730562b5077426ea3-05006126',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/banner/validate">
<input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <fieldset class="well">
  <p class="f_legend">Edit Banner</p>
  <div class="row-fluid">
    <div class="span6">
      <div class="control-group">
        <label class="control-label" for="jenis">Jenis/Posisi Banner</label>
        <div class="controls">
          <select name="jenis" id="jenis">
            <option value="atas" <?php if ($_smarty_tpl->getVariable('data')->value['jenis']=="atas"){?> selected="selected" <?php }?>>Atas (banner utama)</option>
            <option value="bawah" <?php if ($_smarty_tpl->getVariable('data')->value['jenis']=="bawah"){?> selected="selected" <?php }?>>Bawah</option>
            <option value="kiri" <?php if ($_smarty_tpl->getVariable('data')->value['jenis']=="kiri"){?> selected="selected" <?php }?>>Kiri</option>
            <option value="kanan" <?php if ($_smarty_tpl->getVariable('data')->value['jenis']=="kanan"){?> selected="selected" <?php }?>>Kanan</option>
            <option value="tangah" <?php if ($_smarty_tpl->getVariable('data')->value['jenis']=="tengah"){?> selected="selected" <?php }?>>Tengah</option>
          </select>
        </div>
      </div>
      <div class="control-group">
        <label class="control-label" for="title">Nama Banner</label>
        <div class="controls">
          <input type="text" name="title" id="title" placeholder="Tulis nama banner" class="validate[required]" value="<?php echo $_smarty_tpl->getVariable('data')->value['title'];?>
" />
        </div>
      </div>
      <div class="control-group">
        <label class="control-label" for="banner">Gambar banner</label>
        <div class="controls">
          <input type="text" class="form-control validate[required]" id="banner" placeholder="url banner" name="banner" onchange="document.getElementById('view-banner').src = this.value;" value="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['banner']);?>
">
          <a class="btn btn-small" href="javascript:browseImage('banner')" title="Browse Image"><i class="splashy-image_cultured"></i></a>
          <span class="help-block">Topbanner: Ukuran yang disarankan adalah: 960 pixel X 339 pixel</span>
          <a class="cbox_single thumbnail cboxElement"  style="width:320px;height:113px;">
            <img id="view-banner" class="img-responsive img-thumbnail" style="width:320px;height:113px;" src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['banner']);?>
" />
          </a>
        </div>
      </div>
      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/banner', 'Data Banner')" title="View Data"><i class="splashy-view_list"></i></button>
          
        </div>
      </div>
    </div>
    <div class="span6">
    </div>
  </div>
  
  
  </fieldset>
</form>

<script>
function browseImage(field_id){
	var url = "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/responsive_filemanager/filemanager/dialog.php?type=1&popup=1&field_id=" + field_id;
	var browseWindow = window.open(url, 'Browse Gambar','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=900,height=500');
	browseWindow.focus();
}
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
/banner/query-update',	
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
		//$('#view-banner').attr('src', '');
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

