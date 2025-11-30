<link rel="stylesheet" href="css/view.css" type="text/css" />
<link rel="stylesheet" href="css/tab-viewdata.css" type="text/css" />
<?php
	function getCategory($parentId){
		$sql_cat	= "SELECT * FROM tb_catgallery WHERE parent_id = " . $parentId;
		$res_cat	= mysql_query($sql_cat);
		echo("\t<ul>\n");
		while($ds_cat = mysql_fetch_array($res_cat)){
				if($parentId == 0){
					echo("\t<li class='kategori'><a class='theA' href='common/gallery/iframeThumbnail.php?id=" . $ds_cat["id"] . "' target='iframeThumbnail' onclick='sendIdCat(" . $ds_cat["id"] . ");'>" . $ds_cat["name"] . "</a>");
				}
				else{
					echo("\t<li class='subkategori'><a class='theA' href='common/gallery/iframeThumbnail.php?id=" . $ds_cat["id"] . "' target='iframeThumbnail' onclick='sendIdCat(" . $ds_cat["id"] . ");'>" . $ds_cat["name"] . "</a>");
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

//var p="gallery";
	function hapus(id, tipe){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
			if(r){
				var p;
				var goUrl;
				if(tipe == "parent"){
					//p = "catgallery";
					//goUrl= "query/delData.php?p="+p+"&id="+id+"&pp=gallery";
					
					
					$.ajax({
						type : "POST",
						url : "query/ajaxDeleteCatGallery.php",
						data : "id=" + id,
						success : function(r){
							if(r == 0)
								$("#tr" + id).fadeOut("slow");
							else
								jAlert("Maaf, kategori ini berisi subkategori atau gallery didalamnya<br>Hapus gagal", "Perhatian");
							//alert(r);
						}
					});
				}
				else{
					//p = "gallery";
					//goUrl= "query/delData.php?p="+p+"&id="+id;
					$.ajax({
						type : "POST",
						url : "query/ajaxDeleteGallery.php",
						data : "id=" + id,
						success : function(r){
							$("#tr" + id).fadeOut("slow");
						}
					});
				}
				//var goUrl= "query/delData.php?p="+p+"&id="+id;
			}
		});
	}
	
	function sendIdCat(idCat, elm){
		$("#idCat").val(idCat);
		// 1. kemudian kita set active category
		$.ajax({
			type	: "POST",
			url		: "query/getCatGalleryName.php",
			data	: "id=" + idCat,
			success	: function(r){
				$("#namaCat").val(r);
			}
		});
		// end 1. ------------------------------
		
		// 2. now we hide the #addCat or #addGal button according to the condition
		$.ajax({
			type : "POST",
			data : "id=" + idCat,
			url : "query/galleryHiddenButton.php",
			success : function(r){
				//alert("Hidden " + r);
				if(r == 0){
					$("#addCat").show();
					$("#addGal").show();
				}
				else if(r == 1){
					$("#addCat").show();
					$("#addGal").hide();
					$("#deleteGal").show();
				}
				else if(r == 2){
					$("#addCat").hide();
					$("#addGal").show();
					$("#deleteGal").show();
				}
			}
		});
		// end 2. ----------------------------------------------------------------
		
		// 3. aktivate the 'aktif' class for selected link
		$(".cat_active").each(function(){
			$(this).removeClass("aktif");
		});
		$(elm).addClass("aktif");
		// end 3. ----------------------------------------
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
		
		$("ul#navigation li a").click(function() {
			$("ul#navigation li").removeClass("selected");
			$(this).parents().addClass("selected");			
		});
	});
	
	function viewgallery(){
		$("#breadcrumbs").hide();
		$("#tombolTambah").hide();
		$("#content").html("<div style='position:absolute;padding-top:20px; float:left; top:0px; color:white; text-align:center; margin:0 auto; width:900px;'><img src='images/loader.gif' width='40'> Waiting....</div>");
	
		$("#content").slideUp('fast', function(){ 
		$("#content").load("common/gallery/load-view-gallery.php").slideDown("fast");
		});
	}
	
</script>


<div class="dashboard">
<div class="grid_13">
<h2>Maintenance Data Gallery</h2>
</div>

<?php
$tipe = "parent";
if(!isset($_GET["parent"]))
	$parent = 0;
else
	$parent = $_GET["parent"];
$sql="select * from tb_catgallery WHERE parent_id = " . $parent;

// cek apakah dia punya gallery didalamnya. klo punya berarti jangan tampilkan kategori lagi, tapi tampilkan gallery langsung
$sql_cek_anak = "SELECT A.*
					FROM tb_gallery A INNER JOIN tb_gallery_catgallery B ON A.id = B.gallery_id
					WHERE B.category_id = " . $parent;
