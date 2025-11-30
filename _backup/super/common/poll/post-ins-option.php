<script type="text/javascript" src="common/crop/plugin/script.js"></script>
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
	var id	    	= <?php echo $_GET['id']; ?>;
	var opt1    	= $('#opt1').attr('value');
	var opt2    	= $('#opt2').attr('value');
	var opt3    	= $('#opt3').attr('value');
	var opt4    	= $('#opt4').attr('value');
	var opt5    	= $('#opt5').attr('value');
	
	var arrOpt = new Array();
	arrOpt[0] = opt1;
	arrOpt[1] = opt2;
	arrOpt[2] = opt3;
	arrOpt[3] = opt4;
	arrOpt[4] = opt5;
	
	var boleh = false;
	
	for(var i=0; i<arrOpt.length; i++){
		if(arrOpt[i] != ""){
			boleh = true;
			break;
		}
	}
	if(boleh){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){		
			var that = $("#izy_submit").busy(); 
			$.ajax({
				type: "POST",
				url: "query/insertOption.php", // 3. Thapa 3
				data: "idpoll="+id+"&opt1="+ encodeURIComponent(opt1)+"&opt2="+encodeURIComponent(opt2)+"&opt3="+encodeURIComponent(opt3)+"&opt4="+encodeURIComponent(opt4)+"&opt5="+encodeURIComponent(opt5), // Tahap 4
				success: function(r){
					jAlert('Data sudah berhasil disimpan'+r, 'Pesan');
					$(':text, :password, :file', '#simpan').val('');  
					that.busy('hide');
				}
			});
		}
		});
	}
	else
		jAlert("Anda harus mengisikan minimal satu option");
	return false;
}

$("#simpan").validate({
		submitHandler:function(form) {
		SubmittingForm();
		},
        rules: {
            pertanyaan: {
                required: true,
            },
},
        messages: {
            pertanyaan: {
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
<?php
$sqlopt="select * from tb_poll where id='".cegahInject($_GET['id'])."'";
$qryopt=mysql_query($sqlopt);
$rowopt=mysql_fetch_array($qryopt);
?>
<h3><?php echo $rowopt['question']; ?></h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewoption&id=<?php echo $_GET['id']; ?>'; return false;"></button>

</p>
</div>
<div class="clear"></div>
	

<fieldset class="formcss1">
        
        <p>
    	<label>
		Pilihan 1
        </label>
        <input class="text" type="text" name="opt1" id="opt1" /> 
		</p>
        
        <p>
    	<label>
		Pilihan 2
        </label>
        <input class="text" type="text" name="opt2" id="opt2" /> 
		</p>
        
        <p>
    	<label>
		Pilihan 3
        </label>
        <input class="text" type="text" name="opt3" id="opt3" /> 
		</p>
        
        <p>
    	<label>
		Pilihan 4
        </label>
        <input class="text" type="text" name="opt4" id="opt4" /> 
		</p>

        <p>
    	<label>
		Pilihan 5
        </label>
        <input class="text" type="text" name="opt5" id="opt5" /> 
		</p>
                
        <div class="clear"></div>
</fieldset>	
</form>
</div>
<div class="clear"></div>
