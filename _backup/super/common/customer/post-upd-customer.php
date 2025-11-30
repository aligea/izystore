<script type="text/javascript" src="common/crop/plugin/script.js"></script>
<link href="common/crop/plugin/jquery-ui-1.css" rel="Stylesheet" type="text/css"> 
<link href="common/crop/plugin/jquery.css" rel="Stylesheet" type="text/css"> 
<!-- 
<script type="text/javascript" src="common/crop/plugin/jquery-1.js"></script> 
-->
<script type="text/javascript" src="common/crop/plugin/jquery-ui-1.js"></script>
<script type="text/javascript" src="common/crop/plugin/jquery.js"></script>
<link rel="stylesheet" href="common/crop/plugin/style.css" type="text/css" media="screen">
<style type="text/css">
        #zoom,#rot{
            width:360px;
            margin:auto;
            height:25px;
}
</style>
<style type="text/css">
	#img_to_crop{
		-webkit-user-drag: element;
		-webkit-user-select: none;
	}
</style>

<!-- 
1. Tambahkan script diatas
2. hapus Javascript Function untuk semua 
3. Hapus Upload File html
4. Upload script php di baris Upload file
-->

<script type="text/javascript" >
$(document).ready(function() {
	$('#wait_1').hide();
	$('#registrasiSukses').hide();
	
	$('#kabupaten').change(function(){
	  $('#wait_1').show();
	  $('.semu1').hide();
      $.get("loadkecamatan.php", {
		func: "kabupaten",
		id_kecamatan: $('#kabupaten').val()
      }, function(response){
       $('#result_1').show();
        setTimeout("finishAjax('result_1', '"+escape(response)+"')", 400);
      });
    	return false;
	});	
	

$("#postcrop").hide();
$("#tutupcrop").hide();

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

SubmittingForm=function() { 
	var password    	= $('#password').attr('value');
	var nama	    	= $('#nama').attr('value');
	var alamat	    	= $('#alamat').attr('value');
	var kota	    	= $('#kota').attr('value');
	var kabupaten    	= $('#kabupaten').attr('value');
	var kecamatan    	= $('#kecamatan').attr('value');
	var phone	    	= $('#phone').attr('value');
	var hp	    		= $('#hp').attr('value');
	var ym		    	= $('#ym').attr('value');
	var kodepos	    	= $('#kodepos').attr('value');
	var negara	    	= $('#negara').attr('value');
	var sex 			= $('input:radio[name=sex]:checked').val();	
	var id	 			= <?php echo $_GET['id']; ?>;	
	
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){		
			var that = $("#izy_submit").busy(); 
			$.ajax({
				type: "POST",
				url: "query/updateCustomer.php", // 3. Thapa 3
				data: "id="+id+"& password="+encodeURIComponent(password)+"& nama="+encodeURIComponent(nama)+"& alamat="+encodeURIComponent(alamat)+"& kabupaten="+encodeURIComponent(kabupaten)+"& kota="+encodeURIComponent(kota)+"& kecamatan="+encodeURIComponent(kecamatan)+"& phone="+encodeURIComponent(phone)+"& kodepos="+encodeURIComponent(kodepos)+"& hp="+encodeURIComponent(hp)+"& ym="+encodeURIComponent(ym)+"& sex="+encodeURIComponent(sex), // Tahap 4
				success: function(){
					jAlert('Data sudah berhasil disimpan', 'Pesan');
					that.busy('hide');
				}
			});
		}
		});
	return false;
}

$("#simpan").validate({
		submitHandler:function(form) {
		SubmittingForm();
		},
        rules: {
            username: {
                required: true,
				email:true,
            },
			password: {
                required: true,
            },	
			password2: {
                required: true,
				equalTo: "#password",
            },

			nama: {
                required: true,
            },
			alamat: {
                required: true,
            },
			kabupaten: {
                required: true,
            },
			kota: {
                required: true,
            },
			kecamatan: {
                required: true,
            },
			phone: {
                required: true,
            },
			kodepos: {
                required: true,
            },
			hp: {
                required: true,
            },
			ym: {
                required: true,
            },
            sex: {
                required: true,
            },
},
        messages: {
            username: {
               	required: "Perlu diisi",
                rangelength: "Masukkan email yang benar"
            },
            password: {
                required: "Perlu diisi",
            },
			password2: {
                required: "Password belum diisi",
				equalTo: "Password yang dimasukkan tidak sama",
            },

            nama: {
                required: "Perlu diisi",
            },
            alamat: {
                required: "Perlu diisi",
            },
            kabupaten: {
                required: "Perlu diisi",
            },
            kota: {
                required: "Perlu diisi",
            },
            kecamatan: {
                required: "Perlu diisi",
            },
            phone: {
                required: "Perlu diisi",
            },
            kodepos: {
                required: "Perlu diisi",
            },
            hp: {
                required: "Perlu diisi",
            },
            ym: {
                required: "Perlu diisi",
            },
			sex: {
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

<?php
$id=$_GET['id'];
$sql="select * from tb_customer where id='".$id."'";
$qry=mysql_query($sql);
$rowcust= mysql_fetch_array($qry);
?>

<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Update Data Customer</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewcustomer'; return false;"></button>

</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1">
        <p>
    	<label>
		Username
        </label>
        <input class="text" type="text" name="username" disabled="disabled" id="username" value="<?php echo $rowcust['email'];?>" /> 
		</p>
        
        <p>
    	<label>
        Password
        </label>
		<input name="password" id="password" type="password" value="<?php echo $rowcust['password'];?>" />
		</p>

        <p>
    	<label>
        Nama
        </label><br />
        <input class="nama" type="text" name="nama" id="nama" value="<?php echo $rowcust['nama']; ?>" /> 
		</p>
        <p>
    	<label>
        Address
        </label>
        <input class="alamat" type="text" name="alamat" id="alamat" value="<?php echo $rowcust['alamat']; ?>" /> 
		</p>
        
        <p>
    	<label>
        Kota<br />
        </label>
        <input class="kota" type="text" name="kota" id="kota" value="<?php echo $rowcust['kota']; ?>" /> 
		</p>
 
        
        <p>
    	<label>
        Kode Pos
        </label>
        <input class="kodepos" type="text" name="kodepos" id="kodepos" value="<?php echo $rowcust['kodepos']; ?>" /> 
		</p><p>
    	<label>
        Telpon
        </label>
        <input class="phone" type="text" name="phone" id="phone" value="<?php echo $rowcust['telpon']; ?>" /> 
		</p>
        <p>
    	<label>
        HP<br />
        </label>
        <input class="hp" type="text" name="hp" id="hp" value="<?php echo $rowcust['hp']; ?>" /> 
		</p>
        <p>
    	<label>
        YM ID
        </label>
        <input class="ym" type="text" name="ym" id="ym" value="<?php echo $rowcust['ym']; ?>" /> 
		</p>

        <p>
    	<label>
       	Sex
        </label>
                          <?php
				  if($rowcust['sex']=="M"){
					  $cekmale='checked="checked"';
				  }
				  if($rowcust['sex']=="F"){
					  $cekfemale='checked="checked"';
				  }
				  ?>

        <input style="width:auto" type="radio" name="sex" id="sex_0" value="M" <?php echo $cekmale;?> />Male
        <input style="width:auto" type="radio" name="sex" id="sex_1" value="F" <?php echo $cekfemale;?>  />Female
		</p>

</fieldset>	
</form>
</div>
<div class="clear"></div>
