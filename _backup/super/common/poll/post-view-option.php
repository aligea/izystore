<script type="text/javascript">
	function hapus(id){
		var p="option";
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		var goUrl= "query/delData.php?p="+p+"&id="+id+"&parentid=<?php echo($_GET["id"]); ?>";
		window.location = goUrl;}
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
  
  function gantiWarna(idOption, warna){
  	$.ajax({
		type	: "POST",
		url		: "query/gantiWarnaOption.php",
		data	: "idOption=" + idOption + "&warna=" + warna,
		success	: function(r){
			jAlert("warna option telah diganti");
		}
	});
  }
</script>


<div class="dashboard">

<?php
$sqlopt="select * from tb_poll where id='".cegahInject($_GET['id'])."'";
$qryopt=mysql_query($sqlopt);
$rowopt=mysql_fetch_array($qryopt);
?>
<h3><?php echo $rowopt['question']; ?></h3>

<p class="m-right10" align="right">
<button class="izy_view south" title="View Polling" onclick="window.location = '?mod=viewpoll'"> </button>
<button class="izy_add south" title="Add / Tambah" onclick="window.location = '?mod=insoption&id=<?php echo $_GET['id']; ?>&amp;pid=<?php echo $_GET['id']; ?>'"> </button>
</p>

<div class="clear"></div>


<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
		<td>Pilihan </td>
		<td>Vote</td>
        <td>Warna</td>
		<td></td>
	</tr>

<?php
$sql="select * from tb_option where idpoll='".cegahInject($_GET['id'])."' order by id asc";
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
<tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >
  <td><?php echo $baris['pilihan']; ?></td>
  <td><?php echo $baris['jumlah']; ?></td>
  <td>
  	<select name="warna" id="warna" onchange="gantiWarna(<?php echo($baris['id']); ?>, this.value)">
    	<?php
			$arrWarna = array("red", "green", "blue", "gray", "yellow");
			for($i=0; $i<count($arrWarna); $i++){
				if($baris['warna'] == $arrWarna[$i])
					echo("<option selected='selected'>" . $arrWarna[$i] . "</option>");
				else
					echo("<option>" . $arrWarna[$i] . "</option>");
			}
		?>
    </select>
  </td>
  <td>
  <div class="but_datalist">
        <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updoption&amp;id=<?php echo $baris['id']; ?>&amp;pid=<?php echo $_GET['id']; ?>';"></button>
        <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id)"></button>
  </div>
  <div class="clear"></div>
  </td>
  </tr>
<?php }?>
</table>


</div>
<div class="clear"></div>

