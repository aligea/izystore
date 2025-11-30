<link rel="stylesheet" href="css/tab-viewdata.css" type="text/css" />

<script type="text/javascript">
$(document).ready(function(){
$("ul#navigation li a").click(function() {
	$("ul#navigation li").removeClass("selected");
	$(this).parents().addClass("selected");	

});

$("input").keyup(function(e){
	var lebarHalaman = $("#content").width();
	var thumb_column = $("#thumb_column").attr("value");
	var thumb_total = $("#thumb_total").attr("value");
	var thumb_margin = $("#thumb_margin").attr("value");
	var thumb_width = $("#thumb_width").attr("value");

	thumb_width = Math.round((lebarHalaman - Math.round(((thumb_column-1) * thumb_margin)))  /thumb_column);
	$("#thumb_width").val(thumb_width);
	tempvar = Math.round(( lebarHalaman - (thumb_column*thumb_width) )/ (thumb_column - 1));
	
	tempLebar = ( $("#thumb_margin").attr("value") * ($("#thumb_column").attr("value") -1 )) + ( $("#thumb_column").attr("value") * $("#thumb_width").attr("value") );	
	if(tempLebar > lebarHalaman){
//		tempLebar = tempLebar - 1;
	$("#thumb_width").val(thumb_width -1);
	}

	//$("#thumb_margin").val(thumb_margin);
	$("#lebarHalaman").val(tempLebar);
	
	
});


SubmitThumb=function() { 
	var thumbwidth    		= $('#thumb_width').attr('value');
	var thumbheight    		= $('#thumb_height').attr('value');
	var thumbmargin    		= $('#thumb_margin').attr('value');
  	var thumbcolumn			= $("#thumb_column").attr('value');
  	var thumbtotal			= $("#thumb_total").attr('value');
	jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
			if(r)
			$.ajax({
			type: "POST",
			url: "query/updateThumb.php", 
			data: "thumbwidth="+encodeURIComponent(thumbwidth) +"& thumbheight="+encodeURIComponent(thumbheight)+"& thumbmargin="+encodeURIComponent(thumbmargin)+"& thumbcolumn="+encodeURIComponent(thumbcolumn) + "& thumbtotal=" +encodeURIComponent(thumbtotal),  // Tahap 4, Sisipkan variabel 
			success: function(r){
				jAlert('Data sudah berhasil diupdate', 'Pesan');

			}
			});
	});
	return false;
}

$("#simpanThumb").validate({
		submitHandler:function(form) {
		SubmitThumb();
		},
        rules: {
            thumb_width: {
                required: true,
				number:true,
            },
            thumb_height: {
                required: true,
				number:true,
            },
            thumb_column: {
                required: true,
				number:true,
            },
            thumb_total: {
                required: true,
				number:true,
            },
},
        messages: {
            thumb_width: {
                required: "Perlu diisi",
                number: "Masukkan angka",
            },
            thumb_height: {
                required: "Perlu diisi",
                number: "Masukkan angka",
            },
            thumb_column: {
                required: "Perlu diisi",
                number: "Masukkan angka",
            },
            thumb_total: {
                required: "Perlu diisi",
                number: "Masukkan angka",
            },
		}
});
});

function finishAjax(id, response) {
  $('#wait_1').hide();
  $('#'+id).html(unescape(response));
  $('#'+id).fadeIn();
}
  $(function() {
    $('.coba').tipsy({gravity: 'n'});
  });


function hitungLayout(){
}



</script>


<?php
if(!isset($_GET['path']))
{ $_GET['path']=0; }else{
  $path=$_GET['path'];
}
?>

<script type="text/javascript">
function hovertr(id){
	var idhover = id;
	$('#'+idhover).css('background-color','#fffb9b');
}//fuction hover row

function outtr(id){
	var idhover = id;
	$('tr#'+idhover+':even').css('background-color','');
}//fuction hover row
	