//echo($sql_cek_anak);
$res_cek_anak = mysql_query($sql_cek_anak);
if(mysql_num_rows($res_cek_anak) > 0){
	$sql = $sql_cek_anak;
	$tipe = "anak";
}
if($tipe == "parent"){
	$cika_sql = $sql;
	if(mysql_num_rows(mysql_query($cika_sql)) == 0)
		$tipe = "atp";
}
// --------------------------------------------------------------------------------------------------------------------------
?>


<div class="grid_3" id="tombolTambah">
    <p class="m-right30 m-top20" align="right">
    <!--<button class="izy_back east" title="Back / Kembali"></button>-->
    <?php if($tipe == "parent" || $parent == 0 || $tipe == "atp"){ ?>
    <button class="izy_addcat east" title="Add Category / Tambah Kategori Gallery" onclick='window.location="?mod=inscatgallery&parent_id=<?php echo($_GET["parent"]); ?>";'></button>
    <?php 
		}
		if($tipe == "anak" || $tipe == "atp"){
	 ?>
    <button class="izy_add east" title="Add Product / Tambah Gallery" onclick='window.location="?mod=insgallery&parent_id=<?php echo($_GET["parent"]); ?>";'></button> <!-- tombol add product -->
    <?php
		}
	?>
    </p>
</div>
<div class="clear"></div>
<!-- Here is gonna be the tab -->
<ul class="css-tabs" id="navigation">
    <li class="selected"><a id="all" href="?mod=viewgallery&gmenu=48" >TABLE VIEW</a></li>
    <li><a id="viewproduk" onclick="viewgallery(); return false;"  href="#">View</a></li>
    <li class="shadow"></li>
</ul>
<!-- ************************* -->


<div id="content">
<!----------------------------------------- Here is Gonna be the breadcrumbs ------------------------------>
<div class="grid_13 alpha">
<ul id="breadcrumbs" class="m-left10">
	<?php
			if($parent == 0){
				echo("<li><a href='?mod=viewgallery&gmenu=48'>Parent</a></li>");
			}
			else{
				echo("<li><a href='?mod=viewgallery&gmenu=48'>Parent</a></li><li>&raquo;</li>");
				$sql_ambil_cat = "SELECT id, name, parent_id FROM tb_catgallery WHERE id = " . $_GET["parent"];
				$res_ambil_cat = mysql_query($sql_ambil_cat);
				$ds_ambil_cat = mysql_fetch_array($res_ambil_cat);
				
				if($ds_ambil_cat["parent_id"] == 0){
					echo("<li><a href='?mod=viewgallery&gmenu=48&parent=" . $ds_ambil_cat["id"] . "'>" . $ds_ambil_cat["name"] . "</a></li>");
				}
				else{
					$sql_ambil_cat2 = "SELECT id, name, parent_id FROM tb_catgallery WHERE id = " . $ds_ambil_cat["parent_id"];
					$res_ambil_cat2 = mysql_query($sql_ambil_cat2);
					$ds_ambil_cat2 = mysql_fetch_array($res_ambil_cat2);
					echo("<li><a href='?mod=viewgallery&gmenu=48&parent=" . $ds_ambil_cat2["id"] . "'>" . $ds_ambil_cat2["name"] . "</a></li><li>&raquo;</li>");
					echo("<li><a href='?mod=viewgallery&gmenu=48&parent=" . $ds_ambil_cat["id"] . "'>" . $ds_ambil_cat["name"] . "</a></li>");
				}
			}
	?>
</ul>
</div>
<!-- ****************************************************************************************************** -->

    <table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
		<?php
			if($tipe == "parent")
				echo("<td>NAMA GALLERY</td>");
			else if($tipe == "anak")
				echo("<td>GALLERY</td>");
		?>
		<td>IMAGES</td>
		<td></td>
	</tr>

<?php
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td>
  		<?php 
			if($tipe == "parent"){
		?>
  		<span class="west" title="Folder / Folder" style="cursor:pointer" onclick="window.location = '?mod=viewgallery&gmenu=48&parent=<?php echo($baris['id']); ?>'">
  		<img src="images/inventory.png" style="float:left; padding-right:5px;" />
        </span>
        <?php
			}
		?>
  		<?php echo $baris['name']; ?>
  </td>
  <td><?php echo $baris['images']; ?></td>
  <td>
  <div class="but_datalist">
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updcatgallery&amp;id=<?php echo $baris['id']; ?>&tipe=<?php echo($tipe); ?>';"></button>
      <span class="gallery"> 
      <a href="<?php echo $baris['images']; ?>" title="<?php echo $baris['nama']; ?>">
      <button class="izy_viewimg south" title="View Gallery / Tampil Gallery"></button></a></span>
      <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id, '<?php echo($tipe); ?>');"></button>
  </div>
  <div class="clear"></div>
</td>
 </tr>
<?php }?>
</table>
</div>
</div>
<div class="clear"></div>
