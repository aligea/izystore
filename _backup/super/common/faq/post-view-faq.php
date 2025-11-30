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
			var p="tb_faq";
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
<h3>Maintenance FAQ</h3>
</div>

<div class="grid_1" align="right">
<p><button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=insfaq'"></button></p>
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height=20>
		<td>TANYA</td>
		<td></td>
	</tr>

<?php
$sql="select id,tanya,jawab from tb_faq";
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
 <tr height="20"  id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td><a href="#" class="south" title="<?php echo strip_tags($baris['jawab']); ?>" style="color:#"><?php echo strip_tags($baris['tanya']); ?></a></td>
  <td style="text-align:right">
  <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updfaq&amp;id=<?php echo $baris['id']; ?>';"></button>
  <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
  </td>
  </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>
