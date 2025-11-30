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
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
			if(r){
				// cek dulu apakah ada tarif didalam si kurir. klo ada maka tidak bisa dihapus
				$.ajax({
					url		: "query/cekTarifKurir.php",
					data	: "idKurir=" + id,
					type	: "POST",
					success	: function(r){
						if(r > 0)
							jAlert("Anda tidak bisa menghapus kurir jika ada tarif didalam kurir");
						else{
							//var goUrl= "query/delData.php?p="+p+"&id="+id;
							//window.location = goUrl;
							var p="tb_kurir";
							$.ajax({
								type : "POST",
								url : "query/ajaxDelete.php",
								data : "haveRelation=" + true + "&table=" + p + "&id=" + id + "&tableRelasi=tb_tarif&foreignKey=idKurir",
								success : function(r){
									$("#tr" + id).fadeOut("slow");
								}
							});
						}	
					}
				});
			}
		});
	}
</script>


<div class="dashboard">

<div class="grid_15">
<h3>Kurir Service</h3>
</div>

<div class="grid_1">
<p align="right"><button class="izy_add south" title="Add / Tambah" onclick="window.location = '?mod=inskurir'"></button></p>
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height=20>
        <td>NAMA</td>
        <td>Keterangan</td>
		<td>STATUS</td>
		<td></td>
	</tr>

<?php
$sql="select * from tb_kurir ";
$qry=mysql_query($sql);
while($baris=mysql_fetch_array($qry)){
?>

 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td><?php echo $baris['nama']; ?></td>
  <td><?php echo $baris['keterangan']; ?></td>
  <td><?php echo $baris['status']; ?></td>
  <td style="text-align:right">
  <button class="izy_view south" title="Tarif" onclick="window.location = '?mod=viewtarif&amp;id=<?php echo $baris['id']; ?>';"></button>
  <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updkurir&amp;id=<?php echo $baris['id']; ?>';"></button>
  <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id)"></button>
</td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>


