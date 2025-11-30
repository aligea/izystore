<link rel="stylesheet" href="js/datepicker/css/datepicker.css" type="text/css" />
<script type="text/javascript" src="js/datepicker/js/datepicker.js"></script>
<script type="text/javascript" src="js/datepicker/js/eye.js"></script>
<script type="text/javascript" src="js/datepicker/js/utils.js"></script>
<script type="text/javascript" src="js/datepicker/js/layout.js?ver=1.0.2"></script>
<style type="text/css">
        #zoom,#rot{
            width:360px;
            margin:auto;
            height:25px;
}
</style>
<style type="text/css">
	#img_to_crop{
		-webkit-user-drag: element;
		-webkit-user-select: none;
	}
</style>


<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_voucher WHERE id ='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);
?>

<script type="text/javascript" src="js/editor/fckeditor.js"></script>
<script type="text/javascript" src="js/upload/ajaxfileupload.js"></script>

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
	var id		    		= <?php echo $_GET['id'];?>;
	var kode	    		= $('#kode').attr('value');
	var nama	    		= $('#nama').attr('value');
  	var price		    	= $("#price").attr('value');  // 1. Upload File - Simpan nama File yang mau diupload ke Variabel imagelogo
	var disc				= $('#disc').attr("value");
	var tgl_dari			= $('#inputDate').attr("value");
	var tgl_exp			= $('#inputDate1').attr("value");
	var status				= $('#status').attr("value");
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateVoucher.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "id="+ id+"& kode="+encodeURIComponent(kode)+"& nama="+encodeURIComponent(nama)+"& price="+encodeURIComponent(price)+"& disc="+encodeURIComponent(disc)+"& tgl_dari="+encodeURIComponent(tgl_dari)+"& tgl_exp="+encodeURIComponent(tgl_exp)+"& status="+encodeURIComponent(status),
			success: function(){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan', 'Pesan');
				that.busy("hide")
			}
		});
		}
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
            kode: {
                required: true,
            },
            nama: {
                required: true,
            },
            price: {
                required: true,
            },
            disc: {
                required: true,
            },
            tgl_dari: {
                required: true,
            },            
            tgl_exp: {
                required: true,
            },
            status: {
                required: true,
            },

},
        messages: {
            kode: {
                required: "Perlu diisi",
            },
            nama: {
                required: "Perlu diisi",
            },
            price: {
                required: "Perlu diisi",
            },
            disc: {
                required: "Perlu diisi",
            },
            tgl_dari: {
                required: "Perlu diisi",
            },
            tgl_exp: {
                required: "Perlu diisi",
            },
            status: {
                required: "Perlu dipilih",
            },
		}
});
});



function finishAjax(id, response) {
  $('#wait_1').hide();
  $('#'+id).html(unescape(response));
  $('#'+id).fadeIn();
}
</script>


<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Update Data Banner</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewvoucher'; return false;"></button>
</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1">
<div class="grid_12">
<p>
<label>
Kode Voucher</label>
<input name="kode" type="text" class="text" id="kode" value="<?php echo $row['kode']; ?>" readonly="readonly" /> 
</p>
<p>
<label>
Nama Voucher</label>
<input name="nama" type="text" class="text" id="nama" value="<?php echo $row['nama']; ?>" /> 
</p>

<p>
<label>
Harga</label>
<input type="text" name="price" id="price" class="text" value="<?php echo $row['price'];?>">
</p>

<p>
<label>
Discount</label>
<input type="text" name="disc" id="disc" class="text" value="<?php echo $row['disc'];?>">
</p>

<p>
<label>
Tanggal Berlaku </label>
<input type="text" name="inputDate" id="inputDate" class="inputDate text" value="<?php echo ddmmyyyy($row['tanggal_dari']);?>" style="width:98%">
</p>

<p>
<label>
Tanggal Kadaluarsa</label>
<input type="text" name="inputDate1" id="inputDate1" class="inputDate1 text" value="<?php echo ddmmyyyy($row['tanggal_sampai']);?>">
</p>

<p>
<label>
Status</label>
<select name="status" id="status">
<option value="1" <?php if($row['status']==1){echo 'selected="selected"';}?>>Aktif</option>
<option value="0" <?php if($row['status']==0){echo 'selected="selected"';}?>>Tidak Aktif</option>
</select>
</p>
</div>
</fieldset>
</form>
</div>
<div class="clear"></div>
