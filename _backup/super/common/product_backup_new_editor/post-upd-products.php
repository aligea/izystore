<link rel="stylesheet" href="js/datepicker/css/datepicker.css" type="text/css" />
<script type="text/javascript" src="js/datepicker/js/datepicker.js"></script>
<script type="text/javascript" src="js/datepicker/js/eye.js"></script>
<script type="text/javascript" src="js/datepicker/js/utils.js"></script>
<script type="text/javascript" src="js/datepicker/js/layout.js?ver=1.0.2"></script>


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

<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_products WHERE id='".$id."'";

$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);
?>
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
</script>
<!-- end tiny mce editor -->

<script type="text/javascript" >
function ganti_gambar(){
	var namafile = $("#image1").attr("value");
	$("#ori").val(namafile);
	$("#frame1").html("<img src='"+namafile+"' width='180' height='180' />");
}

function image_add1(){
var image_add1 = $('#add1').attr("value");
$('#frame_add1').html('<img src ="'+image_add1+'" id="thumb" style="border:10px solid #ccc"  width="50" height="50">');	
}

function image_add2(){
var image_add2 = $('#add2').attr("value");
$('#frame_add2').html('<img src ="'+image_add2+'" id="thumb" style="border:10px solid #ccc"  width="50" height="50">');	
}

function image_add3(){
var image_add3 = $('#add3').attr("value");
$('#frame_add3').html('<img src ="'+image_add3+'" id="thumb" style="border:10px solid #ccc"  width="50" height="50">');	
}

function del_add1(){
jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
$("#add1").val('');
$('#frame_add1').html('<img src ="images/blank.jpg" id="thumb" style="border:10px solid #ccc"  width="50" height="50">');	
});
return false;
}

function del_add2(){
jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
$("#add2").val('');
$('#frame_add2').html('<img src ="images/blank.jpg" id="thumb" style="border:10px solid #ccc"  width="50" height="50">');	
});
return false;
}

function del_add3(){
jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
$("#add3").val('');
$('#frame_add3').html('<img src ="images/blank.jpg" id="thumb" style="border:10px solid #ccc"  width="50" height="50">');	
});
return false;
}

function showCrop(){
	$.fancybox({
			'title'			: this.title,
			'width'			: 520,
			'height'		: 480,
			'href'			: 'query/image.php?gambar='+$("#forCrop").attr("value"),
			'type'			: 'iframe',
			'modal'			: true,
	});
}

