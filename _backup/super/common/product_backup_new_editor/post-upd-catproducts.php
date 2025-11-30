<script type="text/javascript" src="common/crop/plugin/script.js"></script>
<link href="common/crop/plugin/jquery-ui-1.css" rel="Stylesheet" type="text/css"> 
<link href="common/crop/plugin/jquery.css" rel="Stylesheet" type="text/css"> 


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
$("#entry_file").hide();
$("#proses").hide();
$('#tombolhapus').click(function(){
	var folder = $('#folder').attr('value');
      $.get("query/hapusProducts.php?folder="+folder, {
		func: "fileToUpload",
		namafile: $('#file_gambar').attr('value'),
      }, function(response){
		$("#entry_file").show();
		$("#image1").val("");
		$("#file_gambar").val("");
		$("#tombolhapus").hide();
		$("#hasil").hide();
		$('#frame1').html('<img src ="images/blank.jpg" id="thumb"  width="180" height="180">');	
      //setTimeout("finishAjax('result_1', '"+escape(response)+"')", 400);
      });
	  
	});	

	
	
// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var idcat 		   	= $('#idcat').attr('value');
	var category    	= $('#category').attr('value');
	var keterangan     	= $('#keterangan ').attr('value');
	var namafile     	= $('#image1').val();
	var status	     	= $('#status').attr('value');
	var path	     	= $('#path ').attr('value');

		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){		// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			dataType:"html",
			url: "query/updateCatproducts.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "id="+idcat+"& path="+path+"& category="+encodeURIComponent(category)+"& namafile="+encodeURIComponent(namafile)+"& keterangan="+encodeURIComponent(keterangan)+"& status="+encodeURIComponent(status),
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				if(r=="sama"){
					jAlert('Nama category tidak boleh sama');
					$('#category').val('');
				}
				jAlert('Data sudah berhasil disimpan', 'Pesan');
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

<script type="text/javascript">
	function ajaxFileUpload()
	{
	$('#entry_file').hide();
	$('#proses').show();
	var folder = $('#folder').attr('value');
		//$('#fileToUpload').html('<img src="images/loader4.gif" alt="Processing" />');
		$.ajaxFileUpload
		(
			{
				url:'query/uploadProducts.php?folder='+folder,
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
							$("#file_gambar").val(file);
							$('#frame1').html('<img src ="'+hasil+'" id="thumb" width="180" height="180" >');	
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
function ganti_gambar(){
	var namafile = $("#image1").attr("value");
	$("#ori").val(namafile);
	$("#frame1").html("<img src='"+namafile+"' width='180' height='180' />");
}

</script>
<?php
  $sqlcat="SELECT * FROM tb_catproducts WHERE id='".$_GET['id']."'";
  $qrycat=mysql_query($sqlcat);
  $namacat=mysql_fetch_assoc($qrycat);
?>
<?php 
$sql1= "select * from tb_catproducts where id='".cegahInject($_GET['id'])."'";
$qry1= mysql_query($sql1);
$row1=mysql_fetch_array($qry1);
if($row1['parent_id']>0){
$sql2 = "select * from tb_catproducts where id='".$row1['parent_id']."'";
$qry2=mysql_query($sql2);
$row2 = mysql_fetch_array($qry2);
$folder = $row2['folder']."/".$row1['folder'];
}else{
$folder = $row1['folder'];
}
?>
<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Update Kategori Produk</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewcatproducts'; return false;"></button>
</p>
</div>
<div class="clear"></div>

<fieldset class="formcss1">
<div class="grid_10">
<input type="hidden" id="folder" name="folder" value="<?php echo $folder."/";?>" />

        <p>
    	<label>
       	Kategori Produk
        </label>
    	<input name="idcat" type="hidden" id="idcat" value="<?php echo $_GET['id']; ?>" /> 
    	<input name="category" type="text" class="text" id="category" size="40" value="<?php echo $namacat['name']; ?>" onchange="cek();"/> 
        <?php if(!isset($_GET['path'])){ $path=0; }else{ $path=$_GET['path']; } ?>
        <input name="path" type="hidden" class="text" id="path" value="<?php echo $_GET['path']; ?>" />
		</p>
        
        <p>
        <label>
        Status
        </label><br />
        <select name="status" id="status" class="status">
        <option value="Y" <?php if($namacat['status']=="Y"){ ?> selected="selected"<?php } ?>>Y</option>
        <option value="N" <?php if($namacat['status']=="N"){ ?> selected="selected"<?php } ?>>N</option>
        </select> 
        </p>
        
        <p>
    	<label>
       	Keterangan
        </label>
        <textarea name="keterangan"  style="width:98%" rows="4" id="keterangan"><?php echo stripslashes($namacat['description']); ?></textarea>  
		</p>
                
</div>

<div class="grid_4">
<?php
$sumber	= explode("/",$namacat['images']);
$jumlah = count($sumber);
$i = 0;
for($i=0;$i<=($jumlah-1);$i++){
	if($i==$jumlah-1){
	$judul_images = $sumber[$i];	
	}	
}
?>

<label> Gambar <span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
        <input type="hidden" class="text" name="image1" id="image1" size="50" value="<?php echo $namacat['images'];?>" onchange="ganti_gambar();" />
        <script type="text/javascript" src="common/mcimage/js/mcimagemanager.js"></script>
      </label>
            	<span class="label-lapis2"></span>        </label><br />
		<input type="hidden" name="file_gambar" id="file_gambar" value="<?php echo $judul_images;?>" />
        <span id="hasil" style="vertical-align:text-top"><?php echo $judul_images;?> </span>
		<span id="entry_file"><input type="file" name="fileToUpload" class="cssfile" id="fileToUpload" size="25" onChange="return ajaxFileUpload();" /></span><span id="proses"><img src="images/loader4.gif" alt="Processing" /></span>
        <img style="cursor:pointer; margin-right:20px; margin-bottom:-5px; margin-left:10px;" src="images/but_del.gif" id="tombolhapus" name="tombolhapus" />
    <div class="success" style="display: none;"></div>


  <table width="55%" align="right" class="m-top20">
    <tr>
      <td></td>
    </tr>
    <tr>
      <td><div id="imgbox"><span id="frame1" > <img  id="thumb" width="180" height="180" src="<?php if($namacat['images']==''){ echo 'images/blank.jpg';}else if ($namacat['images']!=''){echo $namacat['images'];}?>" /> </span></div></td>
    </tr>
  </table>
</div>                
        
        <div class="clear"></div>

</fieldset>

</form>
</div>
