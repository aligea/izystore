<script type="text/javascript">
function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row

var p="user";
	function hapus(id){
		var gid = $("#gid").attr("value");
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		var goUrl= "query/delData.php?p="+p+"&id="+id+"&gid="+gid;
		window.location = goUrl;}
		});
	}
</script>

<div class="dashboard">
<div class="grid_14 alpha m-left10">
<h3>Maintenance Data User</h3>
</div>

<div class="grid_2">
    <p align="right">
    <?php 
    if(isset($_GET['gid'])) {
    ?>
    <button class="izy_add south" title="Add / Tambah" onclick="window.location = '?mod=insuser&amp;gid=<?php echo $_GET['gid']; ?>'"></button>
    <?php }else{ ?>
    <button class="izy_add south" title="Add / Tambah" onclick="window.location = '?mod=insuser'"></button>
    <?php } ?>
    <button class="izy_view south" title="Tampil / View" onclick="window.location = '?mod=viewgrupuser'"></button>
    </p>
</div>

<div class="clear"></div>


<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header">
        <td>GRUPUSER</td>
        <td>USER</td>
        <td>NAMA</td>
        <td>TELP</td>
		<td></td>
	</tr>

<?php
if(isset($_GET['gid'])){

$gid=cegahInject($_GET['gid']);

$sql="Select A.id, B.grupuser, A.email, A.tgllogin, A.nama, A.password, A.alamat, A.telp, A.tempatlahir, A.tgllahir, A.sex, A.ktp, A.tgldaftar, A.verifikasi,  A.validasi, B.id as gid from tb_user A inner join tb_grupuser B on B.grupuser = A.grupuser WHERE B.id='".$gid."' order by B.grupuser ASC";
}else{
$sql="Select A.id, B.grupuser, A.email, A.tgllogin, A.nama, A.password, A.alamat, A.telp, A.tempatlahir, A.tgllahir, A.sex, A.ktp, A.tgldaftar, A.verifikasi,  A.validasi from tb_user A inner join tb_grupuser B on B.grupuser = A.grupuser order by B.grupuser ASC";
}
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
 <tr style="line-height:25px;" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td><?php echo $baris['grupuser']; ?></td>
  <td><?php echo $baris['email']; ?></td>
  <td><a href="?mod=detuser&id=<?php echo $baris['id']; ?>"><?php echo $baris['nama']; ?></a></td>
  <td><?php echo $baris['telp']; ?></td>
  <td>
  <input type="hidden" name="gid" id="gid" value="<?php echo $_GET['gid']; ?>" />
  <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=upduser&amp;gid=<?php echo $_GET['gid']; ?>&amp;id=<?php echo $baris['id']; ?>';"></button>
  <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id);"></button>
  </td>
  </tr>
<?php }?>
</table>
</div>