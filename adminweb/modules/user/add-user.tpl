<div class="page-header">
  <h3>Add User</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/user/validate">
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="idKurir">Pilih Grup user</label>
        <div class="col-md-8">
          <select name="grupuser" id="grupuser" class="form-control validate[required]">
              <option value="">--Pilih Grupuser</option>
              {foreach from=$datagrupuser item=data}  
                <option value="{$data.grupuser}">{$data.grupuser}</option>
              {/foreach}
            </select>
        </div>
      </div>
      
      <div class="form-group">
        <label for="username" class="col-md-4 control-label">Username</label>
        <div class="col-md-8 ">
          <input type="text" id="username" name="username" class="form-control validate[required]" />
        </div>
      </div>

      <div class="form-group">
        <label for="password" class="col-md-4 control-label">Password</label>
        <div class="col-md-8 ">
          <input type="password" id="password" name="password" class="form-control validate[required, minSize[6]]" />
        </div>
      </div>
      
      <div class="form-group">
        <label for="password2" class="col-md-4 control-label">Re-type Password</label>
        <div class="col-md-8 ">
          <input type="password" id="password2" name="password2" class="form-control validate[required, equals[password]]" />
        </div>
      </div>

      <div class="form-group">
        <label for="nama" class="col-md-4 control-label">Nama</label>
        <div class="col-md-8 ">
          <input type="text" id="nama" name="nama" class="form-control validate[]" />
        </div>
      </div>
      
      <div class="form-group">
        <label for="telp" class="col-md-4 control-label">Telp</label>
        <div class="col-md-8 ">
          <input type="text" id="telp" name="telp" class="form-control validate[]" />
        </div>
      </div>

    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/user', 'Data User')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>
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
    url : '{$baseurl}/user/query-insert',	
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

