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
	var namamenu    	= $('#namamenu').attr('value');
	var setting	    	= $('#dashboard').attr('value');
	var groupmenu    	= $('#groupmenu').attr('value');
	var namamodule     	= $('#namamodule').attr('value');
	var linkmenu     	= $('#linkmenu ').attr('value');
	var keterangan     	= $('#keterangan ').attr('value');
	var urut	     	= $('#urut ').attr('value');
	var status 			= $('input:radio[name=status]:checked').val();	
	var namafile 		= $("#image1").attr('value');	  // tambah Upload
	
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){		
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/insertMenu.php", // 3. Thapa 3
			data: "namamenu="+ encodeURIComponent(namamenu)+"&keterangan="+ encodeURIComponent(keterangan)+"&setting="+ encodeURIComponent(setting)+"& groupmenu="+ encodeURIComponent(groupmenu)+"& linkmenu="+encodeURIComponent(linkmenu)+"& namamodule="+encodeURIComponent(namamodule)+"& status="+encodeURIComponent(status)+"& urut="+encodeURIComponent(urut)+"& namafile=" +encodeURIComponent(namafile), // Tahap 4
			success: function(){
				jAlert('Data sudah berhasil disimpan', 'Pesan');
				$(':text, :password, :file', '#simpan').val('');
				that.busy('hide');  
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
            namamenu: {
                required: true,
            },
            groupmenu: {
                required: true,
            },
			linkmenu: {
                required: true,
            },
			namamodule: {
                required: true,
            },
            status: {
                required: true,
            },
			urut: {
                required: true,
            },
},
        messages: {
            groupmenu: {
               	required: "Perlu diisi",
            },
            namamenu: {
               	required: "Perlu diisi",
            },
            linkmenu: {
                required: "Perlu diisi",
            },
            namamodule: {
                required: "Perlu diisi",
            },
			status: {
                required: "Perlu diisi",
            },
			urut: {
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
<h3>Insert menu</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewmenu&gid=<?php echo $_GET['gid']; ?>'; return false;"></button>

</p>
</div>
<div class="clear"></div>
	

<fieldset class="formcss1">
		<p>
    	<label>
		Group Menu
		</label>
        <select name="groupmenu" id="groupmenu">
            <option value="">Pilih Group menu</option>
        	<?php 
			$sqlgroup="SELECT * FROM tb_gmenu";
			$qrygroup=mysql_query($sqlgroup);
			while($rowgroup=mysql_fetch_array($qrygroup)){
        	?>
			<option value="<?php echo $rowgroup['id']; ?>" <?php if($rowgroup['id']==$_GET['gid']){?> selected="selected" <?php } ?>><?php echo $rowgroup['groupmenu']; ?></option>
            <?php
			}
			?>
        </select>
		</p>
        
        <p>
    	<label>
		Nama Menu
        </label>
        <input class="text" type="text" name="namamenu" id="namamenu" /> 
		</p>
        
        <p>
    	<label>
       	Type Dashboard
        </label>
        <select name="dashboard" id="dashboard">
			<option value="None" selected="selected">None</option>
			<option value="dashboard" >Dashboard</option>
			<option value="toolbar" >Toolbar</option>
        </select>  
        </p>
        
        <p>
    	<label>
		Keterangan
        </label>
        <input class="text" type="text" name="keterangan" id="keterangan" /> 
		</p>
        
        <p>
    	<label>
        Nama Module
        </label>
        <input class="text" type="text" name="namamodule" id="namamodule" /> 
		</p>
        
        <p>
    	<label>
        Link Menu
        </label>
        <input class="text" type="text" name="linkmenu" id="linkmenu" /> 
		</p>
        
        <p>
    	<label>
        Urutan
        </label>
        <input class="text" type="text" name="urut" id="urut" /> 
		</p>
        
        <p>
    	<label>
        Status
        </label><br />
        <input style="width:auto" type="radio" name="status" id="status1" value="Y" />Yes
        <input style="width:auto" type="radio" name="status" id="status2" value="N" />No
		</p>
        
        
        
        <!-- Tambah Upload -->
		<p>
        <label>
        Upload File</label>
        <span title="Browse Image / Telusuri Gambar" name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px" class="south"><img src="images/but_view_img2.gif" width="21" height="20" /></span>    
        <script type="text/javascript" src="common/mcimage/js/mcimagemanager.js"></script>
        
        <input type="text" class="text" name="image1" id="image1" size="50" value=""  />
        </p>
        
        <div class="clear"></div>
        
		<div id="postcrop">
        <a class="padding3 tombol" href="#" id="kropgambar" onclick="kropgambar(); return false;">1. Crop</a>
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
</fieldset>	
</form>
</div>
<div class="clear"></div>
