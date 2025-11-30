<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_headtrans WHERE id ='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);

?>

<script type="text/javascript" >
$(document).ready(function() {


if($("#status").attr('value')!="pending"){
	$("#statuskurir").show();
}else{
	$("#statuskurir").hide();
}

$("#status").change(function(){
	if($("#status").attr('value')!="pending"){
		$("#statuskurir").show();
	}else{
		$("#statuskurir").hide();
	}
});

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
	var nofak	    	= $('#nofak').attr('value');
	var email	    	= $('#email').attr('value');
	var status   	 	= $('#status').attr('value');
	var tracking   	 	= $('#tracking').attr('value');
	var kulirservice   	= $('#kulirservice').attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateTrans.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "id="+ id+"& nofak="+encodeURIComponent(nofak)+"& email="+encodeURIComponent(email)+"& status="+encodeURIComponent(status)+"& tracking="+encodeURIComponent(tracking)+"& kulirservice="+encodeURIComponent(kulirservice) ,
			success: function(){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan', 'Pesan');
				$(':text, :password, :file', '#simpan').val('');  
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
            nofak: {
                required: true,
                rangelength: [2, 120]
            },
            email: {
                required: true,
				email: true,
                rangelength: [2, 120]
            },
            status: {
                required: true,
                rangelength: [1, 2]
            },
            kulirservice: {
                required: true,
                rangelength: [2, 20]
            },
},
        messages: {
            nofak: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            email: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            status: {
                required: "Perlu diisi",
                rangelength: "Harus dipilih"
            },
            kulirservice: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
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
<h3>Update Data Method Transaction</h3><!-- ubah sini -->
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewtrans'; return false;"></button><!-- ubah sini -->
</p>
</div>
<div class="clear"></div>
<fieldset class="formcss1">


		<p>
    	<label>
       	<span class="label-lapis1">NO.FAK</span>
    	<span class="label-lapis2"></span>
        </label>
        <input name="nofak" type="text" class="text" id="nofak" value="<?php echo $row['nofak']; ?>" disabled="disabled"/> 
		</p>	
        
		<p>
    	<label>
       	<span class="label-lapis1">EMAIL</span>
    	<span class="label-lapis2"></span>
        </label>
        <input name="email" type="text" class="text" id="email" value="<?php echo $row['email']; ?>" /> 
		</p>
   
		<p>
    	<label>
       	<span class="label-lapis1">Status</span>
    	<span class="label-lapis2"></span>
        </label><br />
		<select name="status" id="status" class="status">
    	  <option value="pending" <?php if($row['status']=='pending') { ?> selected="selected" <?php } ?>>Pending</option>
    	  <option value="prosessing" <?php if($row['status']=='prosessing') { ?> selected="selected" <?php } ?>>Prosessing</option>
          <option value="prosessing" <?php if($row['status']=='confirm') { ?> selected="selected" <?php } ?>>Confirm</option>
    	  <option value="done" <?php if($row['status']=='done') { ?> selected="selected" <?php } ?>>Done</option>
  	    </select>    
    </p>
    
	<fieldset class="nomargin" id="statuskurir">
    <p>
    	<label>
       	<span class="label-lapis1">NO.TRACKING</span>
    	<span class="label-lapis2"></span>
        </label>
        <input name="tracking" type="text" class="text" id="tracking" value="<?php echo $row['tracking']; ?>" /> 
    </p>

	<p>
    	<label>
       	<span class="label-lapis1">Kurir Service</span>
    	<span class="label-lapis2"></span>
        </label>
        <input name="kulirservice" type="text" class="text" id="kulirservice" value="<?php echo $row['kulirservice']; ?>" /> 
    </p>
	</fieldset>
    
<div class="success" style="display: none;">

</div>  
</fieldset>

</form>
</div>
