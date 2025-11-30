<link rel="stylesheet" href="js/datepicker/css/datepicker.css" type="text/css" />
<script type="text/javascript" src="js/datepicker/js/datepicker.js"></script>
<script type="text/javascript" src="js/datepicker/js/eye.js"></script>
<script type="text/javascript" src="js/datepicker/js/utils.js"></script>
<script type="text/javascript" src="js/datepicker/js/layout.js?ver=1.0.2"></script>
<!-- 
<script type="text/javascript" src="common/crop/plugin/jquery-1.js"></script> 
-->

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
	var pulsa	     	= $('#pulsa').attr('value');
	var tanggal     	= $('#inputDate').val();
	var tanggal1     	= $('#inputDate1').val();
	var keterangan     	= $('#keterangan').val();
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateAktif.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "keterangan="+ keterangan+"& tanggal="+tanggal+"& tanggal1="+tanggal1+"& pulsa="+pulsa,
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				if(r=="updated"){
				jAlert('Tgl Expired sudah diupdate', 'Pesan');
				that.busy('hide');
				window.location="?mod=viewlogexpired";
				}else{
				jAlert('Tidak ada data yang diupdate', 'Pesan');
				that.busy('hide');
				}
			}
		});
		});
	return false;
}


$("#simpan").validate({
		submitHandler:function(form) {
		SubmittingForm();
		},
        rules: {
            pulsa: {
                required: true,
				number: true,
            },
			inputDate:{
				required : true,
				validateDate : true,
			},
},
        messages: {
			pulsa: {
				required: "Wajib diisi",
				number: "Masukkan angka",
			},
            inputDate: {
               	required: "Perlu diisi",
				validateDate : "Format tanggal salah",
            },
		}
});
});



</script>

<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Update Masa aktif</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewlogexpired'; return false;"></button>

</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1">
		<p>
       	Tanggal Expired lama
        <br />
        <?php if(isset($_GET['tglexpired'])){ $tglexpired = $_GET['tglexpired']; }else{ $tglexpired = date("d-m-Y"); } ?>
        <input name="inputDate" type="text" class="inputDate" id="inputDate" value="<?php echo $tglexpired; ?>"/>
		</p>
        
        <p>
       	Tanggal Expired Baru
        <br />
        <input name="inputDate1" type="text" class="inputDate1" id="inputDate1" style="width:200px" value="<?php echo date("d-m-Y"); ?>"/>

        </p>
        
        <p>
    	<label>
       	<span class="label-lapis1">Jumlah Pulsa</span>
    	<span class="label-lapis2"></span>        </label><br />
        <input type="text" name="pulsa" id="pulsa" value=""  style="width:700px;"/>
		</p>

        
        
 
        <p>
    	<label>
       	Keterangan : 
        </label><br />
        <?php 
		$sqlnomorExpired = "select * from tb_nomorcantik where tgl_expired='".yyyymmdd($_GET['tglexpired'])."' AND user='".$_SESSION['session_emailAdmin']."'";
		$qrynomorExpired = mysql_query($sqlnomorExpired);
		
		$tabExpired = "";
		$nbaris = 0; 
		while ($rownomorExpired = mysql_fetch_array($qrynomorExpired)){
			if($nbaris >= 1){
			$tabExpired .= ", ".$rownomorExpired['nomor'];
			}else{
			$tabExpired .= $rownomorExpired['nomor'];
			}
			$nbaris++;
		}
		?>
        <textarea id="keterangan" name="keterangan" style="width:700px;"><?php echo htmlentities($tabExpired); ?></textarea>
		</p> 
 
        <fieldset style="background-color:#FBFBFB; border:1px solid #CCCCCC; width:680px;">
        <h4>Petunjuk Penggunaan</h4>
        <ol>
        	<li>Masukkan Tanggal Expired nomor yang mau di tambahkan pulsanya</li>
        	<li>Masukkan Tanggal Aktif Baru</li>
        	<li>Masukkan Jumlah Pulsa</li>
        	<li>Masukkan Keterangan / informasi tambahan</li>
        </ol>
        </fieldset> 
        
        <div class="clear"></div>
                
</fieldset>	
</form>
</div>
<div class="clear"></div>
