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
	var id		 		= <?php echo $_GET['id'];?>;
	var email    		= $('#email').attr('value');
	var invoice    		= $('#invoice').attr('value');
	var tanggal    		= $('#tanggal').attr('value');
	var total	    	= $('#total').attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateConfirm.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: $('#simpan').serialize(),
			success: function(){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan', 'Pesan');
				that.busy('hide');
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
			email: {
                required: true,
                email: true
            },
			invoice: {
                required: true,
                rangelength: [2, 120]
            },
			tanggal: {
                required: true,
				date: true
            },
			total: {
                required: true,
                rangelength: [2, 120]
            },
},
        messages: {
			email: {
                required: "Perlu diisi",
				email: "Masukan alamat email yang benar"
            },
			invoice: {
                required: "Perlu diisi",
                rangelength: "Panjang invoice harus diisi dari 2 - 120 huruf"
            },
			tanggal: {
                required: "Perlu diisi"
            },
			total: {
                required: "Perlu diisi",
                rangelength: "Panjang total harus diisi dari 2 - 120 huruf"
            },
		}
});
});

function finishAjax(id, response) {
  $('#wait_1').hide();
  $('#'+id).html(unescape(response));
  $('#'+id).fadeIn();
}
  $(function() {
    $('.coba').tipsy({gravity: 'n'});
  });
</script>

<?php 
$id = cegahInject($_GET['id']);
$sql = "SELECT A.*, B.nama, B.rekening, B.atas_nama FROM tb_confirm A LEFT JOIN tb_bank B ON A.bank_tujuan = B.id  WHERE A.id='".$id."'";
$qry = mysql_query($sql) or die(mysql_error());
$row = mysql_fetch_array($qry);

?>

<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<input type="hidden" id="id" name="id" value="<?php echo $row['id']; ?>" />
<div class="grid_14 alpha m-left10">
<h3>Update Konfirmasi Pembayaran</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewconfirm&gmenu=9'; return false;"></button>
</p>
</div>
<div class="clear"></div>

<fieldset class="formcss1">
		<p>
    	<label for="status">
       	Status &nbsp;
        </label>
        <select id="status" name="status">
        	<option value="0" <?php if($row['status'] == 0) echo 'selected="selected"';?> >Not confirmed</option>
            <option value="1" <?php if($row['status'] == 1) echo 'selected="selected"';?>>Confirmed</option>
        </select>
		</p>

		<p>
    	<label>
       	Email &nbsp;
        </label>
        <input name="email" type="text" class="text" id="email" value="<?php echo $row['email']; ?>" /> 
		</p>
        
        <p>
    	<label>
       	Invoice
        </label>
        <input name="invoice" type="text" class="text" id="invoice" value="<?php echo $row['inv_no']; ?>" /> 
		</p>        
        <p>
    	<label>
       	Tujuan
        </label>
        <input name="tujuan" type="text" class="text" id="tujuan" value="<?php echo $row['inv_no']; ?>" /> 
		</p>        
        <p>
    	<label>
       	Tanggal
        </label><br />
        <input name="tanggal" type="text" class="text inputDate	" id="tanggal" value="<?php echo $row['tanggal']; ?>" /> 
		</p>
        
        <p>
    	<label>
       	Nama
        </label>
        <input name="name" type="text" class="text" id="name" value="<?php echo $row['name']; ?>" /> 
		</p>
                
        <p>
    	<label>
       	No.Rekening
        </label>
        <input type="text" class="text" name="no_rekening" id="no_rekening" value="<?php echo $row['no_rekening']; ?>" /> 
		</p>        
        
        <p>
    	<label>
       	Bank
        </label>
        <input type="text" class="text" name="bank" id="bank" value="<?php echo $row['bank']; ?>" /> 
		</p>        
        
        <p>
    	<label>
       	Total &nbsp;
        </label>
        <input name="total" type="text" class="text" id="total" value="<?php echo $row['total']; ?>" /> 
		</p>
        
        <p>
    	<label>
       	Keterangan
        </label>
        <input type="text" class="text" name="keterangan" id="keterangan" value="<?php echo $row['keterangan']; ?>" /> 
		</p>        


</fieldset>
</form>
</div>
<div class="clear"></div>
