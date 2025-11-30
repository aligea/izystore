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
	var provinsi	    		= $('#provinsi').attr('value');
	var kabupaten				= $('#kabupaten').attr('value');
	var kotamadya		     	= $('#kotamadya').attr('value');
	var hargaok			     	= $('#hargaok').attr('value');
	var etdo			     	= $('#etdo').attr('value');
	var hargaregular	     	= $('#hargaregular').attr('value');
	var etdr			     	= $('#etdr').attr('value');
	var hargayes		     	= $('#hargayes').attr('value');
	var etdy			     	= $('#etdy').attr('value');
	var kurir			     	= $('#kurir').attr('value');
	var daerah					= $('#daerah').attr('value');
	var idKurir					= <?php echo($_GET["idKurir"]); ?>;
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/insertTarif.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "provinsi="+encodeURIComponent(provinsi)+"& kabupaten="+encodeURIComponent(kabupaten)+"& kotamadya="+encodeURIComponent(kotamadya)+"& hargaok="+encodeURIComponent(hargaok)+"& etdo="+encodeURIComponent(etdo)+"& hargaregular="+encodeURIComponent(hargaregular)+"& etdr="+encodeURIComponent(etdr)+"& hargayes="+encodeURIComponent(hargayes)+"& kurir="+encodeURIComponent(kurir)+"& etdy="+encodeURIComponent(etdy) + "&daerah=" + daerah + "&idKurir=" + idKurir,
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan'+r, 'Pesan');
				//ClearContent();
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
            provinsi: {
                required: true,
            },
},
        messages: {
            provinsi: {
                required: "Perlu dipilih",
            },
		}
});
});
</script>


<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Entry Data Tarif</h3>
</div>

<div class="grid_2">
<p class="m-right20" align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewtarif&id=<?php echo($_GET["idKurir"]); ?>'; return false;"></button>
</p>
</div>
<div class="clear"></div>
<?php 
$sqltarif="select * from tb_tarif group by provinsi";
$qrytarif=mysql_query($sqltarif);
?>

<fieldset class="formcss1">
		<p>
       	<label>Provinsi</label>
        <input type="text" name="provinsi" id="provinsi" />
		</p>
        
        <p>
    	<label>
        Daerah
        </label>
        <input type="text" name="daerah" id="daerah" />
		</p>
        
        <p>
        <label>
        Harga
        </label>
        <input name="hargaok" id="hargaok" type="text" class="text" />
        </p>
        
</fieldset>
</form>
</div>
<div class="clear"></div>
