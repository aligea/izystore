<html>
<link rel="stylesheet" type="text/css" href="css/button.css" media="screen" />
<script type="text/javascript">
function goSubmit(){
	$("#loadinfo").html("Please wait...");
}
function finish(){
	//$("#loadinfo").html("Selesai..");
	document.getElementById('iframeThumbnail').contentDocument.location.reload(true);
	$.fancybox.close();
	jAlert('Data sudah berhasil disimpan', 'Pesan');
	//document.location.href = "";
}
</script>
<body>
<div class="fancy_insdata">
<h2>Insert Gallery</h2>
<form method="post" enctype="multipart/form-data" action="common/gallery/submitInsGallery.php" target="iframesubmit">
<table border="1" cellspacing="5">
	<tr style="display:none;">
    	<td>Parent</td>
        <td> : </td>
        <td>
	        <input type="text" name="idAyah" value="<?php echo($_GET["idParent"]); ?>" style="display:none;" />
        </td>
    </tr>
    <tr>
    	<td>Nama Gambar</td>
        <td> : </td>
        <td>
	        <input class="txtinput m-left10 m-bottom10" type="text" name="namaCat" style="width:92%;" />
        </td>
    </tr>
    <tr>
    	<td>Upload Image</td>
        <td> : </td>
        <td>
        	<input class="txtinput m-left10 m-bottom10" type="file" name="image" style="width:50%;" />
        </td>
    </tr>
    <tr>
    	<td style="vertical-align:top;">Keterangan</td>
        <td style="vertical-align:top;"> : </td>
        <td>
        	<textarea class="txtinput m-left10 m-bottom10" name="keterangan" cols="50" rows="4" id="keterangan" style="width:92%;"></textarea>
        </td>
    </tr>
    <tr>
    	<td colspan="3">
        	<input class="tombol izy_save" type="submit" value="" />
        </td>
    </tr>
</table>
</form>
<iframe src="#" name="iframesubmit" style="display:none;"></iframe>
</div>
</body>
</html>