<script type="text/javascript">
var p="csv";
	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		var goUrl= "query/delData.php?p="+p+"&id="+id;
		window.location = goUrl;}
		});
	}
	function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}
	function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}
  $(function() {
    $('.coba').tipsy({gravity: 'n'});
  });
  

</script>



<div class="dashboard">
<div class="grid_15">
<h3>Maintenance Template CSV</h3>
</div>

<div class="grid_1" align="right">
<p class="m-right10" align="right"><button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=inscsv'"></button></p>
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height=20>
		<td>TEMPLATE</td>
		<td>TABEL</td>
		<td></td>
	</tr>

<?php
$sql="select * from tb_csv";
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td><?php echo $baris['nama_template']; ?></td>
  <td><?php echo $baris['nama_tabel']; ?></td>
  <td>
  <div class="but_datalist">
    <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updcsv&amp;id=<?php echo $baris['id']; ?>';"></button>
    <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
    <a href="query/exportcsvTemplate.php?id=<?php echo $baris['id'];?>" id="csv">Export CSV</a>
    <a href="?mod=impcsv&id=<?php echo $baris['id'];?>" id="csv">Import CSV</a>
  </div>
  <div class="clear"></div>


</td>
 </tr>
<?php }?>
</table>

</div>
<div class="clear"></div>
