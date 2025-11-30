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

<script type="text/javascript" src="js/editor/fckeditor.js"></script>

<script type="text/javascript">
window.onload = function()
{
	var oFCKeditor = new FCKeditor( 'keterangan' ) ;
	oFCKeditor.Height = 300;
	oFCKeditor.BasePath	= "js/editor/" ;
	oFCKeditor.ReplaceTextarea() ;

}


function ClearContent()
{
    var oEditor = FCKeditorAPI.GetInstance('keterangan');
    oEditor.SetHTML("");
}
</script>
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

// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var id		    		= <?php echo $_GET['id']; ?>;
	var nama	    		= $('#nama').attr('value');
  	var images		   		= $("#image1").attr('value');  // 1. Upload File - Simpan nama File yang mau diupload ke Variabel imagelogo
	var oFCKeditor 			= FCKeditorAPI.GetInstance('keterangan');
	var keterangan 			= oFCKeditor.GetData();
	var tipe				= "<?php echo($_GET["tipe"]); ?>";
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
			var that = $("#izy_submit").busy(); 
			$.ajax({
			type: "POST",
			url: "query/updateGallery.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "id=" + id + "&nama=" + nama + "&images=" + images + "&tipe=" + tipe,
			success: function(r){
				//alert(r);
				jAlert('Data sudah berhasil disimpan', 'Pesan');
				that.busy('hide');
				//alert(r);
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
            images1: {
                required: true,
            },
            nama: {
                required: true
            },
},
        messages: {
            images1: {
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
<?php
if($_GET["tipe"] == "parent")
	$sqlgall="select * from tb_catgallery where id='".$_GET['id']."'";
else
	$sqlgall="select * from tb_gallery where id='".$_GET['id']."'";
$qrygall=mysql_query($sqlgall);
$rowgall=mysql_fetch_array($qrygall);
?>
<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3 class="m-left10">Update Category Gallery</h3>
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
       	<label>Nama</label>        
        <input style="margin-top:3px;" type="text" id="nama" class="text" value="<?php echo($rowgall['name']); ?>" />
		</p>
       
                
</div>

<div class="grid_6">        
<table width="55%">
    <tr valign="top">
      <td><div class="m-bottom10"><label> Gambar <span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
        <input type="hidden" class="text" name="image1" id="image1" size="50" value="<?php echo $rowgall['images']; ?>" onchange="ganti_gambar();" />
        <script type="text/javascript" src="common/mcimage/js/mcimagemanager.js"></script>
      </label></div></td>
    </tr>
    <tr>
      <td><span id="frame1" > <img style="border:10px solid #ccc; margin:0px; padding:0px;" id="thumb" width="180" height="180" src="<?php if(empty($rowgall['images']))echo("images/blank.jpg"); else echo($rowgall['images']); ?>" /> </span></td>
    </tr>
  </table>
</div>
<div class="clear"></div>       

<div class="grid_16" style="display:none;">
        <p>
    	<label>
       	Keterangan
        </label>
        <textarea name="keterangan" id="keterangan" cols="45" rows="5"><?php echo $rowgall['keterangan'];?></textarea>
		</p>
 </div>       
</fieldset>
</form>
</div>
<div class="clear"></div>
