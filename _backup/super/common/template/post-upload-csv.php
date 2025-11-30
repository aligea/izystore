<script type="text/javascript" src="js/editor/fckeditor.js"></script>
<script type="text/javascript">
window.onload = function()
{
	var oFCKeditor = new FCKeditor( 'tanya' ) ;
	var oFCKeditor1 = new FCKeditor( 'jawab' ) ;
	oFCKeditor.Height = 300;
	oFCKeditor.BasePath	= "js/editor/" ;
	oFCKeditor.ReplaceTextarea() ;
	
	oFCKeditor1.Height = 300;
	oFCKeditor1.BasePath	= "js/editor/" ;
	oFCKeditor1.ReplaceTextarea() ;
}


function ClearContent()
{
    var oEditor = FCKeditorAPI.GetInstance('tanya');
    var oEditor1 = FCKeditorAPI.GetInstance('jawab');
    oEditor.SetHTML("");
    oEditor1.SetHTML("");
}
</script>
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
	var oFCKeditor = FCKeditorAPI.GetInstance('tanya');
	var tanya = oFCKeditor.GetData();
	var oFCKeditor1 = FCKeditorAPI.GetInstance('jawab');
	var jawab = oFCKeditor1.GetData();
	var nama = $('#nama').val();
	var nama_table = $('#nama_table').val();
	var keterangan = $('#keterangan').val();
	
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/insertTemplate.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "nama=" + nama + "&nama_table=" + nama_table + "&keterangan=" + keterangan,
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan', 'Pesan');
				//$(':text, :password, :file', '#simpan').val('');  
				ClearContent();
				//alert(r);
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
<form id="upl" name="upl" method="POST" action="query/importTemplateCSV.php" enctype="multipart/form-data">
    <div class="grid_14 alpha m-left10">
    	<h3>Upload File CSV Anda</h3>
    </div>
    
    <div class="grid_2" align="right">
        <p>
            <button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
            <button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewtemplatebaru'; return false;"></button>
        </p>
    </div>
    <div class="clear"></div>
    <fieldset class="formcss1">
    	<p>
        	<label class="fleft">Pilih File</label>
            <input type="hidden" value="<?php echo($_GET["id"]); ?>" name="id" />
            <input type="file" name="file_csv" class="m-right10" size="66" style="width:500px; padding:5px;" border="0"  />
            <div class="clear"></div>
        </p>
        <p>
        	<label class="fleft">Delimiter</label>
            <select name="delimiter">
            	<option>,</option>
                <option>;</option>
            </select>
        </p>
        <p>
        	<label class="fleft">Perhatian !!!</label>
            Perhatikan delimiter anda. Kesalahan akan dlimiter CSV bisa mengakibatkan data rusak
        </p>
    </fieldset>
</form>
<form id="simpan" name="simpan" method="post" action="#" style="display:none;">
<div class="grid_14 alpha m-left10">
<h3>Upload File CSV Anda</h3>
</div>

<div class="grid_2" align="right">
<p>
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewtemplatebaru'; return false;"></button>
</p>
</div>
<div class="clear"></div>
<fieldset class="formcss1">
		<p style="display:none;">
       	<label>Tanya / Ask</label>
    	<textarea name="tanya" id="tanya" cols="45" rows="5"></textarea>
		</p>
        
        <p style="display:none;">
       	<label>Jawab / Answer</label>
    	<textarea name="jawab" id="jawab" cols="45" rows="5"></textarea>
		</p>
        
        <p>
        	<label>Nama Template</label>
            <input type="text" id="nama" name="nama" />
        </p>
        
        <p>
        	<label>Pilih Table</label>
            <select name="nama_table" id="nama_table">
            <option value="">.. Pilih Table ..</option>
            <?php
				$sql_table = "SHOW TABLES";
				$res_table = mysql_query($sql_table);
				while($ds_table = mysql_fetch_array($res_table))
					echo("<option>" . $ds_table[0] . "</option>");
			?>
            </select>
        </p>
        
        <p>
        	<label>Keterangan</label>
            <textarea cols="50" rows="6" id="keterangan"></textarea>
        </p>
</fieldset>
</form>
</div>
<div class="clear"></div>
