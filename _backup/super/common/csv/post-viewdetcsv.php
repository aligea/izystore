<script type="text/javascript">
//var p="detailcsv";
	//function hapus(id){
		//jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		//if(r){
		//var goUrl= "query/delData.php?p="+p+"&id="+id;
		//window.location = goUrl;}
		//});
	//}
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
  
  
  
function simpankolom(id){
	var kolom		=$("#kolom"+id).attr("value");
	var status		=$("#status"+id).attr("value");
	var urutan		=$("#urutan"+id).attr("value");
	jConfirm('Simpan data ini ?', 'Confirmation Dialog', function(r) {
	if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
	var that = $('#simpankolom'+id).busy(); 
	$.ajax({
		type: "POST",
		url: "query/simpankolom.php", // 2. Ubah nama file script untuk tambah edit dan hapus
		data: "id="+id+"&kolom="+kolom+"&urutan="+urutan+"&status="+status,
		success: function(r){
//		$("#jumlahtextbox").val($("#jumlahtextbox").attr("value")-1);
		//$("#typelist_"+id).slideDown("slow").load("query/seltype.php?id="+id);
		$("#editkolom"+id).show();
		$("#simpankolom"+id).hide();
		jAlert("Data sudah disimpan");
		that.busy('hide');
		if(status==0){status ='Tidak aktif';}else{status = 'Aktif';}
		$("#tr"+id).html("<td>"+kolom+"</td>"+"<td>"+urutan+"</td>"+"<td>"+status+"</td>"+"<td>"+"<button class='izy_edit' onclick='editkolom("+id+"); return false;'></button> <button class='izy_delete' onclick='hapuskolom("+id+"); return false;' ></button>"+"</td>");

	}
	});
	});
	
}


function tambahkolom(id){
	$.ajax({
		type: "POST",
		url: "query/tambahkolom.php", // 2. Ubah nama file script untuk tambah edit dan hapus
		data: "id="+id,
		success: function(r){
//		$("#jumlahtextbox").val($("#jumlahtextbox").attr("value")-1);
		r = jQuery.trim(r);
		$("#viewdata").append("<tr id='tr"+r+"'><td><input type ='text' name='kolom' id='kolom"+r+"' value='NAMA FIELD'></td><td><input type ='text' name='urutan' id='urutan"+r+"' value ='1'></td><td><input type ='text' name='status' id='status"+r+"' value = '1'></td><td><button class='izy_submit south' onclick='simpankolom("+r+"); return false;'></button> <button class='izy_delete south' onclick='hapuskolom("+r+")' ></button></td> </tr>");
		//$("#viewdata").append("<p id='p_"+r+"'><label id='labelcsv"+r+"'>Model Type</label> <a onclick='ubahcsv("+r+"); return false;' href='#'> <img id='editcsv"+r+"' src='images/but_edit.png' /></a><a onclick='hapuscsv("+r+"); return false;' href='#'> <img src='images/but_del.gif' /></a><select><option></option></select></p>");
		}
	});
}

