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
	var hasil = $("#image1").attr("value");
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
	


}
</script>
<?php 
$sql="SELECT * FROM tb_wallpaper WHERE id ='".$_GET['id']."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);

?>
<script type="text/javascript" >
function ganti_gambar(){
var namaimage = $('#image1').attr("value");
$('#frame1').html('<img src ="'+namaimage+'" id="thumb" style="border:10px solid #ccc"  width="100%" height="300">');	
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
	var id		    	= <?php echo $_GET['id'];?>;
	var nama	    	= $('#nama').attr('value');
	var status				= $('input:radio[name=status]:checked').val();
	var namafile     	= $('#image1').attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
			var that = $("#izy_submit").busy(); 
			$.ajax({
				type: "POST",
				url: "query/updateWallpaper.php", // 2. Ubah nama file script untuk tambah edit dan hapus
				data: "id="+ id+"& nama="+encodeURIComponent(nama)+"& namafile="+encodeURIComponent(namafile)+"&status="+encodeURIComponent(status),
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
            nama: {
                required: true,
                rangelength: [2, 120]
            },
            status: {
                required: true,
                rangelength: [1, 2]
            },
},
        messages: {
            nama: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            status: {
                required: "Perlu diisi",
                rangelength: "PHarus dipilih"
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
<h3>Update Wallpaper</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewwallpaper'; return false;"></button>

</p>
</div>
<div class="clear"></div>
	
<form id="simpan" name="simpan" method="post" action="#">
<fieldset class="formcss1">
<div class="grid_12">
		<p>
    	<label>
       	Nama<br />
        </label>
        <input name="nama" type="text" id="nama" value="<?php echo $row['nama']; ?>" /> 
        <div class="clear"></div>
		</p>
        
        <p>
        <div class="grid_1" style="margin-left:0px;">
        <label>
        Status<br /> 
        </label>
        </div>

        <div class="grid_5" align="left">
        <input type="radio" name="status" id="status_0" value="1" <?php if($row['status']==1){echo 'checked=checked';} ?> />Aktif
        <input type="radio" name="status" id="status_1" value="0" <?php if($row['status']==0){echo 'checked=checked';} ?> />Tidak aktif
        </div>
        <div class="clear"></div>
        </p>
        <table width="95%">
    <tr>
      <td><label> Gambar <span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
        <input type="hidden" class="text" name="image1" id="image1" size="50" value="<?php echo $row['namafile'];?>" onchange="ganti_gambar();" />
        <script type="text/javascript" src="common/mcimage/js/mcimagemanager.js"></script>
      </label></td>
    </tr>
    <tr>
      <td><span id="frame1" > <img style="border:10px solid #ccc; margin:0px; padding:0px;" id="thumb" width="100%" height="300" src="<?php echo $row['namafile']; ?>" /> </span></td>
    </tr>
  </table>
 
 </div>      
        <div class="clear"></div>

        


        
        
</fieldset>
</form>
</div>
<div class="clear"></div>
