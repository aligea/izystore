<div class="page-header">
  <h3>Edit Banner</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/banner/validate">
  <input type="hidden" id="id" name="id" value="{$data.id}" />
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="jenis">Jenis/Posisi Banner</label>
        <div class="col-md-8">
          <select name="jenis" id="jenis" class="form-control">
            <option value="atas" {if $data.jenis=="atas"} selected="selected" {/if}>Atas (banner utama)</option>
            <option value="bawah" {if $data.jenis=="bawah"} selected="selected" {/if}>Bawah</option>
            <option value="kiri" {if $data.jenis=="kiri"} selected="selected" {/if}>Kiri</option>
            <option value="kanan" {if $data.jenis=="kanan"} selected="selected" {/if}>Kanan</option>
            <option value="tangah" {if $data.jenis=="tengah"} selected="selected" {/if}>Tengah</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="col-md-4 control-label" for="title">Nama Banner</label>
        <div class="col-md-8">
          <input type="text" name="title" id="title" value="{$data.title}" placeholder="Tulis nama banner" class="form-control validate[required]" />
        </div>
      </div>

      <div class="form-group">
        <label class="col-md-4 control-label" for="banner">Gambar banner</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" class="favico form-control validate[required]" id="banner" value="{str_replace('[baseurlroot]', $baseurlroot, $data.banner)}" placeholder="url banner" name="banner" onchange="document.getElementById('view-banner').src = this.value;">
            <span class="input-group-btn">
              <a href="javascript:browseImage('banner');" class="btn btn-default" title="browse"><i class="fa fa-folder-open"></i></a>
            </span>
          </div>
          <span class="help-block">Ukuran banner yang disarankan adalah: 960x339 pixel</span>
          <img id="view-banner" class="img-responsive img-thumbnail thumbnail" src="{str_replace('[baseurlroot]', $baseurlroot, $data.banner)}" style="width:320px;height:113px;" />
        </div>
      </div>

    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/banner', 'Data Banner')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>
</form>

<script>
function browseImage(field_id){
	var url = "{$baseurl}/assets/responsive_filemanager/filemanager/dialog.php?type=1&popup=1&field_id=" + field_id;
	var browseWindow = window.open(url, 'Browse Gambar','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=900,height=500');
	browseWindow.focus();
}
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
    url : '{$baseurl}/banner/query-update',	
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
		//$('#view-banner').attr('src', '');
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

