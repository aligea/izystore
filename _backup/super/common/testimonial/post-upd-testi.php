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
	var email	    	= $('#email').attr('value');
	var pesan	 		= $("#pesan").attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateTesti.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "id="+ id+"& nama="+encodeURIComponent(nama)+"& email="+encodeURIComponent(email)+"& pesan="+encodeURIComponent(pesan) ,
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
            nama: {
                required: true,
            },
            email: {
                required: true,
				email: true,
            },
            pesan: {
                required: true,
                rangelength: [2, 250]
            },
},
        messages: {
            nama: {
                required: "Perlu diisi",
            },
            email: {
                required: "Perlu diisi",
            },
            pesan: {
                required: "Perlu diisi",
				rangelength: "Panjang Nama harus diisi dari 2 - 250 huruf"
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


<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_testi WHERE id ='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);

?>
<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_13">
<h3>Data Testimonial</h3>
</div>

<div class="grid_3" align="right">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewtesti'; return false;"></button>
</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1">
		<p>
    	<label>
       	Nama
        </label>
        <input name="nama" type="text" class="text" id="nama" value="<?php echo $row['nama']; ?>" /> 
		</p>
        
        <p>
    	<label>
       	Email
        </label>
        <input name="email" type="text" class="text" id="email" value="<?php echo $row['email']; ?>" /> 
        </p>
        
        <p>
        <label>
        Keterangan
        </label>

        <textarea name="pesan" id="pesan" cols="45" rows="5"><?php echo stripslashes($row['pesan']); ?></textarea>
		</p>
</fieldset>
</form>
</div>
<div class="clear"></div>
