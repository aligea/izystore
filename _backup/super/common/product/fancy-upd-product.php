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
<?php
	include("../../koneksi/koneksi.php");
	$sql = "SELECT * FROM tb_products WHERE id = " . $_GET["id"];
	$res = mysql_query($sql);
	$ds = mysql_fetch_array($res);
?>
<h2>Update Product</h2>
<form method="post" enctype="multipart/form-data" action="common/product/submitUpdProduct.php" target="iframesubmit">
<table border="1" cellpadding="5">
	<tr>
    	<td colspan="3"><h4 id="loadinfo"></h4></td>
    </tr>
	<tr style="display:none;">
    	<td>Parent</td>
        <td> : </td>
        <td>
	        <input type="text" name="id" value="<?php echo($_GET["id"]); ?>" />
        </td>
    </tr>
    <tr>
    	<td>Nama Produk</td>
        <td> : </td>
        <td>
	        <input type="text" class="txtinput m-left10 m-bottom10" name="namaProduk" style="width:92%" value="<?php echo($ds["name"]); ?>" />
        </td>
    </tr>
    <tr>
    	<td>Harga</td>
        <td> : </td>
        <td>
	        <input type="text" class="txtinput m-left10 m-bottom10" name="hargaProduk" style="width:92%" value="<?php echo($ds["price"]); ?>" />
        </td>
    </tr>
    <tr>
    	<td>Upload Image</td>
        <td> : </td>
        <td>
        	<input type="file" class="txtinput m-left10 m-bottom10" name="image" /><br />
            <span style="color:red">*) Upload gambar produk hanya jika ingin mengganti gambar yang lama dengan yang baru</span>
        </td>
    </tr>
    <tr>
    	<td style="vertical-align:top">Simple</td>
        <td style="vertical-align:top"> : </td>
        <td style="vertical-align:top">
            <textarea class="txtinput m-left10 m-bottom10" name="simpleProduk" style="width:92%"><?php echo($ds["simple"]); ?></textarea>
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