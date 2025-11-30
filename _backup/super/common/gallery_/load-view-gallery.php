<link rel="stylesheet" href="css/view.css" type="text/css" />
<?php
	include("../../koneksi/koneksi.php");
	function getCategory($parentId){
		$sql_cat	= "SELECT * FROM tb_catgallery WHERE parent_id = " . $parentId;
		$res_cat	= mysql_query($sql_cat) or die(mysql_error());
		echo("\t<ul>\n");
		while($ds_cat = mysql_fetch_array($res_cat)){
				if($parentId == 0){
					echo("\t<li class='kategori'><a class='cat_active' href='common/gallery/iframeThumbnail.php?id=" . $ds_cat["id"] . "' target='iframeThumbnail' onclick='sendIdCat(" . $ds_cat["id"] . ", this);'>" . $ds_cat["name"] . "</a>");
				}
				else{
					echo("\t<li class='subkategori'><a class='cat_active' href='common/gallery/iframeThumbnail.php?id=" . $ds_cat["id"] . "' target='iframeThumbnail' onclick='sendIdCat(" . $ds_cat["id"] . ", this);'>" . $ds_cat["name"] . "</a>");
				}
				// 1. WE CHECK WEATHER IT HAS CHILDREN?
				$sql_cari_anak	= "SELECT * FROM tb_catgallery WHERE parent_id = " . $ds_cat["id"];
				$res_cari_anak	= mysql_query($sql_cari_anak);
				if(mysql_num_rows($res_cari_anak) > 0)
					getCategory($ds_cat["id"]);
				// END 1.
				echo("</li>\n");
		}
		echo("\t</ul>\n");
	}
?>
<script type="text/javascript">
$(document).ready(function(){
		$("#addGal").hide();
		$("#deleteGal").hide();
		
		$("#addCat").click(function(){
			var idParent	= $("#idCat").val();
			$.fancybox({
				href	: "common/gallery/fancy-ins-catgallery.php?idParent=" + idParent
			});
		});
		
		$("#addGal").click(function(){
			var idParent	= $("#idCat").val();
			$.fancybox({
				href	: "common/gallery/fancy-ins-gallery.php?idParent=" + idParent
			});
		});
		
		$("#deleteGal").click(function(){
			var id = $("#idCat").val();
			jConfirm("Anda yakin ingin hapus?", "Perhatian", function(r){
				if(r){
					$.ajax({
						type : "POST",
						url : "query/ajaxDeleteCatGallery.php",
						data : "id=" + id,
						success : function(r){
							if(r == 0)
								document.location.href = "";
							else
								jAlert("Maaf, kategori ini berisi subkategori atau gallery didalamnya<br>Hapus gagal", "Perhatian");
							//alert(r);
						}
					});
				}
			});
		});
		
		$("#editGal").click(function(){
			// KHUSUS UNTUK JLIM !!!
			// pertama kita cari parent id nya
			/*$.ajax({
				type : "POST",
				url : "query/getCatGalParentId.php",
				data : "id=" + $("#idCat").val(),
				success : function(r){
					document.location.href = "?mod=updsubcatgallery&id=" + $("#idCat").val() + "&idview=" + r;
				}
			});*/
			//document.location.href = "?mod=updcatgallery&id=" + $("#idCat").val() + "&tipe=parent";
			if($("#idCat").val() == "" || $("#idCat").val() == "0"){
				jAlert("Pilih kategori untuk diedit");
			}
			else{
				$.fancybox({
					href	: "common/gallery/fancy-upd-catgallery.php?id=" + $("#idCat").val()
				});
			}
			// ----------------------------------
		})
	});
	
	function editGambar(id){
		// KHUSUS UNTUK JLIM !!!
		// kita cari dia di id gallery mana
		/*$.ajax({
			type : "POST",
			url : "query/getGalParentId.php",
			data : "id=" + id,
			success : function(r){
				document.location.href = "index.php?mod=updgallery&id=" + id + "&idview=" + r;
				//alert(r);
			}
		});*/
		// --------------------------------
		//document.location.href = "../../index.php?mod=updcatgallery&id=" + id + "&tipe=anak";
		$.fancybox({
					href	: "common/gallery/fancy-upd-gallery.php?id=" + id
				});
		//alert(id);
	}
	
	function backRoot(){
		$("#idCat").val(0);
		$("#addGal").hide();
		$("#deleteGal").hide();
		$("#addCat").show();
		$("#namaCat").val("");
		$(".cat_active").each(function(){
			$(this).removeClass("aktif");
		});
	}
	function showFancy(image){
		//alert(image);
		$.fancybox({
			href : image
		});
	}
	function goRotateKiri(img){
	$.ajax({
		type : "POST",
		url : "query/rotate_kanan.php",
		data : "img=" + img,
		success : function(r){
			//alert(r);
			//document.location.href = "";
			document.getElementById('iframeThumbnail').contentDocument.location.reload(true);
		}
	});
	//alert(img);
}
function goRotateKanan(img){
	$.ajax({
		type : "POST",
		url : "query/rotate_kiri.php",
		data : "img=" + img,
		success : function(r){
			//alert(r);
			//document.location.href = "";
			document.getElementById('iframeThumbnail').contentDocument.location.reload(true);
		}
	});
	//alert(img);
}
</script>
<table width="100%" cellpadding="100" cellspacing="10">
    <tr>
        <!-- catgallery -->
        <td valign="top" width="30%" class="pad10">
        <h3 class="headingview">Category Gallery</h3>
        <div class="side_contentview" style="margin:0;">
            <?php getCategory(0); ?>
        </div>    
        </td>
        <!---------------->
        
        <!-- gallery -->
        <td id="imageCont">
        <h3 class="headingview">View Gallery</h3>
            <div class="contentview">
            <div class="but_datalist m-bottom10">
                <div class="fleft m-right5" style="margin-top:5px;">Active Category :</div>
                <input class="txtinput fleft m-right5" type="text" id="namaCat" readonly="readonly" style="width:200px;" />
                <button class="izy_addcat south fleft m-right5" title="Add Category Gallery / Tambah Kategori Galeri" id="addCat"></button>
                <button class="izy_add south fleft m-right5" title="Add Gallery / Tambah Galeri" id="addGal"></button>
                <button class="izy_edit south fleft m-right5" title="Edit Kategori" id="editGal"></button>
                <button class="izy_delete south fleft m-right5" title="Delete Kategori" id="deleteGal"></button>
                <button class="izy_root south fleft" title="Back to Root / Kembali ke Atas" id="backRoot" onclick="backRoot();"></button>
                <input type="hidden" value="Tambah Category" id="addCat">
                <input type="hidden" value="Tambah Image" />
                <input type="text" id="idCat" style="display:none;" />
            <div class="clear"></div>
            </div>
            <div class="clear"></div>
            <iframe width="100%" height="500px" src="" name="iframeThumbnail" id="iframeThumbnail"></iframe>
            </div>
    
        </td>
        <!------------->
    </tr>
    </table>