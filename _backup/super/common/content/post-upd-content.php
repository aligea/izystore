<link rel="stylesheet" href="js/datepicker/css/datepicker.css" type="text/css" />
<script type="text/javascript" src="js/datepicker/js/datepicker.js"></script>
<script type="text/javascript" src="js/datepicker/js/eye.js"></script>
<script type="text/javascript" src="js/datepicker/js/utils.js"></script>
<script type="text/javascript" src="js/datepicker/js/layout.js?ver=1.0.2"></script>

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


<!-- start tiny mce editor -->
<script type="text/javascript" src="js/tinymce/tinymce.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
	 tinymce.init({
		selector: "#description",
		plugins: [
			"advlist autolink lists link image charmap  preview anchor",
			"searchreplace visualblocks code fullscreen",
			"insertdatetime  table contextmenu paste"
		],
		toolbar: "undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image     | preview ",
		image_advtab: true ,
	   relative_urls: true,
	   external_filemanager_path:"../super/filemanager/",
	   filemanager_title:"Responsive Filemanager" ,
	   external_plugins: { "filemanager" : "../../filemanager/plugin.min.js"}
	 });
});
function ClearContent(){
	tinymce.get('description').setContent(''); 
}

</script>
<!-- end tiny mce editor -->

<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_content WHERE id='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);
?>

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
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.min.js"></script>

<script type="text/javascript" >
function ganti_gambar(){
	var namafile = $("#image1").attr("value");
	$("#ori").val(namafile);
	$("#frame1").html("<img width='180' height='180' src='"+namafile+"'/>");
}

function showCrop(){
	$.fancybox({
			'title'			: this.title,
			'width'			: 520,
			'height'		: 480,
			'href'			: 'query/image.php?gambar='+$("#ori").attr("value"),
			'type'			: 'iframe',
			'modal'			: true,
	});
}

