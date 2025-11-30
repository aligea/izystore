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
	
}
</script>
<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_catcontent WHERE id='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);
?>

<?php 
$sql1= "select * from tb_catcontent where id='".cegahInject($_GET['id'])."'";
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
<script type="text/javascript" >
function ganti_gambar(){
var namaimage = $('#image1').attr("value");
$('#frame1').html('<img src ="'+namaimage+'" id="thumb" style="border:10px solid #ccc" width="180" height="235">');	
}

$(document).ready(function() {
$("#entry_file").hide();
$("#proses").hide();
$('#tombolhapus').click(function(){
	var folder = $('#folder').attr('value');
      $.get("query/hapusContent.php?folder="+folder, {
		func: "fileToUpload",
		namafile: $('#file_gambar').attr('value'),
      }, function(response){
		$("#entry_file").show();
		$("#image1").val("");
		$("#file_gambar").val("");
		$("#tombolhapus").hide();
		$("#hasil").hide();
		$('#frame1').html('<img src ="images/blank.jpg" id="thumb"  width="235" height="180">');	
      //setTimeout("finishAjax('result_1', '"+escape(response)+"')", 400);
      });
	  
	});	




jQuery.validator.addMethod("validateDate", function(strValue, element) 
    {       
        
  var objRegExp = /\b(0?[1-9]|[12][0-9]|3[01])[- /.](0?[1-9]|1[012])[- /.](19|20)?[0-9]{2}\b$/
 
  //check to see if in correct format
  if(!objRegExp.test(strValue))
    return false; //doesn't match pattern, bad date
  else{
    var strSeparator = strValue.substring(2,3) 
    var arrayDate = strValue.split(strSeparator); 
    //create a lookup for months not equal to Feb.
    var arrayLookup = { '01' : 31,'03' : 31, 
                        '04' : 30,'05' : 31,
                        '06' : 30,'07' : 31,
                        '08' : 31,'09' : 30,
                        '10' : 31,'11' : 30,'12' : 31}
    var intDay = parseInt(arrayDate[1],10); 

    //check if month value and day value agree
    if(arrayLookup[arrayDate[0]] != null) {
      if(intDay <= arrayLookup[arrayDate[0]] && intDay != 0)
        return true; //found in lookup table, good date
    }
    
    //check for February (bugfix 20050322)
    //bugfix  for parseInt kevin
    //bugfix  biss year  O.Jp Voutat
    var intMonth = parseInt(arrayDate[0],10);
    if (intMonth == 2) { 
       var intYear = parseInt(arrayDate[2]);
       if (intDay > 0 && intDay < 29) {
           return true;
       }
       else if (intDay == 29) {
         if ((intYear % 4 == 0) && (intYear % 100 != 0) || 
             (intYear % 400 == 0)) {
              // year div by 4 and ((not div by 100) or div by 400) ->ok
             return true;
         }   
       }
    }
  }  
  return false; //any other values, bad date
});    

// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var id		    	= <?php echo $_GET['id']; ?>;
	var category    	= $('#category').attr('value');
	var keterangan     	= $('#keterangan ').attr('value');
	var namafile     	= $('#image1').val();
	var status	     	= $('#status ').attr('value');
	var path	     	=  $('#path ').attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
			if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
				var that = $("#izy_submit").busy(); 
				$.ajax({
					type: "POST",
					url: "query/updateCatcontent.php", // 2. Ubah nama file script untuk tambah edit dan hapus
					data: "id="+id+"& path="+encodeURIComponent(path)+"& category="+encodeURIComponent(category)+"& namafile="+encodeURIComponent(namafile)+"& keterangan="+encodeURIComponent(keterangan)+"& status="+encodeURIComponent(status),
					success: function(r){
						//$('form#simpan').hide(function(){$('div.success').fadeIn();});
						jAlert('Data sudah berhasil disimpan'+r, 'Pesan');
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
			status: {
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
<h3 class="m-left10">Update Data Kategori Content</h3>
</div>

<div class="grid_2">
<p align="right" class="m-right10">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save"  id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewcatcontent'; return false;"></button>

</p>
</div>
<div class="clear"></div>

<fieldset class="formcss1" style="padding-top:0;">
<div class="grid_12">
<?php
  $sqlbread="select 
       node.name as node_name 
     , up1.name as up1_name 
     , up2.name as up2_name 
     , up3.name as up3_name 
     , node.id as node_id 
     , up1.id as up1_id 
     , up2.id as up2_id 
     , up3.id as up3_id 
  from tb_catcontent as node
left outer 
  join tb_catcontent as up1 
    on up1.id = node.parent_id  
left outer 
  join tb_catcontent as up2
    on up2.id = up1.parent_id  
left outer 
  join tb_catcontent as up3
    on up3.id = up2.parent_id
WHERE node.id='".$_GET['path']."'
order
    by node_name";
   $qrybread=mysql_query($sqlbread);
   $row_bread=mysql_fetch_assoc($qrybread);
?>

<h5 class="m-bottom10">
	  <?php echo "<a href='?mod=viewcatcontent&amp;path=0'>".Parent."</a>"; ?> 
	  <?php if($_GET['path']<>$row_bread['up3_id']){ 
	  			echo "&raquo;<a href='?mod=viewcatcontent&amp;path=".$row_bread['up3_id']."'>".$row_bread['up3_name']."</a>"; }else{ 
				echo "&raquo;". $row_bread['up3_name']; } ?> 

	  <?php if($row_bread['up3_name']!=""){ echo "&raquo;"; } ?>

	  <?php if($_GET['path']<>$row_bread['up2_id']){ 
	  			echo "<a href='?mod=viewcatcontent&amp;path=".$row_bread['up2_id']."'>".$row_bread['up2_name']."</a>"; }else{ 
				echo $row_bread['up2_name']; } ?> 

	  <?php if($row_bread['up2_name']!=""){ echo "&raquo;"; } ?>

	  <?php if($_GET['path']<>$row_bread['up1_id']){ 
	  			echo "<a href='?mod=viewcatcontent&amp;path=".$row_bread['up1_id']."'>".$row_bread['up1_name']."</a>"; }else{ 
				echo $row_bread['up1_name']; } ?> 

	  <?php if($row_bread['up1_name']!=""){ echo "&raquo;"; } ?>

	  <?php if($_GET['path']<>$row_bread['node_id']){ 
	  			echo "<a href='?mod=viewcatcontent&amp;path=".$row_bread['node_id']."'>".$row_bread['unode_name']."</a>"; }else{ 
				echo "<a href='?mod=viewcatcontent&amp;path=".$row_bread['node_id']."'>".$row_bread['node_name']."</a>"; } ?> 
</h5>
<input type="hidden" id="folder" name="folder" value="<?php echo $folder."/";?>" />
		<p>
    	<label>
       	Kategori
        </label>
    	<input name="category" type="text" class="text" id="category" size="40" value="<?php echo $row['name'];  ?>" /> 
        <input name="path" type="hidden" class="text" id="path"value="<?php echo $_GET['path'];  ?>" />
		</p>
        
        <p>
    	<label>
       	Keterangan
        </label>
        <textarea style="width:98%" name="keterangan" cols="50" rows="4" id="keterangan"><?php echo stripslashes($row['description']);  ?></textarea>  
		</p>
        
        <p>
    	<label>
       	Status
        </label><br />
        <select name="status" id="status">
        <option value="Y" <?php if($row['status']=="Y"){ ?> selected="selected"<?php } ?>>Y</option>
        <option value="N" <?php if($row['status']=="N"){ ?> selected="selected"<?php } ?>>N</option>
        </select> 
		</p>
</div>
        
<div class="grid_4">
<?php
$sumber	= explode("/",$row['images']);
$jumlah = count($sumber);
$jumlah;
$i = 0;
for($i=0;$i<=($jumlah-1);$i++){
	if($i==$jumlah-1){
	$judul_images = $sumber[$i];	
	}	
}
?>

<label> Gambar <span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
        <input type="hidden" class="text" name="image1" id="image1" size="50" value="<?php echo $row['images'];?>" onchange="ganti_gambar();" />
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
      <td><div id="imgbox"><span id="frame1" > <img  id="thumb" width="180" height="235" src="<?php if($row['images']==''){ echo 'images/blank.jpg';}else if ($row['images']!=''){echo $row['images'];}?>" /> </span></div></td>
    </tr>
  </table>
</div>                
        
        <div class="clear"></div>
        

        
        
</fieldset>
</form>
</div>
<div class="clear"></div>
