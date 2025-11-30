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
		//var goUrl= "query/delData.php?p="+p+"&id="+id;
		//window.location = goUrl;
			var p="tb_voucher";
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

<div class="grid_14">
<h3>Maintenance Vouchers</h3>
</div>

<div class="grid_2">
<p align="right"><button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=insvoucher&gid=<?php echo $_GET['gmenu']; ?>'"></button>
<input type="hidden" name="selaktif" id="selaktif" value="0" />
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height=20>
        <td>KODE VOUCHER</td>
        <td>NAMA VOUCHER</td>
        <td>HARGA</td>
        <td>DISCOUNT</td>
		<td>TANGGAL BERLAKU</td>
		<td>TANGGAL KADALUARSA</td>
		<td>STATUS</td>
		<td></td>
	</tr>

<?php
$sql="select * from tb_voucher";
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
        <td><?php echo $baris['kode'];?></td>
        <td><?php echo $baris['nama'];?></td>
        <td><?php echo $baris['price'];?></td>
        <td><?php echo $baris['disc'];?></td>
		<td><?php echo $baris['tanggal_dari'];?></td>
		<td><?php echo $baris['tanggal_sampai'];?></td>
		<td><?php if($baris['status']==0){echo 'Tidak Aktif';}else if($baris['status']==1){echo 'Aktif';}?></td>
<td>
  <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updvoucher&amp;id=<?php echo $baris['id']; ?>';"></button>
  <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
</td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>


