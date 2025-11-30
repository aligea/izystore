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

var p="catgallery";
	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		var goUrl= "query/delData.php?p="+p+"&id="+id;
		window.location = goUrl;}
		});
	}
</script>


<div class="dashboard">
<div class="grid_15">
<h2>Maintenance Data Gallery</h2>
</div>

<div class="grid_1">
<p align="right"><button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=inscatgallery'"></button></p>
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
		<td>NAMA GALLERY</td>
		<td>IMAGES</td>
		<td></td>
	</tr>

<?php
$sql="select * from tb_catgallery WHERE parent_id = 0";
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td>
  		<span class="west" title="Folder / Folder" style="cursor:pointer" onclick="window.location = '?mod=viewsubcatgallery&amp;id=<?php echo $baris['id']; ?>';">
  		<img src="images/inventory.png" style="float:left; padding-right:5px;" />
        </span>
  		<?php echo $baris['name']; ?>
  </td>
  <td><?php echo $baris['images']; ?></td>
  <td>
  <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updcatgallery&amp;id=<?php echo $baris['id']; ?>';"></button>
  <span class="gallery"> 
  <a href="<?php echo $baris['images']; ?>" title="<?php echo $baris['nama']; ?>">
  <button class="izy_viewimg south" title="View Gallery / Tampil Gallery"></button></a></span>
  <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
</td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>
