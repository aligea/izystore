<script type="text/javascript">
$(document).ready(function(){
	$("#frmAddCat").submit(function(){
		var idParent	= $("#idParentGal").val();
		var namaCat		= $("#namaCatGal").val();
		//alert("parent : " + idParent + "\n" + "cat : " + namaCat);
		$.ajax({
			type	: "POST",
			url		: "query/updateCatProducts.php",
			data	: "id=" + idParent + "&category=" + namaCat + "&method=2",
			success	: function(r){
				document.location.href = "";
				//alert("idParent=" + idParent + "&namaCat=" + namaCat);
				//alert(r);
			}
		});
		return false;
	});
});
</script>
<?php
	include("../../koneksi/koneksi.php");
	$sql = "SELECT * FROM tb_catproducts WHERE id = " . $_GET["id"];
	$res = mysql_query($sql);
	$ds = mysql_fetch_array($res);
?>
<div class="fancy_insdata">
    <h2>Update Product Category</h2>
    <form method="post" id="frmAddCat">
    <table border="1">
        <tr style="display:none;">
            <td>ID</td>
            <td> : </td>
            <td>
                <input type="text" id="idParentGal" value="<?php echo($_GET["id"]); ?>" />
            </td>
        </tr>
        <tr>
            <td><p>Nama Kategori</p></td>
            <td><p> : </p></td>
            <td>
                <p><input type="text" class="txtinput" id="namaCatGal" size="30" value="<?php echo($ds["name"]); ?>" /></p>
            </td>
        </tr>
        <tr>
            <td colspan="3">
        	<input class="tombol izy_save" type="submit" value="" />
            </td>
        </tr>
    </table>
    </form>
</div>
