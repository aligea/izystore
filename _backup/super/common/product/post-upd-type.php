<link rel="stylesheet" href="js/datepicker/css/datepicker.css" type="text/css" />
<script type="text/javascript" src="js/datepicker/js/datepicker.js"></script>
<script type="text/javascript" src="js/datepicker/js/eye.js"></script>
<script type="text/javascript" src="js/datepicker/js/utils.js"></script>
<script type="text/javascript" src="js/datepicker/js/layout.js?ver=1.0.2"></script>
<script type="text/javascript" src="js/editor/fckeditor.js"></script>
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
$sql="select * from tb_type where id='".$_GET['type']."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);
if ($row['jenis']=="warna"){$vardiv="warnatype";}
elseif ($row['jenis']=="text"){$vardiv="tulisan";}
else {$vardiv="uploadfile";}
?>
<script type="text/javascript" src="js/color/farbtastic.js"></script>
<script type="text/javascript" >
$(document).ready(function() {
    $('#picker').farbtastic('#color');
	$("#tombolhapus").hide();
	$("#tulisan").hide();
	$("#warnatype").hide();
	$("#uploadfile").hide();
	$("#postcrop").hide();
	$("#<?php echo $vardiv;?>").show();
	
	$("#jenis").click(function(){
		if($("#jenis").attr("value")=="warna"){
	 	$("#warnatype").show();
	 	$("#tulisan").hide();	
	 	$("#uploadfile").hide();
		$("#postcrop").hide();
		}else if($("#jenis").attr("value")=="text"){
	 	$("#tulisan").show();
	 	$("#warnatype").hide();
	 	$("#uploadfile").hide();
		$("#postcrop").hide();
		}else{
	 	$("#uploadfile").show();
	 	$("#warnatype").hide();
	 	$("#tulisan").hide();
		}
	 });
	 

	 
$("#tombolhapus").hide();
	$('#tombolhapus').click(function(){
      $.get("query/hapusfile.php", {
		func: "fileToUpload",
		namafile: $('#image1').val(),
      }, function(response){
		$("#image1").val("");
		$("#tombolhapus").hide();
		$("#hasil").hide();
		$("#fileToUpload").show();
        //setTimeout("finishAjax('result_1', '"+escape(response)+"')", 400);
      });
	  
	  
	});	  // Langkah 1



SubmittingForm=function() { 
	var proid	    	= <?php echo $_GET['id']; ?>;
	var kategori    	= $('#kategori').attr('value');
	var color	    	= $('#color').attr('value');
	var type	    	= $('#type').attr('value');
	var jenis	     	= $('#jenis').attr('value');
	var namafile     	= $('#image1').val();  // Tahap 2
	var id		     	= $('#id').val();  // Tahap 2
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)		
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateType.php", // 3. Thapa 3
			data: "kategori="+encodeURIComponent(kategori)+"& id="+id+"& proid="+proid+"& color="+encodeURIComponent(color)+"& type="+encodeURIComponent(type)+"& jenis="+encodeURIComponent(jenis)+"& namafile=" +encodeURIComponent(namafile), // Tahap 4
			success: function(r){
				jAlert('Data sudah berhasil disimpan'+r, 'Pesan');
				that.busy('hide');
			}
		});
		});
	return false;
}

