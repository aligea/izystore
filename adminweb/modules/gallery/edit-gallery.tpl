<div class="page-header">
  <h3>Edit Gallery</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/gallery/validate">
  <input type="hidden" name="id" id="id" value="{$data.id}" />
  <div class="row">
    <div class="col-md-6">

       <div class="form-group">
        <label class="col-md-4 control-label" for="category">Category</label>
        <div class="col-md-8 ">
          <select name="category_id" id="category_id" class="form-control select_chosen">
          {foreach from=$datacategory item=category}
            <option value="{$category.id}" {if $category.id == $category_id} selected="selected" {/if}>{$category.parentcategory}{$category.name}</option>
          {/foreach}
          </select>
        </div>
      </div>
      
      <div class="form-group">
        <label class="col-md-4 control-label" for="name">Judul / Nama</label>
        <div class="col-md-8 ">
          <input type="text" name="name" id="name" placeholder="" value="{$data.name}" class="form-control validate[required]" />
        </div>
      </div>    
    

    </div>
    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="images">Gambar</label>
        <div class="col-md-8">
          <div class="input-group">
            <input type="text" class="favico form-control validate[required]" id="images" placeholder="url images" name="images" onchange="document.getElementById('view-images').src = this.value;" value="{str_replace('[baseurlroot]', $baseurlroot, $data.images)}">
            <span class="input-group-btn">
              <a href="javascript:browseImage('images');" class="btn btn-default" title="browse images"><i class="fa fa-folder-open"></i></a>
            </span>
          </div>
          <img id="view-images" class="img-responsive img-thumbnail thumbnail" style="width:150px;height:120px;" src="{str_replace('[baseurlroot]', $baseurlroot, $data.images)}"/>
        </div>
      </div>
    
    </div>
  </div>
  <div class="row">s
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/gallery', 'Data Gallery')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>
</form>

<script>
$(document).ready(function(){
  initEditor();
});
</script>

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
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '{$baseurl}/gallery/query-update',	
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

