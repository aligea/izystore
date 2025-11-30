<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_banner WHERE id ='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);
?>

<script type="text/javascript" src="js/editor/fckeditor.js"></script>
<script type="text/javascript" src="js/upload/ajaxfileupload.js"></script>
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
$('#frame1').html('<img src ="'+namaimage+'" id="thumb" style="border:10px solid #ccc" width="180" height="180">');	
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
	var title	    		= $('#title').attr('value');
	var urllink	    		= $('#link').attr('value');
  	var banner		    	= $("#image1").attr('value');  // 1. Upload File - Simpan nama File yang mau diupload ke Variabel imagelogo
	var jenis				= $('#jenis').attr("value");
//	var keterangan    		= $('#keterangan').attr('value');
	var oFCKeditor = FCKeditorAPI.GetInstance('keterangan');
	var keterangan = oFCKeditor.GetData();
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateBanner.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "id="+ id+"& title="+encodeURIComponent(title)+"& link="+encodeURIComponent(urllink)+"& banner="+encodeURIComponent(banner)+"& jenis="+encodeURIComponent(jenis)+"& keterangan="+encodeURIComponent(keterangan),
			success: function(){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan', 'Pesan');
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
                required: true,
                rangelength: [1, 2]
            },
            keterangan: {
                required: true,
                rangelength: [2, 120]
            },
},
        messages: {
            title: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            jenis: {
                required: "Perlu diisi",
                rangelength: "Harus dipilih"
            },
            keterangan: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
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
<h3>Update Data Banner</h3>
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
<label>
Nama Banner</label>
<input name="title" type="text" class="text" id="title" value="<?php echo $row['title']; ?>" /> 
</p>
<p>
<label>
Url Link</label>
<input name="link" type="text" class="text" id="link" value="<?php echo $row['link']; ?>" /> 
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

</div>

<div class="grid_5">
    <table width="55%">
    <tr>
      <td><label> Gambar <span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
        <input type="hidden" class="text" name="image1" id="image1" size="50" value="<?php echo $row['banner'];?>" onchange="ganti_gambar();" />
        <script type="text/javascript" src="common/mcimage/js/mcimagemanager.js"></script>       
      </label></td>
    </tr>
    <tr>
      <td><span id="frame1" > <img style="border:10px solid #ccc; margin:0px; padding:0px;" id="thumb" width="180" height="180" src="<?php if ($row['banner']==''){echo 'images/blank.jpg';}else if ($row['banner']!=''){echo $row['banner'];}?>" /> </span></td>
    </tr>
  </table>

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
