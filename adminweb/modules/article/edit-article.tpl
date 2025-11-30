<div class="page-header">
  <h3>Edit Article</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/article/validate">
  <input type="hidden" name="id" id="id" value="{$data.id}" />
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="tanggal">Tanggal</label>
        <div class="col-md-8 ">
          <input type="text" class="form-control validate[] datepicker" name="tanggal" id="tanggal" placeholder="Format : dd-mm-yyyy" value="{date('d-m-Y', strtotime($data.tanggal))}"  />
          <a class="btn btn-small" onclick="$('#tanggal').focus();"><i class="splashy-calendar_day"></i></a>
        </div>
      </div>
    
      <div class="form-group">
        <label class="col-md-4 control-label" for="category">Category</label>
        <div class="col-md-8 ">
          <select name="category_id" id="category_id" class="form-control">
          {foreach from=$datacategory item=category}
            <option value="{$category.id}" {if $category.id == $category_id} selected="selected" {/if}>{$category.parentcategory}{$category.name}</option>
          {/foreach}
          </select>
        </div>
      </div>
      
      <div class="form-group">
        <label class="col-md-4 control-label" for="name">Judul Artikel</label>
        <div class="col-md-8 ">
          <input type="text" name="name" id="name" placeholder="" value="{$data.name}" class="form-control validate[required]" />
        </div>
      </div>    

      <div class="form-group">
        <label class="col-md-4 control-label" for="simple">Ringkasan</label>
        <div class="col-md-8 ">
          <textarea id="simple" name="simple" class="form-control ">{$data.simple}</textarea>
        </div>
      </div>
      
      <div class="form-group">
        <label class="col-md-4 control-label" for="keyword">Seo Meta Keyword</label>
        <div class="col-md-8 ">
          <textarea id="keyword" name="keyword" class="form-control ">{$data.keyword}</textarea>
        </div>
      </div>
      
      <div class="form-group">
        <label class="col-md-4 control-label" for="metadesc">SEO Meta Description</label>
        <div class="col-md-8 ">
          <textarea id="metadesc" name="metadesc" class="form-control ">{$data.metadesc}</textarea>
        </div>
      </div>

    </div>

    <div class="col-md-6">

      <div class="form-group">
        <label for="setadd" class="col-md-4 control-label">Status</label>
        <div class="col-md-8 ">
          <select name="status" id="status" class="form-control ">
              <option value="1" {if $data.status == '1'} selected="selected" {/if}>Publikasikan</option>
              <option value="0" {if $data.status == '0'} selected="selected" {/if}>Jangan dipublikasi</option>
          </select>
        </div>
      </div>
    

      <div class="form-group">
        <label class="col-md-4 control-label" for="images">Gambar</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" class="favico form-control validate[required]" id="images" placeholder="url images" name="images" onchange="document.getElementById('view-images').src = this.value;" value="{str_replace('[baseurlroot]', $baseurlroot, $data.images)}" >
            <span class="input-group-btn">
              <a href="javascript:browseImage('images');" class="btn btn-default" title="browse images"><i class="fa fa-folder-open"></i></a>
            </span>
          </div>
          <img id="view-images" class="img-responsive img-thumbnail thumbnail" style="width:150px;height:120px;" src="{str_replace('[baseurlroot]', $baseurlroot, $data.images)}" />
        </div>
      </div>

    </div>


  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/article', 'Data article')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12">
      <p><span class="black">Tulis deskripsi disini : </span></p>
      <textarea name="description" id="description" cols="30" rows="10" class="summernote">{str_replace('[baseurlroot]', $baseurlroot, $data.description)}</textarea>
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
  $('.datepicker').datepicker({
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
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '{$baseurl}/article/query-update',	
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

