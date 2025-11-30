<link rel="stylesheet" href="js/datepicker/css/datepicker.css" type="text/css" />
<script type="text/javascript" src="js/datepicker/js/datepicker.js"></script>
<script type="text/javascript" src="js/datepicker/js/eye.js"></script>
<script type="text/javascript" src="js/datepicker/js/utils.js"></script>
<script type="text/javascript" src="js/datepicker/js/layout.js?ver=1.0.2"></script>
<script type="text/javascript" src="js/editor/fckeditor.js"></script>
<script type="text/javascript" >
$(document).ready(function() {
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


SubmittingForm=function(){
	var nomor		    	= $("#nomor").attr("value"); 
	var lokasi				= $("#lokasi").attr("value");
	var hargabeli			= $("#hargabeli").attr("value"); 
	var hargajual			= $("#harga").attr("value");
	var kartu				= $("#kartu").attr("value");
	var pulsa				= $("#pulsa").attr("value");
	var status				= $("#status").attr("value");
	var tambah_pulsa		= $("#tambah_pulsa").attr("value");
	var tgl_beli			= $("#tgl_beli").attr("value");
	var tgl_jual			= $("#tgl_jual").attr("value");
	var tgl_expired			= $("#tgl_expired").attr("value");

		jConfirm('Update nomor ' + nomor + "  ?", 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updatenomor.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "nomor="+ nomor+"&lokasi="+lokasi+"&hargabeli="+hargabeli+"&hargajual="+hargajual+"&kartu="+kartu+"&pulsa="+pulsa+"&status="+status+"&tambah_pulsa="+tambah_pulsa+"&tgl_beli="+tgl_beli+"&tgl_jual="+tgl_jual+"&tgl_expired="+tgl_expired,
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert("Data sudah berhasil disimpan"+r);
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
			nomor: {
				required :true,
				number :true,
			},
			tgl_beli: {
				required : true,
			},
			tgl_jual: {
				required : true,
			},
			tgl_expired: {
				required : true,
			}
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

<?php
$sqlnomor = "select * from tb_nomorcantik where nomor1='".$_GET['nomor']."'";
$qrynomor = mysql_query($sqlnomor);
$rownomor = mysql_fetch_array($qrynomor);


?>

<div class="dashboard">
<form id="simpan" name="simpan" method="post" onsubmit="javascript:return false;">
<div class="grid_14 alpha m-left10">
<h3>Update  Nomor </h3>
</div>

<div class="grid_2" align="right">
<p>
<button class="izy_submit south" type="submit" name="submit" id="izy_submit" title="Simpan / Save"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewjualhariini'; return false;"></button>
</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1">
		<p>
    	<label>
       	Nomor 
        </label><br />
        <input disabled="disabled" name="nomor" id="nomor" value="<?php echo $rownomor['nomor1']; ?>" style="width:200px;" />
        </p>

		<p>
    	<label>
       	Lokasi<br>
        </label>
    	<label for="lokasi"></label>
    	<select name="lokasi" id="lokasi">
    	  <option value="" <?php if($rownomor['lokasi']==""){ ?>selected="selected"<?php } ?>>Pilih Lokasi</option>
    	  <option value="S" <?php if($rownomor['lokasi']=="S"){ ?>selected="selected"<?php } ?>>Sun Plaza</option>
    	  <option value="J" <?php if($rownomor['lokasi']=="J"){ ?>selected="selected"<?php } ?>>Jumhana</option>
  	    </select>
		</p>

		<p>
    	<label>
       	Harga Beli</b>
        </label>
        <input name="hargabeli" type="text" class="hargabeli" id="hargabeli" value="<?php echo $rownomor['harga_beli']; ?>" />    
        </p>

		<p>
    	<label>
       	Harga jual</b>
        </label>
        <input name="harga" type="text" class="harga" id="harga" value="<?php echo $rownomor['harga']; ?>" />    
        </p>

	  <p>
    	<label>
       	Kartu</b>
        </label>
    	<label for="kartu"></label>
    	<select name="kartu" id="kartu">
        <?php
		$sqlcarikartu = "select * from tb_kartu";
		$qrycarikartu = mysql_query($sqlcarikartu);
		while($rowcarikartu=mysql_fetch_array($qrycarikartu)){?>
        <option value="<?php echo $rowcarikartu['kartu']; ?>" <?php if($rownomor['kartu']==$rowcarikartu['kartu']){ ?> selected="selected"<?php } ?>><?php echo $rowcarikartu['kartu'] ; ?></option>
        <?php } ?>
  	    </select>
	  </p>

	  <p>
	    <label>
	      Pulsa</b>
        </label>
        <input name="pulsa" type="text" class="pulsa" id="pulsa" value="<?php echo $rownomor['pulsa']; ?>" />    
      </p>

	  <p>
    	<label>
       	Tambah Pulsa</b>
        <br />
    	</label>
        <input name="tambah_pulsa" type="text" id="tambah_pulsa" value="<?php echo $rownomor['tambah_pulsa']; ?>" /> 
        </textarea>    
        </p>

	  <p>
    	<label>
       	Tgl. Beli</b>
        </label>
        <br />
        <input style="width:150px;" name="tgl_beli" type="text" class="tgl_beli" id="tgl_beli" value="<?php echo ddmmyyyy($rownomor['tgl_beli']); ?>" />    
        </p>


		<p>
    	<label>
       	Tgl. Expired</b>
        <br />
    	</label>
        <input  style="width:150px;" name="tgl_expired" type="text" class="tgl_expired" id="tgl_expired" value="<?php echo ddmmyyyy($rownomor['tgl_expired']); ?>" />    
        </p>

	  <p>
    	<label>
       	Tgl. Jual</b>
        <br />
    	</label>
        <input  style="width:150px;" name="tgl_jual" type="text" class="tgl_jual" id="tgl_jual" value="<?php echo ddmmyyyy($rownomor['tgl_jual']); ?>" />    
        </p>

	  <p>
    	<label>
       	Status</b>
        </label>
    	<label for="select"></label><br />
    	<select  style="width:150px;" name="status" id="status">
    	  <option <?php if($rownomor['status']=="X"){ ?> selected="selected" <?php } ?> value="X">Ya</option>
    	  <option <?php if($rownomor['status']==""){ ?> selected="selected" <?php } ?> value="">Tidak</option>
  	    </select>
	  </p>


</fieldset>
</form>
</div>
<div class="clear"></div>
