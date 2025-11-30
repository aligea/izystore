<script type="text/javascript">
function menusetup(id){
	var menusetup= $("#menusetup"+id).attr("value");
	$.ajax({  
	type: "POST",  
	url: "query/simpansetup.php",  
	data: { id: id, menusetup: menusetup },  
	success: function(r) {

	}  
	}); 
}

function showmenutab(id,hasil){
$("#spanmenutab"+id).html('<select name="menutab'+id+'" id="menutab'+id+'" ><option value="">Pilih ....</option><option value="data">data</option><option value="tools">tools</option></select>');

$("select#menutab"+id+" option[value='"+hasil+"']").attr("selected", "selected");
return false;
}

function showmenusetup(id,hasil){
$("#spanmenusetup"+id).html('<select name="menusetup'+id+'" id="menusetup'+id+'" ><option value="">Pilih ....</option><option value="dashboard">dashboard</option><option value="toolbar">tollbar</option></select>');

$("select#menusetup"+id+" option[value='"+hasil+"']").attr("selected", "selected");
return false;
}



function menutab(id){
	var menutab= $("#menutab"+id).attr("value");
	var namamenu= $("#menutab"+id+" option:selected").text();
	$.ajax({  
	type: "POST",  
	url: "query/simpantab.php",  
	data: { id: id, menutab: menutab },  
	success: function(r) {
	}  
	}); 

}


function simpankategori(id){
	menutab(id);
	menusetup(id);
	$.ajax({  
	type: "POST",  
	url: "query/simpankategori.php",  
	data: { id: id, idgroup: $("#idgroup").attr("value"),hasilmenu: $("#hasilmenu").attr("value") },  
	success: function(r) {

	$("#selaktif").val("0");
	$("#hasil"+id).html($("#idgroup option:selected").text());
	$("#hasilmenu"+id).html($("#hasilmenu").attr("value"));
	$("#spanmenutab"+id).text($("#menutab"+id).attr("value"))
	$("#spanmenusetup"+id).text($("#menusetup"+id).attr("value"))
	$("#"+id).show();

	}  
	}); 

}

function cancelkategori(id,name){
$("#selaktif").val("0");
$("select#idgroup option[value='"+name+"']").attr("selected", "selected");
$("#hasil"+id).html($("#idgroup option:selected").text());
$("#hasilmenu"+id).html($("#hasilmenu").attr("value"));
$("#spanmenutab"+id).text($("#hiddentab"+id).attr("value"));
$("#spanmenusetup"+id).text($("#hiddensetup"+id).attr("value"));
$("#"+id).show();
}

function hovertr(id){
	var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

function outtr(id){
	var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row

var p="menu";
	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		var goUrl= "query/delData.php?p="+p+"&id="+id;
		window.location = goUrl;
		}
		});
	}
	
	
function noaktif(id){
	$.ajax({  
	type: "POST",  
	url: "query/menustatus.php",  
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
	url: "query/menustatus.php",  
	data: { auth_id: id, action: "aktif"},  
	success: function(r) {
			r = jQuery.trim(r);
			$(".off"+r).html('<span class="on'+r+'"><b style="cursor:pointer;color:green;" onclick="noaktif('+r+')" class="on"> Y </b></span>');
	}  
	}); 

	
}


