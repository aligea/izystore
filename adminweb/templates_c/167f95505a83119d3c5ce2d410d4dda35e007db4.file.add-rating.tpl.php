<?php /* Smarty version Smarty-3.0.8, created on 2015-12-29 11:44:22
         compiled from "E:\xampp-php5.4\htdocs\izystore\adminweb/modules/rating/add-rating.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1967856820fa6570746-57533518%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '167f95505a83119d3c5ce2d410d4dda35e007db4' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\adminweb/modules/rating/add-rating.tpl',
      1 => 1451364246,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1967856820fa6570746-57533518',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>RATING A PRODUCT</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/rating/validate">
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="produk">Produk</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" class="favico form-control validate[required]" id="produk" placeholder="produk" name="produk" disabled>
            <span class="input-group-btn">
              <a onclick="browseProduct()" class="btn btn-default"><i class="fa fa-folder-open"></i></a>
              <input type="hidden" id="kodeproduk" name="kodeproduk" />
            </span>
          </div>
        </div>
      </div>


      <div class="form-group">
        <label class="col-md-4 control-label" for="username">Username</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" class="favico form-control validate[required]" id="username" placeholder="username" name="username" disabled>
            <span class="input-group-btn">
              <a onclick="browseCustomer()" class="btn btn-default"><i class="fa fa-folder-open"></i></a>
              <input type="hidden" id="kodecustomer" name="kodecustomer" />
            </span>
          </div>
        </div>
      </div>
      

      <div class="form-group">
        <label for="rating" class="col-md-4 control-label">Rating</label>
        <div class="col-md-8 ">
          <input type="text" id="rating" name="rating" class="form-control validate[required]" />
        </div>
      </div>
      
      <div class="form-group">
        <label for="title" class="col-md-4 control-label">Title</label>
        <div class="col-md-8 ">
          <input type="text" id="titie" name="title" class="form-control validate[required]" />
        </div>
      </div>

      <div class="form-group">
        <label for="title" class="col-md-4 control-label">Deskripsi</label>
        <div class="col-md-8 ">
          <textarea name="description" class="form-control"></textarea>
        </div>
      </div>
      
    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/rating', 'Data Rating')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>
</form>

<!-- ========================== -->
<!-- <form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/rating/validate">
  <fieldset class="well">
  <p class="f_legend">RATING A PRODUCT</p>
  <div class="row-fluid">
    <div class="span6">
        
        <div class="control-group">
          <label for="produk" class="control-label">Produk</label>
          <div class="controls form-inline">
            <input type="text" id="produk" name="produk" class="validate[required]" disabled>
            <button onclick="browseProduct()" title="Browse Customer" class="btn" type="button"><i class="icon-folder-open"></i></button>
            <input type="hidden" id="kodeproduk" name="kodeproduk" />
          </div>
        </div>

        <div class="control-group">
          <label for="user" class="control-label">Username</label>
          <div class="controls form-inline">
            <input type="text" id="username" name="username" class="validate[required]" disabled>
            <button onclick="browseCustomer()" title="Browse Customer" class="btn" type="button"><i class="icon-folder-open"></i></button>
            <input type="hidden" id="kodecustomer" name="kodecustomer" />
          </div>
        </div>
        

        <div class="control-group">
          <label for="rating" class="control-label">Rating</label>
          <div class="controls">
            <input type="text" id="rating" name="rating" class="validate[]" />
          </div>
        </div>
        
        <div class="control-group">
          <label for="title" class="control-label">Title</label>
          <div class="controls">
            <input type="text" id="titie" name="title" class="validate[]" />
          </div>
        </div>

        <div class="control-group">
          <label for="title" class="control-label">Deskripsi</label>
          <div class="controls">
            <textarea name="description"></textarea>
          </div>
        </div>


      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/rating', 'Data Rating')" title="View Data"><i class="splashy-view_list"></i></button>
          <span id="loader-form" style="display:none;">Loading, please wait...</span>
        </div>
      </div>
   
    </div>
    <div class="span6">
    
    </div>
  </div>
  
  </fieldset>
</form> -->

<script>
var browsewindow;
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
/rating/query-insert',	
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

function browseCustomer() {
  var pageURL = '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/browse';
  var title = 'Cetak Order';
  var w = 841;
  var h = 1189;
  var left = (screen.width / 2) - (w / 2);
  var top = (screen.height / 2) - (h / 2);

  browsewindow = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
  browsewindow.pilihCustomer = function(idCustomer,usernameCustomer){
    $("#username").val(usernameCustomer);
    $("#kodecustomer").val(idCustomer);
    browsewindow.close();
  };
  browsewindow.focus();
}

function browseProduct() {
  var pageURL = '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/browse';
  var title = 'Cetak Order';
  var w = 841;
  var h = 1189;
  var left = (screen.width / 2) - (w / 2);
  var top = (screen.height / 2) - (h / 2);
  browsewindow = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
  browsewindow.pilihProduct = function(idProduct,productName){
    $("#produk").val(productName);
    $("#kodeproduk").val(idProduct);
    browsewindow.close();
  };
  browsewindow.focus();
}

</script>

