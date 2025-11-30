<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/menu/validate">
  <fieldset class="well">
  <p class="f_legend">Add Menu</p>
  <div class="row-fluid">
    <div class="span6">
        <div class="control-group">
          <label for="parentid" class="control-label">Sub-menu</label>
          <div class="controls">
            <select name="parentid" id="parentid">
              <option value="">--Pilih Submenu</option>
            {foreach from=$dataparentmenu item=data}  
              <option value="{$data.id}">{$data.name}</option>
            {/foreach}
            </select>
          </div>
        </div>
        
        <div class="control-group">
          <label for="name" class="control-label">Nama Menu</label>
          <div class="controls">
            <input type="text" id="name" name="name" class="validate[required]" />
          </div>
        </div>

        <div class="control-group">
          <label for="url" class="control-label">url</label>
          <div class="controls">
            <input type="text" id="url" name="url" />
          </div>
        </div>

        <div class="control-group">
          <label for="urutan" class="control-label">Urutan</label>
          <div class="controls">
            <input type="text" id="urutan" name="urutan" />
          </div>
        </div>
        
        <div class="control-group">
          <label for="status" class="control-label">Status</label>
          <div class="controls">
            <select name="status" id="status" class="validate[required]">
              <option value="1">Aktif</option>
              <option value="0">Tidak Aktif</option>
            </select>
          </div>
        </div>

      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('{$baseurl}/menu', 'Data Menu')" title="View Data"><i class="splashy-view_list"></i></button>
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
    url : '{$baseurl}/menu/query-insert',	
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

