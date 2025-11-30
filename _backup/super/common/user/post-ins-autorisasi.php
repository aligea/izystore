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
	var grupuser     	= $('#grupuser').attr('value');
	var idmenu	    	= $('#idmenu').attr('value');
	var tambah	    	= $('#tambah').attr('value');
	var ubah		    = $('#ubah').attr('value');
	var hapus			= $('#hapus').attr('value');
	var tampil    	    = $('#tampil').attr('value');
	var cetak    	    = $('#cetak').attr('value'); 
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/insertAutorisasi.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "grupuser="+ grupuser+"&idmenu="+ idmenu+"&tambah="+tambah+"& ubah="+ubah+"& hapus="+hapus+"& tampil="+tampil+"& cetak="+cetak,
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
            grupuser: {
                required: true,
                rangelength: [1, 25]
            },
            idmenu: {
                required: true,
                rangelength: [1, 25]
            },
			tambah: {
                required: true,
                rangelength: [1, 3]
            },
			ubah: {
                required: true,
                rangelength: [1, 2]
            },
			hapus: {
                required: true,
                rangelength: [1, 2]
            },
			tampil: {
                required: true,
                rangelength: [1, 2]
            },
			cetak: {
                required: true,
                rangelength: [1, 2]
            },
},
        messages: {
            grupuser: {
               	required: "Perlu diisi",
                rangelength: "Perlu dipilih grupuser"
            },
            idmenu: {
               	required: "Perlu diisi",
                rangelength: "Perlu dipilih nama menu"
            },
			tambah: {
                required: "Perlu diisi",
                rangelength: "Perlu dipilih Yes or No"
            },
			ubah: {
                required: "Perlu diisi",
                rangelength: "Perlu dipilih Yes or No"
            },
			hapus: {
                required: "Perlu diisi",
				rangelength: "Perlu dipilih Yes or No"
            },
			tampil: {
                required: "Perlu diisi",
				rangelength: "Perlu dipilih Yes or No"
            },
			cetak: {
                required: "Perlu diisi",
				rangelength: "Perlu dipilih Yes or No"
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

<form id="simpan" name="simpan" method="post" action="#">
<a href="?mod=viewautorisasi"><img src="images/view.gif" style="float:right;" /></a>
<input type="image" src="images/save.gif" name="submit" value="submit" style="float:right; margin-right:10px;" id="izy_submit"/>
<h3 class="dashboard-heading">Entry Data Autorisasi</h3>
<h3 class="center-heading">
 	<img src="images/center-left.png" width="7" height="33" style="float:left" />
    <img src="images/center-right.png" width="7" height="33" style="float:right" />
	<div class="setting-heading">Entry Data Autorisasi
	</div>
</h3>

<div class="center-content" id="id_success_pns">

<fieldset class="formcss1">
<ul>

	<li>
    	<label>
       	<span class="label-lapis1">GrupUser</span>
    	<span class="label-lapis2"></span>        </label>
        <?php
		$sql="select * from tb_grupuser";
		$qry=mysql_query($sql);
		?>
	
	    <select name="grupuser" size="1" id="grupuser">
          <option value="">Pilih GrupUser </option>
        <?php
		while ($row=mysql_fetch_array($qry)){
		?>
          <option value="<?php echo $row['grupuser']; ?>"><?php echo $row['grupuser']; ?> </option>
          <?php }?>
        </select>
    </li>

    <li>
    	<label>
       	<span class="label-lapis1">Nama Menu </span>
    	<span class="label-lapis2"></span>        </label>
		<?php
		$sql="select * from tb_menu";
		$qry=mysql_query($sql);
		?>
	
	    <select name="idmenu" size="1" id="idmenu">
          <option value="">Pilih Nama Menu </option>
        <?php
		while ($row=mysql_fetch_array($qry)){
		?>
          <option value="<?php echo $row['id']; ?>"><?php echo $row['namamenu']; ?> </option>
          <?php }?>
        </select>
    </li>

     <li>
    	<label>
       	<span class="label-lapis1">Tambah</span>
    	<span class="label-lapis2"></span>        </label>
        <select name="tambah" id="tambah">
          <option>Pilih</option>
          <option value="Y">Yes</option>
          <option value="N">No</option>
        </select>     
      <li>
    	<label>
       	<span class="label-lapis1">Ubah</span>
    	<span class="label-lapis2"></span>        </label>
        <select name="ubah" id="ubah">
          <option>Pilih</option>
          <option value="Y">Yes</option>
          <option value="N">No</option>
        </select>     

      <li>
    	<label>
       	<span class="label-lapis1">Hapus</span>
    	<span class="label-lapis2"></span>        </label>
        <select name="hapus" id="hapus">
          <option>Pilih</option>
          <option value="Y">Yes</option>
          <option value="N">No</option>
        </select>     

      <li>
    	<label>
       	<span class="label-lapis1">Tampil</span>
    	<span class="label-lapis2"></span>        </label>
        <select name="tampil" id="tampil">
          <option>Pilih</option>
          <option value="Y">Yes</option>
          <option value="N">No</option>
        </select>     

      <li>
    	<label>
       	<span class="label-lapis1">Cetak</span>
    	<span class="label-lapis2"></span>        </label>
        <select name="cetak" id="cetak">
          <option>Pilih</option>
          <option value="Y">Yes</option>
          <option value="N">No</option>
        </select>     

    <li style="padding-left:240px;"><input type="image" src="images/save.gif" name="submit" value="submit" style="float:left" />
	</li>
</ul>
<div class="success" style="display: none;">

</div>  
</fieldset>

</div>
</form>
