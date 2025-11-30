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
		//var goUrl= "query/delData.php?p="+p+"&id="+id+"&pp=tablebaru&parentid=<?php echo($_GET["id"]); ?>";
		//window.location = goUrl;
			var p="tb_detemplate";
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
	
	function showEdit(id){
		//alert(id);
		$("#resField" + id).hide();
		$("#field" + id).show();
		$("#resUrut" + id).hide();
		$("#urut" + id).show();
		$("#buttonReady" + id).hide();
		$("#buttonEdit" + id).show();
	}
	
	function cancelEdit(id){
		$("#resField" + id).show();
		$("#field" + id).hide();
		$("#resUrut" + id).show();
		$("#urut" + id).hide();
		$("#buttonReady" + id).show();
		$("#buttonEdit" + id).hide();
	}
	
	function saveEdit(id){
		jConfirm("Anda yakin mau edit data?", "Edit data template", function(r){
			if(r){
					var fieldBaru = $("#field" + id).val();
					var urutBaru = $("#urut" + id).val();
					//alert(fieldBaru + "\n" + urutBaru);
					// 1. using ajax to send the change
					$.ajax({
						type	: "POST",
						data	: "id=" + id + "&field=" + fieldBaru + "&urut=" + urutBaru,
						url		: "query/updateTableTemplate.php",
						success	: function(r){
							//alert(r);
							$("#resField" + id).html($("#field" + id).val());
							$("#resField" + id).show();
							$("#field" + id).hide();
							
							$("#resUrut" + id).html($("#urut" + id).val());
							$("#resUrut" + id).show();
							$("#urut" + id).hide();
							
							$("#buttonReady" + id).show();
							$("#buttonEdit" + id).hide();
						}
					});

			}
			else{
				cancelEdit(id);
			}
		});
		// end 1. -------------------------
	}
</script>


<div class="dashboard">
<div class="grid_14">
<h2>Maintenance Field Template</h2>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=instablebaru&idtemp=<?php echo($_GET["id"]); ?>'"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewtemplatebaru'; return false;"></button>
</p>
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
		<td>NAMA FIELD</td>
		<td>URUTAN</td>
		<td></td>
	</tr>

<?php
$sql="select * from tb_detemplate WHERE id_temp = " . $_GET["id"];
$qry=mysql_query($sql);

// now we're gonna get the table of template
$sql_template = "SELECT * FROM tb_template WHERE id = " . $_GET["id"];
$res_template = mysql_query($sql_template);
$ds_template = mysql_fetch_array($res_template);
$nama_table = $ds_template["nama_table"];
// -----------------------------------------

while($baris=mysql_fetch_array($qry)){
?>
 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td width="400px">
  		<span id="resField<?php echo($baris['id']); ?>">
			<?php echo $baris['name_field']; ?>
        </span>
        <select id="field<?php echo($baris['id']); ?>" style="display:none;">
        <?php
			$sql_field = "DESC " . $nama_table;
			$res_field = mysql_query($sql_field);
			while($ds_field = mysql_fetch_array($res_field)){
				if($ds_field["Field"] == $baris['name_field'])
					echo("<option selected='selected'>" . $ds_field["Field"] . "</option>");
				else
					echo("<option>" . $ds_field["Field"] . "</option>");
			}
		?>
        </select>
  </td>
  <td>
  		<span id="resUrut<?php echo($baris['id']); ?>">
	  		<?php echo $baris['urut']; ?>
        </span>
        <input type="text" id="urut<?php echo($baris['id']); ?>" value="<?php echo($baris['urut']); ?>" style="display:none;" size="3" />
  </td>
  <td>
  <span id="buttonReady<?php echo($baris['id']) ?>">
      <button class="izy_edit south" title="Edit / Edit" onclick="showEdit(<?php echo($baris['id']); ?>);"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
  </span>
  <span id="buttonEdit<?php echo($baris['id']); ?>" style="display:none;">
  		<button class="izy_submit south" title="Finish" onclick="saveEdit(<?php echo($baris['id']); ?>);"></button>
        <button class="izy_delete south" title="Cancel" onclick="cancelEdit(<?php echo($baris['id']); ?>);"></button>
  </span>
</td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>
