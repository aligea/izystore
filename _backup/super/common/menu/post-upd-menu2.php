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

<!-- 
1. Tambahkan script diatas
2. hapus Javascript Function untuk semua 
3. Hapus Upload File html
4. Upload script php di baris Upload file
-->
<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_menu WHERE id='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);
?>

<script type="text/javascript" >
$(document).ready(function() {
$("#postcrop").hide();
$("#tutupcrop").hide();

<?php
if($row['namafile']==""){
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

$('#tombolhapus').click(function(){
      $.get("query/hapusfile.php", {
		func: "fileToUpload",
		namafile: $('#image1').val(),
      }, function(response){
		$("#image1").val("");
		$("#tombolhapus").hide();
		$("#hasil").hide();
		$("#fileToUpload").show();
        //setTimeout("finishAjax('result_1', '"+escape(response)+"')", 400);
      });
	  
	});	 // Tahap 2	


// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var id		 		= <?php echo $_GET['id'];?>;
	var groupmenu    	= $('#groupmenu').attr('value');
	var setting	    	= $('#dashboard').attr('value');
	var namamenu    	= $('#namamenu').attr('value');
	var namamodule     	= $('#namamodule ').attr('value');
	var linkmenu     	= $('#linkmenu ').attr('value');
	var urut	     	= $('#urut ').attr('value');
	var status    		= $('#status').attr('value');
	var keterangan 		= $('#keterangan').attr('value');
	var namafile     	= $('#image1').attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateMenu.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "id="+ id +"&namamenu="+encodeURIComponent(namamenu)+"&setting="+encodeURIComponent(setting)+"&groupmenu="+encodeURIComponent(groupmenu)+"& linkmenu="+encodeURIComponent(linkmenu)+"& urut="+encodeURIComponent(urut)+"& status="+encodeURIComponent(status)+"& namamodule="+encodeURIComponent(namamodule)+"& keterangan="+encodeURIComponent(keterangan)+"& namafile="+encodeURIComponent(namafile),
			success: function(){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan', 'Pesan');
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
            groupmenu: {
                required: true,
            },
            namamenu: {
                required: true,
            },
			linkmenu: {
                required: true,
            },
			urut: {
                required: true,
            },
			namamodule: {
                required: true,
            },
            status: {
                required: true,
            },
},
        messages: {
            groupmenu: {
               	required: "Perlu dipilih",
            },
            namamenu: {
               	required: "Perlu diisi",
            },
            linkmenu: {
                required: "Perlu diisi",
            },
            urut: {
                required: "Perlu diisi",
            },
            namamodule: {
                required: "Perlu diisi",
            },
			status: {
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
<script type="text/javascript" src="js/upload/ajaxfileupload.js"></script>
<script type="text/javascript">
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
				url:'query/uploadFile.php',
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

<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Update Data Menu</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewmenu&gid=<?php echo cegahInject($_GET['gid']); ?>'; return false;"></button>
</p>
</div>
<div class="clear"></div>
<fieldset class="formcss1">
		<p>
    	<label>
		Group menu
        </label>
        <select name="groupmenu" id="groupmenu">
            <option value="">Pilih Group menu</option>
        	<?php 
			$sqlgroup="SELECT * FROM tb_gmenu";
			$qrygroup=mysql_query($sqlgroup);
			while($rowgroup=mysql_fetch_array($qrygroup)){
        	?>
			<option value="<?php echo $rowgroup['id']; ?>" <?php if($rowgroup['id']==$row['idgroup']){ ?> selected="selected" <?php }?>><?php echo $rowgroup['groupmenu']; ?></option>
            <?php
			}
			?>
        </select>  
        </p>
		
        <p>
    	<label>
       	Nama Menu
        </label>
        <input name="namamenu" type="text" class="text" id="namamenu" value="<?php echo $row['namamenu']; ?>" size="40" >
        </p>
        
        <p>
    	<label>
       	Type Dashboard
        </label>
        <select name="dashboard" id="dashboard">
			<option value="None" <?php if($row['setting']=="none"){ ?> selected="selected"  <?php }?>>None</option>
			<option value="dashboard" <?php if($row['setting']=="dashboard"){ ?>  selected="selected" <?php }?>>Dashboard</option>
			<option value="toolbar" <?php if($row['setting']=="toolbar"){ ?>  selected="selected" <?php }?>>Toolbar</option>
        </select>  
        </p>
        
        <p>
    	<label>
       	Keterangan
        </label>
        <input name="keterangan" type="text" class="text" id="keterangan" value="<?php echo $row['keterangan']; ?>" size="40" >
        </p>
        
        <p>
    	<label>
       	Nama Module
        </label>
        <input name="namamodule" type="text" class="text" id="namamodule" value="<?php echo $row['namamodule']; ?>" size="40"/> 
        </p>

		<p>
    	<label>
       	Link Menu
        </label>
        <input name="linkmenu" type="text" class="text" id="linkmenu" value="<?php echo $row['linkmenu']; ?>" size="40"/> 
        </p>
        
		<p>
    	<label>
       	Urut <br />
        </label>
        <input name="urut" type="text" class="text" id="urut" value="<?php echo $row['urut']; ?>" size="40"/> 
        </p>
		
        <p id="v1">
    	<label id="coba1">
       	Upload File 
        </label><br />
        
		<input type="text" class="browse_crop" name="image1" id="image1" size="50" value="<?php echo $row['namafile']; ?>"  />
        <button class="izy_browse south" title="Browse Image / Telusuri Gambar" name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;"></button>
        <button class="izy_crop south" title="Crop / Krop" name="tombolcrop" id="tombolcrop" onclick="$('#postcrop').show(); $('#tombolcrop').hide(); $('#tutupcrop').show(); return false;"></button>
        <button class="izy_closecrop south" title="Close Crop / Tutup Krop" name="tutupcrop" id="tutupcrop" onclick="$('#postcrop').hide(); $('#tombolcrop').show(); $('#tutupcrop').hide(); return false;"></button>



        <script type="text/javascript" src="include/mcimage/js/mcimagemanager.js"></script>   
        </p>
        <div class="clear"></div>

<div id="postcrop">
		<p>
        <a class="padding3 tombol" href="#" id="kropgambar" onclick="kropgambar(); return false;">1. Crop</a>
        <span class="button-wrapper" id="crop" style="margin-left:20px; margin-right:20px;">
        <span class="l"> </span>
        <span class="r"> </span>
        <a class="padding3 tombol" href="javascript:void(0)">2. Cut</a>
        </span>
        
        <span class="button-wrapper" id="restore">
            <span class="l"> </span>
            <span class="r"> </span>
            <a class="padding3 tombol" href="javascript:void(0)">3. Restore</a>
        </span>        
        </p>

        <div class="PostContent">
<div class="boxes">
<div style="width: 400px; height: 300px; background-color: rgb(204, 204, 204); overflow: hidden; position: relative; border: 2px solid rgb(51, 51, 51);" id="crop_container">
                                                  
                                                  
<div class="ui-draggable ui-resizable" style="width: 229px; height: 100px; top: 100px; left: 85.5px; border: 1px dashed blue; position: absolute; cursor: move;" id="crop_container_selector">
                                                  
<div style="-moz-user-select: none;" unselectable="on" class="ui-resizable-handle ui-resizable-e"></div><div style="-moz-user-select: none;" unselectable="on" class="ui-resizable-handle ui-resizable-s"></div>
                                                  
<div unselectable="on" style="z-index: 1001; -moz-user-select: none; background: none repeat scroll 0% 0% rgb(255, 255, 255); border: 1px solid rgb(0, 0, 0); width: 8px; height: 8px;" class="ui-resizable-handle ui-resizable-se ui-icon ui-icon-gripsmall-diagonal-se"></div>
                                                  
<div style="position: absolute; top: 0px; left: 0px; background: none repeat scroll 0% 0% rgb(255, 255, 255); opacity: 0.6; font-size: 10px; font-family: Arial; color: blue; width: 100%;" id="infoSelector">X:85.5px - Y:100px | W:229px - H:100px</div></div><div style="overflow: hidden; background: none repeat scroll 0% 0% rgb(0, 0, 0); opacity: 0.6; position: absolute; z-index: 2; visibility: visible;" id="t"></div>
                                                  
<div style="overflow: hidden; background: none repeat scroll 0% 0% rgb(0, 0, 0); opacity: 0.6; position: absolute; z-index: 2; visibility: visible;" id="b"></div>
                                                  
<div style="overflow: hidden; background: none repeat scroll 0% 0% rgb(0, 0, 0); opacity: 0.6; position: absolute; z-index: 2; visibility: visible;" id="l"></div>
                                                  
<div style="overflow: hidden; background: none repeat scroll 0% 0% rgb(0, 0, 0); opacity: 0.6; position: absolute; z-index: 2; visibility: visible;" id="r"></div>
                                                  
<div style="position: absolute; top: 5px; right: 5px; opacity: 0.6;" class="vertical" id="zoomContainer"><div class="vertical" id="zoomMin"><b>-</b></div>
                                                  
<div class="ui-slider ui-slider-vertical ui-widget ui-widget-content ui-corner-all vertical" id="zoomSlider"><div style="height: 71.4286%;" class="ui-slider-range ui-slider-range-max ui-widget-header"></div>
                                                  
<a style="bottom: 28.5714%;" class="ui-slider-handle ui-state-default ui-corner-all" href="#"></a></div><div class="vertical" id="zoomMax"><b>+</b></div></div>
                                                  
<div style="position: absolute; top: 5px; left: 5px; opacity: 0.6;" class="vertical" id="rotationContainer"><div class="vertical" id="rotationMin">0</div>
                                                  
<div class="ui-slider ui-slider-vertical ui-widget ui-widget-content ui-corner-all vertical" id="rotationSlider"><div style="height: 0%;" class="ui-slider-range ui-slider-range-max ui-widget-header"></div><a style="bottom: 100%;" class="ui-slider-handle ui-state-default ui-corner-all" href="#"></a></div><div class="vertical" id="rotationMax">360</div></div></div>
                                                  
<div class="result">
<div class="txt">Here you will see the cropped image</div>
</div> 
                                                  
<div class="cleared"></div> 
</div>  

<br>

</div>
        </div>        
        <p>
    	<label>
       	Status
        </label><br />
		<select name="status" id="status" class="status">
    	  <option value="Y" <?php if($row['status']=='Y') { ?> selected="selected" <?php } ?>>Yes</option>
    	  <option value="N" <?php if($row['status']=='N') { ?> selected="selected" <?php } ?>>No</option>
  	    </select>    
		</p>
        
        
</fieldset>
</form>
</div>
<div class="clear"></div>

