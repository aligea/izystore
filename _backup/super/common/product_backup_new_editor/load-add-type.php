<?php
session_start();
require("../koneksi/koneksi.php");
require("../class/module.php");
?>
<script type="text/javascript">

function canceltype(id){
	var nilai=$("#txtkategori"+id).attr("value");
	$("#typelist_"+id).slideDown("slow").load("query/seltype.php?id="+id);
	$("#labelkategori"+id).html(nilai+"<a id='"+id+"' onclick='ubahkategori("+id+"); return false;' href='#'> <img id='editkategori"+id+"' src='images/but_edit.png' /></a>");



}

function tambahtype(id){
var id = id;
	$.ajax({
		type: "POST",
		url: "query/addtype.php", // 2. Ubah nama file script untuk tambah edit dan hapus
		data: "id="+id,
		success: function(r){
		r = jQuery.trim(r);
		$("#boxtype"+id).append("<li id='li_"+r+"' ><input disabled style='width:200px;' name='txtjenis_"+r+"'  id='txtjenis_"+r+"'  type='text' value='Type' /><span style='z-index:9999;position:relative;'> <img id='edittype"+r+"'  style='cursor:pointer;' src='images/but_edit.png' onclick='edittype("+r+")' /> <img  style='cursor:pointer; display:none' id='simpantype"+r+"' src='images/but_submit.png' onclick='simpantype("+r+")' /> <img  style='cursor:pointer;' src='images/but_del.gif' onclick=\"hapustype("+r+")\" /> </span></li>");
//		$("#jumlahtextbox").val($("#jumlahtextbox").attr("value")+1);
	}
	});

}


function edittype(id){
$("#edittype"+id).hide();
$("#simpantype"+id).show();
$("#txtjenis_"+id).removeAttr("disabled")
}

function simpantype(id){
var id = id;
var inputtype = $("#txtjenis_"+id).attr("value");
jConfirm('Simpan data ini ?', 'Confirmation Dialog', function(r) {
	if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
	$.ajax({
		type: "POST",
		url: "query/simpantype.php", // 2. Ubah nama file script untuk tambah edit dan hapus
		data: "id="+id+"&inputtype="+inputtype+"&action=updatetype",
		success: function(r){
//		$("#jumlahtextbox").val($("#jumlahtextbox").attr("value")-1);
		$("#txtjenis_"+id).attr("disabled","disabled")
		$("#edittype"+id).show();
		$("#simpantype"+id).hide();
		
		jAlert("Data sudah disimpan");
	}
	});
});

}


function hapustype(id){
var id=id;
$("#edittype"+id).show();
$("#simpantype"+id).hide();
jConfirm('Anda yakin mau hapus?', 'Confirmation Dialog', function(r) {
	if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
	$.ajax({
		type: "POST",
		url: "query/deltype.php", // 2. Ubah nama file script untuk tambah edit dan hapus
		data: "id="+id,
		success: function(r){
//		$("#jumlahtextbox").val($("#jumlahtextbox").attr("value")-1);
		$("#li_"+id).hide();
		
	}
	});

});





}

</script>

<style type="text/css">
ul {
	margin:0px;
	padding:0px;
	list-style:none;
}

ul li {
	margin:0px; 
	padding:0px;
	padding-top:5px;
	padding-bottom:5px;
	list-style:none;
}
</style>

<div style="text-align:left;">
<?php
$sql= "select * from tb_type where kategori = '".cegahInject($_GET["id"])."'";
$qry=mysql_query($sql);

		$id_atribut = $row['id']; 
		$jumlah_atribut = mysql_num_rows($qry);
		
		echo "<ul id='boxtype".$_GET['id']."'>";	
		while($row=mysql_fetch_array($qry)){	
		echo "<li id='li_".$row['id']."' ><input disabled style='width:200px;' name='txtjenis_".$row['id']."'  id='txtjenis_".$row['id']."'  type='text' value='".$row['jenis']."' /><span style='z-index:9999;position:relative;'> <img  id='edittype".$row['id']."' style='cursor:pointer;' src='images/but_edit.png' onclick='edittype(".$row['id'].")' />  <img  id='simpantype".$row['id']."' style='cursor:pointer; display:none;' src='images/but_submit.png' onclick='simpantype(".$row['id'].")' /> <img  style='cursor:pointer;' src='images/but_del.gif' onclick='hapustype(".$row['id'].")' /> </span></li>";
		}

		echo "</ul>";
?>

<input  type="hidden" name="jlhtextbox" id="jumlahtextbox" value="<?php echo $jumlah_atribut; ?>" />
<button style="cursor:pointer" id="tambah_type" class="izy_add" onclick="tambahtype(<?php echo $_GET['id']; ?>); return false;"></button>
<button  style="cursor:pointer" id="hapus_type" class="izy_delete" onclick="canceltype(<?php echo $_GET['id']; ?>); return false;"></button>
</div>