<link rel="stylesheet" href="js/datepicker/css/datepicker.css" type="text/css" />
<script type="text/javascript" src="js/datepicker/js/datepicker.js"></script>
<script type="text/javascript" src="js/datepicker/js/eye.js"></script>
<script type="text/javascript" src="js/datepicker/js/utils.js"></script>
<script type="text/javascript" src="js/datepicker/js/layout.js?ver=1.0.2"></script>
<script type="text/javascript" src="js/editor/fckeditor.js"></script>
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

<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_gmenu WHERE id='".$id."'";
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
		namafile: $('#namafile').val(),
      }, function(response){
		$("#namafile").val("");
		$("#tombolhapus").hide();
		$("#hasil").hide();
		$("#fileToUpload").show();
        //setTimeout("finishAjax('result_1', '"+escape(response)+"')", 400);
      });
	  
	});	 // Tahap 2	

// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { 
	var id		 		= <?php echo $_GET['id'];?>;
	var groupmenu    	= $('#groupmenu').attr('value');
	var keterangan     	= $('#keterangan ').attr('value');
	var urut	     	= $('#urut ').attr('value');
	var url		     	= $('#url').attr('value');
	var namafile     	= $('#image1').attr('value'); // Tahap 3
	var status	     	= $('#status ').attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			
			var that = $("#izy_submit").busy(); 
			$.ajax({
				type: "POST",
				url: "query/updateGmenu.php",   // Tahap 4
				data: "id="+ id +"& groupmenu="+encodeURIComponent(groupmenu)+"& url="+encodeURIComponent(url)+"& keterangan="+encodeURIComponent(keterangan)+"&status="+encodeURIComponent(status)+"&namafile="+encodeURIComponent(namafile)+"&urut="+encodeURIComponent(urut),
				success: function(){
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
            groupmenu: {
                required: true,
                rangelength: [2, 25]
            },
			keterangan: {
                required: true,
            },
},
        messages: {
            groupmenu: {
               	required: "Perlu diisi",
                rangelength: "Panjang Group Menu harus diisi dari 2 - 120 huruf"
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
<h3>Update Group menu</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewgmenu'; return false;"></button>
</p>
</div>
<div class="clear"></div>

<fieldset class="formcss1">
		<p>
    	<label>
       	Group menu
        </label>
        <input name="groupmenu" type="text" class="text" id="groupmenu" value="<?php echo $row['groupmenu']; ?>">
		</p>
        
        <p>
    	<label>
       	<span class="label-lapis1">Status</span>
    	<span class="label-lapis2"></span>        </label><br />
        <select name="status" id="status" class="status">
        <option value="Y" <?php if($row['status']=="Y"){ ?>selected="selected" <?php } ?>>Y</option>
        <option value="N" <?php if($row['status']=="N" or $row['status']=="" ){ ?>selected="selected"<?php } ?>>N</option>
        </select> 
		</p>
        
        <p>
    	<label>
       	<span class="label-lapis1">Url Link</span>
    	<span class="label-lapis2"></span></label><br />
        <?php
		$sqlmenu="select id,namamenu,namamodule,linkmenu from tb_menu where idgroup='".cegahInject($_GET['id'])."'";
		$qrymenu=mysql_query($sqlmenu);
		
		echo "<select name='url' id='url' class='status'>";		
		while($rowmenu=mysql_fetch_array($qrymenu)){
		if("?mod=".$rowmenu['namamodule']==$row['url']){
			$selected="selected='selected'";
		}else{
			$selected="";
		}
		echo "<option value='?mod=".$rowmenu['namamodule']."' $selected >".$rowmenu['namamenu']."</option>";
		} 
		echo "</select>";
		?>
		</p>
        
        <p>
    	<label>
       	Keterangan
        </label>
        <textarea style="width:98%" name="keterangan" cols="50" rows="3" class="text" id="keterangan"><?php echo stripslashes($row['keterangan']); ?></textarea> 
		</p>
        
        <p>
    	<label>
       	<span class="label-lapis1">Urutan</span>
    	<span class="label-lapis2"></span>        </label>
        <input name="urut" type="text" class="text" id="urut" value="<?php echo $row['urut']; ?>" size="2">
		</p>
        
		<p>
        <label>
        Upload File</label>
        <span title="Browse Image / Telusuri Gambar" name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px" class="south"><img src="images/but_view_img2.gif" width="21" height="20" /></span>    
        <script type="text/javascript" src="common/mcimage/js/mcimagemanager.js"></script>
        
        <input type="text" class="text" name="image1" id="image1" size="50" value="<?php echo $row['namafile']; ?>"  />
        </p>
        
        <div class="clear"></div>
        
		
</fieldset>
</form>

</div>
<div class="clear"></div>

