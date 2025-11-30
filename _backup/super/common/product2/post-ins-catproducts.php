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

<script type="text/javascript"> 
function kropgambar(){
	var hasil = $("#image1").attr("value");
	var cropzoom = $('#crop_container').cropzoom({
	width:400,
	height:300,
	bgColor: '#CCC',
	enableRotation:true,
	enableZoom:true,
	zoomSteps:1,
	rotationSteps:1,
	selector:{        
		centered:true,
		borderColor:'blue',
		borderColorHover:'yellow',
		startWithOverlay: false,
		hideOverlayOnDragAndResize: true
		},
	image:{
		source:hasil,  // Disini letak direktori Load image CropZoom  Modified By Andy Ong
		width:1024,
		height:768,
		minZoom:10,
		maxZoom:80,
		startZoom:40,
		snapToContainer:true
	}
	});
	
	$('#crop').click(function(){
		cropzoom.send('resize_and_crop.php','POST',{},function(rta){
		$('.result').find('img').remove();
		var img = $('<img/>').attr('src',rta);
		$('.result').find('.txt').hide().end().append(img);
		var namafile = $("div.result img").attr("src");  // Saat ditekan tombol Crop, menghasilkan Nama File , Modified By Andy Ong
	//				alert( namafile ); 
		//$("#image1").html("<input type='text' style='width:25%' name='image1' id='image1' size='50' value='"+namafile+"'  />");
		$("#image1").val(namafile);
		});
	});
			

	
	$('#restore').click(function(){
	$('.result').find('img').remove();
	$('.result').find('.txt').show()
	cropzoom.restore();
	});		


}
</script>
<script type="text/javascript" >
function cek(){
var category = $('#category').attr('value');
var parent   = $('#path').attr('value');
		$.ajax({
			type: "POST",
			url: "query/cekCategory.php", // 2. Ubah nama file script untuk tambah edit dan hapus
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
$("#postcrop").hide();
$("#tutupcrop").hide();


$("#tombolhapus").hide();
$('#tombolhapus').click(function(){
      $.get("query/hapuscatproducts.php", {
		func: "fileToUpload",
		namafile: $('#image1').val(),
      }, function(response){
		$("#image1").val("");
		$("#tombolhapus").hide();
		$("#hasil").hide();
		$("#fileToUpload").show();
        //setTimeout("finishAjax('result_1', '"+escape(response)+"')", 400);
      });
	  
	});	

	
	
// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var category    	= $('#category').attr('value');
	var keterangan     	= $('#keterangan ').attr('value');
	//var namafile     	= $('#image1').val();
	var status	     	= $('#status').attr('value');
	var path	     	= $('#path').attr('value');

		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/insertCatproduct.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			dataType: 'json',
			data: "path="+path+"& category="+encodeURIComponent(category)+"& keterangan="+encodeURIComponent(keterangan)+"& status="+status,
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
					if(r.status == "no"){
						jAlert('Maaf, anda tidak bisa membuat kategori lebih dari 1 tingkat', 'Pesan');
					}else{
						jAlert('Data sudah berhasil disimpan', 'Pesan');
					}
					
					if(r.sama == "sama"){
						jAlert('Nama category tidak boleh sama');
					}
				//jAlert('Data sudah berhasil disimpan', 'Pesan');
				$(':text, :password, :file', '#simpan').val('');  
				$("#keterangan").val("");
				$("#fileToUpload").show();
				$("#hasil").hide();
				$("#tombolhapus").hide();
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



<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Entry Category Products</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewcatproducts'; return false;"></button>
</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1">
		<p>
    	<label>
       	Kategori Produk <span id="sama" style="color:#FF0000"></span>
        </label>
    	<input name="category" type="text" class="text" id="category" size="40" onchange="cek();"/> 
        <input name="path" type="hidden" class="text" id="path" value="<?php if($_GET["path"]==""){echo "0";} else {echo($_GET["path"]);} ?>" />
		</p>
        
        
		<p>
    	<label>
       	Keterangan
        </label>
        <textarea style="width:98%" name="keterangan"  rows="4" id="keterangan"></textarea>  
		</p>
        
        <p>
    	<label>
       	Status
        </label><br />
        <select name="status" id="status" class="status">
        <option value="Y" selected="selected">Y</option>
        <option value="N">N</option>
        </select> 
		 
</fieldset>
</form>
</div>
<div class="clear"></div>
