<div class="page-header">
  <h3>Edit YM</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/ym/validate">
  <input type="hidden" name="id" id="id" value="{$data.id}">
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label for="nama" class="col-md-4 control-label">Nama</label>
        <div class="col-md-8 ">
          <input type="text" id="nama" value="{$data.nama}" name="nama" class="form-control validate[required]" />
        </div>
      </div>

      <div class="form-group">
        <label for="ymid" class="col-md-4 control-label">ymid</label>
        <div class="col-md-8 ">
          <input type="text" value="{$data.ymid}" id="ymid" name="ymid" class="form-control validate[required]" />
        </div>
      </div>

      <div class="form-group">
        <label class="col-md-4 control-label" for="gambar_on">Gambar on</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" class="favico form-control validate[required]" id="gambar_on" placeholder="url gambar on" name="gambar_on" value="{str_replace('[baseurlroot]', $baseurlroot, $data.gambar_on)}" onchange="document.getElementById('view-gambar_on').src = this.value;">
            <span class="input-group-btn">
              <a href="javascript:browseImage('gambar_on');" class="btn btn-default" title="browse gambar_on"><i class="fa fa-folder-open"></i></a>
            </span>
          </div>
        </div>
      </div>

      <div class="form-group">
        <label class="col-md-4 control-label" for="gambar_off">Gambar off</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" class="favico form-control validate[required]" id="gambar_off" placeholder="url gambar off" name="gambar_off" value="{str_replace('[baseurlroot]', $baseurlroot, $data.gambar_off)}" onchange="document.getElementById('view-gambar_off').src = this.value;">
            <span class="input-group-btn">
              <a href="javascript:browseImage('gambar_off');" class="btn btn-default" title="browse gambar_off"><i class="fa fa-folder-open"></i></a>
            </span>
          </div>
        </div>
      </div>
      
    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/ym', 'Data YM')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>
</form>


<!-- ==================================================== -->
<!-- <form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/ym/validate">
  <input type="hidden" name="id" id="id" value="{$data.id}">
  <fieldset class="well">
    <p class="f_legend">Add User</p>
    <div class="row-fluid">
      <div class="span6">
        <div class="control-group">
          <label for="nama" class="control-label">Nama</label>
          <div class="controls">
            <input type="text" id="nama" value="{$data.nama}" name="nama" class="validate[required]" />
          </div>
        </div>
        <div class="control-group">
          <label for="ymid" class="control-label">ymid</label>
          <div class="controls">
            <input type="text" id="ymid" name="ymid" value="{$data.ymid}" class="validate[required]" />
          </div>
        </div>
        <div class="control-group">
          <label class="control-label" for="gambar_on">Gambar on</label>
          <div class="controls">
            <input type="text" name="gambar_on" class="form-control validate[]" value="{str_replace('[baseurlroot]', $baseurlroot, $data.gambar_on)}" id="gambar_on" placeholder="url gambar" >
            <a class="btn btn-small" href="javascript:browseImage('gambar_on')" title="Browse Image"><i class="splashy-image_cultured"></i></a>
          </div>
        </div>
        
        <div class="control-group">
          <label class="control-label" for="gambar_off">Gambar off</label>
          <div class="controls">
            <input type="text" name="gambar_off" class="form-control validate[]" value="{str_replace('[baseurlroot]', $baseurlroot, $data.gambar_off)}" id="gambar_off" placeholder="url gambar" >
            <a class="btn btn-small" href="javascript:browseImage('gambar_off')" title="Browse Image"><i class="splashy-image_cultured"></i></a>
          </div>
        </div>
        <div class="control-group">
          <div class="controls">
            <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
            <button type="button" class="btn" onclick="ajaxpage('{$baseurl}/ym', 'Data YM')" title="View Data"><i class="splashy-view_list"></i></button>
            <span id="loader-form" style="display:none;">Loading, please wait...</span>
          </div>
        </div>
        
      </div>
      <div class="span6">
        
      </div>
    </div>
    
  </fieldset>
</form> -->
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
url : '{$baseurl}/ym/query-update',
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