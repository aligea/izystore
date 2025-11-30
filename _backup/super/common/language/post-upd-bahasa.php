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


<script type="text/javascript" >
function ganti_gambar(){
var namaimage = $('#image1').attr("value");
$('#frame1').html('<img src ="'+namaimage+'" id="thumb" style="border:10px solid #ccc" width="50" height="50">');	
}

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
	var id		    		= <?php echo $_GET['id'];?>;
	var bahasa	    		= $('#bahasa').attr('value');
	var status 				= $('input:radio[name=status]:checked').val();	
	var namafile     		= $('#image1').val();  // Tahap 2
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateBahasa.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "id="+id+"&bahasa="+encodeURIComponent(bahasa)+"& namafile="+encodeURIComponent(namafile)+"& status="+encodeURIComponent(status),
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
            bahasa: {
                required: true,
                rangelength: [2, 120]
            },
            status: {
                required: true,
            },
            image1: {
                required: true,
                rangelength: [2, 120]
            },
},
        messages: {
            bahasa: {
                required: "Perlu diisi",
                rangelength: "Panjang bahasa harus diisi dari 2 - 120 huruf"
            },
            status: {
                required: "Perlu diisi",
            },
            image1: {
                required: "Perlu diisi",
                rangelength: "Panjang bahasa harus diisi dari 2 - 120 huruf"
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
<script type="text/javascript" src="js/upload/ajaxfileupload.js"></script>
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
<?php 
$sql="select * from tb_bahasa where id='".$_GET['id']."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);
?>
<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Update Language</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewbahasa'; return false;"></button>

</p>
</div>
<div class="clear"></div>
<fieldset class="formcss1">
<div class="grid_14">
		<p>
    	<label>
       	bahasa
        </label><br />
	    <input class="text" type="text" name="bahasa" id="bahasa" value="<?php echo $row['nama'];?>" />
		</p>
        
        <p>
    	<label>
       	Status
        </label>
        <input style="width:auto" type="radio" name="status" id="status1" value="Y" <?php if ($row['status']=="Y"){?> checked="checked" <?php } ?> />Yes
        <input style="width:auto" type="radio" name="status" id="status2" value="N" <?php if ($row['status']=="N"){?> checked="checked" <?php } ?> />No
		</p>
        
</div>       
    
<div class="grid_2">
<table width="55%">
    <tr>
      <td><label> Gambar <span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
        <input type="hidden" class="text" name="image1" id="image1" size="50" value="<?php echo $row['image'];?>" onchange="ganti_gambar();" />
        <script type="text/javascript" src="common/mcimage/js/mcimagemanager.js"></script>
      </label></td>
    </tr>
    <tr>
      <td><span id="frame1" > <img style="border:10px solid #ccc; margin:0px; padding:0px;" id="thumb" width="50" height="50" src="<?php echo $row['image'];?>" /> </span></td>
    </tr>
  </table>
</div>    
</fieldset>
</form>
</div>
<div class="clear"></div>
