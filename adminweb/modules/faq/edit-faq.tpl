<div class="page-header">
  <h3>Edit FAQ</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="javascript:void(0)">
  <input type="hidden" id="id" name="id" value="{$data.id}" />
  <div class="row">
    <div class="col-md-6">

      <strong>Tanya</strong>
      <div class="col-md-12">
        <textarea class="summernote" id="tanya" name="tanya" class="form-control">{str_replace('[baseurlroot]', $baseurlroot, $data.tanya)}</textarea>      
      </div>    

    


    </div>

    <div class="col-md-6">

      <strong>Jawab</strong>
      <div class="col-md-12">
        <textarea class="summernote" id="jawab" name="jawab" class="form-control">{str_replace('[baseurlroot]', $baseurlroot, $data.jawab)}</textarea>
      </div>    
    

    </div>


  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/faq', 'Data FAQ')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>

</form>

<script>
var activeEditor = {};
$(document).ready(function(){
  $('.summernote').summernote({
      height: 200,
	  onImageUpload: function(files) {
        sendFile(files[0], $(this));
      },
	  onFocus: function(event){
	    activeEditor = $(this);
	  }
  });
});
</script>

<script>
$(document).ready(function(){
  $("#inputform").validationEngine();
  $('#inputform').submit(function(){
    submitForm($('#inputform'));
  });
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return;
  }  
  $.ajax({
    url : '{$baseurl}/faq/query-update',	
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
		//$('.summernote').code('');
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

