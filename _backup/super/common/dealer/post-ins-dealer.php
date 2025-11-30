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
	var nama    		= $('#nama').attr('value');
	var alamat    		= $('#alamat').attr('value');
	var telp    		= $('#telp').attr('value');
	var fax	    		= $('#fax').attr('value');
	var email    		= $('#email').attr('value');
	var pic    			= $('#pic').attr('value');
	var hp    			= $('#hp').attr('value');
	var emailpic    	= $('#emailpic').attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/insertDealer.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "nama="+ encodeURIComponent(nama)+"& alamat="+encodeURIComponent(alamat)+"& telp="+telp+"& fax="+fax+"& email="+email+"& pic="+encodeURIComponent(pic)+"& hp="+hp+"& emailpic="+emailpic,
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
            nama: {
                required: true,
                rangelength: [2, 120]
            },
            alamat: {
                required: true,
                rangelength: [2, 120]
            },
			telp: {
                required: true,
                rangelength: [2, 120]
            },
			fax: {
                required: true,
                rangelength: [2, 120]
            },
			email: {
                required: true,
				email: true
            },
			pic: {
                required: true,
                rangelength: [2, 120]
            },
			hp: {
                required: true,
                rangelength: [2, 120]
            },
			emailpic: {
                required: true,
				email: true
            },
},
        messages: {
            nama: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            alamat: {
                required: "Perlu diisi",
                rangelength: "Panjang Alamat harus diisi dari 2 - 120 huruf"
            },
			telp: {
                required: "Perlu diisi",
                rangelength: "Panjang Telphone harus diisi dari 2 - 120 huruf"
            },
			fax: {
                required: "Perlu diisi",
                rangelength: "Panjang Fax harus diisi dari 2 - 120 huruf"
            },
			email: {
                required: "Perlu diisi",
				email: "Masukan alamat email yang benar" 
            },
			pic: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama PIC harus diisi dari 2 - 120 huruf"
            },
			hp: {
                required: "Perlu diisi",
                rangelength: "Panjang Hp harus diisi dari 2 - 120 huruf"
            },
			emailpic: {
                required: "Perlu diisi",
				email: "Masukan alamat email yang benar"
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
<script type='text/javascript'>
  $(function() {
    $('.coba').tipsy({gravity: 'n'});
  });
</script>


<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Entry Data Dealer</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewdealer'; return false;"></button>
</p>
</div>
<div class="clear"></div>

<fieldset class="formcss1">
<p>
<label>
Nama Dealer
</label>
<input class="text" type="text" name="nama" id="nama" /> 
</p>

<p>
<label>
Alamat Dealer
</label>
<input class="text" type="text" name="alamat" id="alamat" /> 
</p>

<p>
<label>
No. Telpon
</label>
<input class="text" type="text" name="telp" id="telp" /> 
</p>

<p>
<label>
No. Fax
</label>
<input class="text" type="text" name="fax" id="fax" /> 
</p>

<p>
<label>
Email Dealer
</label>
<input class="text" type="text" name="email" id="email" /> 
</p>

<p>
<label>
Nama PIC
</label>
<input class="text" type="text" name="pic" id="pic" /> 
</p>

<p>
<label>
No. HP PIC
</label>
<input class="text" type="text" name="hp" id="hp" /> 
</p>

<p>
<label>
Email PIC
</label>
<input class="text" type="text" name="emailpic" id="emailpic" /> 
</p>


</fieldset>
</form>
</div>
<div class="clear"></div>

