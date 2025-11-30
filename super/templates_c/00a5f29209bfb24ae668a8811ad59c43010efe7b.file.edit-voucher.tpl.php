<?php /* Smarty version Smarty-3.0.8, created on 2015-12-10 13:31:44
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/voucher/edit-voucher.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1958656691c50e65592-42841089%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '00a5f29209bfb24ae668a8811ad59c43010efe7b' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/voucher/edit-voucher.tpl',
      1 => 1449571598,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1958656691c50e65592-42841089',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/voucher/validate">
<input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <fieldset class="well">
  <p class="f_legend">Edit Voucher</p>
  <div class="row-fluid">
    <div class="span6">
        
        <div class="control-group">
          <label for="nofak" class="control-label">No Faktur</label>
          <div class="controls">
            <input type="text" id="nofak" name="nofak" value="<?php echo $_smarty_tpl->getVariable('data')->value['nofak'];?>
" class="validate[required]" disabled/>
          </div>
        </div>

        <div class="control-group">
          <label for="kode" class="control-label">Kode</label>
          <div class="controls">
            <input type="text" id="kode" name="kode" value="<?php echo $_smarty_tpl->getVariable('data')->value['kode'];?>
" class="validate[required]" disabled/>
          </div>
        </div>

        <div class="control-group">
          <label for="nama" class="control-label">Nama</label>
          <div class="controls">
            <input type="text" id="nama" name="nama" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama'];?>
" class="validate[required]" />
          </div>
        </div>

        <div class="control-group">
          <label for="disc" class="control-label">Disc</label>
          <div class="controls">
            <input type="text" id="disc" name="disc" value="<?php echo $_smarty_tpl->getVariable('data')->value['disc'];?>
" class="validate[groupRequired[voucher],custom[integer]]" />
          </div>
        </div>

        <div class="control-group">
          <label for="price" class="control-label">Harga</label>
          <div class="controls">
            <input type="text" id="price" name="price" value="<?php echo $_smarty_tpl->getVariable('data')->value['price'];?>
" class="validate[groupRequired[voucher],custom[integer]]" />
          </div>
        </div>

        <div class="control-group">
          <label for="tanggal_dari" class="control-label">Tanggal Berlaku</label>
          <div class="controls">
            <input type="text" id="tanggal_dari" name="tanggal_dari" value="<?php echo $_smarty_tpl->getVariable('data')->value['tanggal_dari'];?>
" placeholder="Format : dd-mm-yyyy" class="validate[] datepickers" />
          </div>
        </div>

        <div class="control-group">
          <label for="tanggal_sampai" class="control-label">Tanggal Sampai</label>
          <div class="controls">
            <input type="text" id="tanggal_sampai" name="tanggal_sampai" value="<?php echo $_smarty_tpl->getVariable('data')->value['tanggal_sampai'];?>
"  placeholder="Format : dd-mm-yyyy" class="validate[] datepickers" />
          </div>
        </div>

        <div class="control-group">
          <label for="status" class="control-label">Status</label>
          <div class="controls">
            <select id="status" name="status" class="validate[required]">
              <option <?php if (($_smarty_tpl->getVariable('data')->value['status']==0)){?> selected <?php }?> value="0">Nonaktif</option>
              <option <?php if (($_smarty_tpl->getVariable('data')->value['status']==1)){?> selected <?php }?> value="1">Aktif</option>
            </select>
          </div>
        </div>

      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/voucher', 'Data User')" title="View Data"><i class="splashy-view_list"></i></button>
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
  
  $('.datepickers').datepicker({dateFormat : "dd-mm-yy"});
  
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
/voucher/query-update',	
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

