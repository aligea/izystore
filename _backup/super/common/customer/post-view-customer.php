<script type="text/javascript">
	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		//var goUrl= "query/delData.php?p="+p+"&id="+id;
		//window.location = goUrl;
			var p="tb_customer";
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
  $(function() {
    $('.coba').tipsy({gravity: 'n'});
  });
  
function noaktif(id){
	$.ajax({  
	type: "POST",  
	url: "query/statuscustomer.php",  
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
	url: "query/statuscustomer.php",  
	data: { auth_id: id, action: "aktif"},  
	success: function(r) {
			r = jQuery.trim(r);
			$(".off"+r).html('<span class="on'+r+'"><b style="cursor:pointer;color:green;" onclick="noaktif('+r+')" class="on"> Y </b></span>');
	}  
	}); 

	
}

$(document).ready(function(){
	//============================= it's another checkbox total ===========================================
	$("#chktot").click(function(){
		$(".chkcnl").each(function(){
			$(this).attr("checked", $("#chktot").attr("checked"));
		});
	});
	
	$("#subscribe").click(function(){
		$(".chkcnl").each(function(){
			if($(this).is(":checked")){
				//alert($(this).val());
				$.ajax({
					type : "POST",
					url : "query/insertNewsletterReceiver.php",
					data : "email=" + $(this).val() + "&iscustomer=1",
					success : function(r){
					}
				});
			}
		});
		jAlert("Customer yang terpilih telah mendapat newletter", "info");
	});
	//=====================================================================================================
});
  
</script>


<div class="dashboard">

<div class="grid_14">
<h3>Maintenance Data Customer</h3>
</div>

<div class="grid_2">
<p align="right">
<!--<button class="izy_newsletter east" title="Berlangganan Newsletter" id="subscribe"></button> -->
<button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=inscustomer'"></button>
</p>
</div>
<div class="clear"></div>




<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height=20>
		<td><input type="checkbox" id="chktot" />NAMA</td>
		<td>TELP</td>
		<td>EMAIL</td>
		<td>NO HP</td>
		<td>STATUS</td>
		<td></td>
	</tr>

<?php
$sql="select * from tb_customer";
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
<tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >
  <td><input type="checkbox" class="chkcnl" value="<?php echo $baris['username']; ?>" /><?php echo $baris['nama']; ?></td>
  <td><?php echo $baris['telpon']; ?></td>
  <td><?php echo $baris['email']; ?></td>
  <td><?php echo $baris['hp']; ?></td>
  <td>
  <?php
  if($baris['status']=="Y"){
  ?>
  <span style="color:#063; cursor:pointer" class="on<?php echo $baris['id']; ?>"><b onclick="noaktif(<?php echo $baris['id']; ?>)"><?php echo $baris['status']; ?></b></span>
  <?php
  }else{
  ?>
  <span style="color:#F00; cursor:pointer" class="off<?php echo $baris['id']; ?>"><b onclick="aktif(<?php echo $baris['id']; ?>)">N</b></span>
  <?php
  }
  ?>
  </td>
  <td>
  <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updcustomer&amp;id=<?php echo $baris['id']; ?>';"></button>
  <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
  </td>
  </td>
  </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>