<script type="text/javascript">
function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row
var p="produk";
	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		var goUrl= "query/delData.php?p="+p+"&id="+id;
		window.location = goUrl;}
		});
	}
</script>
<script type='text/javascript'>
  $(function() {
    $('.coba').tipsy({gravity: 'n'});
  });
</script>
<h3 class="dashboard-heading">Maintenance Data Produk</h3>
<a class="coba" title='Tambah record' href="?mod=insproduk" style="float:right" ><img src="images/ad.gif" width="80" height="20" /></a>

<h4 class="breadcrumb">Home - Master Produk - <span class="breadcrumb-aktif">View Data</span></h4>
<!-- 1. Ubah Breadcrumb diatas -->


<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
		<td>NAMA</td>
		<td>KETERANGAN</td>
		<td></td>
	</tr>

<?php
$sql="select id,nama,keterangan from tb_produk";
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
<tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >
  <td><?php echo $baris['nama']; ?></td>
  <td><?php echo $baris['keterangan']; ?></td>
  <td>
  <a class="coba" title="Ubah record" href="?mod=updproduk&amp;id=<?php echo $baris['id']; ?>"><img src="images/but_edit.gif" width="47" height="20" /></a> 
  <a class="coba" title="Buat Table Produk <?php echo $baris['nama']; ?>" href="uji.php?id=<?php echo $baris['id'];?>"><img src="images/but_proses.gif" alt="proses" width="47" height="20" /></a> 
  <a class="coba" title="Update field pada table <?php echo $baris['nama']; ?>" href="uji2.php?id=<?php echo $baris['id'];?>"><img src="images/but_update.gif" alt="update" width="47" height="20" /></a> 
  <a class="coba" title="Hapus Produk" href="#" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id)"><img src="images/but_del.gif" width="20" height="20" /></a></td>
</td>
 </tr>
<?php }?>
</table>
<?php
if($_GET['status']=="ok"){
?>
<script type="text/javascript">
	jAlert('Data sudah berhasil disimpan', 'Pesan');
</script>
<?php 
}
if($_GET['status']=="invalidTable"){
?>
<script type="text/javascript">
	jAlert('Data invalid, Silahkan isi field pada table', 'Pesan');
</script>

<?php

}
if($_GET['status']=="invalid2"){
?>
<script type="text/javascript">
	jAlert('Data invalid, Field table tersebut masih belum tersedia', 'Pesan');
</script>
<?php
}elseif($_GET['status']=="invalidCreateField"){
?>
<script type="text/javascript">
	jAlert('Invalid, Table masih belum dicreate', 'Pesan');
</script>
<?php
}elseif($_GET['status']=="gagal"){
?>
<script type="text/javascript">
	jAlert('Invalid, Gagal Create Tabel, Cek Field tabel', 'Pesan');
</script>
<?php
}elseif($_GET['status']=="sukses"){
?>
<script type="text/javascript">
	jAlert('Berhasil Mengenerate Table / Field', 'Pesan');
</script>
<?php
}elseif($_GET['status']=="gagal"){
?>
<script type="text/javascript">
	jAlert('Invalid, Gagal Create Tabel, Cek Field tabel', 'Pesan');
</script>
<?php
}
?>
