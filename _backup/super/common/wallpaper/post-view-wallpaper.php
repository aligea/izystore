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
			var p="tb_wallpaper";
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
<h3>Maintenance Data Wallpaper</h3>
</div>

<div class="grid_1">
<p class="m-right10" align="right"><button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=inswallpaper';"></button></p>
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
		<td style="width:70%">NAMA</td>
		<td>STATUS</td>
		<td></td>
	</tr>

<?php
$sql="select * from tb_wallpaper";
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
<tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >
  <td><?php echo $baris['nama']; ?></td>
  <td><input onclick="docheck(<?php echo $baris['id']; ?>)" <?php if($baris['status']=="1"){ ?>checked="checked" <?php } ?>type="radio" name="status" value="radio" id="status_<?php echo $baris['id']; ?>" /></td>
  <td>
  <div class="but_datalist">
      <span class="gallery"> 
      <a href="<?php echo $baris['namafile']; ?>" title="<?php echo $baris['nama']; ?>"><button class="izy_viewimg south" title="View gambarr" ></button></a>  </span>
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updwallpaper&amp;id=<?php echo $baris['id']; ?>';"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
  </div>
  <div class="clear"></div>
  </td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>
