<?php /* Smarty version Smarty-3.0.8, created on 2016-01-26 15:26:28
         compiled from "E:\xampp-php5.4\htdocs\izystore\adminweb/modules/voucher/add-voucher.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1570456a72db4698be6-69498137%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '83d9195ce98bdeb9cef801906acc1ef49e1d0e61' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\adminweb/modules/voucher/add-voucher.tpl',
      1 => 1451278997,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1570456a72db4698be6-69498137',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Add Voucher</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/voucher/validate">
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label for="nofak" class="col-md-4 control-label">No Faktur</label>
        <div class="col-md-8 ">
          <input type="text" id="nofak" name="nofak" class="form-control validate[required]" />
        </div>
      </div>

      <div class="form-group">
        <label for="nama" class="col-md-4 control-label">Nama</label>
        <div class="col-md-8 ">
          <input type="text" id="nama" name="nama" class="form-control validate[required]" />
        </div>
      </div>

      <div class="form-group">
        <label for="disc" class="col-md-4 control-label">Disc</label>
        <div class="col-md-8 ">
          <input type="text" id="disc" name="disc" class="form-control validate[groupRequired[voucher],custom[integer]]" />
        </div>
      </div>

      <div class="form-group">
        <label for="price" class="col-md-4 control-label">Harga</label>
        <div class="col-md-8 ">
          <input type="text" id="price" name="price" class="form-control validate[groupRequired[voucher],custom[integer]]" />
        </div>
      </div>

      <div class="form-group">
        <label for="tanggal_dari" class="col-md-4 control-label">Tanggal Berlaku</label>
        <div class="col-md-8 ">
          <input type="text" id="tanggal_dari" name="tanggal_dari"  placeholder="Format : dd-mm-yyyy" class="form-control validate[] datepickers" />
        </div>
      </div>

      <div class="form-group">
        <label for="tanggal_sampai" class="col-md-4 control-label">Tanggal Sampai</label>
        <div class="col-md-8 ">
          <input type="text" id="tanggal_sampai" name="tanggal_sampai"  placeholder="Format : dd-mm-yyyy" class="form-control validate[] datepickers" />
        </div>
      </div>

      <div class="form-group">
        <label for="status" class="col-md-4 control-label">Status</label>
        <div class="col-md-8 ">
          <select id="status" name="status" class="form-control validate[required]">
            <option value="0">Nonaktif</option>
            <option value="1">Aktif</option>
          </select>
        </div>
      </div>
      
    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/voucher', 'Data Voucher')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>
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