function hapus(id){
var p="catproducts";
var id=id;
	// 1. kita cek dulu apakah ada subkategori atau produk didalamnya
	$.ajax({
		type	: "POST",
		data	: "id=" + id,
		url		: "query/countMemberCatproduct.php",
		success : function(r){
			//alert(r);
			if(r > 0)
				jAlert("Ditemukan subkategori atau produk didalam kategori ini. Kategori tidak dapat dihapus");
			else{
				jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
					if(r){
						var goUrl= "query/delcatdata.php?p="+p+"&id="+id;
						window.location = goUrl;
					}
				});
			}
		}
	});
	// end 1. -------------------------------------------------------
	/*jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
			var goUrl= "query/delcatdata.php?p="+p+"&id="+id;
			window.location = goUrl;
		}
	});*/
}
	
var b="products";
function hapus2(id){
	jConfirm('Anda yakin ?', 'Confirmation Dialog', function(r) {
	if(r){
	var goUrl= "query/delDataproducts.php?p=products"+"&id="+id+"&path="+<?php echo $_GET['path']; ?>;
	window.location = goUrl;}
	});
}

function pindahproduk(id){
var p="products";
	jConfirm('Pindah Produk?', 'Confirmation Dialog', function(r) {
	if(r){
	var goUrl= "query/moveproduk.php?p="+p+"&id="+id;
	window.location = goUrl;}
	});
}

$(function() {
	$('.coba').tipsy({gravity: 'n'});
});
  
function movecat(id){
	$("#cat"+id).load("common/product/load-move-catproduct.php?id="+id);
 }
 
function showpage(page){
	$("#content").html("<div style='position:absolute;padding-top:20px; float:left; top:0px; color:white; text-align:center; margin:0 auto; width:900px;'><img src='images/loader.gif' width='40'> Waiting....</div>");
	$("#content").load("common/product/load-view-catproducts.php?page="+page+"&path="+"<?php  echo $_GET['path']; ?>");
}
 
function deletepro(id){
		jConfirm('Anda yakin untuk Hapus Produk ini?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		$.ajax({
			type: "POST",
			url: "query/delProducts.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "id="+id	,
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil dihapus', 'Pesan');
				$("#list"+id).fadeOut("fast");
			}
		});
		});
}
 

function movepro(catid,id){
	$("#pro"+id).load("common/product/load-move-products.php?id="+id+"&path="+catid);
}
  
function cancelpro(id){
	$("#pro"+id).html("");
}

function cancelcat(id){
	$("#cat"+id).html("");
}

  
function viewproduk(path){
	$("#content").html("<div style='position:absolute;padding-top:20px; float:left; top:0px; color:white; text-align:center; margin:0 auto; width:900px;'><img src='images/loader.gif' width='40'> Waiting....</div>");

	$("#content").slideUp('fast', function(){ 
	$("#content").load("common/product/load-view-catproducts.php?path="+path).slideDown("fast");
	});
}

function editproduk(id){
// alert($(".css-tabs li").eq(-2).attr("class"));
if($("#editproduk").length){
jAlert("Tutup terlebih dahulu Form Edit sebelumnya","Pesan");
}else{

$("ul#navigation").append("<li id='editproduk'><a href=''>Edit Produk</a></li>")
$("#content").load("common/load-upd-products.php?id="+id).slideDown("fast");
}
}

</script>

<?php 

