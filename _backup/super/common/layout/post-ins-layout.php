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
	var name	    		= $('#name').attr('value');
	var module	    		= $('#module').attr('value');
	var posisi    			= $('#posisi').attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/insertLayout.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "name="+ encodeURIComponent(name)+"& module="+encodeURIComponent(module)+"& posisi="+posisi,
			success: function(){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan', 'Pesan');
				that.busy('hide');
//				alert("ok");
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
            name: {
                required: true,
                rangelength: [2, 120]
            },
            module: {
                required: true,
                rangelength: [2, 120]
            },
            posisi: {
                required: true,
            },
},
        messages: {
            name: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            module: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            posisi: {
                required: "Perlu diisi",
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

<h4 class="breadcrumb">Home - Layout Website - <span class="breadcrumb-aktif">Entry Data</span></h4>
<form id="simpan" name="simpan" method="post" action="#">
<a href="?mod=viewlayout"><img class="coba" title="Tampil seluruh record"  src="images/view.gif" style="float:right;" /></a>
<input class="coba" title="Simpan record" type="image" src="images/save.gif" name="submit" value="submit" style="float:right; margin-right:10px;" id="izy_submit"/>
<h3 class="dashboard-heading">Entry Data Layout</h3>
<h3 class="center-heading">
 	<img src="images/center-left.png" width="7" height="33" style="float:left" />
    <img src="images/center-right.png" width="7" height="33" style="float:right" />
	<div class="setting-heading">Entry Data Layout
	</div>
</h3>

<div class="center-content" id="id_success_pns">

<fieldset class="formcss1">
<ul>

	<li>
    	<label>
       	<span class="label-lapis1">Nama</span>
    	<span class="label-lapis2"></span>
        </label>
	    <input class="text" type="text" name="name" id="name" />
	</li>

	<li>
    	<label>
       	<span class="label-lapis1">Link</span>
    	<span class="label-lapis2"></span>
        </label>
        <input class="text" type="text" name="module" id="module" /> 
    </li>

	<li>
    	<label>
       	<span class="label-lapis1">Posisi</span>
    	<span class="label-lapis2"></span>
        </label>
	    <select name="posisi" id="posisi">
          <option value="off">Tidak Aktif</option>
	      <option value="kanan" >Kanan</option>
	      <option value="kiri">Kiri</option>
         </select>
	</li>
    
	<li class="butsave">
    <input class="coba" title="Simpan record" type="image" src="images/save.gif" name="submit" value="submit"/>
	</li>
</ul>
<div class="success" style="display: none;">

</div>  
</fieldset>

</div>
</form>
