<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/voucher/validate">
<input type="hidden" id="id" name="id" value="{$data.id}" />
  <fieldset class="well">
  <p class="f_legend">Edit Voucher</p>
  <div class="row-fluid">
    <div class="span6">
        
        <div class="control-group">
          <label for="nofak" class="control-label">No Faktur</label>
          <div class="controls">
            <input type="text" id="nofak" name="nofak" value="{$data.nofak}" class="validate[required]" disabled/>
          </div>
        </div>

        <div class="control-group">
          <label for="kode" class="control-label">Kode</label>
          <div class="controls">
            <input type="text" id="kode" name="kode" value="{$data.kode}" class="validate[required]" disabled/>
          </div>
        </div>

        <div class="control-group">
          <label for="nama" class="control-label">Nama</label>
          <div class="controls">
            <input type="text" id="nama" name="nama" value="{$data.nama}" class="validate[required]" />
          </div>
        </div>

        <div class="control-group">
          <label for="disc" class="control-label">Disc</label>
          <div class="controls">
            <input type="text" id="disc" name="disc" value="{$data.disc}" class="validate[groupRequired[voucher],custom[integer]]" />
          </div>
        </div>

        <div class="control-group">
          <label for="price" class="control-label">Harga</label>
          <div class="controls">
            <input type="text" id="price" name="price" value="{$data.price}" class="validate[groupRequired[voucher],custom[integer]]" />
          </div>
        </div>

        <div class="control-group">
          <label for="tanggal_dari" class="control-label">Tanggal Berlaku</label>
          <div class="controls">
            <input type="text" id="tanggal_dari" name="tanggal_dari" value="{$data.tanggal_dari}" placeholder="Format : dd-mm-yyyy" class="validate[] datepickers" />
          </div>
        </div>

        <div class="control-group">
          <label for="tanggal_sampai" class="control-label">Tanggal Sampai</label>
          <div class="controls">
            <input type="text" id="tanggal_sampai" name="tanggal_sampai" value="{$data.tanggal_sampai}"  placeholder="Format : dd-mm-yyyy" class="validate[] datepickers" />
          </div>
        </div>

        <div class="control-group">
          <label for="status" class="control-label">Status</label>
          <div class="controls">
            <select id="status" name="status" class="validate[required]">
              <option {if ($data.status == 0)} selected {/if} value="0">Nonaktif</option>
              <option {if ($data.status == 1)} selected {/if} value="1">Aktif</option>
            </select>
          </div>
        </div>

      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('{$baseurl}/voucher', 'Data User')" title="View Data"><i class="splashy-view_list"></i></button>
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