if($_GET['do']=="del" OR $nrec > 0){
//=====================================  Jika record kosong pada saat filter kategori didalamnya maka kosong nilainya
	
	$cekcat="SELECT * FROM tb_catproducts WHERE parent_id='".$_GET['id']."'";
	$ncekcat=mysql_num_rows(mysql_query($cekcat));

	if($ncekcat>0 OR $nrec<>0){
	  echo "Masih ada subcategories didalamnya";
	}else{
	
	  $cekpro="SELECT * FROM tb_products A inner join tb_products_catproducts B on A.id = B.product_id WHERE B.category_id ='".$_GET['id']."'";
	  $ncekpro=mysql_num_rows(mysql_query($cekpro));
	  if($ncekpro>0){
		echo '<div class="notification attention png_bg">
				<a href="#" class="close"><img src="resources/images/icons/cross_grey_small.png" title="Close this notification" alt="close" /></a>
				<div>Masih ada File di dalam, File Produk harus dihapus terlebih dahulu</div></div>';
	  }else{
		  $csql="DELETE FROM tb_catproducts WHERE id='".$_GET['id']."'";
		  mysql_query($csql);
		echo '<div class="notification success png_bg">
				<a href="#" class="close"><img src="resources/images/icons/cross_grey_small.png" title="Close this notification" alt="close" /></a>
				<div>Data berhasil dihapus</div></div>'; 
	  }
	}
} elseif ($_GET['do']=="delp"){
		  $csql="DELETE FROM tb_products WHERE id='".$_GET['id']."'";
		  mysql_query($csql);
		  $csql="DELETE FROM tb_products_catproducts WHERE product_id='".$_GET['id']."'";
		  mysql_query($csql);
		  echo '<div class="notification success png_bg">
					<a href="#" class="close"><img src="resources/images/icons/cross_grey_small.png" title="Close this notification" alt="close" /></a>
					<div>Data berhasil dihapus</div></div>'; 

}

	$sql="SELECT * FROM tb_catproducts WHERE parent_id='".$path."'";
	$result=mysql_query($sql);
	$nrec=mysql_num_rows($result);
//===================================================== category sudah kosong, maka dimunculkan data product
if($nrec == 0) {
$query_rcat = "SELECT A.id, A.name, A.tanggal, A.simple, A.price, A.images,A.images_large,A.status, C.id as catid, C.name as catname FROM tb_products A inner join tb_products_catproducts B ON A.id = B.product_id INNER JOIN tb_catproducts C ON C.id = B.category_id WHERE B.category_id='".$path."'";
$rcat = mysql_query($query_rcat) or die(mysql_error());
$nbaris=mysql_num_rows($rcat);

}else{
$query_rcat = "SELECT * FROM tb_catproducts WHERE parent_id='".$path."'";
$rcat = mysql_query($query_rcat) or die(mysql_error());
$nbaris=mysql_num_rows($rcat);

}
// ====================================================
  $sqlcat="SELECT * FROM tb_catproducts WHERE id='$path'";
  $qrycat=mysql_query($sqlcat);
  $namacat=mysql_fetch_assoc($qrycat);
  $sqlbread="select 
       node.name as node_name 
     , up1.name as up1_name 
     , up2.name as up2_name 
     , up3.name as up3_name 
     , node.id as node_id 
     , up1.id as up1_id 
     , up2.id as up2_id 
     , up3.id as up3_id 
  from tb_catproducts as node
left outer 
  join tb_catproducts as up1 
    on up1.id = node.parent_id  
left outer 
  join tb_catproducts as up2
    on up2.id = up1.parent_id  
left outer 
  join tb_catproducts as up3
    on up3.id = up2.parent_id
WHERE node.id='$path'
order
    by node_name";
   $qrybread=mysql_query($sqlbread);
   $row_bread=mysql_fetch_assoc($qrybread);
?>


<?php
$sqlthumb="select * from tb_setting where id='1'";
$qrythumb=mysql_query($sqlthumb);
$rowthumb=mysql_fetch_array($qrythumb);
?>
<div class="dashboard">
<!-- this fieldset is hidden for bussiness -->
<fieldset style="border:1px solid #CCC; display:none;">
<legend>Thumb image </legend>
<form id="simpanThumb" name="simpanThumb">
<div class="grid_4">
<div><label>Jlh. Produk per kolom</label><br /><input onchange="hitungLayout()" type="text" name="thumb_column" id="thumb_column" value="<?php echo $rowthumb['thumb_column']; ?>" /></div>
<div><label>Jlh. Produk perhalaman</label><br /><input type="text" name="thumb_total" id="thumb_total" value="<?php echo $rowthumb['thumb_total']; ?>" /></div>
<div><label>Margin gambar</label><br /><input name="thumb_margin" type="text" disabled="disabled" id="thumb_margin" value="<?php echo $rowthumb['thumb_margin']; ?>" /></div>
</div>

