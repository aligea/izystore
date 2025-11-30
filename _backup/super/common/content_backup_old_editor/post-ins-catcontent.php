<script type="text/javascript" src="common/crop/plugin/script.js"></script>
<link href="common/crop/plugin/jquery-ui-1.css" rel="Stylesheet" type="text/css"> 
<link href="common/crop/plugin/jquery.css" rel="Stylesheet" type="text/css"> 
<!-- 
<script type="text/javascript" src="common/crop/plugin/jquery-1.js"></script> 
-->
<script type="text/javascript" >
function ganti_gambar(){
var namaimage = $('#image1').attr("value");
$('#frame1').html('<img src ="'+namaimage+'" id="thumb" style="border:10px solid #ccc">');	
}

function cek(){
var category = $('#category').attr('value');
var parent   = $('#path').attr('value');

		$.ajax({
			type: "POST",
			url: "query/cekCategoryContent.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "cat="+category+"&parent="+parent,
			success: function(r){
				/*if(r == "sama"){
					$('#sama').text('Nama category tidak boleh sama');
					$('#category').val('');
				}*/
				
				if(r=="sama"){
				 jAlert('Nama Category tidak boleh sama');
				 $('#category').val('');
				}
			}
		});


}
$(document).ready(function() {	
$("#tombolhapus").hide();
$("#proses").hide();
$('#tombolhapus').click(function(){
	var cat = $('#folder').attr('value');
      $.get("query/hapusContent.php?folder="+cat, {
		func: "fileToUpload",
		namafile: $('#file').attr('value'),
      }, function(response){
		$("#entry_file").show();
		$("#image1").val("");
		$("#file").val("");
		$("#tombolhapus").hide();
		$("#hasil").hide();
		$('#frame1').html('<img src ="images/blank.jpg" id="thumb"  width="180" height="180">');	
      //setTimeout("finishAjax('result_1', '"+escape(response)+"')", 400);
      });
	  
	});	


// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var category    	= $('#category').attr('value');
	var keterangan     	= $('#keterangan ').attr('value');
	var namafile     	= $('#image1').val();
	var status	     	= $('#status').attr('value');
	var path	     	= $('#path ').attr('value');

		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
			var that = $("#izy_submit").busy(); 
			$.ajax({
				type: "POST",
				dataType : "json",
				url: "query/insertCatcontent.php", // 2. Ubah nama file script untuk tambah edit dan hapus
				data: "path="+path+"& category="+ encodeURIComponent(category)+"& namafile="+encodeURIComponent(namafile)+"& keterangan="+encodeURIComponent(keterangan)+"& status="+status,
				success: function(r){
				
				if(r.sama == "sama"){
					jAlert('Nama category tidak boleh sama');
				}
					//$('form#simpan').hide(function(){$('div.success').fadeIn();});
					jAlert('Data sudah berhasil disimpan', 'Pesan');
					$("#frame1").html('<img id="thumb" src= "images/blank.jpg" /> ');
					$(':text, :password, :file', '#simpan').val('');  
					$("#keterangan").val('');
					that.busy('hide');
	
				}
			});
		}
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
},
        messages: {
            category: {
               	required: "Perlu diisi",
                rangelength: "Panjang Nama Menu harus diisi dari 2 - 120 huruf"
            },
            keterangan: {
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
</script>
<?php 
$sql1= "select * from tb_catcontent where id='".cegahInject($_GET['path'])."'";
$qry1= mysql_query($sql1);
$row1=mysql_fetch_array($qry1);
if($row1['parent_id']>0){
$sql2 = "select * from tb_catcontent where id='".$row1['parent_id']."'";
$qry2=mysql_query($sql2);
$row2 = mysql_fetch_array($qry2);
$folder = $row2['folder']."/".$row1['folder'];
}else{
$folder = $row1['folder'];
}
?>
<script type="text/javascript">
	function ajaxFileUpload()
	{
	var folder = $('#folder').attr('folder');
	$('#entry_file').hide();
	$('#proses').show();
		//$('#fileToUpload').html('<img src="images/loader4.gif" alt="Processing" />');
		$.ajaxFileUpload
		(
			{
				url:'query/uploadContent.php?folder='+folder,
				secureuri:false,
				fileElementId:'fileToUpload',
				dataType: 'json',
				success: function (data, status)
				{
					if(typeof(data.error) != 'undefined')
					{
						if(data.error != '')
						{
							alert(data.error);
							$('#proses').hide();
							$('#entry_file').show();
						}else
						{
							if(data.msg=="image/jpeg" || data.msg=="image/jpg" || data.msg=="image/gif" || data.msg=="image/png"){
							var hasil = document.getElementById("hasil").innerHTML = data.namafile;
							var file = document.getElementById("hasil").innerHTML = data.file;
							$("#entry_file").hide();
							$('#proses').hide();	
							$("#hasil").show();	
							$("#tombolhapus").show();
							$("#image1").val(hasil);
							$("#file").val(file);
							$('#frame1').html('<img src ="'+hasil+'" id="thumb" width="180">');	
							}else{
							alert("bukan gambar");
							$('#proses').hide();
							$('#entry_file').show();
							}
						}
					}
				},
				error: function (data, status, e)
				{
					alert(e);
					$('#proses').hide();
					$('#entry_file').show();
				}
			}
		)
		
		return false;

	}

</script>

<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14">
<h3 class="m-left10">Entry Kategori Content</h3>
</div>

<div class="grid_2">
<p align="right" class="m-right10">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewcatcontent'; return false;"></button>
</p>
</div>
<div class="clear"></div>
<fieldset class="formcss1">
<div class="grid_12">
		<p>
    	<label>
       	Kategori Content
        </label>
    	<input name="category" type="text" class="text" id="category" size="40" onchange="cek();" /> 
        <input name="path" type="hidden" class="text" id="path" value="<?php echo $_GET['path']; ?>" />
		</p>
        
        <p>
    	<label>
       	Keterangan
        </label>
        <textarea style="width:98%" name="keterangan" cols="50" rows="4" id="keterangan"></textarea>  
		</p>
        
        <p>
    	<label>
       	Status
        </label><br />
        <select name="status" id="status">
        <option value="Y" selected="selected">Y</option>
        <option value="N">N</option>
        </select> 
		</p>
                <input type="hidden" class="text" name="image1" id="image1" size="50" value="" onchange="ganti_gambar();" />

</div>



        
        
        <div class="clear"></div>        
        

</fieldset>
</form>
</div>
<div class="clear"></div>
