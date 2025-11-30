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
		//var goUrl= "query/delPayment.php?p="+p+"&id="+id;
		//window.location = goUrl;
			var p="tb_bank";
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


<div class="dashboard">
<div class="grid_15">
<h3>Maintenance Metode Pembayaran</h3>
</div>

<div class="grid_1">
<p align="right"><button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=inspay'"></button></p>
</div>
<div class="clear"></div>


<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
		<td>NAMA</td>
		<td>REKENING</td>
		<td>ATAS NAMA</td>
		<td>JENIS</td>
		<td></td>
	</tr>

<?php
$gmenu=$_GET['gmenu'];
$sql="select * from tb_bank";
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td><?php echo $baris['nama']; ?></td>
  <td><?php echo $baris['rekening']; ?></td>
  <td><?php echo $baris['atas_nama']; ?></td>
  <td><?php echo $baris['jenis']; ?></td>
  <td>
  <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updpayment&amp;id=<?php echo $baris['id']; ?>&amp;gmenu=<?php echo $_GET['gmenu']; ?>'"></button>
  <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
  </td>
  </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>
