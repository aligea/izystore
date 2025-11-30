<script type="text/javascript" src="common/crop/plugin/script.js"></script>
<link href="common/crop/plugin/jquery-ui-1.css" rel="Stylesheet" type="text/css"> 
<link href="common/crop/plugin/jquery.css" rel="Stylesheet" type="text/css"> 
<!-- 
<script type="text/javascript" src="common/crop/plugin/jquery-1.js"></script> 
-->
<script type="text/javascript" src="js/editor/fckeditor.js"></script>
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

<script type="text/javascript">
window.onload = function()
{
	var oFCKeditor = new FCKeditor( 'description' ) ;
	oFCKeditor.Height = 300;
	oFCKeditor.BasePath	= "js/editor/" ;
	oFCKeditor.ReplaceTextarea() ;
}


function ClearContent()
{
    var oEditor = FCKeditorAPI.GetInstance('description');
    oEditor.SetHTML("");
}
</script>

<!-- 
1. Tambahkan script diatas
2. hapus Javascript Function untuk semua 
3. Hapus Upload File html
4. Upload script php di baris Upload file
-->

<script type="text/javascript" >
$(document).ready(function() {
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
	var nama    		= $('#nama').attr('value');
	var oFCKeditor 		= FCKeditorAPI.GetInstance('description');
	var description 	= oFCKeditor.GetData();
	var status 			= $('input:radio[name=status]:checked').val();	
	
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){		
			$.ajax({
				type: "POST",
				url: "query/insertKurir.php", // 3. Thapa 3
				data: "nama="+escape(nama)+"& status="+encodeURIComponent(status)+"& description="+encodeURIComponent(description), // Tahap 4
				success: function(){
					jAlert('Data sudah berhasil disimpan', 'Pesan');
					$('#nama').val('');  
					oFCKeditor.SetHTML("");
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
            nama: {
                required: true,
                rangelength: [2, 120]
            },
            status: {
                required: true,
            },
},
        messages: {
            nama: {
               	required: "Perlu diisi",
                rangelength: "Panjang Nama Menu harus diisi dari 2 - 120 huruf"
            },
			status: {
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



<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Insert Kurir Service</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewkurir'; return false;"></button>

</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1">
        <p>
    	<label>
		Nama
        </label>
        <input class="text" type="text" name="nama" id="nama" /> 
		</p>
        
        <p>
    	<label>
       	Status
        </label>
        <input style="width:auto" type="radio" name="status" id="status1" value="Y" />Yes
        <input style="width:auto" type="radio" name="status" id="status2" value="N" />No
		</p>

        <p>
       	<label>Keterangan</label>
    	<textarea name="description" id="description" cols="45" rows="5"></textarea>
		</p>

</fieldset>	
</form>
</div>
<div class="clear"></div>
