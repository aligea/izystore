<script type="text/javascript" >
$(document).ready(function() {
	$("#tombolhapus").hide();
	$('#tombolhapus').click(function(){
      $.get("query/hapusfile.php", {
		func: "fileToUpload",
		namafile: $('#namafile').val(),
      }, function(response){
		$("#tombolhapus").hide();
		$("#namafile").val("");
		$("#hasil").hide();
		$("#fileToUpload").show();
        //setTimeout("finishAjax('result_1', '"+escape(response)+"')", 400);
      });
	  
	});	  // Langkah 1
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
	var title	    		= $('#title').attr('value');
	var jenis				= $('input:radio[name=jenis]:checked').val();
  	var banner		   		= $("#fileToUpload").attr('value');  // 1. Upload File - Simpan nama File yang mau diupload ke Variabel imagelogo
	var oFCKeditor = FCKeditorAPI.GetInstance('keterangan');
	var keterangan = oFCKeditor.GetData();
	var namafile     	= $('#namafile').attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/insertBanner.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "title="+encodeURIComponent(title)+"& namafile="+encodeURIComponent(namafile)+"& banner="+encodeURIComponent(banner)+"& jenis="+encodeURIComponent(jenis)+"& keterangan="+encodeURIComponent(keterangan),
			success: function(){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan', 'Pesan');
				ClearContent();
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
            title: {
                required: true,
                rangelength: [2, 120]
            },
            jenis: {
                required: true
            },
},
        messages: {
            title: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            jenis: {
                required: "Perlu diisi"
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
<script type="text/javascript">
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
				url:'query/uploadFile.php',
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

<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Entry Transaction</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewtrans'; return false;"></button><!-- ubah sini -->
</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1">
			<div class="grid_8" style="margin-left:0px;">
            <p class="grid_4">
            Nomor Faktur
            </p>
            <p class="grid_12">
            <input class="text" type="text" name="nofak" id="nofak" />
            </p>
            <div class="clear"></div>


            <p class="grid_4">
            <label>Tanggal</label>
            </p>
            <p class="grid_12">
            <input class="text" type="text" name="tanggal" id="tanggal" />
            </p>
			<div class="clear"></div>
			
            <p class="grid_4">
            <label>Email</label>
            </p>
            <p class="grid_12">
            <input class="text" type="text" name="email" id="email" />
            </p>        	
            <div class="clear"></div>
            
            </div>

  <div class="grid_8">
            <p class="grid_4">
            <label>Nomor. Tracking</label>
            </p>
      <p class="grid_12">
            <input class="text" type="text" name="tracking" id="tracking" />
            </p>
        <div class="clear"></div>
            
            <p class="grid_4">
            <label>Kurir Service</label>
            </p>
      <p class="grid_12">
            <input class="text" type="text" name="kurir" id="kurir" />
            </p>
        <div class="clear"></div>
            
            <p class="grid_4">
            <label>
            Keterangan
            </label>
            </p>
            <p class="grid_12">
              <input name="keterangan" type="text" id="keterangan" value="" />
          </p>
            <div class="clear"></div>
        
        </div>
		<div class="clear"></div>
</fieldset>

<fieldset>

<table>
<thead>
	<tr>
    	<th width="5%">No.</th>
        <th width="15%">kode</th>
        <th width="35%">Nama Barang</th>
        <th width="10%">Qty</th>
        <th width="15%">Harga</th>
        <th width="20%">Total</th>
    </tr>
</thead>
    <tbody>
    </tbody>
<tfoot>
</tfoot>
</table>
</fieldset>

</form>
</div>
<div class="clear"></div>