<div class="grid_5">
<div><label>Width / Lebar</label><br /><input name="thumb_width" type="text" disabled="disabled" id="thumb_width" value="<?php echo $rowthumb['thumb_width']; ?>" /></div>
<div><label>Height / tinggi</label><br /><input type="text" name="thumb_height" id="thumb_height" value="<?php echo $rowthumb['thumb_height']; ?>" /> <button name="simpan" id="simpan">Simpan</button></div>
</div>

<div class="grid_7">
<div>
<label>Cari Produk</label>
</div>
<input type="text" name="searchproduct" id="searchproduct" /><button id="btnsearch" name="btnsearch">search</button>
</div>
</form>
</fieldset>
<!-- ************************************************************************************************************** -->

<form action="?mod=srcproduk" method="post">
<legend>
<input type="text" name="produk" />
<input type="submit" value="Cari" />
</legend>
</form>


<div class="clear"></div>

<ul class="css-tabs" id="navigation">
	<li class="selected"><a id="all" href="?mod=viewcatproducts" >TABLE VIEW</a></li>
	<li><a id="viewproduk"   href="#" onclick="viewproduk('<?php echo $_GET['path']; ?>'); return false;">View</a></li>
	<li class="shadow"></li>
</ul>

<div id="content"> 	   

<div class="grid_13 alpha">
<ul id="breadcrumbs" class="m-left10">
<?php echo "<li><a href='?mod=viewcatproducts&amp;path=0'>".Parent."</a></li>"; ?> 
<?php if($_GET['path']<>$row_bread['up3_id']){ 
	  echo "<li><a href='?mod=viewcatproducts&amp;path=".$row_bread['up3_id']."'>".$row_bread['up3_name']."</a></li><li>&raquo;</li>"; }else{ 
	  echo $row_bread['up3_name']; } ?> 

<?php if($_GET['path']<>$row_bread['up2_id']){ 
	  echo "<li><a href='?mod=viewcatproducts&amp;path=".$row_bread['up2_id']."'>".$row_bread['up2_name']."</a></li>"; }else{ 
	  echo "<li>".$row_bread['up2_name']."</li>"; } ?> 

  <?php if($_GET['path']<>$row_bread['up1_id']){ 
	 echo "<li><a href='?mod=viewcatproducts&amp;path=".$row_bread['up1_id']."'>".$row_bread['up1_name']."</a></li>"; }else{ 
	 echo "<li>".$row_bread['up1_name']."</li>"; } ?> 

  <?php if($_GET['path']<>$row_bread['node_id']){ 
	 echo "<li><a href='?mod=viewcatproducts&amp;path=".$row_bread['node_id']."'>".$row_bread['unode_name']."</a></li><li>&raquo;</li>"; }else{ 
	 echo "<li><a href='?mod=viewcatproducts&amp;path=".$row_bread['node_id']."'>".$row_bread['node_name']."</a></li>"; } ?> 
</ul>
</div>

<div class="grid_3">
<p align="right">
<button class="izy_back south" title="Back / Kembali" onclick="javascript:history.back();"></button>
<?php if($nrec == 0 AND $nbaris==0 ){  // jika data yang dimunculkan ada data produk ?> 
<button class="izy_addcat east" title="Add Category / Tambah Kategori" onclick="window.location = '?mod=inscatproducts&amp;path=<?php echo $path; ?>'"></button>
<button class="izy_add east" title="Add Product / Tambah Produk" onclick="window.location = '?mod=insproducts&amp;path=<?php echo $path; ?>'"></button> <!-- tombol add product -->
<?php }elseif($nbaris>0 AND $nrec>0){ ?>
<button class="izy_addcat east" title="Add Category / Tambah Kategori"onclick="window.location = '?mod=inscatproducts&amp;path=<?php echo $path; ?>'"></button>
<?php }elseif($nbaris>0 AND $nrec==0){ ?>
<button class="izy_add east" title="Add Product / Tambah Produk" onclick="window.location = '?mod=insproducts&amp;path=<?php echo $path; ?>'"></button> <!-- tombol add product -->
<button class="izy_delete south" title="Delete / Hapus yang di cek" id="hapusCek"></button>
<span id="deleteStatus"></span>
<?php } ?>
</p>
</div>
<div class="clear"></div>

