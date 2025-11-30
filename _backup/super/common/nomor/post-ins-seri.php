<script type="text/javascript" src="common/crop/plugin/script.js"></script>
<link href="common/crop/plugin/jquery-ui-1.css" rel="Stylesheet" type="text/css"> 
<link href="common/crop/plugin/jquery.css" rel="Stylesheet" type="text/css"> 
<!-- 
<script type="text/javascript" src="common/crop/plugin/jquery-1.js"></script> 
-->
<script type="text/javascript" src="common/crop/plugin/jquery-ui-1.js"></script>
<script type="text/javascript" src="common/crop/plugin/jquery.js"></script>
<link rel="stylesheet" href="common/crop/plugin/style.css" type="text/css" media="screen">
<style type="text/css">
        #zoom,#rot{
            width:360px;
            margin:auto;
            height:25px;
}
</style>
<style type="text/css">
	#img_to_crop{
		-webkit-user-drag: element;
		-webkit-user-select: none;
	}
</style>


<script type="text/javascript" >
$(document).ready(function() {
SubmittingForm=function() { 
	var nomorseri    	= $('#nomorseri').attr('value');
	var status 			= $("#status").attr('value');	
	var urut	 		= $("#urut").attr('value');	  // tambah Upload
	
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)		
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/insertSeri.php", // 3. Thapa 3
			data: "nomorseri="+ encodeURIComponent(nomorseri)+"&nomorseri="+ encodeURIComponent(nomorseri)+"& status="+encodeURIComponent(status), // Tahap 4
			success: function(r){
				jAlert('Data sudah berhasil disimpan'+r, 'Pesan');
				$(':text, :password, :file', '#simpan').val('');  
				that.busy('hide');
			}
		});
		});
	return false;
}
$("#simpan").validate({
		submitHandler:function(form) {
		SubmittingForm();
		},
        rules: {
            nomorseri: {
                required: true,
            },
            status: {
                required: true,
            },
			urut: {
                required: true,
            },
},
        messages: {
            nomorseri: {
               	required: "Perlu diisi",
            },
			status: {
                required: "Perlu diisi",
            },
			urut: {
                required: "Perlu diisi",
            },
		}
});
});


function finishAjax(id, response) {
  $('#wait_1').hide();
  $('#'+id).html(unescape(response));
  $('#'+id).fadeIn();
}
  $(function() {
    $('.coba').tipsy({gravity: 'n'});
  });
</script>



<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Insert Nomor seri</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewseri'; return false;"></button>

</p>
</div>
<div class="clear"></div>
	

<fieldset class="formcss1">
        <p>
    	<label>
		Nomor seri
        </label>
        <input class="text" type="text" name="nomorseri" id="nomorseri" /> 
		</p>

        <p>
    	<label>
		Nomor Urut
        </label>
        <input class="text" type="text" name="urut" id="urut" /> 
		</p>
        
		<p>
		  <label>Status </label>
		  <br />
		  <select name="status" id="status" class="status">
		    <option value="1" selected="selected" >Yes</option>
		    <option value="0" selected="selected" >No</option>
	      </select>    
		</p>
        <!-- Tambah Upload -->
</fieldset>	
</form>
</div>
<div class="clear"></div>
