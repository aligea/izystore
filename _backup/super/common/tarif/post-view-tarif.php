<script type="text/javascript">
function resetData(id_kurir){
	var konfirm = confirm('Apakah anda yakin untuk reset/hapus semua data tarif ini?');
	if(konfirm){
		var jqxhr = $.post('query/reset-tarif.php', {'id':id_kurir}, function(response){
			var result = $.trim(response);
			if(result == 'berhasil'){
				alert('Data berhasil dihapus');
				window.location.reload();
			}
		});
	}
}

function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row


	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		//var goUrl= "query/delData.php?p="+p+"&id="+id+"&parentid=<?php echo($_GET["id"]); ?>";
		//window.location = goUrl;
			var p="tb_tarif";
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
</script>

<?php 
$id_kurir = $_GET['id'];
$sql = "SELECT * FROM tb_kurir WHERE id = '$id_kurir' ";
$qry = mysql_query($sql) or die(mysql_error());
$row_kurir = mysql_fetch_object($qry);
?>
<div class="dashboard">
<div class="grid_14">
<h3>Maintenance Data Tarif (<?php echo $row_kurir->nama; ?>)</h3>
</div>

<div class="grid_2">
<p class="m-right8" align="right">
<button class="izy_add south" title="Add / Tambah" onclick="window.location = '?mod=instarif&idKurir=<?php echo($_GET["id"]); ?>'"></button>
<button class="izy_back south" title="Back to Couries / Kembali ke kurir" onclick="window.location='?mod=viewkurir&gmenu=4'; return false;"></button>
<button class="izy_delete south" title="Reset data tarif ini" onclick="resetData(<?php echo $_GET['id'];?>);"></button>
</p>
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
		<td>PROVINSI</td>
		<td>DAERAH</td>
		<td>HARGA</td>
        <td></td>
	</tr>

<?php
$id_kurir = $_GET['id'];
$sql="select * from tb_tarif WHERE idKurir = '$id_kurir' ";
$qry=mysql_query($sql) or die(mysql_error());

while($baris=mysql_fetch_array($qry)){
?>
 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td><?php echo $baris['provinsi']; ?></td>
  <td><?php echo $baris['daerah']; ?></td>
  <td>Rp <?php echo rupiah($baris['hargaok']); ?></td>
  <td>
  <div class="but_datalist">
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updtarif&amp;id=<?php echo $baris['id']; ?>&idKurir=<?php echo($_GET["id"]); ?>';"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
  </div>
  <div class="clear"></div>
</td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>
