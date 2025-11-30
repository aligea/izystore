<script type="text/javascript">
	function hapus(id){
		
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		//var goUrl= "query/delData.php?p="+p+"&id="+id;
		//window.location = goUrl;
			var p="tb_poll";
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
	}//fuction hover row

	function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row
		var p="user";
  $(function() {
    $('.coba').tipsy({gravity: 'n'});
  });
  
  $(document).ready(function(){
  	$(".radioStatus").click(function(){
		$(".radioStatus").each(function(){
			if($(this).attr("checked")){
				//alert($(this).val());
				var id = $(this).val();
				$.ajax({
					type	: "POST",
					url		: "query/changePollStatus.php",
					data	: "id=" + id,
					success	: function(r){
						//alert(r);
					}
				});
			}
		});
	});
  });
</script>


<div class="dashboard">

<div class="grid_15">
<h3>Maintenance Poll</h3>
</div>

<div class="grid_1">
<p align="right" class="m-right10"><button class="izy_add south" title="Add / Tambah" onclick="window.location = '?mod=inspoll'"> </button></p>
</div>
<div class="clear"></div>


<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
		<td>Polling </td>
		<td>Status</td>
		<td></td>
	</tr>

<?php
$sql="select id,question,status from tb_poll order by id asc";
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
<tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >
  <td><?php echo $baris['question']; ?></td>
  <td>
  <input type="radio" name="status" value="<?php echo($baris['id']); ?>" <?php if($baris["status"] == "Y")echo("checked='checked'"); ?> class="radioStatus" />
  </td>
  <td>
  <div class="but_datalist">
      <button class="izy_view south" title="Option" onclick="window.location = '?mod=viewoption&amp;id=<?php echo $baris['id']; ?>';"></button>
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updpoll&amp;id=<?php echo $baris['id']; ?>';"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id)"></button>
  </div>
  <div class="clear"></div>
  </td>
  </tr>
<?php }?>
</table>


</div>
<div class="clear"></div>

