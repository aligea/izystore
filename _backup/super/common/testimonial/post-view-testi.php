<script type="text/javascript">

	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		//var goUrl= "query/delData.php?p="+p+"&id="+id;
		//window.location = goUrl;
			var p="tb_testi";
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
<h3>Maintenance Data Testimonial</h3>
</div>

<div class="grid_1 fright m-right10" align="right">
<p align="right"><button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=instesti'"></button></p>
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height=20>
		<td>NAMA</td>
		<td>EMAIL</td>
		<td>TANGGAL</td>
		<td></td>
		<td></td>
	</tr>

<?php
$sql="select * from tb_testi";
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td><?php echo $baris['nama']; ?></td>
  <td><?php echo $baris['email']; ?></td>
  <td><?php echo $baris['tanggal']; ?></td>
  <td><img src="images/but_viewtesti.png" class="south" style="cursor:pointer" title="ISI TESTIMONI: <?php echo $baris['pesan']; ?>" /></td>
  <td>
  <div class="but_datalist">
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updtesti&amp;id=<?php echo $baris['id']; ?>';"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
  </div>
  <div class="clear"></div>
</td>
 </tr>
<?php }?>
</table>

</div>
<div class="clear"></div>