function ubahgroupmenu(id, name){
	if($("#selaktif").attr("value")=="0"){
	$("#"+id).hide();
	
	$("#hasilmenu"+id).html("<label><input style='width:200px;' type='text' name='hasilmenu' id='hasilmenu' value='"+$("#hasilmenu"+id).text()+"'></label>");
	
	$("#hasil"+id).html("<label><select name='selgroup' id='idgroup'><?php $sqlgroup="select * from tb_gmenu order by groupmenu ASC"; $qrygroup=mysql_query($sqlgroup); while($rowgroup=mysql_fetch_array($qrygroup)){ ?><option id='<?php echo $rowgroup['id']; ?>' value='<?php echo $rowgroup['id']; ?>'><?php echo $rowgroup['groupmenu']; ?></option><?php } ?> </select></label> <img onclick='simpankategori("+id+")' title='<?php echo $rowgroup['groupmenu']; ?>' class='simpan' width='18' src='images/but_save2.png' style='cursor:pointer;position:relative; top:4px;' id='simpan<?php echo $rowgroup['id']; ?>' /> <img name='cancel'  onclick='cancelkategori("+id+","+name+")' style='cursor:pointer;position:relative; top:4px;' src='images/s_cancel.png' />");
$("select#idgroup option[value='"+name+"']").attr("selected", "selected");
$("#selaktif").val("1");

	var spanmenutab = $("#spanmenutab"+id).text()
	var spanmenusetup = $("#spanmenusetup"+id).text()
	showmenutab(id,spanmenutab);
	showmenusetup(id,spanmenusetup);

	}else{
	jAlert("Simpan terlebih dahulu","Pesan")
	}
}

</script>



<div class="dashboard">

<div class="grid_14">
<h3>Maintenance Data Menu</h3>
</div>

<div class="grid_2">
<p align="right"><button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=insmenu&gid=<?php echo $_GET['gid']; ?>'"></button>
<input type="hidden" name="selaktif" id="selaktif" value="0" />
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewgmenu'; return false;"></button></p>
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height=20>
        <td>GROUP MENU</td>
        <td>NAMA MENU</td>
        <td>TAB</td>
        <td>SETUP</td>
		<td>STATUS</td>
		<td></td>
	</tr>

<?php
if(!isset($_GET['gid'])){
$sql="select A.id,A.tab,A.idgroup, B.groupmenu,A.setting, A.namamenu, A.namamodule, A.linkmenu, A.status, A.tambah, A.ubah, A.hapus, A.tampil, A.cetak, A.urut from tb_menu A LEFT JOIN tb_gmenu B ON A.idgroup = B.id  order by urut asc";
}else{
$sql="select A.id,A.setting, A.tab,A.idgroup, B.groupmenu, A.namamenu, A.namamodule, A.linkmenu, A.status, A.tambah, A.ubah, A.hapus, A.tampil, A.cetak, A.urut from tb_menu A LEFT JOIN tb_gmenu B ON A.idgroup = B.id  Where A.idgroup='".cegahInject($_GET['gid'])."' order by urut asc";
}
$qry=mysql_query($sql);
while($baris=mysql_fetch_array($qry)){
?>

 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td><span id="hasil<?php echo $baris['id']; ?>"><?php echo $baris['groupmenu']; ?></span> <img name="<?php echo $baris['idgroup']; ?>" id="<?php echo $baris['id']; ?>" onclick="ubahgroupmenu(this.id, this.name)" style="cursor:pointer" src="images/but_edit.png" />
  </td>
  <td><span id="hasilmenu<?php echo $baris['id']; ?>"><?php echo $baris['namamenu']; ?></span></td>
  <td><span id="spanmenutab<?php echo $baris['id']; ?>"><?php if($baris['tab']!=""){ echo $baris['tab']; }else{ echo ""; } ?></span>
  <input type="hidden" name="hiddentab<?php echo $baris['id']; ?>" value="<?php echo $baris['tab']; ?>" id="hiddentab<?php echo $baris['id']; ?>" />
  </td>
  <td>
  <span id="spanmenusetup<?php echo $baris['id']; ?>"><?php if($baris['setting']!=""){ echo $baris['setting']; }else{ echo ""; } ?></span>
  <input type="hidden" name="hiddensetup<?php echo $baris['id']; ?>" value="<?php echo $baris['setting']; ?>" id="hiddensetup<?php echo $baris['id']; ?>" />
  </td>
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
  <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updmenu&amp;id=<?php echo $baris['id']; ?>&amp;gid=<?php echo $_GET['gid']; ?>';"></button>
  <button class="izy_delete south" title="Delete / Hapus" id="<?php echo $baris['id']; ?>" onclick="hapus(this.id)"></button>
</td>
 </tr>
<?php }?>
</table>
</div>
<div class="clear"></div>


