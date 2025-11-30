<link rel="stylesheet" href="colorbox.css" type="text/css"> <!-- Body website -->
<script src="js/jquery.colorbox-min.js"></script>
<script>
$(document).ready(function(){
	$(".gallery a").colorbox({width:"100%", height:"100%", iframe:true});
	$("#click").click(function(){ 
	$('#click').css({"background-color":"#f00", "color":"#fff", "cursor":"inherit"}).text("Open this window again and this message will still be here.");
	return false;
});
});

function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row

var p="logexpired";
	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		var goUrl= "query/delExpired.php?p="+p+"&id="+id;
		window.location = goUrl;
		}
		});
	}
</script>


<div class="dashboard">

<div class="grid_15">
<h3>View Nomor Expired</h3>
</div>

<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height=20>
        <td>KARTU</td>
        <td>TGL. EXPIRED LALU</td>
        <td>TGL. EXPIRED AKAN DATANG</td>
        <td>JUMLAH NOMOR</td>
		<td></td>
	</tr>

<?php
$sql="select A.id,A.tgl_expired as expired_akandatang,A.kartu, A.user, B.keterangan, B.updatedby, B.id as id_expired, B.tgl_expired as expired_lalu, B.tgl_expired1 as tglexpired3 from tb_nomorcantik A LEFT JOIN tb_logexpired B ON A.tgl_expired = B.tgl_expired1  GROUP BY A.tgl_expired, A.kartu ORDER BY A.tgl_expired ASC";
$qry=mysql_query($sql);
while($baris=mysql_fetch_array($qry)){
	$sql_jlhnomor = "select count(*) as jlhnomor from tb_nomorcantik where tgl_expired='".$baris['expired_akandatang']."'";
	$rowjlh = mysql_fetch_array(mysql_query($sql_jlhnomor));
	$jlh_nomor = $rowjlh['jlhnomor'];
?>

 <tr height="20" id="tr<?php echo $baris['id']; ?>"  onmouseover="hovertr(this.id)" onMouseOut="outtr(this.id)">
  <td>
  <?php echo $baris['kartu']; ?>
  <?php if($baris['updatedby'] != ""){ ?>
  <span style="color:#ccc"> <img src="images/but_submit.png" /></span>
  <strong><?php echo "By. ". $baris['updatedby']; ?></strong>
  <?php } ?>
  </td>
  <?php if(isset($baris['expired_lalu'])){ ?>
  <td><?php echo "<span style='color:#0c0'>".yyyymmdd($baris['expired_lalu'])."</span> "; ?>( By. <?php echo $baris['updatedby']; ?> ) </td>
  <?php } else { ?>
  <td><?php echo yyyymmdd($baris['expired_akandatang']); ?></td>
  <?php } ?>
  <td style="border-bottom:1px solid #FFF; background-color:#EFEFEF">
  <span class="gallery"><a href="common/post-view-nomorexpired.php?tglexpired=<?php echo $baris['expired_akandatang']; ?>"><?php echo yyyymmdd($baris['expired_akandatang'] ); ?> </a></span>
  <?php 
  if( strtotime(kalkulasi_hari(date("d-m-Y"), " + 2 day" )) >= strtotime(ddmmyyyy($baris['expired_akandatang'])) ) { ?>
  <img src="images/attention.png" width="20" height="20" />
<?php } ?>
  </td>
  <td><?php echo "( ".$jlh_nomor . " )"; ?></td>
  <td>
  <?php if($baris['updatedby'] != ""){ ?>
  <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id_expired']; ?>" onClick="hapus(this.id)"></button>
  <?php }else{ ?>
  <button class="izy_add east" title="Add / Tambah" onClick="window.location = '?mod=updaktif&tglexpired=<?php echo ddmmyyyy($baris['expired_akandatang']); ?>'"></button>
  <?php } ?>
  </td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>


