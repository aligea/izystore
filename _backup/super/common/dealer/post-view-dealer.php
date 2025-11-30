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
			var p="tb_dealer";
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
  $(function() {
    $('.coba').tipsy({gravity: 'n'});
  });
</script>



<div class="dashboard">

<div class="grid_15">
<h3>Maintenance Data Dealer</h3>
</div>

<div class="grid_1">
<p align="right"><button class="izy_add east m-right5" title="Add / Tambah" onclick="window.location = '?mod=insdealer'"></button></p>
</div>
<div class="clear"></div>


<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header">
		<td>NAMA</td>
		<td>TELPHON</td>
		<td>E-Mail</td>
		<td>PIC</td>
		<td></td>
	</tr>

<?php
$sql="select id,nama,alamat,telp,fax,email,pic,hp,emailpic from tb_dealer";
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
<tr class="table-view" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >  
  <td><?php echo $baris['nama']; ?></td>
  <td><?php echo $baris['telp']; ?></td>
  <td><?php echo $baris['email']; ?></td>
  <td><?php echo $baris['pic']; ?></td>
  <td>
  <div class="fright">
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=upddealer&amp;id=<?php echo $baris['id']; ?>';"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
  </div>
  <div class="clear"></div>
  </td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>