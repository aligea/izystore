<?php
session_start();
require("../../koneksi/koneksi.php");

$sqlnav="SELECT * FROM tb_menu_top WHERE id='".$_GET['id']."'";
$qrynav=mysql_query($sqlnav);
$rownav=mysql_fetch_assoc($qrynav);
?>
<script type="text/javascript" >
function loadpages(){
var halaman = $("#selpages").attr("value");	
$("#showproc").load("common/load-upd-pages.php?page="+halaman);
}

$(document).ready(function() {

<?php 
if($rownav['url']==""){
?>
$("#manualLink").hide();
<?php
}else{
?>
$("#linkPage").hide();
<?php
}
?>

// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var id 				= <?php echo $_GET['id']; ?>;
	var path			= <?php echo $_GET['path']; ?>;
	var category    	= $('#category').attr('value');
	var status	     	= $('#status').attr('value');
	var selpages	    = $('#selpages').attr('value');
	var path	     	= $('#path ').attr('value');
	var manual	     	= $('#manual').attr('value');
	var metodeLink		= $('input:radio[name=metodeLink]:checked').val();	
	var idnav	     	= $('#idnav').attr('value');

		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateTopnav.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "path="+path+"& category="+encodeURIComponent(category)+"& selpages="+encodeURIComponent(selpages)+"&manual="+encodeURIComponent(manual)+"& status="+encodeURIComponent(status)+"& metodeLink="+encodeURIComponent(metodeLink)+"& idnav="+encodeURIComponent(idnav),
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan', 'Pesan');
				that.busy('hide');
				//alert(id);
				//alert($(".namatop"+id).html());
				$(".namatop"+id).text(category);		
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
			metodeLink: {
                required: true,
            },
},
        messages: {
            category: {
               	required: "Perlu diisi",
                rangelength: "Panjang Nama Menu harus diisi dari 2 - 120 huruf"
            },
            metodeLink: {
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

<div class="dashboardform">
<form id="simpan" name="simpan" method="post" action="#">
<fieldset>
<div class="grid_8">
		<p>
    	<label>
       	Nama Menu
        </label>
     	<input name="idnav" type="hidden" id="idnav" value="<?php echo $_GET['id']; ?>" /> 
        <input name="category" type="text" class="text" id="category" value="<?php echo $rownav['name']; ?>" size="40" maxlength="14" /> 
        <input name="path" type="hidden" class="text" id="path" value="<?php echo $_GET['path']; ?>" />
		</p>

		<p>
    	<label>
       	Metode Link <br />
        </label>
          <input name="metodeLink" type="radio" id="metodeLink_0" style="width:0px;" onclick="$('#manualLink').hide(); $('#linkPage').show();" value="internal" <?php if($rownav['url'] == "" ){ ?>checked="checked" <?php } ?>/>
          Module Page</label>
          <input name="metodeLink" type="radio" id="metodeLink_1" style="width:0px;"  onclick="$('#linkPage').hide(); $('#manualLink').show(); " value="manual" <?php if($rownav['url']!=""){ ?>checked="checked" <?php } ?> />
          Module Link
        <br />
        </p>
</div>

<div class="grid_8">
        <p id="linkPage">
    	<label>
       	Halaman
        </label>
        <select name="selpages" id="selpages" style="width:200px;">
        <?php 
		$sqlstatus="select * from tb_pages order by id desc";
		$qrystatus=mysql_query($sqlstatus);
		while($rowstatus=mysql_fetch_array($qrystatus)){
		?>
        <option value="<?php echo $rowstatus['page']; ?>" <?php if($rownav['page']==$rowstatus['page']){ ?>selected="selected"<?php } ?>><?php echo $rowstatus['title']; ?></option>
        <?php } ?>
        </select> 
		<a href="?mod=viewpage" target="_blank" class="south" title="Lihat isi halaman"><img src="images/select.png" width="25" height="25" style="position:relative; top:7px;" /></a></p>

        <p id="manualLink">
    	<label>
       	Manual Link
        </label>
    	<input name="manual" type="text" class="text" id="manual" size="40" value="<?php echo $rownav['url']; ?>" /> 
        </p>
        
        <p>
    	<label>
       	Urutan
        </label>
    	<input name="urut" type="text" class="text" id="urut" size="40" disabled="disabled" value="<?php echo $rownav['urut']; ?>"  /> 
        </p>
</div>        

<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<!-- <button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewnav'; return false;"></button> -->
<button class="izy_delete south" title="Cancel" onclick="canceltop(<?php echo $_GET['id']; ?>)"></button>
        
</fieldset>
</form>
</div>
<div class="clear"></div>
