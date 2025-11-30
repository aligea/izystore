<script type="text/javascript" src="../../js/jquery-1.5.2.min.js"></script>
<script type="text/javascript" src="../../js/jquery.alerts.js"></script>
<link rel="stylesheet" type="text/css" href="../../css/dialog/jquery.alerts.css" />
<script type="text/javascript">
function callTop(image){
	window.top.window.showFancy(image);
}
function showButDel(id){
	$("#butdel" + id).show();
}
function hideButDel(id){
	$("#butdel" + id).hide();
}
function showTT(id){
	$("#thumbnail_tool" + id).show();
}
function hideTT(id){
	$("#thumbnail_tool" + id).hide();
}
function hapusGambar(id){
	jConfirm("Anda yakin akan menghapus gambar?", "Perhatian", function(r){
		if(r){
			//jAlert("OK BRO");
			$.ajax({
				type : "POST",
				url : "../../query/ajaxDeleteProduct.php",
				data : "id=" + id,
				success : function(r){
					document.location.href = "";
				}
			});
		}
	});
}
function goRotateKiri(img){
	/*$.ajax({
		type : "POST",
		url : "../../query/rotate_kanan.php",
		data : "img=" + img,
		success : function(r){
			//alert(r);
			document.location.href = "";
		}
	});*/
	//alert(img);
	window.top.window.goRotateKiri(img);
}
function goRotateKanan(img){
	/*$.ajax({
		type : "POST",
		url : "../../query/rotate_kiri.php",
		data : "img=" + img,
		success : function(r){
			//alert(r);
			document.location.href = "";
		}
	});*/
	//alert(img);
	window.top.window.goRotateKanan(img);
}
function editGambar(id){
	window.top.window.editGambar(id);
}
</script>
<div>
<ul style="margin:0; padding:0; background-color:#d7e5e6; border: 1px inset #b7cad7; padding:8px;">
<?php
	include("../../koneksi/koneksi.php");
	
	//echo($_GET["id"]);
	$id_cat		= $_GET["id"];
	$sql_gal	= "SELECT A.*
					FROM
						tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
					WHERE B.category_id = " . $id_cat . " ORDER BY A.id DESC";
	$res_gal	= mysql_query($sql_gal);
	while($ds_gal = mysql_fetch_array($res_gal)){
		$image = str_replace("../", "", $ds_gal["images"]);
		echo("<li style='list-style:none; float:left; width:130px; height:81px; background-color:#fff; padding:5px; margin:10px; margin-right:10px; cursor:pointer; border:1px solid #b7cad7;'><div style='height:81px; overflow:hidden;'>
		<img src='../../images/but_del.gif' style='position:absolute; margin-left:-10px; margin-top:-10px; display:none;' id='butdel" . $ds_gal["id"] . "' onmouseover='showButDel(" . $ds_gal["id"] . ")' onmouseout='hideButDel(" . $ds_gal["id"] . ")' onclick='hapusGambar(" . $ds_gal["id"] . ")' />
		<table width='130' cellpadding='2' id='thumbnail_tool" . $ds_gal["id"] . "' style='position:absolute; margin-top:59px; margin-left:0px; background:url(../../images/bg_transparan.png); display:none;' onmouseover='showTT(" . $ds_gal["id"] . ");' onmouseout='hideTT(" . $ds_gal["id"] . ")'><tr>
		<td align='center'><img title='Rotate Left' src='../../images/but_rotate-left.png' onclick='goRotateKiri(\"" . $ds_gal["images"] . "\");' /></td>
		<td align='center'><img title='Rotate Right' src='../../images/but_rotate-right.png' onclick='goRotateKanan(\"" . $ds_gal["images"] . "\");' /></td>
		<td align='center'><img title='Edit Image' src='../../images/but_edit-thumbnail.png' onclick='editGambar(" . $ds_gal["id"] . ");' /></td>
		</tr></table>
		<img title='" . $ds_gal["name"] . "' src=../../../query/crop.php?file=" . $image . "&w=130 onmouseover='showButDel(" . $ds_gal["id"] . "); showTT(" . $ds_gal["id"] . ");' onmouseout='hideButDel(" . $ds_gal["id"] . "); hideTT(" . $ds_gal["id"] . ");' onclick=callTop('" . $ds_gal["images"] . "');></div></li>");
		//echo("<li style='list-style:none; float:left; width:130px; height:81px; background-color:#fff; padding:5px; margin:10px; margin-right:10px; border:1px solid #b7cad7;'><img src=" . $ds_gal["images"] . " width='130' height='81'><br>" . $ds_gal["images"] . "</li>");
	}
?>
<div style="clear:both;"></div>
</ul>
</div>
