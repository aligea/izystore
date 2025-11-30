<?php /* Smarty version Smarty-3.0.8, created on 2015-12-29 16:09:29
         compiled from "E:\xampp-php5.4\htdocs\izystore\adminweb/modules/transaction/edit-transaction.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2842656824dc9ea53a3-34144901%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '77e8220d9cc58b579e7cd3483cdd4c91f92b5f07' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\izystore\\adminweb/modules/transaction/edit-transaction.tpl',
      1 => 1450341480,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2842656824dc9ea53a3-34144901',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Edit Transaction</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transaction/validate">
<input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['header']['id'];?>
" />
<div class="row">
  <div class="col-md-6">
    <dl class="dl-horizontal">
      <dt>No. Invoice</dt>
      <dd>: <strong><?php echo $_smarty_tpl->getVariable('data')->value['header']['nofak'];?>
</strong></dd>
      <dt>Atas Nama</dt>
      <dd>: <?php echo $_smarty_tpl->getVariable('data')->value['user']['nama'];?>
</dd>
      <dt>Alamat</dt>
      <dd>: <?php echo $_smarty_tpl->getVariable('data')->value['user']['alamat'];?>
</dd>
    </dl>
  </div>
  <div class="col-md-6">
    <dl class="dl-horizontal">
      <dt>Email</dt>
      <dd>: <?php echo $_smarty_tpl->getVariable('data')->value['user']['email'];?>
</dd>
      <dt>Tanggal Pemesanan</dt>
      <dd>: <?php echo $_smarty_tpl->getVariable('data')->value['header']['tanggal'];?>
</dd>
      <dt>Kota</dt>
      <dd>: <?php echo $_smarty_tpl->getVariable('data')->value['user']['kota'];?>
</dd>
    </dl>
  </div>

</div>
<div class="row">
  <div class="col-md-6">
    
    <div class="form-group">
      <label for="tracking" class="col-md-4 control-label">Tracking Number</label>
      <div class="col-md-8">
        <input type="text" id="tracking" class="form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['header']['tracking'];?>
" name="tracking" >
      </div>
    </div>

    <div class="form-group">
      <label for="ongkir" class="col-md-4 control-label">Biaya Ongkir</label>
      <div class="col-md-8">
        <input type="text" id="ongkir" class="form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['header']['ongkir'];?>
" name="ongkir" >
      </div>
    </div>

    <div class="form-group">
      <label for="is_delivered" class="col-md-4 control-label">Sampai Tujuan?</label>
      <div class="col-md-8">
        <select id="is_delivered" name="is_delivered" class="form-control" class="validate[required]">
          <option value="1" <?php if ($_smarty_tpl->getVariable('data')->value['header']['is_delivered']=="1"){?> selected="selected" <?php }?> >Sudah</option>
          <option value="0" <?php if ($_smarty_tpl->getVariable('data')->value['header']['is_delivered']=="0"){?> selected="selected" <?php }?> >Belum</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label for="delivered_date" class="col-md-4 control-label">Deliver Date</label>
      <div class="col-md-8">
        <input type="text" id="delivered_date" name="delivered_date"  class="form-control datepickers" value="<?php echo $_smarty_tpl->getVariable('data')->value['header']['delivered_date'];?>
" placeholder="Format : dd-mm-yyyy" />
      </div>
    </div>

  </div>
  <div class="col-md-6">

        <div class="form-group">
          <label for="catatan" class="col-md-4">Catatan</label>
          <div class="col-md-8">
            <textarea class="form-control" name="catatan" id="catatan" rows="3" ><?php echo $_smarty_tpl->getVariable('data')->value['header']['catatan'];?>
</textarea>
          </div>
        </div>

        <div class="form-group">
          <label for="status" class="col-md-4">Status</label>
          <div class="col-md-8">
            <select id="status" name="status" class="form-control validate[required]">
              <option value="pending" <?php if ($_smarty_tpl->getVariable('data')->value['header']['status']=="pending"){?> selected="selected" <?php }?> >Pending</option>
              <option value="processing" <?php if ($_smarty_tpl->getVariable('data')->value['header']['status']=="processing"){?> selected="selected" <?php }?> >Processing</option>
              <option value="confirm" <?php if ($_smarty_tpl->getVariable('data')->value['header']['status']=="confirm"){?> selected="selected" <?php }?> >Confirm</option>
              <option value="done" <?php if ($_smarty_tpl->getVariable('data')->value['header']['status']=="done"){?> selected="selected" <?php }?> >Done</option>
              <option value="reject" <?php if ($_smarty_tpl->getVariable('data')->value['header']['status']=="rejected"){?> selected="selected" <?php }?> >Reject</option>
            </select>
          </div>
        </div>

  </div>
</div>
<p class="f_legend">Details Transaction</p>
  <div class="row">
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th width="10">No.</th>
            <th>Nama Barang</th>
            <th>Qty</th>
            <th>@Harga</th>
            <th>Disc</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
        
        <?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable(1, null, null);?>
        <?php  $_smarty_tpl->tpl_vars['detail'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('data')->value['detail']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['detail']->key => $_smarty_tpl->tpl_vars['detail']->value){
?>
        <tr>
          <td><?php echo $_smarty_tpl->getVariable('no')->value;?>
.</td>
          <td><a href="<?php echo $_smarty_tpl->getVariable('baseurlroot')->value;?>
/product/<?php echo $_smarty_tpl->tpl_vars['detail']->value['alias'];?>
.html" target="_blank"><?php echo $_smarty_tpl->tpl_vars['detail']->value['nama_barang'];?>
</a></td>
          <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['qty']);?>
</td>
          <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['harga']);?>
</td>
          <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['disc']);?>
</td>
          <td style="text-align:right;"><?php echo number_format($_smarty_tpl->tpl_vars['detail']->value['totalharga']);?>
</td>
        </tr>
        <?php $_smarty_tpl->tpl_vars['no'] = new Smarty_variable($_smarty_tpl->getVariable('no')->value+1, null, null);?>
        <?php }} ?>
        </tbody>
        
        <tfoot>
          <tr>
            <td colspan="5">Subtotal :</td>
            <td style="text-align:right;"><?php echo number_format($_smarty_tpl->getVariable('data')->value['header']['total']);?>
</td>
          </tr>
          <tr>
            <td colspan="5">Ongkos kirim (<?php echo $_smarty_tpl->getVariable('data')->value['header']['kulirservice'];?>
 - <?php echo $_smarty_tpl->getVariable('data')->value['header']['totalberat'];?>
 Kg.) :</td>
            <td style="text-align:right;"><?php echo number_format($_smarty_tpl->getVariable('data')->value['header']['ongkir']);?>
</td>
          </tr>
          <tr>
            <td colspan="5">Grand total :</td>
            <td style="text-align:right;"><?php echo number_format($_smarty_tpl->getVariable('data')->value['header']['grandtotal']);?>
</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/transaction', 'Data transaction')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>

<script>
$(document).ready(function(){
  
  $('.datepickers').datepicker({
    dateFormat : "dd-mm-yy",
    altFormat: "yy-mm-dd"
  });
  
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
/transaction/query-update',  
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

