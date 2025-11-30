<script type="text/javascript" src="js/editor/fckeditor.js"></script>

<script type="text/javascript" >
$(document).ready(function() {

jQuery.validator.addMethod("validateDate", function(strValue, element) 
    {       
        
  var objRegExp = /^\d{1,2}(\-|\/|\.)\d{1,2}\1\d{4}$/
 
  //check to see if in correct format
  if(!objRegExp.test(strValue))
    return false; //doesn't match pattern, bad date
  else{
    var strSeparator = strValue.substring(2,3) 
    var arrayDate = strValue.split(strSeparator); 
    //create a lookup for months not equal to Feb.
    var arrayLookup = { '01' : 31,'03' : 31, 
                        '04' : 30,'05' : 31,
                        '06' : 30,'07' : 31,
                        '08' : 31,'09' : 30,
                        '10' : 31,'11' : 30,'12' : 31}
    var intDay = parseInt(arrayDate[1],10); 

    //check if month value and day value agree
    if(arrayLookup[arrayDate[0]] != null) {
      if(intDay <= arrayLookup[arrayDate[0]] && intDay != 0)
        return true; //found in lookup table, good date
    }
    
    //check for February (bugfix 20050322)
    //bugfix  for parseInt kevin
    //bugfix  biss year  O.Jp Voutat
    var intMonth = parseInt(arrayDate[0],10);
    if (intMonth == 2) { 
       var intYear = parseInt(arrayDate[2]);
       if (intDay > 0 && intDay < 29) {
           return true;
       }
       else if (intDay == 29) {
         if ((intYear % 4 == 0) && (intYear % 100 != 0) || 
             (intYear % 400 == 0)) {
              // year div by 4 and ((not div by 100) or div by 400) ->ok
             return true;
         }   
       }
    }
  }  
  return false; //any other values, bad date
});    

// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var id		    	= <?php echo $_GET['id'];?>;
	var nama	    	= $('#nama').attr('value');
	var tabel	    	= $('#tabel').attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateCsv.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "id="+ id+"& nama="+encodeURIComponent(nama)+"& tabel="+encodeURIComponent(tabel),
			success: function(r){
				alert(r);
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan', 'Pesan');
				that.busy('hide');
			}
		});
		});
	return false;
}
// Validate signup form
// 4. Sesuaikan Form input dengan Nama ID dan Name yang dibawah 
// 5. Form yang dibawah sudah disesuaikan input nya
// 6. Script untuk Insert, Update dan delete sudah diganti (*.php)

$("#simpan").validate({
		submitHandler:function(form) {
		SubmittingForm();
		},
        rules: {
            nama: {
                required: true,
            },
            tabel: {
                required: true,
            },
},
        messages: {
            nama: {
                required: "Perlu diisi",
            },
            tabel: {
                required: "Perlu diisi",
            },
		}
});
});

function simpankolom(id){
	var kolom		=$("#kolom"+id).attr("value");
	var status		=$("#status"+id).attr("value");
	var urutan		=$("#urutan"+id).attr("value");
	jConfirm('Update data ini ?', 'Confirmation Dialog', function(r) {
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
		$("#tr"+id).html("<td>"+kolom+"</td>"+"<td>"+urutan+"</td>"+"<td>"+status+"</td>"+"<td>"+"<button class='izy_edit south"+id+"' onclick='editkolom("+id+"); return false;'></button> <button class='izy_delete south' onclick='hapuskolom("+id+"); return false;' ></button>"+"</td>");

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
		$("#viewdata").append("<tr id='tr"+r+"'><td><input type ='text' name='kolom' id='kolom"+r+"' value='NAMA FIELD'></td><td><input type ='text' name='urutan' id='urutan"+r+"' value ='1'></td><td><input type ='text' name='status' id='status"+r+"' value = '1'></td><td><button class='izy_submit south' onclick='simpankolom("+r+"); return false;'></button> <button class='izy_delete south' onclick='hapuskolom("+r+"); return false;' ></button></td> </tr>");
		//$("#viewdata").append("<p id='p_"+r+"'><label id='labelcsv"+r+"'>Model Type</label> <a onclick='ubahcsv("+r+"); return false;' href='#'> <img id='editcsv"+r+"' src='images/but_edit.png' /></a><a onclick='hapuscsv("+r+"); return false;' href='#'> <img src='images/but_del.gif' /></a><select><option></option></select></p>");
		}
	});
}


