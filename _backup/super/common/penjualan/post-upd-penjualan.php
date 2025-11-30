<link rel="stylesheet" href="js/datepicker/css/datepicker.css" type="text/css" />
<script type="text/javascript" src="js/datepicker/js/datepicker.js"></script>
<script type="text/javascript" src="js/datepicker/js/eye.js"></script>
<script type="text/javascript" src="js/datepicker/js/utils.js"></script>
<script type="text/javascript" src="js/datepicker/js/layout.js?ver=1.0.2"></script>
<script type="text/javascript" src="js/editor/fckeditor.js"></script>
<script type="text/javascript" >
$(document).ready(function() {
$("#submit").hide();
// Jika berhasil divalidasi, Eksekusi
// SubmittingForm=function() { // 1. Buat Validasi 
jQuery.validator.addMethod("validateDate", function(strValue, element) 
    {       
        
  var objRegExp = /\b(0?[1-9]|[12][0-9]|3[01])[- /.](0?[1-9]|1[012])[- /.](19|20)?[0-9]{2}\b$/
 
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


$("#cancel").click(function(){
		$("#harga").attr("disabled",true);					
		$("#inputDate").attr("disabled",true);					
		$("#keterangan").attr("disabled",true);					
		$("#nomor").attr("disabled",false);					

		$("#nomor").val("");					
		$("#inputDate").val("");					
		$("#harga").val("");					
		$("#keterangan").val("");					

});

$("#nomor").keypress(function(aksi){
	if(aksi.keyCode == "13" && $("#nomor").attr("value")!=""){	
	var nomor		    	= $("#nomor").attr("value");
	var inputDate			= $("#inputDate").attr("value");
	var harga				= $("#harga").attr("value");
	var keterangan			= $("#keterangan").attr("value");

		jConfirm('Proses ini akan mencari data ' + nomor + " sudah terjual ?", 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		$.ajax({
			type: "POST",
			url: "query/carinomor.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			dataType : "json",
			data: "nomor="+ nomor,
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				if(r.status == "1"){
					$("#nomor").val(r.nomor);					
					$("#inputDate").val(r.tgl);					
					$("#harga").val(r.harga);					
					$("#keterangan").val(r.keterangan);					
					$("#submit").show();
					
					$("#harga").attr("disabled",false);					
					$("#inputDate").attr("disabled",false);					
					$("#keterangan").attr("disabled",false);					
					$("#nomor").attr("disabled",true);					
					
				}else if(r.status == "0"){
					jAlert("Masukkan Nomor dengan benar, Nomor anda tidak ada di database");
				}else if(r.status == "2"){
					$("#nomor").val(r.nomor);					
					$("#inputDate").val(r.tgl);					
					$("#harga").val(r.harga);					
					$("#keterangan").val(r.keterangan);					
					jAlert("Nomor sudah dijual");
				}
			}
		});
		});
	return false;
	}
});


SubmittingForm=function(){
	var nomor		    	= $("#nomor").attr("value");
	var inputDate			= $("#inputDate").attr("value");
	var harga				= $("#harga").attr("value");
	var keterangan			= $("#keterangan").attr("value");

		jConfirm('Update Penjualan ' + nomor + "  ?", 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updatejual.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			dataType : "json",
			data: "nomor="+ nomor+"&harga="+harga+"&inputDate="+inputDate+"&keterangan="+keterangan,
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
					jAlert("Data sudah berhasil disimpan");					
					$("#harga").attr("disabled",true);					
					$("#inputDate").attr("disabled",true);					
					$("#keterangan").attr("disabled",true);					
					$("#nomor").attr("disabled",false);	
					that.busy('hide');				
			
					$("#nomor").val("");					
					$("#inputDate").val("");					
					$("#harga").val("");					
					$("#keterangan").val("");					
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
			nomor: {
				required :true,
				number :true,
			},
		},
        messages: {
			nomor: {
				required : "Wajib diisi",
				number : "Wajib diisi dengan angka",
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
<form id="simpan" name="simpan" method="post" onsubmit="javascript:return false;">
<div class="grid_14 alpha m-left10">
<h3>Update Penjualan Nomor </h3>
</div>

<div class="grid_2" align="right">
<p>
<button class="izy_submit south" type="submit" name="submit" id="izy_submit" title="Simpan / Save" ></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewjualhariini'; return false;"></button>
<button class="izy_delete south" id="cancel" type="button" name="cancel"  title="Cancel" value="cancel" /></button>
</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1">
		<p>
    	<label>
       	Nomor 
        </label><br />
        <input name="nomor" id="nomor" value="" style="width:200px;" />
        </p>

		<p>
    	<label>
       	Tgl. Transaksi<br>
        </label>
        <input disabled="disabled" name="inputDate" type="text" class="inputDate" id="inputDate" value="" />    
        </p>

		<p>
    	<label>
       	Harga (Rp.)</b>
        </label>
        <input disabled="disabled" name="harga" type="text" class="harga" id="harga" value="" />    
        </p>

		<p>
    	<label>
       	Keterangan</b>
        </label>
        <textarea disabled="disabled" name="keterangan" rows="3" cols="40" id="keterangan" /> </textarea>    
        </p>

</fieldset>
</form>
</div>
<div class="clear"></div>