function editkolom(id){
if ($("#tdstatus"+id).text()=='Tidak Aktif'){vartidakaktif = 'selected=selected'; varaktif='';} else if ($("#tdstatus"+id).text()=='Aktif') {varaktif = 'selected=selected'; vartidakaktif='';}

	$("#tr"+id).html("<td id='tdfield"+id+"'><input type ='text' name='kolom"+id+"' id='kolom"+id+"' value='"+$("#tdfield"+id).text()+"' disabled='disabled'></td><td id='tdurutan"+id+"'><input type ='text' name='urutan"+id+"' id='urutan"+id+"' value ='"+$("#tdurutan"+id).text()+"' disabled='disabled'></td><td id='tdstatus"+id+"'><select name='status"+id+"' id='status"+id+"'><option value = '1' "+varaktif+"> Aktif</option><option value = '0' "+vartidakaktif+"> Tidak Aktif</option></select></td><td><button class='izy_submit' id='simpankolom"+id+"' onclick='simpankolom("+id+")' style='cursor:pointer;></button> <button class='izy_delete' onclick='hapuskolom("+id+")'></button></td>");
		//$("#tr"+id).html("<td id='tdfield"+id+"'><input type ='text' name='kolom"+id+"' id='kolom"+id+"' value='"+$("#tdfield"+id).text()+"'></td><td id='tdurutan"+id+"'><input type ='text' name='urutan"+id+"' id='urutan"+id+"' value ='"+$("#tdurutan"+id).text()+"'></td><td id='tdstatus"+id+"'><input type ='text' name='status"+id+"' id='status"+id+"' value = '"+$("tdstatus"+id).text()+"'></td><td><button class='izy_submit' id='simpankolom"+id+"' onclick='simpankolom("+id+")' style='cursor:pointer;></button> <button class='izy_delete'></button></td>");
		//$("#viewdata").append("<p id='p_"+r+"'><label id='labelcsv"+r+"'>Model Type</label> <a onclick='ubahcsv("+r+"); return false;' href='#'> <img id='editcsv"+r+"' src='images/but_edit.png' /></a><a onclick='hapuscsv("+r+"); return false;' href='#'> <img src='images/but_del.gif' /></a><select><option></option></select></p>");
		}

function hapuskolom(id){
	jConfirm('Anda yaking mau hapus ?', 'Confirmation Dialog', function(r) {
	if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
	$.ajax({
		type: "POST",
		url: "query/hapuskolom.php", // 2. Ubah nama file script untuk tambah edit dan hapus
		data: "id="+id,
		success: function(r){
//		$("#jumlahtextbox").val($("#jumlahtextbox").attr("value")-1);
		$("#tr"+id).slideUp();
	}

	});
	});
}

function finishAjax(id, response) {
	$('#wait_1').hide();
	  $('#'+id).html(unescape(response));
	  $('#'+id).fadeIn();
	}  
</script>



<div class="dashboard">
<div class="grid_13">
<h3>Detail Template <?php echo $_GET['nama'];?> (Tabel <?php echo $_GET['tabel'];?>)</h3>
</div>

<div class="grid_3" align="right">
<p align="right">
<a href="query/exportcsvTemplate.php?id=<?php echo cegahInject($_GET['id']);?>" id="csv">Export CSV</a>
<a href="?mod=impcsv&id=<?php echo cegahInject($_GET['id']);?>" id="csv">Import CSV</a>

<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewcsv'; return false;"></button>

</p>
<!--<p align="right"><button class="izy_add east" title="Add / Tambah" onclick="tambahkolom(<?php //echo cegahInject($_GET['id']);?>); return false;" style="position:relative; top:3px;"></button></p>-->
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height=20>
		<td>NAMA FIELD</td>
		<td>URUTAN</td>
		<td>STATUS</td>
		<td></td>
	</tr>

<?php
$sql="select * from tb_detailcsv where csvid='".cegahInject($_GET['id'])."' order by status desc";
$qry=mysql_query($sql);

while($baris=mysql_fetch_array($qry)){
?>
 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td id="tdfield<?php echo $baris['id'];?>"><?php echo $baris['kolom']; ?></td>
  <td id="tdurutan<?php echo $baris['id'];?>"><?php echo $baris['urutan']; ?></td>
  <td id="tdstatus<?php echo $baris['id'];?>"><?php if($baris['status']==1){echo "Aktif";}else{echo "Tidak Aktif";}?></td>
  <td>
  <button class="izy_edit south" title="Edit / Edit" onclick="editkolom(<?php echo cegahInject($baris['id']); ?>);return false;"></button>
  <button class="izy_delete south" title="Delete / Hapus" id="<?php echo cegahInject($baris['id']); ?>" onclick="hapuskolom(<?php echo $baris['id']; ?>);return false;"></button>
</td>
 </tr>
<?php }?>


</table>

</div>
<div class="clear"></div>

