<script type="text/javascript">
function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row
	
	
</script>


<div class="dashboard">

<div class="grid_15">
<h3>Laporan Penjualan Hari ini</h3>
</div>

<div class="clear"></div>

<div class="dashboard" align="right" style="margin-bottom:20px;">
	<button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=updjual'"></button>    
</div>

<div class="clear"></div>
<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height=20>
        <td>Kartu</td>
        <td>Nomor</td>
        <td>Tgl. Jual</td>
		<td>Harga Jual</td>
		<td>Harga Beli</td>
		<td>Pulsa</td>
		<td></td>
	</tr>

<?php
$sql="select A.id,A.nomor1,A.tgl_jual,A.harga, A.harga_beli, A.pulsa, A.kartu From tb_nomorcantik A where tgl_jual >= '".date("yyyy-mm-dd")."' AND tgl_jual <= '".date("yyyy-mm-dd")."' AND status = 'X' AND  A.user='".$_SESSION['session_emailAdmin']."' ";

$qry=mysql_query($sql);
while($baris=mysql_fetch_array($qry)){
?>

 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td><?php echo $baris['kartu']; ?></td>
  <td><?php echo $baris['nomor1']; ?></td>
  <td><?php echo ddmmyyyy($baris['tgl_jual']); ?></td>
  <td><?php echo $baris['harga']; ?></td>
  <td><?php echo $baris['harga_beli']; ?></td>
  <td><?php echo rupiah($baris['pulsa']); ?></td>

  <td></td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>