$("#simpan").validate({
		submitHandler:function(form) {
		SubmittingForm();
		},
        rules: {
},
        messages: {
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
<link rel="stylesheet" href="css/color/farbtastic.css" type="text/css"> <!-- Body website -->



<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_13">
<h3>Update Product Type</h3>
</div>

<div class="grid_3" align="right">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewtype&id=<?php echo $_GET['id']; ?>&path=<?php echo $_GET['path'];?>'; return false;"></button> <!-- button utk view product type -->
<button class="izy_viewprod east" title="Tampil Produk / View Product" onclick="window.location='?mod=viewcatproducts&path=<?php echo $_GET['path'];?>'; return false;"></button> <!-- button utk view product -->

</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1">
	
        <h4>
    	<label>
        <?php
          $sqlbread="select 
               node.name as node_name 
             , up1.name as up1_name 
             , up2.name as up2_name 
             , up3.name as up3_name 
             , node.id as node_id 
             , up1.id as up1_id 
             , up2.id as up2_id 
             , up3.id as up3_id 
          from tb_catproducts as node
        left outer 
          join tb_catproducts as up1 
            on up1.id = node.parent_id  
        left outer 
          join tb_catproducts as up2
            on up2.id = up1.parent_id  
        left outer 
          join tb_catproducts as up3
            on up3.id = up2.parent_id
        WHERE node.id='".$_GET['path']."'
        order
            by node_name";
           $qrybread=mysql_query($sqlbread);
           $row_bread=mysql_fetch_assoc($qrybread);
        ?>
        
              <?php echo "<a href='?mod=viewcatproducts&amp;path=0'>".Parent."</a>"; ?> 
              <?php if($_GET['path']<>$row_bread['up3_id']){ 
                        echo "&raquo;<a href='?mod=viewcatproducts&amp;path=".$row_bread['up3_id']."'>".$row_bread['up3_name']."</a>"; }else{ 
                        echo "&raquo;". $row_bread['up3_name']; } ?> 
        
              <?php if($row_bread['up3_name']!=""){ echo "&raquo;"; } ?>
        
          <?php if($_GET['path']<>$row_bread['up2_id']){ 
                        echo "<a href='?mod=viewcatproducts&amp;path=".$row_bread['up2_id']."'>".$row_bread['up2_name']."</a>"; }else{ 
                        echo $row_bread['up2_name']; } ?> 
        
              <?php if($row_bread['up2_name']!=""){ echo "&raquo;"; } ?>
        
          <?php if($_GET['path']<>$row_bread['up1_id']){ 
                        echo "<a href='?mod=viewcatproducts&amp;path=".$row_bread['up1_id']."'>".$row_bread['up1_name']."</a>"; }else{ 
                        echo $row_bread['up1_name']; } ?> 
        
              <?php if($row_bread['up1_name']!=""){ echo "&raquo;"; } ?>
        
          <?php if($_GET['path']<>$row_bread['node_id']){ 
                        echo "<a href='?mod=viewcatproducts&amp;path=".$row_bread['node_id']."'>".$row_bread['unode_name']."</a>"; }else{ 
                        echo "<a href='?mod=viewcatproducts&amp;path=".$row_bread['node_id']."'>".$row_bread['node_name']."</a>"; } ?> 
        
        
        <?php 
		$sqlproducts= "select * from tb_products where id='".$_GET['id']."'";
		$qryproducts=mysql_query($sqlproducts);
		$rowproducts=mysql_fetch_array($qryproducts);
		
		echo "&raquo; " . $rowproducts['name']; 
		?> 
        </label>
		</h4>    
    
    
    
    	        
        <p>
    	<label>
		Kategori Type
        </label>
        <input class="text" type="text" name="kategori" id="kategori" value="<?php echo $row['kategori'];?>" /> 
		</p>
        
        <p>
    	<label>
        Jenis <?php echo $row['jenis'];?>
        </label><br />
        <select name="jenis" id="jenis" value="" class="status">
          <option value="text">Text</option>
          <option value="warna"  <?php if($row['jenis']=="warna") {?>selected="selected"<?php } ?>>Warna</option>
          <option value="gambar" <?php if($row['jenis']=="gambar") {?>selected="selected"<?php } ?>>Gambar</option>
        </select> 
		</p>
        
       <p id="tulisan">
    	<label>
        Text Produk
        </label>
        <input class="text" type="text" name="type" id="type" value="<?php echo $row['type']; ?>" /> 
		</p>
        

       	<p id="uploadfile">
    	<label id="coba1">
       	Upload File 
        </label><br />
        
		<input type="text" class="browse_crop" name="image1" id="image1" size="50" value="<?php echo $row['namafile'];?>" />
        <button class="izy_browse south" title="Browse Image / Telusuri Gambar" name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;"></button>
        <button class="izy_crop south" title="Crop / Krop" name="tombolcrop" id="tombolcrop" onclick="$('#postcrop').show(); $('#tombolcrop').hide(); $('#tutupcrop').show(); return false;"></button>
        <button class="izy_closecrop south" title="Close Crop / Tutup Krop" name="tutupcrop" id="tutupcrop" onclick="$('#postcrop').hide(); $('#tombolcrop').show(); $('#tutupcrop').hide(); return false;"></button>



        <script type="text/javascript" src="include/mcimage/js/mcimagemanager.js"></script>   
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
        </p>
        
 
		<div class="grid_3 alpha" id="warnatype">
        <p>
    	<label>
       	Warna  <br />
        </label>
		<input name="color" type="text" id="color"  value="<?php if($row['color']==""){echo ""; }else{echo $row['color']; }?>" />
		<input name="id" type="hidden" id="id"  value="<?php echo $_GET['type']; ?>" />
        </p>       
       	<div id="picker"></div>        
        </div> 
        
        
        <div class="clear"></div>

</fieldset>	
</form>
</div>
<div class="clear"></div>
