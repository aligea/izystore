<script type="text/javascript">
function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row


	var p="trans";
	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		//var goUrl= "query/delTrans.php?p="+p+"&id="+id;
		//window.location = goUrl;
			$.ajax({
				type : "POST",
				url : "query/delTrans.php",
				data : "id=" + id,
				success : function(r){
					$("#tr" + id).fadeOut("slow");
				}
			});
		}
		});
	}
	
	function cetakfaktur(id){
		jConfirm('Anda mau cetak?', 'Confirmation Dialog', function(r) {
		if(r){
			var goUrl= "query/invoice.php?id="+id;
			window.open(goUrl);
		}
		});
	}
	
	function viewdetail(hid){
	$.fancybox({
			'title'			: 'Faktur Detail',
			'type'			: 'iframe',
			'showCloseButton'	: true,
			'href'			: 'query/viewdetail.php?nofak='+hid
		});
	};

function sendEmail(id){
	jConfirm('Kirim email pemberitahuan untuk faktur/tagihan ini kepada yang bersangkutan?', 'Confirmation Dialog', function(r){
		if(r == true){
			$.post('query/send-email-faktur.php', {'id' : id}, function(data){
				var result = $.trim(data);
				if(result == 'berhasil'){
					alert('Berhasil dikirim.');
				}else{
					alert(data);
				}
			});
		}
	});
}

</script>

<div class="dashboard">
<div class="grid_15">
<h3>Maintenance Data Transaksi</h3>
</div>

<div class="clear"></div>


<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
		<td>No.Faktur</td>
		<td>Grandtotal</td>
		<td>Tanggal</td>
		<td>Email</td>
		<td>Status</td>
		<td>No.Tracking</td>
		<td>Delivery</td>
		<td></td>
	</tr>

<?php
$sql = "SELECT * FROM tb_headtrans ORDER BY id DESC";
$qry = mysql_query($sql) or die(mysql_error());

while($baris=mysql_fetch_array($qry)){
?>
 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td><?php echo $baris['nofak']; ?></td>
  <td><?php echo number_format($baris['grandtotal']); ?></td>
  <td><?php echo date('d-m-Y', strtotime($baris['tanggal'])); ?></td>
  <td><?php echo $baris['email']; ?></td> 
  <td><?php echo $baris['status']; ?></td>
  <td><?php echo $baris['tracking']; ?></td>
  <td><?php echo $baris['kulirservice']; ?></td>
  <td>
  <button class="izy_view south" title="View Detail" onclick="viewdetail('<?php echo $baris['nofak']; ?>')" ></button>
  <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updtrans&amp;id=<?php echo $baris['id']; ?>';"></button>
  <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
  <button class="izy_print south" title="Print Pdf" onclick="cetakfaktur(<?php echo $baris['id']; ?> );"></button>
  <button class="izy_newsletter south" title="Kirim email pemberitahuan faktur" onclick="sendEmail('<?php echo $baris['id']; ?>')"></button>
</td>
 </tr>
<?php }?>
</table>

</div>
<div class="clear"></div>
