<script type="text/javascript">
function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row

var p="uploadfile";
	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		var goUrl= "query/delData.php?p="+p+"&id="+id;
		window.location = goUrl;
		}
		});
	}
</script>


<div class="dashboard">

<div class="grid_15">
<h3>View Uploaded File</h3>
</div>

<div class="grid_1">
<p align="right"><button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=impcsv&gmenu=<?php echo $_GET['gmenu']; ?>'"></button></p>
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height=20>
        <td>NAMAFILE</td>
        <td>TGL UPLOAD</td>
		<td>LOKASI</td>
		<td>USER</td>
		<td></td>
	</tr>

<?php
$sql="select * from tb_uploadfile ORDER BY id DESC";
$qry=mysql_query($sql);
while($baris=mysql_fetch_array($qry)){
?>

 <tr height="20" id="tr<?php echo $baris['id']; ?>"  onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td><?php echo $baris['namafile']; ?></td>
  <td><?php echo $baris['tgl_upload']; ?></td>
  <td><?php echo $baris['lokasi']; ?></td>
  <td><?php echo $baris['user']; ?></td>
  <td>
  <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id)"></button></td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>; ?>
