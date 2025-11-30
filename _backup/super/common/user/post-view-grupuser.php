<script type="text/javascript">
function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row

var p="grupuser";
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
<h3>Maintenance Group User</h3>
</div>

<div class="grid_1">
<p align="right"><button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=insgrupuser'"></button></p>
</div>
<div class="clear"></div>


<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height=20>
		<td>Grup User</td>
		<td></td>
	</tr>

<?php
$sql="select id,grupuser from tb_grupuser";
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td style="width:450px"><?php echo $baris['grupuser']; ?></td>
  <td>
  <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updgrupuser&amp;id=<?php echo $baris['id']; ?>';"></button>
  <button class="izy_user south" title="View User / Tampil Pengguna" onclick="window.location = '?mod=viewuser&amp;gid=<?php echo $baris['id']; ?>';"></button>
  <button class="izy_autuser south" title="View Autorisasi / Tampil Autorisasi" onclick="window.location = '?mod=viewautorisasi&amp;gid=<?php echo $baris['id']; ?>';"></button>
  <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id)"></button>
</td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>


