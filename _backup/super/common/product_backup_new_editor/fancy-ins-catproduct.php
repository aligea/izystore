<script type="text/javascript">
$(document).ready(function(){
	$("#frmAddCat").submit(function(){
		var idParent	= $("#idParentGal").val();
		var namaCat		= $("#namaCatGal").val();
		//alert("parent : " + idParent + "\n" + "cat : " + namaCat);
		$.ajax({
			type	: "POST",
			url		: "query/insertCatProduct.php",
			data	: "idParent=" + idParent + "&namaCat=" + namaCat,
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
<div class="fancy_insdata">
    <h2>Insert Category Product</h2>
    <form method="post" id="frmAddCat">
    <table border="1">
        <tr style="display:none;">
            <td>Parent</td>
            <td> : </td>
            <td>
                <input type="text" id="idParentGal" value="<?php echo($_GET["idParent"]); ?>" />
            </td>
        </tr>
        <tr>
            <td>Nama Kategori</td>
            <td> : </td>
            <td>
                <input type="text" class="txtinput m-left10 m-bottom10 m-right10" id="namaCatGal" style="width:92%;" />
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
