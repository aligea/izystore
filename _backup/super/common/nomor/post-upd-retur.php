<link rel="stylesheet" href="js/datepicker/css/datepicker.css" type="text/css" />
<script type="text/javascript" src="js/datepicker/js/datepicker.js"></script>
<script type="text/javascript" src="js/datepicker/js/eye.js"></script>
<script type="text/javascript" src="js/datepicker/js/utils.js"></script>
<script type="text/javascript" src="js/datepicker/js/layout.js?ver=1.0.2"></script>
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
	var nomor		    	= $("#nomor").attr("value");
	var inputDate			= $("#inputDate").attr("value");
	var harga				= $("#harga").attr("value");
	var keterangan			= $("#keterangan").attr("value");

		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateretur.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "nomor="+ nomor+"&inputDate="+ inputDate+"&harga="+ harga+"&keterangan="+ keterangan,
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan'+r, 'Pesan');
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
},
        messages: {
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
<h3>Update Retur Nomor </h3>
</div>

<div class="grid_2" align="right">
<p>
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewpenjualan'; return false;"></button>
</p>
</div>
<div class="clear"></div>

<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_nomorcantik WHERE nomor1 ='".$_GET['nomor']."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);

?>

<fieldset class="formcss1">
		<p>
    	<label>
       	Nomor 
        </label>
    	yang diretur<br />
        <input name="nomor" id="nomor" disabled="disabled"  value="<?php echo stripslashes($row['nomor1']); ?>" style="width:200px;" />
        </p>

		<p>
    	<label>
       	Harga Jual sebelumnya</b>
        </label><br />
        <input name="harga" disabled="disabled" type="text" class="harga" id="harga" style="width:200px;" value="<?php echo $row['harga']; ?>" />    
        </p>

		<p>
    	<label>
       	Tgl. retur<br>
        </label>
        <input name="inputDate" type="text" class="inputDate" id="inputDate" value="<?php echo ddmmyyyy(date("Y-m-d")); ?>" />    
        </p>

		<p>
    	<label>
       	Keterangan</b>
        </label>
        <textarea name="keterangan" rows="3" cols="40" id="keterangan" /> <?php echo $row['keterangan']; ?></textarea>    
        </p>

</fieldset>
</form>
</div>
<div class="clear"></div>
