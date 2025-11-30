<script type="text/javascript">
function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row


var p="gmenu";
function hapus(id){
	jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
	if(r){
	var goUrl= "query/delData.php?p="+p+"&id="+id;
	window.location = goUrl;}
	});
}

function noaktif(id){
	$.ajax({  
	type: "POST",  
	url: "query/menugrupstatus.php",  
	data: { auth_id: id, action: "noaktif" },  
	success: function(r) {
			r = jQuery.trim(r);
			$(".on"+r).html('<span class="off'+r+'"><b style="cursor:pointer;color:red;" onclick="aktif('+r+')" class="off"> N </b></span>');
	}  
	}); 
	
}

	
function aktif(id){
	$.ajax({  
	type: "POST",  
	url: "query/menugrupstatus.php",  
	data: { auth_id: id, action: "aktif"},  
	success: function(r) {
			r = jQuery.trim(r);
			$(".off"+r).html('<span class="on'+r+'"><b style="cursor:pointer;color:green;" onclick="noaktif('+r+')" class="on"> Y </b></span>');
	}  
	}); 
	
}
</script>



<div class="dashboard">
<div class="grid_15">
<h3>Maintenance Group menu</h3>
</div>

<div class="grid_1">
<p class="m-right10" align="right"><button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=insgmenu'"></button></p>
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
        <td>GROUP MENU</td>
		<td>KETERANGAN</td>
		<td>STATUS</td>
		<td></td>
	</tr>

<?php
$sql="select * from tb_gmenu";
$qry=mysql_query($sql);
while($baris=mysql_fetch_array($qry)){
?>

 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td><span style="float:left"><?php echo $baris['groupmenu']; ?></span></td>
  <td><?php echo $baris['keterangan']; ?></td>
  <td>
  <?php
  if($baris['status']=="Y"){
  ?>
  <span style="color:#063; cursor:pointer" class="on<?php echo $baris['id']; ?>"><b onclick="noaktif(<?php echo $baris['id']; ?>)"><?php echo $baris['status']; ?></b></span>
  <?php
  }else{
  ?>
  <span style="color:#F00; cursor:pointer" class="off<?php echo $baris['id']; ?>"><b onclick="aktif(<?php echo $baris['id']; ?>)"><?php echo $baris['status']; ?></b></span>
  <?php
  }
  ?>
  </td>
  <td>
  <div class="but_datalist">
      <button class="izy_view south" title="View Menu" onclick="window.location = '?mod=viewmenu&amp;gid=<?php echo $baris['id']; ?>';"></button>
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updgmenu&amp;id=<?php echo $baris['id']; ?>';"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
  </div>
  <div class="clear"></div>
  </td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>

