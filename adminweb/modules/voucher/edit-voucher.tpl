<div class="page-header">
  <h3>Edit Voucher</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/voucher/validate">
  <input type="hidden" id="id" name="id" value="{$data.id}" />
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label for="nofak" class="col-md-4 control-label">No Faktur</label>
        <div class="col-md-8 ">
          <input type="text" id="nofak" value="{$data.nofak}" name="nofak" class="form-control validate[required]" disabled/>
        </div>
      </div>

      <div class="form-group">
        <label for="kode" class="col-md-4 control-label">Kode</label>
        <div class="col-md-8">
          <input type="text" id="kode" name="kode" value="{$data.kode}" class="form-control validate[required]" disabled/>
        </div>
      </div>

      <div class="form-group">
        <label for="nama" class="col-md-4 control-label">Nama</label>
        <div class="col-md-8 ">
          <input type="text" id="nama" name="nama" value="{$data.nama}" class="form-control validate[required]" />
        </div>
      </div>

      <div class="form-group">
        <label for="disc" class="col-md-4 control-label">Disc</label>
        <div class="col-md-8 ">
          <input type="text" id="disc" name="disc" value="{$data.disc}" class="form-control validate[groupRequired[voucher],custom[integer]]" />
        </div>
      </div>

      <div class="form-group">
        <label for="price" class="col-md-4 control-label">Harga</label>
        <div class="col-md-8 ">
          <input type="text" id="price" name="price" value="{$data.price}" class="form-control validate[groupRequired[voucher],custom[integer]]" />
        </div>
      </div>

      <div class="form-group">
        <label for="tanggal_dari" class="col-md-4 control-label">Tanggal Berlaku</label>
        <div class="col-md-8 ">
          <input type="text" id="tanggal_dari" name="tanggal_dari" value="{$data.tanggal_dari}"  placeholder="Format : dd-mm-yyyy" class="form-control validate[] datepickers" />
        </div>
      </div>

      <div class="form-group">
        <label for="tanggal_sampai" class="col-md-4 control-label">Tanggal Sampai</label>
        <div class="col-md-8 ">
          <input type="text" id="tanggal_sampai" name="tanggal_sampai" value="{$data.tanggal_sampai}"  placeholder="Format : dd-mm-yyyy" class="form-control validate[] datepickers" />
        </div>
      </div>

      <div class="form-group">
        <label for="status" class="col-md-4 control-label">Status</label>
        <div class="col-md-8 ">
          <select id="status" name="status" class="form-control validate[required]">
            <option {if ($data.status == 0)} selected {/if} value="0">Nonaktif</option>
            <option {if ($data.status == 1)} selected {/if} value="1">Aktif</option>
          </select>
        </div>
      </div>
      
    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/voucher', 'Data Voucher')" title="View Data"><i class="fa fa-list"></i></button>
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
    url : '{$baseurl}/voucher/query-update',	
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

