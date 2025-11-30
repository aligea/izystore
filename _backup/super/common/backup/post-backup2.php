<script type="text/javascript">
$(function() {
        $('.gallery a').lightBox();
});

function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row

var p="banner";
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
<h3>Maintenance Data Backup</h3>
</div>

<div class="grid_1">
<p class="m-right10" align="right">
<!--<button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=insbanner'"></button>-->
<button class="izy_backup south" title="Backup all / Backup semua data" id="<?php echo $baris['id']; ?>" onclick="query/proses1.php"></button>
</p>
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height=20>
		<td>NAMA TABEL</td>
		<td></td>
	</tr>
    
 <?php 
$sql = "SHOW TABLES";
$qry = mysql_query($sql);
$id = 1;
while($row=mysql_fetch_array($qry)){
?>
<tr height="20" id="<?php echo "$id";?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
<td>
<input type="checkbox" name="tabel" id="tabel" value="" /> <?php echo $row[0];?>
</td> 
<td>
<div class="but_datalist">
    <button class="izy_backup south" title="Backup / Backup" id="<?php echo $baris['id']; ?>" onclick='document.location.href="query/proses1.php";'></button>
</div>
<div class="clear"></div>
</td>
</tr>
<?php 
$id++;
} ?>
</table>
</div>
<div class="clear"></div>
