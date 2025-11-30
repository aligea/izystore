<?php
//-- penyesuaian update status (ajax)
if(isset($_REQUEST['update_status'])){
	//-- deklarasi variabel
	$id = cegahInject($_POST['id']);
	$status = cegahInject($_POST['status']);
	
	//-- proses query
	$sql = "UPDATE tb_confirm SET status = '$status' WHERE id = '$id' ";
	$qry = mysql_query($sql) or die(mysql_error());
	
	echo 'query_berhasil';
	die();
}
?>

<script type="text/javascript">
function ubahStatus(obj){
	var id = obj.getAttribute('data-id');
	var status = obj.value;
	var loader = document.getElementById('loader_' + id);
	
	loader.removeAttribute('style', 'display');
	obj.setAttribute('disabled', 'disabled');
	
	var url = window.location.href;
	var xhr = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject("Microsoft.XMLHTTP");
	xhr.open('POST', url, true);
	xhr.setRequestHeader("Content-type","application/x-www-form-urlencoded");
	xhr.onreadystatechange = function(){
		if(xhr.readyState === 4 && xhr.status === 200){
			var result = xhr.responseText;
			if(result.search('query_berhasil') > 0){
				alert("Berhasil di update.");
			}
			loader.style.display = 'none';
			obj.removeAttribute('disabled', 'disabled');
		}
	};
	var source = '';
	source += '&update_status=true';
	source += '&id=' + id;
	source += '&status=' + status;
	xhr.send(source);
}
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
			var p="tb_confirm";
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
</script>

<div class="dashboard">
<div class="grid_15">
<h3>Maintenance Konfirmasi Pembayaran</h3>
</div>

<div class="grid_1">
<p align="right"><!--<button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=insconfirm'"></button> --></p>
</div>
<div class="clear"></div>


<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
		<td>EMAIL</td>
		<td>INVOICE</td>
		<td>TANGGAL</td>
		<td>TOTAL</td>
        <td>PENGIRIM</td>
        <td>TUJUAN</td>
        <td>STATUS</td>
		<td></td>
	</tr>

<?php
$sql = "SELECT A.*, B.nama, B.rekening, B.atas_nama FROM tb_confirm A LEFT JOIN tb_bank B ON A.bank_tujuan = B.id ORDER BY A.id DESC";
$qry = mysql_query($sql) or die(mysql_error());

while($baris = mysql_fetch_array($qry)){
?>
 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td><?php echo $baris['email']; ?></td>
  <td><?php echo $baris['inv_no']; ?></td>
  <td><?php echo date('D, d-m-Y', strtotime($baris['tanggal'])); ?></td>
  <td><?php echo number_format($baris['total']); ?></td>
  <td><?php echo "$baris[name] ($baris[no_rekening] - $baris[bank])";  ?></td>
  <td><?php echo "$baris[nama] - $baris[rekening] / $baris[atas_nama]";  ?></td>
  <td>
  <select name="status" id="status_<?php echo $baris['status'];?>" onchange="ubahStatus(this)" data-id="<?php echo $baris['id']; ?>">
  	<option value="0" <?php if($baris['status'] != 1) echo "selected='selected'"; ?> >Not Confirmed</option>
    <option value="1" <?php if($baris['status'] == 1) echo "selected='selected'"; ?>>Confirmed</option>
  </select>
  <img id="loader_<?php echo $baris['id'];?>" src="images/loading.gif" height="20" style="display:none;" />
  </td>
  <td>
  <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updconfirm&amp;id=<?php echo $baris['id']; ?>';"></button>
  <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
</td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>
