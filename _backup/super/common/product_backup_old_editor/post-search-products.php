<script type="text/javascript">
function docheck(id){
		$.ajax({
			type: "POST",
			data: "id="+id,
			url: "query/docheck.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
			}
		});
	
}

$(function() {
        $('.gallery a').lightBox();
});
function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}
function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}
	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		//var goUrl= "query/delData.php?p="+p+"&id="+id;
		//window.location = goUrl;
			var p="tb_products";
			$.ajax({
				type : "POST",
				url : "query/ajaxDelete.php",
				data : "haveRelation=" + false + "&table=" + p + "&id=" + id,
				success : function(r){
					$("#tr" + id).fadeOut("slow");
				}
			});
		}
		});
	}
$(function() {
    $('.coba').tipsy({gravity: 'n'});
});
</script>



<div class="dashboard">
<div class="grid_15">
<?php 
	$sql="select * from tb_products WHERE name LIKE '%" . $_POST["produk"] . "%'";
//echo($sql);
	$qry=mysql_query($sql);
?>
<h3>Hasil Pencarian | Ditemukan <?php echo(mysql_num_rows($qry)); ?> Data</h3>
</div>

<div class="grid_1">
<!--<p class="m-right10" align="right"><button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=inswallpaper';"></button></p>-->
</div>
<div class="clear"></div>

<table width="98%" class="border1" id="srcproduk">
<tr>
<td width="213">CARI PRODUK DISINI</td>
<td width="944">
<form action="?mod=srcproduk" method="post">
<input class="txt_srcproduk fleft" type="text" name="produk" style="padding:0px 5px;" />
<input class="but_srcproduk fleft" type="submit" value="" />
<div class="clear"></div>
</form>
</td>
<td align="right"><button class="izy_back south m-right10" title="Back / Kembali" onclick='window.location="?mod=viewcatproducts&gmenu=21";'></button></td>
</tr>
</table>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
		<td style="width:30%">NAMA</td>
		<td>HARGA</td>
        <td>IMAGES</td>
		<td></td>
	</tr>

<?php

while($baris=mysql_fetch_array($qry)){
?>
<tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >
  <td><?php echo $baris['name']; ?></td>
  <td><?php echo $baris['price']; ?></td>
  <td><?php echo $baris['images']; ?></td>
  <td>
  <div class="but_datalist">
      <span class="gallery"> 
      <a href="<?php echo $baris['images']; ?>" title="<?php echo $baris['images']; ?>"><button class="izy_viewimg south" title="View gambarr" ></button></a>  </span>
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updproducts&amp;id=<?php echo $baris['id']; ?>';"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
  </div>
  <div class="clear"></div>
  </td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>
