<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_tarif WHERE id ='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);
?>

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
	var id		    			= <?php echo $_GET['id'];?>;
	var provinsi	    		= $('#provinsi').attr('value');
	var kabupaten				= "";
	var kotamadya				= "";
	var daerah		    		= $('#daerah').attr('value');
	var hargaok			     	= $('#hargaok').attr('value');
	var etdo			     	= $('#etdo').attr('value');
	var hargaregular	     	= $('#hargaregular').attr('value');
	var etdr			     	= $('#etdr').attr('value');
	var hargayes		     	= $('#hargayes').attr('value');
	var kurir			     	= $('#kurir').attr('value');
	var etdy			     	= $('#etdy').attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){		// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
			$.ajax({
				type: "POST",
				url: "query/updateTarif.php", // 2. Ubah nama file script untuk tambah edit dan hapus
				data: "id="+id+"&provinsi="+encodeURIComponent(provinsi)+"& kabupaten="+encodeURIComponent(kabupaten)+"& kotamadya="+encodeURIComponent(kotamadya)+"& hargaok="+encodeURIComponent(hargaok)+"& etdo="+encodeURIComponent(etdo)+"& hargaregular="+encodeURIComponent(hargaregular)+"& etdr="+encodeURIComponent(etdr)+"& hargayes="+encodeURIComponent(hargayes)+"& kurir="+encodeURIComponent(kurir)+"& etdy="+encodeURIComponent(etdy) + "&daerah=" + daerah,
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
            provinsi: {
                required: true,
            },
},
        messages: {
            provinsi: {
                required: "Perlu dipilih",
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
<h3>Update Data Tarif</h3>
</div>

<div class="grid_2">
<p class="m-right20" align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewtarif&id=<?php echo($_GET["idKurir"]); ?>'; return false;"></button>
</p>
</div>
<div class="clear"></div>


<?php 
$sqltarif="select * from tb_tarif group by provinsi";
$qrytarif=mysql_query($sqltarif);
?>

<fieldset class="formcss1">
		<p>
       	<label>Provinsi</label>
        <input type="text" name="provinsi" id="provinsi" value="<?php echo($row["provinsi"]); ?>" />
		</p>
        
        <p>
    	<label>
        Daerah
        </label>
        <input type="text" name="daerah" id="daerah" value="<?php echo($row["daerah"]); ?>" />
		</p>
        
        <p>
        <label>
        Harga
        </label>
        <input name="hargaok" id="hargaok" type="text" class="text" value="<?php echo $row['hargaok']; ?>" />
        </p>
        
</fieldset>
</form>
</div>
<div class="clear"></div>
