<link rel="stylesheet" href="css/view.css" type="text/css" />
<link rel="stylesheet" href="css/tab-viewdata.css" type="text/css" />
<?php
	function getCategory($parentId){
		$sql_cat	= "SELECT * FROM tb_catgallery WHERE parent_id = " . $parentId;
		$res_cat	= mysql_query($sql_cat);
		echo("\t<ul>\n");
		while($ds_cat = mysql_fetch_array($res_cat)){
				if($parentId == 0){
					echo("\t<li class='kategori'><a href='common/gallery/iframeThumbnail.php?id=" . $ds_cat["id"] . "' target='iframeThumbnail' onclick='sendIdCat(" . $ds_cat["id"] . ");'>" . $ds_cat["name"] . "</a>");
				}
				else{
					echo("\t<li class='subkategori'><a href='common/gallery/iframeThumbnail.php?id=" . $ds_cat["id"] . "' target='iframeThumbnail' onclick='sendIdCat(" . $ds_cat["id"] . ");'>" . $ds_cat["name"] . "</a>");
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
$(function() {
        $('.gallery a').lightBox();
});

function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row

var p="gallery";
	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		var goUrl= "query/delData.php?p="+p+"&id="+id;
		window.location = goUrl;}
		});
	}
	
	function sendIdCat(idCat){
		$("#idCat").val(idCat);
		// kemudian kita set active category
		$.ajax({
			type	: "POST",
			url		: "query/getCatGalleryName.php",
			data	: "id=" + idCat,
			success	: function(r){
				$("#namaCat").val(r);
			}
		});
	}
	
	$(document).ready(function(){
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
	});
	
</script>


<div class="dashboard">
<div class="grid_15">
<h2>Maintenance Data Gallery</h2>
</div>
<div class="clear"></div>
<!-- Here is gonna be the tab -->
<ul class="css-tabs" id="navigation">
    <li class="selected"><a id="all" href="?mod=viewcatproducts" >TABLE VIEW</a></li>
    <li><a id="viewproduk"   href="#">View</a></li>
    <li class="shadow"></li>
</ul>
<!-- ************************* -->
<div id="content" >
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
                <input class="txtinput fleft m-right5" type="text" id="namaCat" style="width:200px;" />
                <button class="izy_addcat south fleft m-right5" title="Add Category Gallery / Tambah Kategori Galeri" id="addCat"></button>
                <button class="izy_add south fleft" title="Add Gallery / Tambah Galeri" id="addGal"></button>
                <input type="hidden" value="Tambah Category" id="addCat">
                <input type="hidden" value="Tambah Image" />
                <input type="text" id="idCat" style="display:none;" />
            <div class="clear"></div>
            </div>
            <div class="clear"></div>
            <iframe width="100%" height="500px" src="#" name="iframeThumbnail" id="iframeThumbnail"></iframe>
            </div>
    
        </td>
        <!------------->
    </tr>
    </table>
</div>
</div>
<div class="clear"></div>
