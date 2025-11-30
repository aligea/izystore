<script type="text/javascript" src="js/editor/fckeditor.js"></script>
<link rel="stylesheet" href="js/datepicker/css/datepicker.css" type="text/css" />
<script type="text/javascript" src="js/datepicker/js/datepicker.js"></script>
 <script type="text/javascript" src="js/datepicker/js/eye.js"></script>
<script type="text/javascript" src="js/datepicker/js/utils.js"></script>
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

	if(arrayDate[1]>12){

		return false

	}



	if(arrayDate[0]>32){

		return false

	}

	return true;

  }  

  return false; //any other values, bad date

});    


// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var email    		= $('#email').attr('value');
	var invoice    		= $('#invoice').attr('value');
	var inputDate    	= $('#inputDate').attr('value');
	var total	    	= $('#total').attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/insertConfirm.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "email="+encodeURIComponent(email)+"& invoice="+encodeURIComponent(invoice)+"& inputDate="+inputDate+"& total="+encodeURIComponent(total),
			success: function(){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan', 'Pesan');
				$(':text, :password, :file', '#simpan').val(''); 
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
			inputDate: {
                required: true,
                validateDate: true
            },

			invoice: {
                required: true,
                rangelength: [2, 120]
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
			 inputDate: {
               	required: "Perlu diisi",
                validateDate: "Masukkan Format date yang benar dd-mm-yyyy"
            },

			invoice: {
                required: "Perlu diisi",
                rangelength: "Panjang invoice harus diisi dari 2 - 120 huruf"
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


<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Entry Konfirmasi Pembayaran</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewconfirm'; return false;"></button>
</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1">
		<p>
     	<label><span class="label-lapis1">Email confirm</span></label>
     	<input class="text" type="text" name="email" id="email" /> 
		</p>
        
        <p>
    	<label>
       	Invoice
        </label>
        <input class="text" type="text" name="invoice" id="invoice" /> 
		</p>
        
		<p>
    	<label>
       	Tanggal
        </label>
        <br />
        <input name="inputDate" type="text" class="inputDate" id="inputDate" value="<?php echo date("d-m-Y"); ?>" />
        </p>
        
  <p>
    	<label>
		Total &nbsp;
        </label>
        <input class="text" type="text" name="total" id="total" /> 
        </p>
</fieldset>
</form>
</div>
<div class="clear"></div>
