<?php 
?>

<script type="text/javascript">
var p="type";
	function hapus(id){
		jConfirm('Anda yakin sudah benar?', 'Confirmation Dialog', function(r) {
		if(r){
		var goUrl= "query/delDatatype.php?p="+p+"&id="+id+"&path="+<?php echo $_GET['path']; ?>+"&idurl="+<?php echo $_GET['id']; ?>;
		window.location = goUrl;
		}
		});
	}
</script>

<?php 
$sqlpro = "select * from tb_products where id='".$_GET['id']."'";
$qrypro = mysql_query($sqlpro);
$rowpro = mysql_fetch_array($qrypro);

$namapro = $rowpro['name']; 

?>

<div class="dashboard">

<div class="grid_14 alpha m-left10">
<h3>Maintenance Product Type ( <?php echo $namapro; ?> ) </h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_viewprod east" title="View Products / Tampil Produk" onclick="window.location = '?mod=viewcatproducts&path=<?php echo $_GET['path']; ?>'"></button> <!-- tombol utk view product -->
<button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=instype&id=<?php echo $_GET['id']; ?>&path=<?php echo $_GET['path']; ?>'"></button></p>
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height=20>
        <td>KATEGORI TYPE</td>
        <td>JENIS</td>
        <td>MODEL</td>
		<td></td>
	</tr>

<?php
$sql="select * from tb_type where proid='".$_GET['id']."'";
$qry=mysql_query($sql);
while($baris=mysql_fetch_array($qry)){
?>

 <tr height="20" onmouseover="trhover()">
  <td><?php echo $baris['kategori']; ?></td>
  <td><?php echo $baris['jenis']; ?></td>
  <?php if($baris['jenis']=="text"){ ?>
  <td><?php echo $baris['type']; ?></td>
  <?php } elseif($baris['jenis']=="gambar"){ ?>
  <td><?php echo $baris['namafile']; ?></td>
  <?php } elseif($baris['jenis']=="warna") { ?>
  <td><?php echo $baris['color']; ?></td>
  <?php } ?>
  <td>
    <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updtype&amp;id=<?php echo $baris['proid']; ?>&amp;path=<?php echo $_GET['path']; ?>&amp;type=<?php echo $baris['id']; ?>';"></button>
    <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id)"></button>
</td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>


