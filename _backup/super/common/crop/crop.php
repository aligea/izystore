<script type="text/javascript" src="CropZoom%20another%20Jquery%20Plugin_files/script.js"></script>
<link href="CropZoom%20another%20Jquery%20Plugin_files/jquery-ui-1.css" rel="Stylesheet" type="text/css"> 
<link href="CropZoom%20another%20Jquery%20Plugin_files/jquery.css" rel="Stylesheet" type="text/css"> 
<script type="text/javascript" src="CropZoom%20another%20Jquery%20Plugin_files/jquery-1.js"></script>
<script type="text/javascript" src="CropZoom%20another%20Jquery%20Plugin_files/jquery-ui-1.js"></script>
<script type="text/javascript" src="CropZoom%20another%20Jquery%20Plugin_files/jquery.js"></script>
<link rel="stylesheet" href="CropZoom%20another%20Jquery%20Plugin_files/style.css" type="text/css" media="screen">
<!--[if IE 6]><link rel="stylesheet" href="css/style.ie6.css" type="text/css" media="screen" /><![endif]-->
<!--[if IE 7]><link rel="stylesheet" href="css/style.ie7.css" type="text/css" media="screen" /><![endif]-->
<style type="text/css">
        #zoom,#rot{
            width:360px;
            margin:auto;
            height:25px;
}
</style>


<script type="text/javascript">
$(document).ready(function(){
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
	source:'gitar.jpg',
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
	var namafile = $("div.result img").attr("src");  // Andy
//				alert( namafile ); 
	});
});
		
		
$('#restore').click(function(){
$('.result').find('img').remove();
$('.result').find('.txt').show()
cropzoom.restore();
});
        
    });
</script>    <!-- sini -->
  
<style type="text/css">
	#img_to_crop{
		-webkit-user-drag: element;
		-webkit-user-select: none;
	}
</style>

                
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
<span class="button-wrapper" id="crop">
<span class="l"> </span>
<span class="r"> </span>
<a class="button" href="javascript:void(0)">Crop</a>
</span>

<span class="button-wrapper" id="restore">
    <span class="l"> </span>
    <span class="r"> </span>
    <a class="button" href="javascript:void(0)">Restore</a>
</span>

</div>                                        


