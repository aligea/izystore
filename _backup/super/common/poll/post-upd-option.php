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
	var option    	= $('#option').attr('value');
	var id		    	= <?php echo $_GET['id']; ?>;
	
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){		
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateOption.php", // 3. Thapa 3
			data: "option="+ encodeURIComponent(option)+"&id="+encodeURIComponent(id), // Tahap 4
			success: function(r){
				jAlert('Data sudah berhasil disimpan', 'Pesan');
				that.busy('hide');
			}
		});
		}
		});
	return false;
}

$("#simpan").validate({
		submitHandler:function(form) {
		SubmittingForm();
		},
        rules: {
            option: {
                required: true,
            },
},
        messages: {
            option: {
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
<h3>Update Polling</h3>
</div>
<?php
$sqlpoll="select * from tb_option where id='".cegahInject($_GET['id'])."'";
$qrypoll=mysql_query($sqlpoll);
$rowpoll=mysql_fetch_array($qrypoll);
?>
<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewoption&id=<?php echo $_GET['pid'];?>'; return false;"></button>

</p>
</div>
<div class="clear"></div>
	

<fieldset class="formcss1">
        
        <p>
    	<label>
		Pilihan
        </label>
        <input class="text" type="text" name="option" id="option" value="<?php echo $rowpoll['pilihan']; ?>" /> 
		</p>
        
        <div class="clear"></div>
</fieldset>	
</form>
</div>
<div class="clear"></div>
