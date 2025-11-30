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

<script type="text/javascript" src="js/editor/fckeditor.js"></script>
<script type="text/javascript">
window.onload = function()
{
	var oFCKeditor = new FCKeditor( 'keterangan' ) ;
	oFCKeditor.Height = 300;
	oFCKeditor.BasePath	= "js/editor/" ;
	oFCKeditor.ReplaceTextarea() ;

}


function ClearContent()
{
    var oEditor = FCKeditorAPI.GetInstance('keterangan');
    oEditor.SetHTML("");
}
</script>
<script type="text/javascript" >
function ganti_gambar(){
var namaimage = $('#image1').attr("value");
$('#frame1').html('<img src ="'+namaimage+'" id="thumb" width="320">');	
}

function ganti_gambar2(){
alert('ok');
var namaimage = $('#namafile').attr("value");
$('#frame1').html('<img src ="'+namaimage+'" id="thumb"  width="320">');	
}

$(document).ready(function() {
	
$("#tombolhapus").hide();
$('#tombolhapus').click(function(){
      $.get("query/hapusBanner.php", {
		func: "fileToUpload",
		namafile: $('#file').attr('value'),
      }, function(response){
		$("#namafile").val("");
		$("#file").val("");
		$("#tombolhapus").hide();
		$("#hasil").hide();
		$('#frame1').html('<img src ="images/blank.jpg" id="thumb"  width="320" height="180">');	
		$("#fileToUpload").show();
      //setTimeout("finishAjax('result_1', '"+escape(response)+"')", 400);
      });
	  
	});	

	
	  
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
	var urllink	    		= $('#urllink').attr('value');
	var jenis				= $('#jenis').attr("value");
	var oFCKeditor = FCKeditorAPI.GetInstance('keterangan');
	var keterangan = oFCKeditor.GetData();
	//var namafile     	= $('#image1').attr('value');
	if($('#image1').attr('value')==''){
	var namafile		= $('#namafile').attr('value');
	}else if($('#namafile').attr('value')==''){
	var namafile		= $('#image1').attr('value');
	}
	
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){	
		var that = $("#izy_submit").busy(); 
		// 3. Ubah Variabel FORM sesuai dengan form input
		$.ajax({
			type: "POST",
			url: "query/insertBanner.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "title="+ encodeURIComponent(title)+"&link="+ encodeURIComponent(urllink)+"& namafile="+encodeURIComponent(namafile)+"& jenis="+encodeURIComponent(jenis)+"& keterangan="+encodeURIComponent(keterangan),
			success: function(){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan', 'Pesan');
				
				$(':text, :password, :file', '#simpan').val('');  
				$("#frame1").html('<img id="thumb" src= "images/blank.jpg" /> ');
				ClearContent();
				that.busy("hide")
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
				url:'query/uploadBanner.php',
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
							var file = document.getElementById("hasil").innerHTML = data.file;
							$("#fileToUpload").hide();	
							$("#hasil").show();	
							$("#tombolhapus").show();
							$("#namafile").val(hasil);
							$("#file").val(file);
							$('#frame1').html('<img src ="'+hasil+'" id="thumb" width="320">');	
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
<h3 class="m-left10">Entry Data Banner</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewbanner'; return false;"></button>
</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1">
<div class="grid_8">
    <p>
    <label>Nama Banner</label>
    <input class="text" type="text" name="title" id="title" />
    </p>

    <p>
    <label>Url Link</label>
    <input class="text" type="text" name="urllink" id="urllink" />
    </p>

    <p>
    <label>
    Posisi Banner</label>
    <select name="jenis" id="jenis">
    <option <?php if($row['jenis']=="atas"){?>selected="selected"<?php }?>  value="atas">ATAS</option>
    <option <?php if($row['jenis']=="bawah"){?>selected="selected"<?php }?>  value="bawah">BAWAH</option>
    <option <?php if($row['jenis']=="kiri"){?>selected="selected"<?php }?>  value="kiri">KIRI</option>
    <option <?php if($row['jenis']=="kanan"){?>selected="selected"<?php }?>  value="kanan">KANAN</option>
    <option <?php if($row['jenis']=="tengah"){?>selected="selected"<?php }?>  value="tengah">TENGAH</option>
    </select>
    </p>
    <p>Topbanner: Ukuran yang disarankan adalah: 960 pixel X 339 pixel</p>
</div>

<div class="grid_5">


    <table width="55%">
    <tr>
      <td>	<label>
       	<span class="label-lapis1">Upload File</span><span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
        <input type="hidden" name="image1" id="image1" size="40" value="" onchange="ganti_gambar();" />
        <script type="text/javascript" src="common/mcimage/js/mcimagemanager.js"></script>
        
    	<span class="label-lapis2"></span>        </label><br />
        <input type="hidden" name="namafile" id="namafile" value="" onchange="ganti_gambar2();"/><br />
		<input type="hidden" name="file" id="file" value="" />
        <span id="hasil" style="vertical-align:text-top"> </span>
        <img src="images/loader4.gif" alt="Processing" />
		<input type="file" name="fileToUpload" class="cssfile" id="fileToUpload" size="33" onChange="return ajaxFileUpload();" />	
        <img style="cursor:pointer; margin-right:20px; margin-bottom:-5px; margin-left:10px;" src="images/but_del.gif" id="tombolhapus" name="tombolhapus" />
    <div class="success" style="display: none;"></div>
		 </td>
            </tr>
    
    <tr><td>&nbsp;</td></tr>
    <tr><td>&nbsp;</td></tr>
    <tr>
      <td><div style="border:10px solid #ccc; margin:0px; padding:0px; width:180; height:160;overflow:hidden;">
      <span id="frame1" style="display:block;"> 
       <img id="thumb" width="180" height="180" src="images/blank.jpg" /> 
       </span></div></td>
    </tr>
  </table>

        <p>
		</p>
        

</div>
<div class="clear"></div>

<div class="grid_16">

<p>
<label>
Keterangan
</label>
<textarea name="keterangan" id="keterangan" cols="45" rows="5"><?php echo $row['keterangan']; ?></textarea>
</p>

</div>       

<div class="clear"></div>

</fieldset>
</form>
</div>
<div class="clear"></div>
