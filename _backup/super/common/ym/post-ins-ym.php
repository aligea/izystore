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


<script type="text/javascript"> 
function kropgambar(){
	var hasil = $("#image2").attr("value");
	var cropzoom = $('#crop_container').cropzoom({
	width:400,
	height:300,
	bgColor: '#CCC',
	enableRotation:true,
	enableZoom:true,
	zoomSteps:1,
	rotationSteps:1,
	selector:{        
		centered:true,
		borderColor:'blue',
		borderColorHover:'yellow',
		startWithOverlay: false,
		hideOverlayOnDragAndResize: true
		},
	image:{
		source:hasil,  // Disini letak direktori Load image CropZoom  Modified By Andy Ong
		width:1024,
		height:768,
		minZoom:10,
		maxZoom:80,
		startZoom:40,
		snapToContainer:true
	}
	});
	
	$('#crop').click(function(){
		cropzoom.send('resize_and_crop.php','POST',{},function(rta){
		$('.result2').find('img').remove();
		var img = $('<img/>').attr('src',rta);
		$('.result2').find('.txt').hide().end().append(img);
		var namafile = $("div.result2 img").attr("src");  // Saat ditekan tombol Crop, menghasilkan Nama File , Modified By Andy Ong
	//				alert( namafile ); 
		//$("#image1").html("<input type='text' style='width:25%' name='image1' id='image1' size='50' value='"+namafile+"'  />");
		$("#image2").val(namafile);
		});
	});
			

	
	$('#restore').click(function(){
	$('.result2').find('img').remove();
	$('.result2').find('.txt').show()
	cropzoom.restore();
	});		


}
</script>
<script type="text/javascript" >
$(document).ready(function() {
$("#postcrop").hide();
$("#tutupcrop").hide();

$("#postcrop2").hide();
$("#tutupcrop2").hide();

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
	var nama	    	= $('#nama').attr('value');
	var ymid	    	= $('#ymid').attr('value');
	var jabatan    		= $('#jabatan').attr('value');
  	var namafile		= $("#image1").attr('value');  // 1. Upload File - Simpan nama File yang mau diupload ke Variabel imagelogo
  	var namafile2		= $("#image2").attr('value');  // 1. Upload File - Simpan nama File yang mau diupload ke Variabel imagelogo

		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
			$("#savingscreen").fadeIn("normal");
			var that = $("#izy_submit").busy(); 
			$.ajax({
				type: "POST",
				url: "query/insertYm.php", // 2. Ubah nama file script untuk tambah edit dan hapus
				data: "nama="+encodeURIComponent(nama)+"& ymid="+encodeURIComponent(ymid)+"& jabatan="+encodeURIComponent(jabatan)+"& namafile="+encodeURIComponent(namafile)+"& namafile2="+encodeURIComponent(namafile2),
				success: function(){
					//$('form#simpan').hide(function(){$('div.success').fadeIn();});
					//$("#savingscreen").fadeOut("normal", function(){;
					//});
					jAlert('Data sudah berhasil disimpan', 'Pesan')
					$(':text, :password, :file', '#simpan').val(''); 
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
            nama: {
                required: true,
                rangelength: [2, 120]
            },
            ymid: {
                required: true,
				email: true,
                rangelength: [2, 120]
            },
            jabatan: {
                required: true,
                rangelength: [2, 20]
            },
},
        messages: {
            nama: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            ymid: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            jabatan: {
                required: "Perlu diisi",
                rangelength: "Perlu diisi"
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
<script type="text/javascript">  // Tahap 5 Sisipkan seluruh javascript ini
	function ajaxFileUpload()
	{
		
		$("#loading")
		.ajaxStart(function(){
			$(this).show();
		})
		.ajaxComplete(function(){
			$(this).hide();
		});

		$.ajaxFileUpload
		(
			{
				url:'query/uploadFile.php?mod=setting',  // Tahap 6, Ubah isi nilai mod
				secureuri:false,
				fileElementId:'fileToUpload',
				dataType: 'json',
				success: function (data, status)
				{
					if(typeof(data.error) != 'undefined')
					{
						if(data.error != '')
						{
							alert(data.error);
						}else
						{
							if(data.msg=="image/jpeg" || data.msg=="image/jpg" || data.msg=="image/gif" || data.msg=="image/png"){
							var hasil = document.getElementById("hasil").innerHTML = data.namafile;
							$("#fileToUpload").hide();	
							$("#hasil").show();	
							$("#tombolhapus").show();
							$("#namafile").val(hasil);
							}else{
							alert("bukan gambar");
							}
						}
					}
				},
				error: function (data, status, e)
				{
					alert(e);
				}
			}
		)
		
		return false;

	}

</script>	
<script type="text/javascript">  // Tahap 5 Sisipkan seluruh javascript ini
	function ajaxFileUpload2() // --- Step A
	{
		$("#loading")
		.ajaxStart(function(){
			$(this).show();
		})
		.ajaxComplete(function(){
			$(this).hide();
		});

		$.ajaxFileUpload  // --- Step B
		(
			{
				url:'query/uploadFile2.php?mod=favico',  // Tahap 6, Ubah isi nilai mod   --- Step C
				secureuri:false,
				fileElementId:'fileToUpload2', // --- Step D
				dataType: 'json',
				success: function (data, status)
				{
					if(typeof(data.error) != 'undefined')
					{
						if(data.error != '')
						{
							alert(data.error);
						}else
						{
							if(data.msg=="image/jpeg" || data.msg=="image/jpg" || data.msg=="image/gif" || data.msg=="image/png"){
							var hasil = document.getElementById("hasil2").innerHTML = data.namafile; // --- Step E
							$("#fileToUpload2").hide();	// --- Step F
							$("#hasil2").show();	 // --- Step G
							$("#tombolhapus2").show(); // --- Step I
							$("#namafile2").val(hasil); // --- Step J
							}else{
							alert("bukan gambar");
							}
						}
					}
				},
				error: function (data, status, e)
				{
					alert(e);
				}
			}
		)
		
		return false;

	}

</script>	

<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Tambah YM</h3>
</div>

<div class="grid_2" align="right">
<p>
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewym'; return false;"></button>

</p>
</div>
<div class="clear"></div>
	

<form id="simpan" name="simpan" method="post" action="#">
<fieldset class="formcss1">
    	<p>
        <label>
       	Nama<br />
        </label>
	    <input class="text" type="text" name="nama" id="nama" />
		</p>
        
        <p>
    	<label>
       	YM ID
        </label>
        <input class="text" type="text" name="ymid" id="ymid" /> 
		</p>
        
        <p>
    	<label>
       	Jabatan
        </label>
        <input class="text" type="text" name="jabatan" id="jabatan" /> 
		</p>
        
       <p id="v1" style="display:none;">
    	<label id="coba1">
       	Image Offline
        </label><br />
        
		<input type="text" class="browse_crop" name="image1" id="image1" size="50"/>
        <button class="izy_browse south" title="Browse Image / Telusuri Gambar" name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;"></button>



        <script type="text/javascript" src="include/mcimage/js/mcimagemanager.js"></script>   
        </p>
        
		
        
                
		
        
       <p id="v1" style="display:none;">
    	<label id="coba1">
       	Image Offline
        </label><br />
        
		<input type="text" class="browse_crop" name="image2" id="image2" size="50"/>
        <button class="izy_browse south" title="Browse Image / Telusuri Gambar" name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image2','','',{relative_urls : true}); return false;"></button>



        <script type="text/javascript" src="include/mcimage/js/mcimagemanager.js"></script>   
        </p>
        
		
        
                
		
        

</fieldset>
</form>
</div>
<div class="clear"></div>