<script type="text/javascript">
$(document).ready(function(){
	$("#chkTotal").click(function(){
		$(".chkProduct").each(function(){
			$(this).attr("checked", $("#chkTotal").attr("checked"));
		});
		//alert($(this).attr('checked'));
	});
	
	$("#hapusCek").click(function(){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
			if(r){
				$("#deleteStatus").html("Counting..");
				var ctrHapus = 0;
				$(".chkProduct").each(function(){
					//ctrHapus += 1;
					if($(this).attr("checked")){
						ctrHapus += 1;
					}
				});
				
				var ctrDelete = 0;
				$(".chkProduct").each(function(){
					if($(this).attr("checked")){
						$.ajax({
							type	: "POST",
							url		: "query/deleteMultiProduct.php",
							data	: "id=" + $(this).attr("value"),
							success	: function(r){
								//alert(r);
								ctrDelete++;
								$("#deleteStatus").html("Del " + ctrDelete + "/" + ctrHapus);
							}
						});
							$("#tr" + $(this).val()).slideUp();
						
					}
				});
				jAlert(ctrHapus + " Product telah dihapus");
			}
		});
	});
});
</script>
<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height="20">
	    <?php if ($nrec >0){?>
        <td width="55%">KATEGORI PRODUK</td>
        <?php }else if($nrec==0){?> 
        <td width="20%"><input type="checkbox" id="chkTotal" />KATEGORI PRODUK</td>
        <td width="50%">PRODUK</td>
        <td width="10%">HARGA</td>
        <?php } ?>
	    <td width="20%"></td>
        
	</tr>

<?php
$silang=0;
while ($baris = mysql_fetch_assoc($rcat)){ 
?>

<tr class="table-view" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >  

<?php
if($nrec==0){ 
?>
<td>
<input type="checkbox" id="<?php echo("chk" . $baris['id']); ?>" class="chkProduct" value="<?php echo($baris['id']); ?>" />
<span id="catprodname<?php echo $baris['id']; ?>"><?php echo $baris['catname']; ?></span>
<span id="pro<?php echo $baris['id']; ?>" style="position:absolute; z-index:9999"></span>
</td>
<?php
}
?>

<td><span style=" <?php echo $cclass; ?>">
<?php  	
if($nrec>0){ ?>
<span class="west" title="Folder / Folder" style="cursor:pointer" onclick="window.location = '?mod=viewcatproducts&amp;path=<?php echo $baris['id']; ?>'"> <img src="images/inventory.png" style="float:left; padding-right:5px;" /></span>  
<?php } ?>
<?php echo $row_rcat['name']; ?>
</span>
<?php echo $baris['name']; ?>
<span id="cat<?php echo $baris['id']; ?>" style="position:absolute; z-index:9999"></span>
</td>

 <?php if ($nrec==0){?>
<td><?php echo $baris['price']; ?></td>
<?php } ?>
  <td>

	  <?php if($nrec==0) {?>
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updproducts&amp;id=<?php echo $baris['id']; ?>&amp;path=<?php echo $path; ?>'"></button>
	  <?php }else{ ?>
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updcatproducts&amp;id=<?php echo $baris['id']; ?>&amp;path=<?php echo $path; ?>'"></button>
      <?php } ?>


	  <?php if($nrec==0) {?>
      <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus2(this.id)"></button>
	  <?php }else{ ?>
      <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id)"></button>
      <?php } ?>

	  <?php if($nrec==0) {?>
      <button class="izy_move south" title="Move / Pindah" id="<?php echo $baris['id']; ?>" onclick="movepro('<?php echo $baris['catid']; ?>','<?php echo $baris['id']; ?>'); return false;"></button>
	  <?php }else{ ?>
      <button class="izy_move south" title="Move / Pindah"  id="<?php echo $baris['id']; ?>" onclick="movecat('<?php echo $baris['id']; ?>'); return false;"></button>
      <?php } ?>      </td>
 </tr>
 
 
<?php }?>
</table>

</div>
</div>

<div class="clear"></div>
