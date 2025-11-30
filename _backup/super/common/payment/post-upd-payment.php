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
	
	$('#crop').click(function(){
		cropzoom.send('resize_and_crop.php','POST',{},function(rta){
		$('.result').find('img').remove();
		var img = $('<img/>').attr('src',rta);
		$('.result').find('.txt').hide().end().append(img);
		var namafile = $("div.result img").attr("src");  // Saat ditekan tombol Crop, menghasilkan Nama File , Modified By Andy Ong
	//				alert( namafile ); 
		//$("#image1").html("<input type='text' style='width:25%' name='image1' id='image1' size='50' value='"+namafile+"'  />");
		$("#image1").val(namafile);
		});
	});
			

	
	$('#restore').click(function(){
	$('.result').find('img').remove();
	$('.result').find('.txt').show()
	cropzoom.restore();
	});		


}
</script>
<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_bank WHERE id ='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);
?>

<script type="text/javascript" >
$(document).ready(function() {
$("#postcrop").hide();
$("#tutupcrop").hide();

	<?php
	if($row['namafile']==""){
	?>
	$("#fileToUpload").show();
	$("#tombolhapus").hide();
	<?php
	}else{
	?>
	$("#fileToUpload").hide();
	$("#tombolhapus").show();
	<?php
	}
	?>
	
	$('#tombolhapus').click(function(){
      $.get("query/hapusfile.php", {
		func: "fileToUpload",
		namafile: $('#image1').val(),
      }, function(response){
		$("#tombolhapus").hide();
		$("#image1").val("");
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
	var id		    	= <?php echo $_GET['id'];?>;
	var name	    		= $('#name').attr('value');
	var jenis	    		= $('#jenis').attr('value');
	var nilai	    		= $('#nilai').attr('value');
	//var keterangan	    	= $('#keterangan').attr('value');
	//var status    			= $('#status').attr('value');
	var namafile     		= $('#image1').val();  // Tahap 2
	var atas_nama			= $('#atas_nama').val();
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updatePay.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "id="+ id+"&namafile="+encodeURIComponent(namafile)+"& name="+encodeURIComponent(name)+"& jenis="+encodeURIComponent(jenis)+"& nilai="+encodeURIComponent(nilai)+"& atas_nama="+encodeURIComponent(atas_nama),
			success: function(r){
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
            name: {
                required: true,
                rangelength: [2, 120]
            },
            jenis: {
                required: true,
            },
            nilai: {
                required: true,
                rangelength: [2, 120]
            },
            keterangan: {
                required: true,
                rangelength: [2, 120]
            },
            status: {
                required: true,
                rangelength: [1, 2]
            },
},
        messages: {
            name: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            jenis: {
                required: "Perlu diisi",
            },
            nilai: {
                required: "Perlu diisi",
                rangelength: "Panjang Account harus diisi dari 2 - 120 huruf"
            },
            keterangan: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            status: {
                required: "Perlu diisi",
                rangelength: "Harus dipilih"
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


<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Update Metode Pembayaran</h3>
</div>
<?php $gmenu=$_GET['gmenu']; ?>
<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewpay&amp;id=<?php echo $baris['id']; ?>&amp;gmenu=<?php echo $_GET['gmenu']; ?>'; return false;"></button>
</p>
</div>
<div class="clear"></div>

<fieldset class="formcss1">
		<p>
    	<label>
       	<span class="label-lapis1">Nama</span>
    	<span class="label-lapis2"></span><br />
        </label>
        <input name="name" type="text" class="text" id="name" value="<?php echo $row['nama']; ?>" /> 
        </p>
        
		<p>
    	<label>
       	<span class="label-lapis1">Jenis</span>
    	<span class="label-lapis2"></span>
        </label><br />
        
		 <select name="jenis" id="jenis" class="status">
    	 <option value="bank" <?php if($row['jenis']=='bank') { ?> selected="selected" <?php } ?>>ACCOUNT BANK</option>
    	 <option value="paypal" <?php if($row['jenis']=='paypal') { ?> selected="selected" <?php } ?>>PAYPAL</option>
    	 <option value="westernunion" <?php if($row['jenis']=='westernunion') { ?> selected="selected" <?php } ?>>WESTERN UNION</option>
         <option value="cod" <?php if($row['jenis']=='cod') { ?> selected="selected" <?php } ?>>COD</option>
	  	 </select>
		</p>

        				                        <p id="v1">
    	<label id="coba1">
       	Logo
        </label><br />
        
		<input type="text" class="browse_crop" name="image1" id="image1" size="50" value="<?php echo $row['logo'];?>"/>
        <span  name="viewgambar_add" id="viewgambar_add" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
        <script type="text/javascript" src="common/mcimage/js/mcimagemanager.js"></script>
        </p>
        
        <div class="clear"></div>

<div id="postcrop">
		<p>
        <a href="#" class="padding3 tombol" id="kropgambar" onclick="kropgambar(); return false;">1. Crop</a>
        <span class="button-wrapper" id="crop" style="margin-left:20px; margin-right:20px;">
        <span class="l"> </span>
        <span class="r"> </span>
        <a class="padding3 tombol" href="javascript:void(0)">2. Cut</a>
        </span>
        
        <span class="button-wrapper" id="restore">
            <span class="l"> </span>
            <span class="r"> </span>
            <a class="padding3 tombol" href="javascript:void(0)">3. Restore</a>
        </span>        
        </p>

        <div class="PostContent">
<div class="boxes">
<div style="width: 400px; height: 300px; background-color: rgb(204, 204, 204); overflow: hidden; position: relative; border: 2px solid rgb(51, 51, 51);" id="crop_container">
                                                  
                                                  
<div class="ui-draggable ui-resizable" style="width: 229px; height: 100px; top: 100px; left: 85.5px; border: 1px dashed blue; position: absolute; cursor: move;" id="crop_container_selector">
                                                  
<div style="-moz-user-select: none;" unselectable="on" class="ui-resizable-handle ui-resizable-e"></div><div style="-moz-user-select: none;" unselectable="on" class="ui-resizable-handle ui-resizable-s"></div>
                                                  
<div unselectable="on" style="z-index: 1001; -moz-user-select: none; background: none repeat scroll 0% 0% rgb(255, 255, 255); border: 1px solid rgb(0, 0, 0); width: 8px; height: 8px;" class="ui-resizable-handle ui-resizable-se ui-icon ui-icon-gripsmall-diagonal-se"></div>
                                                  
<div style="position: absolute; top: 0px; left: 0px; background: none repeat scroll 0% 0% rgb(255, 255, 255); opacity: 0.6; font-size: 10px; font-family: Arial; color: blue; width: 100%;" id="infoSelector">X:85.5px - Y:100px | W:229px - H:100px</div></div><div style="overflow: hidden; background: none repeat scroll 0% 0% rgb(0, 0, 0); opacity: 0.6; position: absolute; z-index: 2; visibility: visible;" id="t"></div>
                                                  
<div style="overflow: hidden; background: none repeat scroll 0% 0% rgb(0, 0, 0); opacity: 0.6; position: absolute; z-index: 2; visibility: visible;" id="b"></div>
                                                  
<div style="overflow: hidden; background: none repeat scroll 0% 0% rgb(0, 0, 0); opacity: 0.6; position: absolute; z-index: 2; visibility: visible;" id="l"></div>
                                                  
<div style="overflow: hidden; background: none repeat scroll 0% 0% rgb(0, 0, 0); opacity: 0.6; position: absolute; z-index: 2; visibility: visible;" id="r"></div>
                                                  
<div style="position: absolute; top: 5px; right: 5px; opacity: 0.6;" class="vertical" id="zoomContainer"><div class="vertical" id="zoomMin"><b>-</b></div>
                                                  
<div class="ui-slider ui-slider-vertical ui-widget ui-widget-content ui-corner-all vertical" id="zoomSlider"><div style="height: 71.4286%;" class="ui-slider-range ui-slider-range-max ui-widget-header"></div>
                                                  
<a style="bottom: 28.5714%;" class="ui-slider-handle ui-state-default ui-corner-all" href="#"></a></div><div class="vertical" id="zoomMax"><b>+</b></div></div>
                                                  
<div style="position: absolute; top: 5px; left: 5px; opacity: 0.6;" class="vertical" id="rotationContainer"><div class="vertical" id="rotationMin">0</div>
                                                  
<div class="ui-slider ui-slider-vertical ui-widget ui-widget-content ui-corner-all vertical" id="rotationSlider"><div style="height: 0%;" class="ui-slider-range ui-slider-range-max ui-widget-header"></div><a style="bottom: 100%;" class="ui-slider-handle ui-state-default ui-corner-all" href="#"></a></div><div class="vertical" id="rotationMax">360</div></div></div>
                                                  
<div class="result">
<div class="txt">Here you will see the cropped image</div>
</div> 
                                                  
<div class="cleared"></div> 
</div>  

<br>

</div>
        </div>        


        
        <p>
    	<label>
       	Nomor Rekening
        </label>
        <input name="nilai" type="text" class="text" id="nilai" value="<?php echo $row['rekening']; ?>" /> 
		</p>
        
        <p>
    	<label>
       	<span class="label-lapis1">Atas Nama</span>
    	<span class="label-lapis2"></span>
        </label>
        <input name="atas_nama" type="text" class="text" id="atas_nama" value="<?php echo $row['atas_nama']; ?>" /> 
		</p>
        
        
</fieldset>
</form>
</div>
<div class="clear"></div>
