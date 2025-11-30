<style type="text/css">
        #zoom,#rot{
            width:360px;
            margin:auto;
            height:25px;
}
</style>

<script type="text/javascript" src="js/editor/fckeditor.js"></script>
<script type="text/javascript" >
function ganti_gambar(){
var namaimage = $('#image1').attr("value");
$('#frame1').html('<img src ="'+namaimage+'" id="thumb" style="border:10px solid #ccc" width="180" height="180">');	
}

$(document).ready(function() {
	
$("#zoom1").click( function (){
if ($("#zoom1").attr("value")==0){
$("#zoom1").val('1');
$("#zoom1").attr("checked","checked");
}else if ($("#zoom1").attr("value")==1){
$("#zoom1").val('0');
}
}
)

$('#sold').click(function(){
if($('#sold').attr('value')=='N'){
$('#sold').val('Y');
$('#sold').attr('checked','checked');
}else if($('#sold').attr('value')=='N'){
$('#sold').val('N');
}
});


// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var parent_id			= <?php if(empty($_GET["parent_id"]))echo("0"); else echo($_GET["parent_id"]); ?>;
	var nama	    		= $('#nama').attr('value');
	var keterangan    		= $('#keterangan').attr('value');
	var sold	    		= $('#sold').attr('value');
  	var images		   		= $("#image1").attr('value');  // 1. Upload File - Simpan nama File yang mau diupload ke Variabel imagelogo
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
			var that = $("#izy_submit").busy(); 
			$.ajax({
				type: "POST",
				url: "query/insertCatGallery.php", // 2. Ubah nama file script untuk tambah edit dan hapus
				data: "namaCat="+ encodeURIComponent(nama)+"&keterangan="+ encodeURIComponent(keterangan)+"&sold="+ encodeURIComponent(sold)+"& images="+encodeURIComponent(images)+ "&idParent=" + parent_id,
				success: function(r){
					//alert(r);
					//$('form#simpan').hide(function(){$('div.success').fadeIn();});
					if(r == "no")
						jAlert('Maaf, anda tidak bisa membuat kategori lebih dari 1 tingkat', 'Pesan');
					else
						jAlert('Data sudah berhasil disimpan', 'Pesan');
					//alert(r);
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
            images: {
                required: true,
            },
            nama: {
                required: true
            },
},
        messages: {
            images: {
                required: "Perlu diisi",
            },
            nama: {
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
<h3>Entry Data Kategori Gallery</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewgallery'; return false;"></button>
</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1">
<div class="grid_9">
		<p>
       	<label>Nama Kategori</label>
	    <input class="text" type="text" name="nama" id="nama" />
		</p>
        
		<p>
       	<label>Keterangan</label>
	    <textarea class="text" name="keterangan" id="keterangan" /></textarea>
		</p>
        

                
        <input type="checkbox" name="sold" id="sold" value="N" /><label>Sold Out</label>

</div>

<div class="grid_6">        
<table width="55%">
    <tr>
      <td><label> Gambar <span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
        <input type="hidden" class="text" name="image1" id="image1" size="50" value="" onchange="ganti_gambar();" />
        <script type="text/javascript" src="common/mcimage/js/mcimagemanager.js"></script>
      </label></td>
    </tr>
    <tr>
      <td><span id="frame1" > <img style="border:10px solid #ccc; margin:0px; padding:0px;" id="thumb" width="180" height="180" src="images/blank.jpg" /> </span></td>
    </tr>
  </table>
</div>
<div class="clear"></div>       

<div class="grid_16">
        <p style="display:none;">
    	<label>
       	Keterangan
        </label>
        <textarea name="keterangan" id="keterangan" cols="45" rows="5"></textarea>
		</p>
 </div>       
</fieldset>
</form>
</div>
<div class="clear"></div>
