<?php /* Smarty version Smarty-3.0.8, created on 2015-12-08 16:01:40
         compiled from "E:\xampp-php5.4\htdocs\izystore\super/modules/voucher/add-voucher.tpl" */ ?>
<?php /*%%SmartyHeaderCode:98456669c74718e50-44711831%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e242863f687f78fa62ed8e8e963f7864ecb82812' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\super/modules/voucher/add-voucher.tpl',
      1 => 1449562674,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '98456669c74718e50-44711831',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/user/validate">
  <fieldset class="well">
  <p class="f_legend">Add Voucher</p>
  <div class="row-fluid">
    <div class="span6">
        
        <div class="control-group">
          <label for="nofak" class="control-label">No Faktur</label>
          <div class="controls">
            <input type="text" id="nofak" name="nofak" class="validate[required]" />
          </div>
        </div>

        <div class="control-group">
          <label for="nama" class="control-label">Nama</label>
          <div class="controls">
            <input type="text" id="nama" name="nama" class="validate[required]" />
          </div>
        </div>

        <div class="control-group">
          <label for="disc" class="control-label">Disc</label>
          <div class="controls">
            <input type="text" id="disc" name="disc" class="validate[groupRequired[voucher],custom[integer]]" />
          </div>
        </div>

        <div class="control-group">
          <label for="price" class="control-label">Harga</label>
          <div class="controls">
            <input type="text" id="price" name="price" class="validate[groupRequired[voucher],custom[integer]]" />
          </div>
        </div>

        <div class="control-group">
          <label for="tanggal_dari" class="control-label">Tanggal Berlaku</label>
          <div class="controls">
            <input type="text" id="tanggal_dari" name="tanggal_dari"  placeholder="Format : dd-mm-yyyy" class="validate[] datepickers" />
          </div>
        </div>

        <div class="control-group">
          <label for="tanggal_sampai" class="control-label">Tanggal Sampai</label>
          <div class="controls">
            <input type="text" id="tanggal_sampai" name="tanggal_sampai"  placeholder="Format : dd-mm-yyyy" class="validate[] datepickers" />
          </div>
        </div>

        <div class="control-group">
          <label for="status" class="control-label">Status</label>
          <div class="controls">
            <select id="status" name="status" class="validate[required]">
              <option value="0">Nonaktif</option>
              <option value="1">Aktif</option>
            </select>
          </div>
        </div>



      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/voucher', 'Data Voucher')" title="View Data"><i class="splashy-view_list"></i></button>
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
/voucher/query-insert',	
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

