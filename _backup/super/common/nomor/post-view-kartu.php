<script type="text/javascript">
function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row


var p="kartu";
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
<h3>Maintenance Operator</h3>
</div>

<div class="grid_1">
<p align="right"><button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=inskartu&gmenu=<?php echo $_GET['gmenu']; ?>'"></button></p>
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
        <td>NAMA KARTU</td>
		<td>TYPE</td>
		<td>OPERATOR</td>
		<td>STATUS</td>
		<td></td>
	</tr>

<?php
$sql="select * from tb_kartu";
$qry=mysql_query($sql);
while($baris=mysql_fetch_array($qry)){
?>

 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td><?php echo $baris['kartu']; ?></td>
  <td><?php echo $baris['type']; ?></td>
  <td><?php echo $baris['cat']; ?></td>
  <td><?php if($baris['status']==""){ echo "N"; } else{ echo $baris['status']; } ?></td>
  <td>
  <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updkartu&amp;id=<?php echo $baris['id']; ?>';"></button>
  <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
  </td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>