function editkolom(id){
if ($("#tdstatus"+id).text()=='Tidak Aktif'){vartidakaktif = 'selected=selected'; varaktif='';} else if ($("#tdstatus"+id).text()=='Aktif') {varaktif = 'selected=selected'; vartidakaktif='';}

	$("#tr"+id).html("<td id='tdfield"+id+"'><input type ='text' name='kolom"+id+"' id='kolom"+id+"' value='"+$("#tdfield"+id).text()+"' disabled='disabled'></td><td id='tdurutan"+id+"'><input type ='text' name='urutan"+id+"' id='urutan"+id+"' value ='"+$("#tdurutan"+id).text()+"' disabled='disabled'></td><td id='tdstatus"+id+"'><select name='status"+id+"' id='status"+id+"'><option value = '1' "+varaktif+"> Aktif</option><option value = '0' "+vartidakaktif+"> Tidak Aktif</option></select></td><td><button class='izy_submit' id='simpankolom"+id+"' onclick='simpankolom("+id+"); return false;' style='cursor:pointer;></button> <button class='izy_delete' onclick='hapuskolom("+id+")'></button></td>");
		}

function hapuskolom(id){
	jConfirm('Anda yakin mau hapus ?', 'Confirmation Dialog', function(r) {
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


<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_csv WHERE id ='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);

?>
<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_11">
<h3>Data Tempalte CSV</h3>
</div>

<div class="grid_5" align="right">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewcsv'; return false;"></button>
<a href="query/exportcsvTemplate.php?id=<?php echo cegahInject($_GET['id']);?>" id="csv">Export CSV</a>
<a href="?mod=impcsv&id=<?php echo cegahInject($_GET['id']);?>" id="csv">Import CSV</a>

</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1">
		<p>
    	<label>
       	Nama
        </label>
        <input name="nama" type="text" class="text" id="nama" value="<?php echo $row['nama_template']; ?>" /> 
		</p>
        
        <p>
    	<label>
       	Tabel 
        </label>
		<select name="tabel" id="tabel" disabled="disabled">
        <option value="tb_products" <?php if($row['nama_tabel']=="tb_products"){ ?> selected="selected" <?php } ?>>Produk</option>
        <option value="tb_content" <?php if($row['nama_tabel']=="tb_content"){?> selected="selected" <?php } ?>>Artikel</option>
        </select>
		</p>
<div class="grid_15">
<h3>Field Template </h3>
</div>

<div class="grid_1" align="right">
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
$sqldetcsv="select * from tb_detailcsv where csvid='".cegahInject($_GET['id'])."' order by id desc ";
$qrydetcsv=mysql_query($sqldetcsv);

while($baris=mysql_fetch_array($qrydetcsv)){
?>
 <tr height="20" id="tr<?php echo $baris['id']; ?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
  <td id="tdfield<?php echo $baris['id'];?>"><?php echo $baris['kolom']; ?></td>
  <td id="tdurutan<?php echo $baris['id'];?>"><?php echo $baris['urutan']; ?></td>
  <td id="tdstatus<?php echo $baris['id'];?>"><?php if($baris['status']==1){echo "Aktif";}else{echo "Tidak Aktif";}?></td>
  <td>
  <button class="izy_edit south" title="Edit / Edit" onclick="editkolom(<?php echo cegahInject($baris['id']); ?>); return false;"></button>
  <button class="izy_delete south" title="Delete / Hapus" id="<?php echo cegahInject($baris['id']); ?>" onclick="hapuskolom(<?php echo $baris['id']; ?>);return false;"></button>
</td>
 </tr>
<?php }?>


</table>     
</fieldset>
</form>
</div>
<div class="clear"></div>
