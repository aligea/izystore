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
	var pertanyaan    	= $('#pertanyaan').attr('value');
	var opt1			= $('#opt1').val();
	var opt2			= $('#opt2').val();
	var opt3			= $('#opt3').val();
	var opt4			= $('#opt4').val();
	var opt5			= $('#opt5').val();
	
	var warna1			= $('#warna1').val();
	var warna2			= $('#warna2').val();
	var warna3			= $('#warna3').val();
	var warna4			= $('#warna4').val();
	var warna5			= $('#warna5').val();
	
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
			var that = $("#izy_submit").busy(); 
			$.ajax({
				type: "POST",
				url: "query/insertpoll.php", // 3. Thapa 3
				data: "pertanyaan="+ encodeURIComponent(pertanyaan) + 
						"&opt1=" + opt1 +
						"&opt2=" + opt2 +
						"&opt3=" + opt3 +
						"&opt4=" + opt4 +
						"&opt5=" + opt5 +
						"&warna1=" + warna1 +
						"&warna2=" + warna2 +
						"&warna3=" + warna3 +
						"&warna4=" + warna4 +
						"&warna5=" + warna5, // Tahap 4
				success: function(){
					jAlert('Data sudah berhasil disimpan', 'Pesan');
					$(':text, :password, :file, #simpan').val('');  
					that.busy('hide');
				}
			});
		}
		});
	return false;
}

$("#frmpoll").validate({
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
<form id="frmpoll" name="frmpoll" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Insert Polling</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewpoll'; return false;"></button>

</p>
</div>
<div class="clear"></div>
	

<fieldset class="formcss1">
        
        <p>
    	<label>
		Questions / Pertanyaan
        </label>
        <input class="text" type="text" name="pertanyaan" id="pertanyaan" /> 
		</p>
        
        <p>
    	<label>
		Pilihan 1
        </label>
        <input class="text" type="text" name="opt1" id="opt1" /> 
        <select name="warna1" id="warna1">
    	<?php
			$arrWarna = array("red", "green", "blue", "gray", "yellow");
			for($i=0; $i<count($arrWarna); $i++){
				if($baris['warna'] == $arrWarna[$i])
					echo("<option selected='selected'>" . $arrWarna[$i] . "</option>");
				else
					echo("<option>" . $arrWarna[$i] . "</option>");
			}
		?>
    </select>
		</p>
        
        <p>
    	<label>
		Pilihan 2
        </label>
        <input class="text" type="text" name="opt2" id="opt2" /> 
        <select name="warna2" id="warna2">
    	<?php
			$arrWarna = array("red", "green", "blue", "gray", "yellow");
			for($i=0; $i<count($arrWarna); $i++){
				if($baris['warna'] == $arrWarna[$i])
					echo("<option selected='selected'>" . $arrWarna[$i] . "</option>");
				else
					echo("<option>" . $arrWarna[$i] . "</option>");
			}
		?>
    </select>
		</p>
        
        <p>
    	<label>
		Pilihan 3
        </label>
        <input class="text" type="text" name="opt3" id="opt3" /> 
        <select name="warna3" id="warna3">
    	<?php
			$arrWarna = array("red", "green", "blue", "gray", "yellow");
			for($i=0; $i<count($arrWarna); $i++){
				if($baris['warna'] == $arrWarna[$i])
					echo("<option selected='selected'>" . $arrWarna[$i] . "</option>");
				else
					echo("<option>" . $arrWarna[$i] . "</option>");
			}
		?>
    </select>
		</p>
        
        <p>
    	<label>
		Pilihan 4
        </label>
        <input class="text" type="text" name="opt4" id="opt4" /> 
        <select name="warna4" id="warna4">
    	<?php
			$arrWarna = array("red", "green", "blue", "gray", "yellow");
			for($i=0; $i<count($arrWarna); $i++){
				if($baris['warna'] == $arrWarna[$i])
					echo("<option selected='selected'>" . $arrWarna[$i] . "</option>");
				else
					echo("<option>" . $arrWarna[$i] . "</option>");
			}
		?>
    </select>
		</p>

        <p>
    	<label>
		Pilihan 5
        </label>
        <input class="text" type="text" name="opt5" id="opt5" /> 
        <select name="warna5" id="warna5">
    	<?php
			$arrWarna = array("red", "green", "blue", "gray", "yellow");
			for($i=0; $i<count($arrWarna); $i++){
				if($baris['warna'] == $arrWarna[$i])
					echo("<option selected='selected'>" . $arrWarna[$i] . "</option>");
				else
					echo("<option>" . $arrWarna[$i] . "</option>");
			}
		?>
    </select>
		</p>
        
</fieldset>	
</form>
</div>
<div class="clear"></div>
