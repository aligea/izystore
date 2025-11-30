<script type="text/javascript" src="js/jquery.bbedit.min.js"></script>
<script type="text/javascript">
var p="comment";
	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		var goUrl= "query/delDataComment.php?p="+p+"&id="+id+"&idnews="+<?php echo $_GET['idnews'];?>+"&path="+<?php echo $_GET['path'];?>;
		window.location = goUrl;}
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
  
$(function() {
    $('.west').tipsy({gravity: 'w'});
    $('.south').tipsy({gravity: 'n'});
    $('.south').tipsy({gravity: 's'});
    $('.east').tipsy({gravity: 'e'});
 });

	
function noaktif(id){
	$.ajax({  
	type: "POST",  
	url: "query/menustatuscomment.php",  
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
	url: "query/menustatuscomment.php",  
	data: { auth_id: id, action: "aktif"},  
	success: function(r) {
			r = jQuery.trim(r);
			$(".off"+r).html('<span class="on'+r+'"><b style="cursor:pointer;color:green;" onclick="noaktif('+r+')" class="on"> Y </b></span>');
	}  
	}); 
}
  
</script>
<div class="dashboard">

<div class="grid_14">
<h3>Maintenance Data Comment</h3>
</div>
<div class="grid_2">
<p class="m-right10" align="right">
<button class="izy_add south" title="Add / Tambah" onclick="window.location = '?mod=inscomment&idnews=<?php echo $_GET['idnews']?>&path=<?php echo $_GET['path']?>'">
</button>
<button class="izy_view south" title="View Articles" onclick="window.location = '?mod=viewcatcontent&path=<?php echo $_GET['path']?>'">
</button>

</p>
</div>
<div class="clear"></div>


<!-- 1. Ubah Breadcrumb diatas -->


<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height="20">
		<td>TANGGAL</td>
		<td>NAMA</td>
		<td>EMAIL</td>
		<td>WEBSITE</td>
		<td></td>
	</tr>

<?php
$sql="SELECT * FROM tb_comment where id_news='".$_GET['idnews']."'";

$qry=mysql_query($sql);
while ($baris=mysql_fetch_array($qry)){
?>
<tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td height="30"><?php echo $baris['tanggal']; ?></td>
  <td><?php echo $baris['nama']; ?></td>
  <td><?php echo $baris['email']; ?></td>
  <td><?php echo $baris['website']; ?></td>
  <td>
  <div class="but_datalist">
     <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updcomment&amp;id=<?php echo $baris['id']; ?>&idnews=<?php echo $_GET['idnews'];?>&path=<?php echo $_GET['path'];?>';"></button>
  <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id)"></button>
  </div>
  <div class="clear"></div>
</td>
 </tr>
<?php } ?>
</table>
</div>