$(document).ready(function() {
$("#entry_file").hide();
$("#proses").hide();
$('#tombolhapus').click(function(){
	var folder = $('#folder').attr('value');
      $.get("query/hapusProducts.php?folder="+folder, {
		func: "fileToUpload",
		namafile: $('#file').attr('value'),
      }, function(response){
		$("#entry_file").show();
		$("#image1").val("");
		$("#file").val("");
		$("#tombolhapus").hide();
		$("#hasil").hide();
		$('#frame1').html('<img src ="images/blank.jpg" id="thumb"   width="180" height="180" >');	
      //setTimeout("finishAjax('result_1', '"+escape(response)+"')", 400);
      });
	  
	});	

$("#featured").click(function(){
	if($(this).val() == 1)
		$(this).val(0);
	else
		$(this).val(1);
});

$("#new").click(
function(){
	if($("#new").attr("value")=='N'){
	$('#new').attr('checked','checked');
	$('#new').val('Y');
	}else{
	$("#new").removeAttr("checked","checked");
	$("#new").val('N');	
	}
}
)

$("#special").click(
function (){
	if($("#special").attr("value")=='N'){
	$("#special").attr("checked","checked");
	$("#special").val('Y');
	}else{
	$("#special").removeAttr("checked","checked");
	$("#special").val('N');
	}	
}
)

//product images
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
	var id		   	 	= <?php echo cegahInject($_GET['id']);?>;
	var nama	   	 	= $('#nama').attr('value');
	var inputDate  	 	= $('#inputDate').attr('value');
	var description		=  tinyMCE.get('description').getContent();
	
	var image	     	= $('#image1').attr('value');
	var add1	 		= $('#add1').attr("value");
	var add2	     	= $('#add2').attr('value');
	var add3	     	= $('#add3').attr('value');
	var merek	     	= $('#merek').attr('value');
	var status	     	= $('#status').attr('value');
	var harga	     	= $('#harga').attr('value');
	var special	     	= $('#special').attr('value');
	var hargaspecial	= $('#hargaspecial').attr('value');
	var newproduct		= $('#new').attr('value');
	var disc	     	= $('#disc').attr('value');
	var path	     	= $('#path').attr('value');
	var simple	     	= $('#simple').attr('value');
	var berat	     	= $('#berat').attr('value');
	var qty		     	= $('#qty').attr('value');
	var ori		     	= $('#ori').attr('value');
	var tag				= $('#tag').attr('value');
	var featured		= $('#featured').attr('value');
	var terlaris		= 0;
	var atribut = $('#atribut').val();
	if($("#terlaris").attr("checked"))
		terlaris = 1;
	
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){		// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateProducts.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "id="+id+ "&inputDate="+inputDate+"&simple="+simple+"&merek="+encodeURIComponent(merek)+"& nama="+encodeURIComponent(nama)+"& path="+path+"& description="+encodeURIComponent(description)+"& image="+encodeURIComponent(image)+"& add1="+encodeURIComponent(add1)+"& add2="+encodeURIComponent(add2)+"& add3="+encodeURIComponent(add3)+"& disc="+encodeURIComponent(disc)+"& harga="+encodeURIComponent(harga)+"& special="+encodeURIComponent(special)+"& hargaspecial="+encodeURIComponent(hargaspecial)+"& newproduct="+encodeURIComponent(newproduct)+"& status="+encodeURIComponent(status)+"& qty="+encodeURIComponent(qty)+"& berat="+encodeURIComponent(berat)+"& ori="+encodeURIComponent(ori) + "&tag=" + encodeURIComponent(tag) + "&featured=" + featured + "&terlaris=" + terlaris + '&atribut=' + atribut,
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				//alert(r);
				jAlert('Data sudah berhasil disimpan', 'Pesan');
				//$(':text, :password, :file', '#simpan').val('');  
				$("#fileToUpload").show();
				$("#hasil").hide();
				//ClearContent();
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
            },
            berat: {
                number: true,
            },
            diskon: {
                number: true,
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
            nama: {
               	required: "Perlu diisi",
            },
            berat: {
               	required: "Perlu diisi",
            },
            diskon: {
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

	function tambahkategori(id){
	if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
	$.ajax({
		type: "POST",
		url: "query/tambahkategori.php", // 2. Ubah nama file script untuk tambah edit dan hapus
		data: "id="+id,
		success: function(r){
//		$("#jumlahtextbox").val($("#jumlahtextbox").attr("value")-1);
		r = jQuery.trim(r);
		$("#typelist").append("<p id='p_"+r+"'><label id='labelkategori"+r+"'>Model Type</label> <a onclick='ubahkategori("+r+"); return false;' href='#'> <img id='editkategori"+r+"' src='images/but_edit.png' /></a><a onclick='hapuskategori("+r+"); return false;' href='#'> <img src='images/but_del.gif' /></a><select><option></option></select></p>");
		}
	});
}

function hapuskategori(id){
	jConfirm('Anda yaking mau hapus ?', 'Confirmation Dialog', function(r) {
	if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
	$.ajax({
		type: "POST",
		url: "query/hapuskategori.php", // 2. Ubah nama file script untuk tambah edit dan hapus
		data: "id="+id,
		success: function(r){
//		$("#jumlahtextbox").val($("#jumlahtextbox").attr("value")-1);
		$("#p_"+id).slideUp();
	}

	});
	});
}

function ubahkategori(id){
	$("#editkategori"+id).hide();
	$("#labelkategori"+id).html("<input type='text' name='txtkategori"+id+"' id='txtkategori"+id+"'  value='"+$("#labelkategori"+id).text()+"' style='width:200px;' />  <img id='simpankategori"+id+"' onclick='simpankategori("+id+")' style='cursor:pointer;' src='images/but_submit.png' />");
	$("#typelist_"+id).slideDown("slow").load("common/load-add-type.php?id="+id);
}

function simpankategori(id){
	var nilai=$("#txtkategori"+id).attr("value");

	jConfirm('Simpan data ini ?', 'Confirmation Dialog', function(r) {
	if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
	$.ajax({
		type: "POST",
		url: "query/simpantype.php", // 2. Ubah nama file script untuk tambah edit dan hapus
		data: "id="+id+"&inputtype="+nilai+"&action=updatekategori",
		success: function(r){
//		$("#jumlahtextbox").val($("#jumlahtextbox").attr("value")-1);
		$("#typelist_"+id).slideDown("slow").load("query/seltype.php?id="+id);
		$("#editkategori"+id).show();
		$("#simpankategori"+id).hide();
		$("#labelkategori"+id).html(nilai);
		jAlert("Data sudah disimpan");
	}
	});
	});
	
}


function finishAjax(id, response) {
	$('#wait_1').hide();
	  $('#'+id).html(unescape(response));
	  $('#'+id).fadeIn();
	}  



</script>
<?php 
if(cegahInject($_GET['id']!=="")){
$sql1= "select * from tb_catproducts where id='".cegahInject($_GET['path'])."'";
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
}
?>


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
							$("#file").val(file);
							$('#frame1').html('<img src ="'+hasil+'" id="thumb" width="180" height="180">');	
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
  from tb_catproducts as node
left outer 
  join tb_catproducts as up1 
    on up1.id = node.parent_id  
left outer 
  join tb_catproducts as up2
    on up2.id = up1.parent_id  
left outer 
  join tb_catproducts as up3
    on up3.id = up2.parent_id
WHERE node.id='".$_GET['path']."'
order
    by node_name";
   $qrybread=mysql_query($sqlbread);
   $row_bread=mysql_fetch_assoc($qrybread);
?>

<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Update Products</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewcatproducts&path=<?php echo $_GET['path']; ?>'; return false;"></button>
</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1">
<div class="grid_12">
		<p>
	  	<?php echo "<a href='?mod=viewcatproducts&amp;path=0'>".Parent."</a>"; ?> 
	  <?php if($_GET['path']<>$row_bread['up3_id']){ 
	  			echo "&raquo;<a href='?mod=viewcatproducts&amp;path=".$row_bread['up3_id']."'>".$row_bread['up3_name']."</a>"; }else{ 
				echo "&raquo;". $row_bread['up3_name']; } ?> 

	  <?php if($row_bread['up3_name']!=""){ echo "&raquo;"; } ?>

	  <?php if($_GET['path']<>$row_bread['up2_id']){ 
	  			echo "<a href='?mod=viewcatproducts&amp;path=".$row_bread['up2_id']."'>".$row_bread['up2_name']."</a>"; }else{ 
				echo $row_bread['up2_name']; } ?> 

	  <?php if($row_bread['up2_name']!=""){ echo "&raquo;"; } ?>

	  <?php if($_GET['path']<>$row_bread['up1_id']){ 
	  			echo "<a href='?mod=viewcatproducts&amp;path=".$row_bread['up1_id']."'>".$row_bread['up1_name']."</a>"; }else{ 
				echo $row_bread['up1_name']; } ?> 

	  <?php if($row_bread['up1_name']!=""){ echo "&raquo;"; } ?>

  <?php if($_GET['path']<>$row_bread['node_id']){ 
	  			echo "<a href='?mod=viewcatproducts&amp;path=".$row_bread['node_id']."'>".$row_bread['unode_name']."</a>"; }else{ 
				echo "<a href='?mod=viewcatproducts&amp;path=".$row_bread['node_id']."'>".$row_bread['node_name']."</a>"; } ?> 

		</p>
</div>
<div class="clear"></div>
<div class="grid_6">
<input type="hidden" id="folder" name="folder" value="<?php echo $folder."/";?>" />
        <p> 
    	<label>
       	Nama Produk
        </label>
    	<input name="nama" type="text" class="text" id="nama" size="50" value="<?php echo $row['name'];?>" /> 
		</p>

        <p>
    	<label>
       	Berat ( KG )
        </label>
        <input type="text" name="berat" id="berat" value="<?php echo $row['berat']; ?>"  />
        </p>
        
        <!--
        <p>
    	<label>
       	Quantity 
        </label>
		<input name="qty" id="qty" type="text" value="<?php echo $row['qty'];?>" />
        </p>
        -->


        <!--<p>
    	<label>
       	Simple 
        </label>
        <textarea name="simple" id="simple" rows="2" /><?php echo $row['simple'];?></textarea>
        </p> -->
        
        <p>
    	<label>
       	Size (pisahkan dengan ';' tanpa spasi)
        </label>
        <textarea name="tag" id="tag" rows="2" /><?php echo $row['tag'];?></textarea>
        </p>
        
        <p>
    	<label>
       	Color (pisahkan dengan ';' tanpa spasi)
        </label>
        <textarea name="atribut" id="atribut" rows="2" /><?php echo $row['atribut'];?></textarea>
        </p>

        <p>
    	<label>
       	Merek
        </label>
        <input type="text" name="merek" id="merek" value="<?php echo $row['merek'];?>"  />
        </p>


</div>
<div style="overflow: hidden; background: none repeat scroll 0% 0% rgb(0, 0, 0); opacity: 0.6; position: absolute; z-index: 2; visibility: visible;" id="r"></div>
                                                  
                                                  
<div class="grid_4">
        <p>
    	<label>
       	Harga ( Rupiah )
        </label>
        <input type="text" name="harga" id="harga" value="<?php echo $row['price'];?>"  />
        </p>

         <p style="display:none">
         <label> Harga Special (Rupiah) </label> 
         <input name="hargaspecial" id="hargaspecial" value="<?php echo $row['spesial']?>">
		 <?php  if($row['special']==0){
		echo '<input type="hidden" name="special" id="special" value="Y">';	 
		}else if ($row['special']>0){
		echo '<input type="hidden" name="special" id="special" value="N">';	
		}
		
		?>
         </p>

        <p style="display:none;">
    	<label>
       	Discount ( % )
        </label>
        <input type="text" name="disc" id="disc" value="<?php echo $row['disc'];?>"  />
        </p>

        <p>
    	<label>
       	Tanggal
        </label>
        <br />
        <input type="text"  name="inputDate" id="inputDate" value="<?php echo ddmmyyyy($row['tanggal']);?>" />
        </p>

        <p>
    	<label>
       	Status
        </label><br />
        <select name="status" id="status">
        <option value="Y" <?php if($row['status']=='Y'){echo 'selected="selected"';}?>>Y</option>
        <option value="N" <?php if($row['status']=='N'){echo 'selected="selected"';}?>>N</option>
        </select> 
        <input name="path" type="hidden" class="text" id="path"value="<?php echo $_GET['path'];  ?>" />
		</p>


       	<input type="checkbox" name="new" id="new" value="<?php echo $row['new'];?>" <?php if ($row['new']=='Y'){echo 'checked="checked"';}?>/><label>New Product</label>
        
        <br />
        
        <input type="checkbox" name="featured" id="featured" value="<?php echo $row['featured']; ?>" <?php if ($row['featured']=='1'){echo 'checked="checked"';}?>/><label>Featured Product</label>
        
        <br />
        
        <input type="checkbox" name="terlaris" id="terlaris" <?php if ($row['terlaris']=='1'){echo 'checked="checked"';}?>/><label>Terlaris</label>

</div>

<div class="grid_6">
<?php
$sumber	= explode("/",$row['images']);
$jumlah = count($sumber);
$i =0;

for($i=0;$i<=($jumlah-1);$i++){
	if($i==$jumlah-1){
		$judul_images = $sumber[$i];	
	}	
}
?>
<label>
Gambar  <span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
         <input type="hidden" class="text" name="image1" id="image1" size="50" value="<?php echo $row['images'];?>" onchange="ganti_gambar();" />
         <input type="hidden" class="text" name="ori" id="ori" size="50" value="<?php echo $row['images_large'];?>" />
        <script type="text/javascript" src="common/mcimage/js/mcimagemanager.js"></script>

</label>
    	<span class="label-lapis2"></span>        </label><br />
		<input type="hidden" name="file" id="file" value="<?php echo $judul_images;?>" />
        <span id="hasil" style="vertical-align:text-top"> <?php echo $judul_images;?></span>
		<span id="entry_file"><input type="file" name="fileToUpload" class="cssfile" id="fileToUpload" size="33" onChange="return ajaxFileUpload();" /></span><span id="proses"><img src="images/loader4.gif" alt="Processing" /></span>
        <img style="cursor:pointer; margin-right:20px; margin-bottom:-5px; margin-left:10px;" src="images/but_del.gif" id="tombolhapus" name="tombolhapus" />
    <div class="success" style="display: none;"></div>


<table width="100%" style="margin:px; padding:0px;" border="0">
<tr>
<td width="60%" height="262">
<table width="55%" style="margin:0px; padding:0px;" border="0">
<tr>
<td align="center" valign="middle">
</td>
</tr>
<tr>
<td height="228" align="center" valign="middle"><div style="border:10px solid #ccc; margin:0px; padding:0px; width:180; height:160;overflow:hidden;"><span id="frame1">
<img id="thumb" width="180" height="202" src="<?php if ($row['images']==''){echo 'images/blank.jpg';}else if ($row['images']!=''){echo $row['images'];}?>" />
</span></div>
</td>
</tr>
</table>
</td>
<td width="20%">
    <div style="display:none;">
        <table width="70%" style="margin:0px; padding:0px;" border="0">
        <tr>
            <td align="center" valign="middle"><label>
            Additional
            </label>
            </td>
        </tr>
        <tr>
            <td height="76" align="center" valign="middle">
            <span id="frame_add1">
            <img style="border:10px solid #ccc" id="thumb" width="50" height="50" src="<?php if($row['add1']==''){echo 'images/blank.jpg';}else if($row['add1']!=''){echo $row['add1'];}?>" />
            </span>
            <input type="hidden" name="add1" id="add1" onchange="image_add1()" value="<?php echo $row['add1']; ?>"/>
            </td>
        </tr>
        <tr>
            <td height="76" align="center" valign="middle">
            <span id="frame_add2">
            <img style="border:10px solid #ccc" id="thumb" width="50" height="50" src="<?php if($row['add2']==''){echo 'images/blank.jpg';}else if($row['add2']!=''){echo $row['add2'];}?>" />
            </span>
            <input type="hidden" name="add2" id="add2" onchange="image_add2();" value="<?php echo $row['add2'];?>" />
    
            </td>
        </tr>
        <tr>
            <td height="76" align="center" valign="middle">
            <span id="frame_add3">
            <img style="border:10px solid #ccc" id="thumb" width="50" height="50" src="<?php if($row['add3']==''){echo 'images/blank.jpg';}else if($row['add3']!=''){echo $row['add3'];}?>" />
            </span>
            <input type="hidden" name="add3" id="add3" onchange="image_add3()" value="<?php echo $row['add3']; ?>"/></td>
        </tr>
    </table>
    </div>
</td>

<td width="20%">
    <div style="display:none;">
        <table width="20%" style="margin:0px; padding:0px;" border="0">
        <tr>
        <td align="center" valign="middle"></td>
        </tr>
        <tr>
        <td height="80" align="center" valign="middle">
        <span  name="viewgambar_add" id="viewgambar_add" onclick="mcImageManager.open('simpan','add1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span><br /><br />
        <span id="del_add1" name= "del_add1" onclick="del_add1();return false"><img src="images/but_del.gif" width="18" height="18" /></span>
        </td>
        </tr>
        <tr>
        <td height="75" align="center" valign="middle">
        <span  name="viewgambar_add" id="viewgambar_add" onclick="mcImageManager.open('simpan','add2','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span><br /><br />
        <span id="del_add1" name= "del_add1" onclick="del_add2();return false"><img src="images/but_del.gif" width="18" height="18" /></span>
        </td>
        </tr>
        <tr>
        <td height="85" align="center" valign="middle">
        <span  name="viewgambar_add" id="viewgambar_add" onclick="mcImageManager.open('simpan','add3','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span><br /><br />
        <span id="del_add1" name= "del_add1" onclick="del_add3();return false"><img src="images/but_del.gif" width="18" height="18" /></span>
        </td>
        </tr>
        </table>
    </div>
</td>
</tr>
</table>

</div>


<div class="clear"></div>


</fieldset>

        <p>
        <textarea name="description" style="width:98%" rows="4" id="description"><?php echo $row['description'];?></textarea>  
		</p>
        
</form>
</div>
<div class="clear"></div>
