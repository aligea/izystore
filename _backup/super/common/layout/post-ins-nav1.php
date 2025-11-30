<script type="text/javascript" >
$(document).ready(function() {
$('#linkPage').hide();
	  	
	
// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var category    	= $('#category').attr('value');
	var keterangan     	= $('#keterangan ').attr('value');
	var status	     	= $('#status').attr('value');
	var selpages	    = $('#selpages').attr('value');
	var path	     	= $('#path ').attr('value');
	var manual	     	= $('#manual').attr('value');
	var urut	     	= $('#urut').attr('value');
	var metodeLink		= $('input:radio[name=metodeLink]:checked').val();	

		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/insertTopnav.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "path="+path+"& category="+ category+"& selpages="+selpages+"&manual="+manual+"& keterangan="+keterangan+"& status="+status+"& urut="+urut+"& metodeLink="+metodeLink,
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan'+r, 'Pesan');
				$(':text, :password, :file', '#simpan').val('');  
				$("#keterangan").val("");
				that.busy('hide');
			}
		});
		});
	return false;
}
// Validate signup form
// 4. Sesuaikan Form input dengan Nama ID dan Name yang dibawah 
// 5. Form yang dibawah sudah disesuaikan input nya
// 6. Script untuk Insert, Update dan delete sudah diganti (*.php)

$("#simpan").validate({
		submitHandler:function(form) {
		SubmittingForm();
		},
        rules: {
            category: {
                required: true,
                rangelength: [2, 25]
            },
			keterangan: {
                required: true,
            },
			metodeLink: {
                required: true,
            },
			urut: {
                required: true,
            },
},
        messages: {
            category: {
               	required: "Perlu diisi",
                rangelength: "Panjang Nama Menu harus diisi dari 2 - 120 huruf"
            },
            keterangan: {
                required: "Perlu diisi",
            },
            metodeLink: {
                required: "Perlu dipilih",
            },
            urut: {
                required: "Perlu dipilih",
            },
			
		}
});
});



function finishAjax(id, response) {
  $('#wait_1').hide();
  $('#'+id).html(unescape(response));
  $('#'+id).fadeIn();
}


</script>



<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_13">
<h3>Entry Parent Menu</h3>
</div>

<div class="grid_3">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button><button class="izy_button" onclick="window.location='?mod=viewnav'; return false;"><img src="images/but_view.png" /></button>
</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1">
		<p>
    	<label>
       	Parent Menu
        </label>
    	<input name="category" type="text" class="text" id="category" size="40" /> 
        <input name="path" type="hidden" class="text" id="path" value="<?php echo $_GET['path']; ?>" />
		</p>

		<p>
    	<label>
       	Metode Link <br />
        </label>
        <label>
          <input name="metodeLink" type="radio" id="metodeLink_0" style="width:0px;" onclick="$('#manualLink').hide(); $('#linkPage').show();" value="manual" />
          Link Internal Page</label>
        <br />
        <label>
          <input name="metodeLink" type="radio" id="metodeLink_1" style="width:0px;"  onclick="$('#linkPage').hide(); $('#manualLink').show();" value="internal" checked="checked" />
          Manual Link</label>
        <br />
        </p>

        <p id="linkPage">
    	<label>
       	Link ke Halaman
        </label>
        <select name="selpages" id="selpages">
        <option>--Pilih Halaman--</option>
        <?php 
		$sqlstatus="select * from tb_pages order by id desc";
		$qrystatus=mysql_query($sqlstatus);
		while($rowstatus=mysql_fetch_array($qrystatus)){
		?>
        <option value="<?php echo $rowstatus['id']; ?>"><?php echo $rowstatus['title']; ?></option>
        <?php } ?>
        </select> 
		</p>

        <p id="manualLink">
    	<label>
       	Manual Link
        </label>
    	<input name="manual" type="text" class="text" id="manual" size="40" /> 
        </p>
        
        <p>
    	<label>
       	Urutan
        </label>
    	<input name="urut" type="text" class="text" id="urut" size="40" /> 
        </p>
        
		<p>
    	<label>
       	Keterangan
        </label>
        <textarea style="width:98%" name="keterangan"  rows="4" id="keterangan"></textarea>  
		</p>
        
        
</fieldset>
</form>
</div>
<div class="clear"></div>
