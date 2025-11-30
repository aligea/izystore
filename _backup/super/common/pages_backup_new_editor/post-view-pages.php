<script type="text/javascript">
	function hapus(id){
		
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		//var goUrl= "query/delDatapages.php?p="+p+"&id="+id;
		//window.location = goUrl;
			var p="tb_pages";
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
</script>


<div class="dashboard">

<div class="grid_15">
<h3>Maintenance Data Pages</h3>
</div>

<div class="grid_1 fright m-right5">
<!--<p><button class="izy_add south" title="Add / Tambah" onclick="window.location = '?mod=inspages'"> </button></p>-->
</div>
<div class="clear"></div>


<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
		<td>Page</td>
		<td>Title</td>
		<td>Status</td>
		<td></td>
	</tr>

<?php
$sql="select id,page,title,content,status from tb_pages";
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
<tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >
  <td><?php echo $baris['page']; ?></td>
  <td><?php echo $baris['title']; ?></td>
  <td><?php echo $baris['status']; ?></td>
  <td>
  <div class="fright m-left5">
  <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updpages&amp;id=<?php echo $baris['id']; ?>';"></button>
  <!--<button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id)"></button>-->
  </div>
  <div class="clear"></div>
  </td>
  </tr>
<?php }?>
</table>


</div>
<div class="clear"></div>

