<link rel="stylesheet" href="js/datepicker/css/datepicker.css" type="text/css" />
<script type="text/javascript" src="js/datepicker/js/datepicker.js"></script>
<script type="text/javascript" src="js/datepicker/js/eye.js"></script>
<script type="text/javascript" src="js/datepicker/js/utils.js"></script>
<script type="text/javascript" src="js/datepicker/js/layout.js?ver=1.0.2"></script>

<script type="text/javascript">
function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row
	
	
$(document).ready(function() {
	$("#proses").click(function(){
		window.location="?mod=repexpired&tgl1="+$("#inputDate").attr("value")+"&tgl2="+$("#inputDate1").attr("value")+"&operator="+$("#operator").attr("value");
	});
	$("#reset").click(function(){
		window.location="?mod=repjual";
	});

	$("#csv").click(function(){
		var inputDate  = $("#inputDate").attr("value");
		var inputDate1 = $("#inputDate1").attr("value");
		jConfirm('Export ke File CSV ?', 'Confirmation Dialog', function(r) {
				if(r){
				window.location="query/exportcsvexpired.php?tgl1="+inputDate+"&tgl2="+inputDate1;
				}
		});

	});
});

</script>


<div class="dashboard">

<div class="grid_15">
<h3>Laporan Nomor Masa expired</h3>
</div>

<div class="clear"></div>

<div class="grid_8">
<table width="100%">
  <tr>
    <td><span style="height:30px;">
      Dari Tanggal</span></td>
    <td  style="height:30px;">S/d Tanggal</td>
    <td  style="height:30px;">&nbsp;</td>
  </tr>
  <tr>
  <?php
  if(isset($_GET['tgl1'])){
	  $tanggal1=$_GET['tgl1'];
  }else{
	  $tanggal1=date("d-m-Y");
  }

  if(isset($_GET['tgl2'])){
	  $tanggal2=$_GET['tgl2'];
  }else{
	  $tanggal2=date("d-m-Y");
  }
  ?>
    <td><input type="text"  style="width:150px;" value="<?php echo $tanggal1; ?>" class="inputDate" name="inputDate" id="inputDate" /></td>
    <td  style="height:30px;"><input type="text" class="inputDate1" name="inputDate1" value="<?php echo $tanggal2; ?>"  id="inputDate1" /></td>
    <td  style="height:30px;"><label for="select"></label>
    
	<select name="operator" style="width:200px" id="operator">
      <option value="semua">Pilih Jenis Operator</option>
      <?php 
		$sqlkartu1="select * from tb_kartu where status ='1' order by urut ASC";
		$qrykartu1=mysql_query($sqlkartu1);
		while($rowkartu1=mysql_fetch_array($qrykartu1)){
        echo '<option value="'.$rowkartu1['kartu'].'">'.$rowkartu1['kartu'].'</option>';
		} 
		?>
      </select>
      <input type="submit" name="proses" id="proses" value="Proses" />
      <input type="submit" name="csv" id="csv" value="CSV" />
      <input type="submit" name="reset" id="reset" value="Reset" /></td>
  </tr>
  </table>
</div>

<div class="clear"></div>
<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height=20>
        <td>Kartu</td>
        <td>Nomor</td>
        <td>Tgl. Expired</td>
		<td>Harga Jual</td>
		<td>Pulsa</td>
		<td></td>
	</tr>

<?php
if(!isset($_GET['tgl1']) AND !isset($_GET['tgl2'])){
$sql="select A.id,A.nomor1,A.tgl_jual,A.harga,A.tgl_expired, A.harga_beli, A.pulsa, A.kartu From tb_nomorcantik A where A.user='".$_SESSION['session_emailAdmin']."' AND  status != 'X'  order by tgl_expired asc LIMIT 0,300";
}else{

if($_GET['operator']=="all"){
$sql="select A.id,A.nomor1,A.tgl_jual,A.harga, A.tgl_expired, A.harga_beli, A.pulsa, A.kartu From tb_nomorcantik A where tgl_expired >= '".yyyymmdd($_GET['tgl1'])."' AND tgl_expired <= '".yyyymmdd($_GET['tgl2'])."' AND status != 'X' AND  A.user='".$_SESSION['session_emailAdmin']."' Order by tgl_expired asc";
}else{
$sql="select A.id,A.nomor1,A.tgl_jual,A.harga, A.tgl_expired, A.harga_beli, A.pulsa, A.kartu From tb_nomorcantik A where A.kartu='".$_GET['operator']."' And tgl_expired >= '".yyyymmdd($_GET['tgl1'])."' AND tgl_expired <= '".yyyymmdd($_GET['tgl2'])."' AND status != 'X' AND  A.user='".$_SESSION['session_emailAdmin']."' Order by tgl_expired asc";
}
}

$qry=mysql_query($sql);
while($baris=mysql_fetch_array($qry)){
?>

 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td><?php echo $baris['kartu']; ?></td>
  <td><?php echo $baris['nomor1']; ?></td>
  <td><?php echo ddmmyyyy($baris['tgl_expired']); ?></td>
  <td><?php echo $baris['harga']; ?></td>
  <td><?php echo rupiah($baris['pulsa']); ?></td>

  <td></td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>

