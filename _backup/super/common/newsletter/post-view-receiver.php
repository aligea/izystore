<script type="text/javascript">
function docheck(id){
		$.ajax({
			type: "POST",
			data: "id="+id,
			url: "query/docheck.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
			}
		});
	
}

$(function() {
        $('.gallery a').lightBox();
});
function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}
function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}
	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		//var goUrl= "query/delData.php?p="+p+"&id="+id;
		//window.location = goUrl;
			var p="tb_newsletter_receiver";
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
<div class="grid_14">
<h3>Maintenance Data Newsletter Receiver</h3>
</div>

<div class="grid_2">
<p class="m-right10" align="right">
    <button class="izy_wrtnewsletter east" title="Tulis newsletter" onclick="window.location = '?mod=writenewsletter';"></button>
	<button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=insreceiver';"></button>
</p>
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
		<td style="width:70%">EMAIL</td>
        <td>CUSTOMER</td>
		<td></td>
	</tr>

<?php
$sql="select * from tb_newsletter_receiver";
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
<tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >
  <td><?php echo $baris['email']; ?></td>
  <td>
  		<?php
			$status = "";
        	($baris["iscustomer"] == 1) ? $status = "YES" : $status = "NO";
			echo($status);
		?>
  </td>
  <td>
  <div class="but_datalist">
      <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
  </div>
  <div class="clear"></div>
  </td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>
