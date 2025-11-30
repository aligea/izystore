<div class="page-header">
  <h3>Edit Payment Confirm</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/confpayment/validate">
  <input type="hidden" id="id" name="id" value="{$data.id}" />
  <input type="hidden" id="hidden_nofak"  value="{$data.inv_no}" name="nofak" />
  <div class="row">
    <div class="col-md-6">

     <div class="form-group">
        <label for="nofak" class="col-md-4 control-label">No Faktur</label>
        <div class="col-md-8">
          <input type="text" id="nofak"  value="{$data.inv_no}" name="nofak" class="form-control validate[required]" />
        </div>
      </div>

      <div class="form-group">
        <label for="bank_tujuan" class="col-md-4 control-label">Rek.tujuan transfer</label>
        <div class="col-md-8">
          <select id="bank_tujuan" name="bank_tujuan" class="form-control validate[required]">
             {foreach from=$databank item=data_bank}
              <option value="{$data_bank.id}"  {if $data.bank_tujuan == $data_bank.id} selected="selected" {/if} >{$data_bank.nama}, {$data_bank.rekening} a/n {$data_bank.atas_nama}</option>
             {/foreach}
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="email" class="col-md-4 control-label">Username</label>
        <div class="col-md-8">
          <input type="text" class="validate[required] form-control" name="email"  value="{$data.email}" id="email" disabled>
        </div>
      </div>

      <div class="form-group">
        <label for="tanggal" class="col-md-4 control-label">Tanggal Bayar/transfer</label>
        <div class="col-md-8">
          <input type="text" id="tanggal" name="tanggal" value="{$data.tanggal}"  placeholder="Format : dd-mm-yyyy" class="form-control validate[] datepickers" />
        </div>
      </div>
      
      <div class="form-group">
        <label for="bank" class="col-md-4 control-label">Nama Bank</label>
        <div class="col-md-8">
          <input type="text" class="form-control validate[required] form-control" value="{$data.bank}" name="bank" id="bank" placeholder="Cth : BCA, Mandiri, BII, BRI, Danamon, dll." />
        </div>
      </div>

      
      <div class="form-group">
        <label for="name" class="col-md-4 control-label">Nama Pemilik Rekening</label>
        <div class="col-md-8">
          <input type="text" class="validate[required] form-control" value="{$data.name}" name="name" id="name" />
        </div>
      </div>

      
      <div class="form-group">
        <label for="no_rekening" class="col-md-4 control-label">No. Rekening</label>
        <div class="col-md-8">
          <input type="text" class="validate[required] form-control" value="{$data.no_rekening}" name="no_rekening" id="no_rekening"/>
        </div>
      </div>

    </div>

    <div class="col-md-6">

      <div class="form-group">
        <label for="total" class="col-md-4 control-label">Jumlah Bayar / Transfer</label>
        <div class="col-md-8">
          <input type="text" class="validate[required] form-control" value="{$data.total}" name="total" id="total"/>
        </div>
      </div>

      <div class="form-group">
        <label for="keterangan" class="col-md-4 control-label">Keterangan Pengiriman</label>
        <div class="col-md-8">
          <textarea class="form-control" name="keterangan" id="keterangan"  rows="3" >{$data.keterangan}</textarea>
        </div>
      </div>

      <div class="form-group">
        <label for="status" class="col-md-4 control-label">Status</label>
        <div class="col-md-8">
          <select id="status" name="status" class="form-control validate[required]">
            <option value="0" {if $data.status == 0} selected="selected" {/if} >Belum dikonfirmasi</option>
            <option value="1" {if $data.status == 1} selected="selected" {/if} >Terkonfirmasi</option>
            <option value="2" {if $data.status == 2} selected="selected" {/if} >Ditolak</option>
          </select>
        </div>
      </div>

    </div>


  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/confpayment', 'Data Payment Confirmation')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>
</form>

<script>
$(document).ready(function(){
  {literal}
  $('.datepickers').datepicker({dateFormat : "dd-mm-yy"});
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
    url : '{$baseurl}/confpayment/query-update',	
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

