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
	var id		 		= <?php echo $_GET['id'];?>;
	var email	    	= $('#email').attr('value');
	var grupuser	    = $('#grupuser').attr('value');
	var ym			    = $('#ym').attr('value');
	var nama		    = $('#nama').attr('value');
	var password	    = $('#password').attr('value');
	var alamat		    = $('#alamat').attr('value');
	var telp		    = $('#telp').attr('value');
	var sex				= $('#sex').attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateUser.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "id="+ id +"&email="+encodeURIComponent(email)+"&ym="+encodeURIComponent(ym) +"& grupuser="+encodeURIComponent(grupuser)+"& nama="+encodeURIComponent(nama)+"& password="+encodeURIComponent(password)+"& alamat="+encodeURIComponent(alamat)+"& telp="+encodeURIComponent(telp)+"& sex="+encodeURIComponent(sex),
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
            email: {
                required: true,
            },
			grupuser: {
                required: true,
            },
            nama: {
                required: true,
            },
			password: {
                required: true,
				//number:	 true
            },
			alamat: {
            },
			telp: {
                required: true,
            },
			sex: {
                required: true,
            },
},
        messages: {
            email: {
               required: "Perlu diisi",
            },
            grupuser: {
                required: "Perlu diisi",
            },
			nama: {
                required: "Perlu diisi",
            },
			password: {
				rangelength: "Perlu diisi"
            },
			alamat: {
                required: "Perlu diisi",
            },
			telp: {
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
</script>

<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Update Data user</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewuser&gid=<?php echo $_GET['gid']; ?>'; return false;"></button>
</p>
</div>
<div class="clear"></div>


<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_user WHERE id='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);
?>


<fieldset class="formcss1">
		<p>
    	<label>
		Email
        </label><br />
        <input name="email" type="text" class="text" id="email" value="<?php echo $row['email']; ?>" />
		</p>

		<?php
        $sqlgrup="select * from tb_grupuser";
        $qrygrup=mysql_query($sqlgrup);
        ?>
		
        <p>        
    	<label>
		Group User
        </label><br />
        <select name="grupuser" size="1" id="grupuser" class="status">
            <option value="">Pilih Grup User</option>
            <?php
            while ($baris=mysql_fetch_array($qrygrup)){
            ?>
            <option value="<?php echo $baris['grupuser']; ?>" <?php if($baris['grupuser']== $row['grupuser'] ){ ?> selected="selected" <?php } ?> ><?php echo $baris['grupuser']; ?> </option>
            <?php }?>
        </select>
		</p>
        
        <p>
    	<label>
		Nama
		</label><br />
        <input name="nama" type="text" class="text" id="nama" value="<?php echo $row['nama']; ?>" /> 
		</p>
        
        <p>
    	<label>
        Password
		</label>
        <input name="password" type="password" class="text" id="password" value="<?php echo $row['password']; ?>" maxlength="50" /> 
		</p>
        
        <p>
    	<label>
		Alamat
        </label>
        <input name="alamat" type="text" class="text" id="alamat" value="<?php echo $row['alamat']; ?>" /> 
		</p>
        
        <p>
    	<label>
		Telpon
        </label>
        <input name="telp" type="text" class="text" id="telp" value="<?php echo $row['telp']; ?>" /> 
		</p>
        
        <p>
    	<label>
		YM Chat
        </label>
        <input name="ym" type="text" class="text" id="ym" value="<?php echo $row['ym']; ?>" /> 
		</p>
        
        <p>
    	<label>
		Sex
        </label><br />
	 	<select name="sex" id="sex" class="status">
            <option value="F" <?php if($row['sex']=='F') { ?> selected="selected" <?php } ?>>Female</option>
            <option value="M" <?php if($row['sex']=='M') { ?> selected="selected" <?php } ?>>Male</option>
  	    </select>
    	</p>
</fieldset>
</form>
</div>
<div class="clear"></div>
