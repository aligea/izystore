<link rel="stylesheet" href="js/datepicker/css/datepicker.css" type="text/css" />
<script type="text/javascript" src="js/datepicker/js/datepicker.js"></script>
<script type="text/javascript" src="js/datepicker/js/eye.js"></script>
<script type="text/javascript" src="js/datepicker/js/utils.js"></script>
<script type="text/javascript" src="js/datepicker/js/layout.js?ver=1.0.2"></script>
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
	var kode	    	= $('#kode').attr('value');
	var nama	    	= $('#nama').attr('value');
	var disc	    	= $('#disc').attr('value');
	var price	     	= $('#price').attr('value');
	var tgl_dari     	= $('#inputDate ').attr('value');
	var tgl_exp     	= $('#inputDate1 ').attr('value');
	var status	     	= $('#status ').attr('value');
	
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){		
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/insertVoucher.php", // 3. Thapa 3
			data: "kode="+ encodeURIComponent(kode)+"&nama="+ encodeURIComponent(nama)+"&disc="+ encodeURIComponent(disc)+"& price="+ encodeURIComponent(price)+"& tgl_dari="+encodeURIComponent(tgl_dari)+"& tgl_exp="+encodeURIComponent(tgl_exp)+"& status="+encodeURIComponent(status), // Tahap 4
			success: function(){
				jAlert('Data sudah berhasil disimpan', 'Pesan');
				$(':text, :password, :file', '#simpan').val('');
				that.busy('hide');  
				$("#tgl_dari").val("<?php echo date("d-m-Y"); ?>");
				$("#tgl_exp").val("<?php echo date("d-m-Y"); ?>");
				$("#status").val("1");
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
            kode: {
                required: true,
            },
            nama: {
                required: true,
            },
			disc: {
                required: true,
            },
			price: {
                required: true,
            },
            tgl_dari: {
                required: true,
				validateDate: true
            },
			tgl_exp: {
                required: true,
                validateDate: true
			},
			status: {
                required: true,
            },
},
        messages: {
            kode: {
               	required: "Perlu diisi",
            },
            nama: {
               	required: "Perlu diisi",
            },
            disc: {
                required: "Perlu diisi",
            },
            price: {
                required: "Perlu diisi",
            },
			tgl_dari: {
                required: "Perlu diisi",
            },
			tgl_exp: {
                required: "Perlu diisi",
            },
			status: {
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
  $(function() {
    $('.coba').tipsy({gravity: 'n'});
  });
</script>



<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Insert Voucher</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewvoucher&gid=<?php echo $_GET['gid']; ?>'; return false;"></button>

</p>
</div>
<div class="clear"></div>
	

<fieldset class="formcss1">
<div class="grid_12">
		<p>
    	<label>
		Kode Voucher
		</label>
        <input type="text" class="text" id="kode" name="kode" readonly="readonly" value="<?php echo create_voucher(4).'-'. create_voucher(4).'-'.create_voucher(4).'-'.create_voucher(4);?>">
		</p>
        
        <p>
    	<label>
		Nama Voucher
        </label>
        <input class="text" type="text" name="nama" id="nama" /> 
		</p>
        
        <p>
    	<label>
       	Discount (%)
        </label>
        <input type="text" class="text" name="disc" id="disc">  
        </p>
        
        <p>
    	<label>
		Harga (Rupiah)
        </label>
        <input class="text" type="text" name="price" id="price" /> 
		</p>
        
        <p>
    	<label>
        Tanggal Berlaku
        </label><br>
        <input class="text inputDate" type="text" name="inputDate" id="inputDate" value="<?php echo date("d-m-Y");?>" style="width:98%;"/> 
		</p>
        
        <p>
    	<label>
        Tanggal Kadaluarsa
        </label>
        <input class="inputDate1 text" type="text" name="inputDate1" id="inputDate1" value="<?php echo date("d-m-Y");?>"/> 
		</p>
        
        <p>
    	<label>
        Status
        </label>
		<select name="status" id="status">
        <option value="1">Aktif</option>
        <option value="0">Tidak Aktif</option>
        </select>
		</p>
        
</div>		
</fieldset>	
</form>
</div>
<div class="clear"></div>