$(document).ready(function() {
$("#entry_file").hide();
$("#proses").hide();
$('#tombolhapus').click(function(){
	var cat = $('#folder').attr('value');
      $.get("query/hapusContent.php?folder="+cat, {
		func: "fileToUpload",
		namafile: $('#file_gambar').attr('value'),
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


jQuery.validator.addMethod("validateDate", function(strValue, element) 
    {       
  var objRegExp = /^\d{1,2}(\-|\/|\.)\d{1,2}\1\d{4}$/

  //check to see if in correct format

  if(!objRegExp.test(strValue))

    return false; //doesn't match pattern, bad date

  else{

    var strSeparator = strValue.substring(2,3) 

    var arrayDate = strValue.split(strSeparator); 

    //create a lookup for months not equal to Feb.

	if(arrayDate[1]>12){

		return false

	}



	if(arrayDate[0]>32){

		return false

	}

	return true;

  }  

  return false; //any other values, bad date

});    

// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var id		    	= <?php echo $_GET['id']; ?>;
	var judul	    	= $('#judul').attr('value');
	var description		=  tinyMCE.get('description').getContent();
	var simple			= $('#simple').val();
	var tag				= $('#tag').val();
	var inputDate     	= $('#inputDate').val();
	var ori		     	= $('#ori').attr('value');
	var image1	     	= $('#image1').attr('value');
	var keyword			= $('#keyword').attr('value');
	var metadesc		= $('#metadesc').attr('value');
	var status	     	= "N";
	if($("#publikasi").attr("checked"))
		status = "Y";
	var path	     	=  $('#path').attr('value');

		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
			var that = $("#izy_submit").busy(); 
			$.ajax({
				type: "POST",
				url: "query/updateContent.php", // 2. Ubah nama file script untuk tambah edit dan hapus
				dataType: "html", // 2. Ubah nama file script untuk tambah edit dan hapus
				data: "id="+id+"& inputDate="+inputDate+"& path="+path+"& judul="+ encodeURIComponent(judul)+"& image1="+encodeURIComponent(image1)+"& description="+encodeURIComponent(description)+"& simple="+encodeURIComponent(simple)+"& status="+encodeURIComponent(status)+"& ori="+encodeURIComponent(ori) + "&tag=" + tag + "&keyword=" + keyword + "&metadesc=" + metadesc,
				success: function(r){
					//$('form#simpan').hide(function(){$('div.success').fadeIn();});
					jAlert('Data sudah berhasil disimpan',"Pesan");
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
            judul: {
                required: true,
            },
            inputDate: {
                required: true,
                validateDate: true
            },
			status: {
                required: true,
            },
},
        messages: {
            judul: {
               	required: "Perlu diisi",
            },
            inputDate: {
               	required: "Perlu diisi",
                validateDate: "Masukkan Format date yang benar dd-mm-yyyy"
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
<div class="grid_14 alpha m-left10">
<h3>Update Data Content</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" title="Save / Simpan" type="submit" name="submit" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewcatcontent&path=<?php echo $_GET['path']; ?>'; return false;"></button>

</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1" style="margin:0px; padding:0px;">
		<p>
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
        <div class="m-left10">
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
		</div>
        </p>
        
        <div class="grid_8">
        <input type="hidden" name="folder" id="folder" value="<?php echo $folder."/";?>" />
            <p>
            <label>
            Judul
            </label><br />
            <input name="judul" type="text" class="text" id="judul" value="<?php echo $row['name'];  ?>" size="70" maxlength="255" /> 
            <input name="path" type="hidden" class="text" id="path"value="<?php echo $_GET['path'];  ?>" />
            </p>

            <p>
            <label>
            Ringkasan Artikel
            </label>
            <textarea name="simple" style="width:98%" cols="50" rows="4" id="simple"><?php echo stripslashes($row['simple']);  ?></textarea>  
            </p>
            <!--
            <p>
            <label>
            Tag artikel (pisahkan dengan ; tanpa spasi)
            </label>
            <textarea id="tag" style="width:98%" name="tag" cols="50" rows="4"><?php echo $row['tag'];  ?></textarea>  
            </p>
            -->
        </div>
        
        <div class="grid_4">
            <p>
            <label>
            Tanggal
            </label><br />
            <input name="inputDate" type="text" class="inputDate" id="inputDate" value="<?php echo ddmmyyyy($row['tanggal']); ?>" />
            </p>
            
           <p>
           		<label>SEO Meta Keyword (Gunakan koma (&quot;,&quot;) sebagai pemisah)</label>
                <input type="text" id="keyword" name="keyword" value="<?php echo($row['keyword']); ?>" />
           </p>
           <p>
           		<label>SEO Meta Description</label>
                <textarea id="metadesc" name="metadesc"><?php echo($row['metadesc']); ?></textarea>
           </p>
            
            <div class="m-top10 m-bottom10">
            	<label>Publikasi</label>
                <input type="checkbox" name="publikasi" id="publikasi" <?php if($row['status']=="Y")echo("checked='checked'"); ?> />
           </div>

        </div>
        
   <div class="grid_4">
   <?php
$sumber	= explode("/",$row['images']);
$jumlah = count($sumber);
$i=0;
for($i=0;$i<=$jumlah-1;$i++){
	if($i==$jumlah-1){
		$judul_images = $sumber[$i];	
	}	
}
?>


   <label> Gambar <span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
        <script type="text/javascript" src="common/mcimage/js/mcimagemanager.js"></script>
        
     </label>
                 	<span class="label-lapis2"></span>        </label><br />
		<input type="hidden" name="file_gambar" id="file_gambar" value="<?php echo $judul_images;?>" />
        <span id="hasil" style="vertical-align:text-top"><?php echo $judul_images;?> </span>
		<span id="entry_file"><input type="file" name="fileToUpload" class="cssfile" id="fileToUpload" size="20" onChange="return ajaxFileUpload();" /></span><span id="proses"><img src="images/loader4.gif" alt="Processing" /></span>
        <img style="cursor:pointer; margin-right:20px; margin-bottom:-5px; margin-left:10px;" src="images/but_del.gif" id="tombolhapus" name="tombolhapus" />
    <div class="success" style="display: none;"></div>


  <table width="55%">
    <tr>
      <td></td>
    </tr>
    <tr>
      <td><div id="imgbox"><span id="frame1" style=" display:block;"> <img id="thumb" src="<?php if($row['images']==''){ echo 'images/blank.jpg';}else if ($row['images']!=''){echo $row['images'];}?>" width="180" height="180" /> </span></div></td>
    </tr>
  </table>
</div>
        
		<div class="clear"></div>
                
</fieldset>
        
        <p>
		<textarea name="description" cols="50" rows="4" id="description"><?php echo stripslashes($row['description']);  ?></textarea>  
        <input type="hidden" class="text" name="image1" id="image1" size="50" value="<?php echo $row['images'];?>" onchange="ganti_gambar();" />
        <input type="hidden" class="text" name="ori" id="ori" size="50" value="<?php echo $row['images_large'];?>"  />
		</p>
</form>
</div>
<div class="clear"></div>
