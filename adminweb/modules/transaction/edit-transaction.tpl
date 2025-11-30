<div class="page-header">
  <h3>Edit Transaction</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/transaction/validate">
<input type="hidden" id="id" name="id" value="{$data.header.id}" />
<div class="row">
  <div class="col-md-6">
    <dl class="dl-horizontal">
      <dt>No. Invoice</dt>
      <dd>: <strong>{$data.header.nofak}</strong></dd>
      <dt>Atas Nama</dt>
      <dd>: {$data.user.nama}</dd>
      <dt>Alamat</dt>
      <dd>: {$data.user.alamat}</dd>
    </dl>
  </div>
  <div class="col-md-6">
    <dl class="dl-horizontal">
      <dt>Email</dt>
      <dd>: {$data.user.email}</dd>
      <dt>Tanggal Pemesanan</dt>
      <dd>: {$data.header.tanggal}</dd>
      <dt>Kota</dt>
      <dd>: {$data.user.kota}</dd>
    </dl>
  </div>

</div>
<div class="row">
  <div class="col-md-6">
    
    <div class="form-group">
      <label for="tracking" class="col-md-4 control-label">Tracking Number</label>
      <div class="col-md-8">
        <input type="text" id="tracking" class="form-control" value="{$data.header.tracking}" name="tracking" >
      </div>
    </div>

    <div class="form-group">
      <label for="ongkir" class="col-md-4 control-label">Biaya Ongkir</label>
      <div class="col-md-8">
        <input type="text" id="ongkir" class="form-control" value="{$data.header.ongkir}" name="ongkir" >
      </div>
    </div>

    <div class="form-group">
      <label for="is_delivered" class="col-md-4 control-label">Sampai Tujuan?</label>
      <div class="col-md-8">
        <select id="is_delivered" name="is_delivered" class="form-control" class="validate[required]">
          <option value="1" {if $data.header.is_delivered == "1"} selected="selected" {/if} >Sudah</option>
          <option value="0" {if $data.header.is_delivered == "0"} selected="selected" {/if} >Belum</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label for="delivered_date" class="col-md-4 control-label">Deliver Date</label>
      <div class="col-md-8">
        <input type="text" id="delivered_date" name="delivered_date"  class="form-control datepickers" value="{$data.header.delivered_date}" placeholder="Format : dd-mm-yyyy" />
      </div>
    </div>

  </div>
  <div class="col-md-6">

        <div class="form-group">
          <label for="catatan" class="col-md-4">Catatan</label>
          <div class="col-md-8">
            <textarea class="form-control" name="catatan" id="catatan" rows="3" >{$data.header.catatan}</textarea>
          </div>
        </div>

        <div class="form-group">
          <label for="status" class="col-md-4">Status</label>
          <div class="col-md-8">
            <select id="status" name="status" class="form-control validate[required]">
              <option value="pending" {if $data.header.status == "pending"} selected="selected" {/if} >Pending</option>
              <option value="processing" {if $data.header.status == "processing"} selected="selected" {/if} >Processing</option>
              <option value="confirm" {if $data.header.status == "confirm"} selected="selected" {/if} >Confirm</option>
              <option value="done" {if $data.header.status == "done"} selected="selected" {/if} >Done</option>
              <option value="reject" {if $data.header.status == "rejected"} selected="selected" {/if} >Reject</option>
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
        
        {$no = 1}
        {foreach from=$data.detail item=detail}
        <tr>
          <td>{$no}.</td>
          <td><a href="{$baseurlroot}/product/{$detail.alias}.html" target="_blank">{$detail.nama_barang}</a></td>
          <td style="text-align:right;">{number_format($detail.qty)}</td>
          <td style="text-align:right;">{number_format($detail.harga)}</td>
          <td style="text-align:right;">{number_format($detail.disc)}</td>
          <td style="text-align:right;">{number_format($detail.totalharga)}</td>
        </tr>
        {$no = $no + 1}
        {/foreach}
        </tbody>
        
        <tfoot>
          <tr>
            <td colspan="5">Subtotal :</td>
            <td style="text-align:right;">{number_format($data.header.total)}</td>
          </tr>
          <tr>
            <td colspan="5">Ongkos kirim ({$data.header.kulirservice} - {$data.header.totalberat} Kg.) :</td>
            <td style="text-align:right;">{number_format($data.header.ongkir)}</td>
          </tr>
          <tr>
            <td colspan="5">Grand total :</td>
            <td style="text-align:right;">{number_format($data.header.grandtotal)}</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/transaction', 'Data transaction')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>

<script>
$(document).ready(function(){
  {literal}
  $('.datepickers').datepicker({
    dateFormat : "dd-mm-yy",
    altFormat: "yy-mm-dd"
  });
  {/literal}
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
    url : '{$baseurl}/transaction/query-update',  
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

