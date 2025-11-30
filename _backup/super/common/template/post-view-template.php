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


	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		//var goUrl= "query/delData.php?p="+p+"&id="+id+"&pp=templatebaru";
		//window.location = goUrl;
			var p="tb_template";
			$.ajax({
				type : "POST",
				url : "query/ajaxDelete.php",
				data : "haveRelation=" + true + "&table=" + p + "&id=" + id + "&tableRelasi=tb_detemplate&foreignKey=id_temp",
				success : function(r){
					$("#tr" + id).fadeOut("slow");
				}
			});
		}
		});
	}
function ecsv(idtemplate){
	window.location = "query/exportTemplateCSV.php?id_template=" + idtemplate;
}
function exls(idtemplate){
	window.location = "query/exportTemplateXLS.php?id_template=" + idtemplate;
}
</script>


<div class="dashboard">
<div class="grid_15">
<h2>Maintenance Template</h2>
</div>

<div class="grid_1">
<p class="m-right10" align="right"><button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=instemplatebaru'"></button></p>
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
		<td>NAMA</td>
		<td>NAMA TABLE</td>
		<td></td>
	</tr>

<?php
$sql="select * from tb_template";
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td>
  		<span class="west" title="Folder / Folder" style="cursor:pointer" onclick="window.location = '?mod=viewtablebaru&amp;id=<?php echo $baris['id']; ?>';">
  		<img src="images/inventory.png" style="float:left; padding-right:5px;" />
        </span>
  		<?php echo $baris['nama']; ?>
  </td>
  <td><?php echo $baris['nama_table']; ?></td>
  <td>
  <div class="but_datalist">
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updtemplatebaru&amp;id=<?php echo $baris['id']; ?>';"></button>
      <button class="izy_exp-csv south" title="Export CSV / Ekspor CSV" id="<?php echo $baris['id']; ?>" onclick="ecsv(this.id);"></button>
      <button class="izy_exp-xls south" title="Export XLS / Ekspor XLS" id="<?php echo $baris['id']; ?>" onclick="exls(this.id);"></button>
      <button class="izy_imp-csv south" title="Import CSV / Impor CSV" id="<?php echo $baris['id']; ?>" onclick="window.location='?mod=uploadcsv&id=<?php echo $baris['id']; ?>'"></button>
      <button class="izy_imp-xls south" title="Import XLS / Impor XLS" id="<?php echo $baris['id']; ?>" onclick="window.location='?mod=uploadxls&id=<?php echo $baris['id']; ?>'"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>

  <input type="hidden" value="E.C" id="<?php echo $baris['id']; ?>" onclick="ecsv(this.id);" />
  <input type="hidden" value="I.C" id="<?php echo $baris['id']; ?>" onclick="window.location='?mod=uploadcsv&id=<?php echo $baris['id']; ?>'" />
  <input type="hidden" value="E.X" id="<?php echo $baris['id']; ?>" onclick="exls(this.id);" />
  <input type="hidden" value="I.X" id="<?php echo $baris['id']; ?>" onclick="window.location='?mod=uploadxls&id=<?php echo $baris['id']; ?>'" />
  </div>
  <div class="clear"></div>
</td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>
