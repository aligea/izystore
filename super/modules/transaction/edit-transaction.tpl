<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/transaction/validate">
<input type="hidden" id="id" name="id" value="{$data.header.id}" />
  <fieldset class="well">
  <p class="f_legend">Edit Transaction</p>
  <div class="row-fluid">
    <div class="span6">
      <dl class="dl-horizontal">
        <dt>No. Invoice</dt>
        <dd>: <strong>{$data.header.nofak}</strong></dd>
        <dt>Atas Nama</dt>
        <dd>: {$data.user.nama}</dd>
        <dt>Alamat</dt>
        <dd>: {$data.user.alamat}</dd>
      </dl>
    </div>
    <div class="span6">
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
  <div class="row-fluid">
    <div class="span6">


        <div class="control-group">
          <label for="tracking" class="control-label">Tracking Number</label>
          <div class="controls">
            <input type="text" id="tracking" value="{$data.header.tracking}" name="tracking" >
          </div>
        </div>

        <div class="control-group">
          <label for="ongkir" class="control-label">Biaya Ongkir</label>
          <div class="controls">
            <input type="text" id="ongkir" value="{$data.header.ongkir}" name="ongkir" >
          </div>
        </div>

        <div class="control-group">
          <label for="is_delivered" class="control-label">Sampai Tujuan?</label>
          <div class="controls">
            <select id="is_delivered" name="is_delivered" class="validate[required]">
              <option value="1" {if $data.header.is_delivered == "1"} selected="selected" {/if} >Sudah</option>
              <option value="0" {if $data.header.is_delivered == "0"} selected="selected" {/if} >Belum</option>
            </select>
          </div>
        </div>

        <div class="control-group">
          <label for="delivered_date" class="control-label">Deliver Date</label>
          <div class="controls">
            <input type="text" id="delivered_date" name="delivered_date"  value="{$data.header.delivered_date}" placeholder="Format : dd-mm-yyyy" class="datepickers" />
          </div>
        </div>

        <div class="control-group">
          <div class="controls">
            <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
            <button type="button" class="btn" onclick="ajaxpage('{$baseurl}/transaction', 'Transaction')" title="View Data"><i class="splashy-view_list"></i></button>
            <span id="loader-form" style="display:none;">Loading, please wait...</span>
          </div>
        </div>
   
    </div>
    <div class="span6">

        <div class="control-group">
          <label for="catatan" class="control-label">Catatan</label>
          <div class="controls">
            <textarea class="form-control" name="catatan" id="catatan"  rows="3" >{$data.header.catatan}</textarea>
          </div>
        </div>

        <div class="control-group">
          <label for="status" class="control-label">Status</label>
          <div class="controls">
            <select id="status" name="status" class="validate[required]">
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
  <div class="row-fluid">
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
  
  </fieldset>
</form>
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

