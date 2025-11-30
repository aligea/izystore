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
	var hasil = $("#image2").attr("value");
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
		$('.result2').find('img').remove();
		var img = $('<img/>').attr('src',rta);
		$('.result2').find('.txt').hide().end().append(img);
		var namafile = $("div.result2 img").attr("src");  // Saat ditekan tombol Crop, menghasilkan Nama File , Modified By Andy Ong
	//				alert( namafile ); 
		//$("#image1").html("<input type='text' style='width:25%' name='image1' id='image1' size='50' value='"+namafile+"'  />");
		$("#image2").val(namafile);
		});
	});
			

	
	$('#restore').click(function(){
	$('.result2').find('img').remove();
	$('.result2').find('.txt').show()
	cropzoom.restore();
	});		


}
</script>
<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_ym WHERE id ='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);

?>
<script type="text/javascript" >
$(document).ready(function() {
<?php
if($row['gambar_off']==""){
?>
$("#fileToUpload").show();
$("#tombolhapus").hide();
<?php
}else{
?>
$("#fileToUpload").hide();
$("#tombolhapus").show();
<?php
}
?> // Tahap 1

<?php
if($row['gambar_on']==""){
?>
$("#fileToUpload2").show();
$("#tombolhapus2").hide();
<?php
}else{
?>
$("#fileToUpload2").hide();
$("#tombolhapus2").show();
<?php
}
?> // Tahap 1


$('#tombolhapus').click(function(){
      $.get("query/hapusfile.php", {
		func: "fileToUpload",
		namafile: $('#namafile').val(),
		mod: "setting",
      }, function(response){
		$("#namafile").val("");
		$("#tombolhapus").hide();
		$("#hasil").hide();
		$("#fileToUpload").show();
      });
	  
	});	 // Tahap 2 sisipkan baris javascript ini

$('#tombolhapus2').click(function(){
      $.get("query/hapusfile.php", {
		func: "fileToUpload2",
		namafile: $('#namafile2').val(),
		mod: "setting",
      }, function(response){
		$("#namafile2").val("");
		$("#tombolhapus2").hide();
		$("#hasil2").hide();
		$("#fileToUpload2").show();
        //setTimeout("finishAjax('result_1', '"+escape(response)+"')", 400);
      });
	  
	});	 // Tahap 2 sisipkan baris javascript ini

// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var id		   	 		= <?php echo $_GET['id'];?>;
	var nama	    		= $('#nama').attr('value');
	var ymid	    		= $('#ymid').attr('value');
	var jabatan    			= $('#jabatan').attr('value');
	var namafile    		= $('#image1').attr('value');
	var namafile2    		= $('#image2').attr('value');


		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
			$("#savingscreen").fadeIn("normal");
			var that = $("#izy_submit").busy(); 
			$.ajax({
				type: "POST",
				url: "query/updateYm.php", // 2. Ubah nama file script untuk tambah edit dan hapus
				data: "id="+ id+"& nama="+encodeURIComponent(nama)+"& ymid="+encodeURIComponent(ymid)+"& jabatan="+encodeURIComponent(jabatan)+"& namafile="+encodeURIComponent(namafile)+"& namafile2="+encodeURIComponent(namafile2),
				success: function(r){
					//$('form#simpan').hide(function(){$('div.success').fadeIn();});
					//$("#savingscreen").fadeOut("normal", function(){;
					//});
					jAlert('Data sudah berhasil disimpan', 'Pesan')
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
            nama: {
                required: true,
                rangelength: [2, 120]
            },
            ymid: {
                required: true,
                rangelength: [2, 120]
            },
            jabatan: {
                required: true,
                rangelength: [2, 20]
            },
},
        messages: {
            nama: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            ymid: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            jabatan: {
                required: "Perlu diisi",
                rangelength: "Perlu diisi"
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
<script type="text/javascript">  // Tahap 5 Sisipkan seluruh javascript ini
	function ajaxFileUpload()
	{
		
		$("#loading")
		.ajaxStart(function(){
			$(this).show();
		})
		.ajaxComplete(function(){
			$(this).hide();
		});

		$.ajaxFileUpload
		(
			{
				url:'query/uploadFile.php?mod=setting',  // Tahap 6, Ubah isi nilai mod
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
						}else
						{
							if(data.msg=="image/jpeg" || data.msg=="image/jpg" || data.msg=="image/gif" || data.msg=="image/png"){
							var hasil = document.getElementById("hasil").innerHTML = data.namafile;
							$("#fileToUpload").hide();	
							$("#hasil").show();	
							$("#tombolhapus").show();
							$("#namafile").val(hasil);
							}else{
							alert("bukan gambar");
							}
						}
					}
				},
				error: function (data, status, e)
				{
					alert(e);
				}
			}
		)
		
		return false;

	}

</script>	


<script type="text/javascript">  // Tahap 5 Sisipkan seluruh javascript ini
	function ajaxFileUpload2() // --- Step A
	{
		$("#loading")
		.ajaxStart(function(){
			$(this).show();
		})
		.ajaxComplete(function(){
			$(this).hide();
		});

		$.ajaxFileUpload  // --- Step B
		(
			{
				url:'query/uploadFile2.php?mod=favico',  // Tahap 6, Ubah isi nilai mod   --- Step C
				secureuri:false,
				fileElementId:'fileToUpload2', // --- Step D
				dataType: 'json',
				success: function (data, status)
				{
					if(typeof(data.error) != 'undefined')
					{
						if(data.error != '')
						{
							alert(data.error);
						}else
						{
							if(data.msg=="image/jpeg" || data.msg=="image/jpg" || data.msg=="image/gif" || data.msg=="image/png"){
							var hasil = document.getElementById("hasil2").innerHTML = data.namafile; // --- Step E
							$("#fileToUpload2").hide();	// --- Step F
							$("#hasil2").show();	 // --- Step G
							$("#tombolhapus2").show(); // --- Step I
							$("#namafile2").val(hasil); // --- Step J
							}else{
							alert("bukan gambar");
							}
						}
					}
				},
				error: function (data, status, e)
				{
					alert(e);
				}
			}
		)
		
		return false;

	}

</script>	

<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Update YM</h3>
</div>

<div class="grid_2" align="right">
<p>
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewym'; return false;"></button>

</p>
</div>
<div class="clear"></div>
	
<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_ym WHERE id ='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);

?>

<fieldset class="formcss1">
		<p>
    	<label>
       	Nama<br />
        </label>
        <input name="nama" type="text" class="text" id="nama" value="<?php echo $row['nama']; ?>" /> 
		</p>
        
        <p>
    	<label>
       	YM ID
        </label>
        <input name="ymid" type="text" class="text" id="ymid" value="<?php echo $row['ymid']; ?>" /> 
		</p>
        
        <p>
    	<label>
       	Jabatan
        </label>
        <input name="jabatan" type="text" class="text" id="jabatan" value="<?php echo $row['jabatan']; ?>" /> 
		</p>
        

       <p id="v1" style="display:none;">
    	<label id="coba1">
       	Image Offline
        </label><br />
        
		<input type="text" class="browse_crop" name="image1" id="image1" size="50" value="<?php echo $row['gambar_off'];?>"/>
        <button class="izy_browse south" title="Browse Image / Telusuri Gambar" name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;"></button>



        <script type="text/javascript" src="include/mcimage/js/mcimagemanager.js"></script>   
        </p>
        
		
        
       <p id="v1" style="display:none;">
    	<label id="coba1">
       	Image Offline
        </label><br />
        
		<input type="text" class="browse_crop" name="image2" id="image2" size="50" value="<?php echo $row['gambar_on'];?>"/>
        <button class="izy_browse south" title="Browse Image / Telusuri Gambar" name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image2','','',{relative_urls : true}); return false;"></button>



        <script type="text/javascript" src="include/mcimage/js/mcimagemanager.js"></script>   
        </p>
        

</fieldset>
</form>
</div>
<div class="clear"></div>
