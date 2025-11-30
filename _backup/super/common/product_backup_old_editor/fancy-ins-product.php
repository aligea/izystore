<html>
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
<h2>Insert Product</h2>
<form method="post" enctype="multipart/form-data" action="common/product/submitInsProduct.php" target="iframesubmit">
<table border="1" cellpadding="5">
	<tr>
    	<td colspan="3"><h4 id="loadinfo"></h4></td>
    </tr>
	<tr style="display:none;">
    	<td>Parent</td>
        <td> : </td>
        <td>
	        <input type="text" name="idAyah" value="<?php echo($_GET["idParent"]); ?>" />
        </td>
    </tr>
    <tr>
    	<td>Nama Produk</td>
        <td> : </td>
        <td>
	        <input type="text" class="txtinput m-left10 m-bottom10" name="namaProduk" style="width:92%" />
        </td>
    </tr>
    <tr>
    	<td>Harga</td>
        <td> : </td>
        <td>
	        <input type="text" class="txtinput m-left10 m-bottom10" name="hargaProduk" style="width:92%" />
        </td>
    </tr>
    <tr>
    	<td>Upload Image</td>
        <td> : </td>
        <td>
        	<input type="file" class="txtinput m-left10 m-bottom10" name="image" />
        </td>
    </tr>
    <tr>
    	<td style="vertical-align:top">Simple</td>
        <td style="vertical-align:top"> : </td>
        <td style="vertical-align:top">
            <textarea class="txtinput m-left10 m-bottom10" name="simpleProduk" style="width:92%"></textarea>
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