<script src="../js/jquery-1.5.2.min.js" type="text/javascript"></script>
<script type="text/javascript" src="../js/jcrop/jquery.Jcrop.min.js"></script>
<script type="text/javascript">
function updateCoords(c) {
  $('#handw').show();
  $('#x').val(c.x);
  $('#y').val(c.y);
  $('#w').val(c.w);
  $('#h').val(c.h);
  $('#pich').html(c.h);
  $('#picw').html(c.w);
  $('#picx').html(c.x);
  $('#picy').html(c.y);
};


function checkCoords()
{
  if (parseInt($('#x').val())) return true;
  alert('Please select a crop region then press submit.');
  return false;
};

$(document).ready(function() { 
var api = $.Jcrop('#cropbox',{
onChange: updateCoords,
onSelect: updateCoords,
boxWidth: 500, 
boxHeight: 500,

}); 
api.setSelect([0,0,50,50]);
api.setOptions({allowResize: true});



  var isCtrl = false;
	$(document).keyup(function (e) {
		api.setOptions({ aspectRatio: 0 });
		api.focus();
		if(e.which == 17) isCtrl=false;
	}).keydown(function (e) {
		if(e.which == 17) isCtrl=true;
		if(e.which == 81 && isCtrl == true) {
			api.setOptions({ aspectRatio: 1 });
			api.focus();
		}
	});



$("#submit").click(function(){
  if (parseInt($('#x').val())){ 
		$x = $("#x").attr("value");  	
		$y = $("#y").attr("value");  	
		$w = $("#w").attr("value");  	
		$h = $("#h").attr("value"); 
		$src = $("#src").attr("value");
		$.ajax({
			type: "POST",
			url: "crop.php",  
			data:"x="+encodeURIComponent($x)+"& y="+ encodeURIComponent($y) +"& w="+encodeURIComponent($w)+"& h="+encodeURIComponent($h)+"& src="+encodeURIComponent($src), 
			success: function(r){
			$('#frame1', window.parent.document).html("<img src='"+r+"'/>");				
			$('#image1', window.parent.document).val(r);				
//				$('form#simpan').hide(function(){$('div.success').fadeIn();});
			parent.$.fancybox.close();
			}
		});
  
  }else{
  alert('Please select a crop region then press submit.');
  }
  return false;
});
	
 
}); 


function CloseCrop(){
parent.$.fancybox.close();
}
</script>

<?php
require('../include/imagemanipulation.php');
require('../class/module.php');
$src = ganti_kata("../images/","",$_GET["gambar"]);
$src_folder = '../../images/';
$thumb_folder = '../../images/thumbnails/'; 

?>


		<link rel="stylesheet" type="text/css" href="../css/style_crop.css" media="screen" />
		<link rel="stylesheet" type="text/css" href="../js/jcrop/jquery.Jcrop.css" media="screen" />
		
	
	<body id="main_frame">
		<div id="body">  
		<?php 
	  	//display original image information
	  	list($imgwidth, $imgheight, $imgtype, $imgattr) = getimagesize($src_folder.$src);
	  	
	  	//display current thumbnail information if exists
		  if (file_exists($thumb_folder . 'thumbnail.' . $src)) {
				list($thwidth, $thheight, $thtype, $athttr) = getimagesize($thumb_folder . 'thumbnail.'.$src);
				echo '<a href="'.$thumb_folder . 'thumbnail.'. $src .'" >Current Thumbnail</a>:  '.$thwidth.' x '.$thheight .'</p>';
			} else {
				echo 'Current Thumbnail: <em>none</em></p>';
			}
		?>
		
		<!-- image for Jcrop -->
		<img src="cropp.php?gambar=<?php echo $src_folder.$src; ?>&iwidth=<?php echo $imgwidth; ?>" id="cropbox" />
		<!-- selection dimentions -->
		<div id="handw" class="toggle" >Selection Dimentions<br /><span id="picw"></span> x <span id="pich"></span>
         | X: <span id="picx"></span> Y: <span id="picy"></span></div>
 
    <!-- form that Jcrop fills in -->
    <form id="jcropform" action="image.php?gambar=<?php echo $src; ?>" method="post" >
      <input type="hidden" id="x" name="x" />
      <input type="hidden" id="y" name="y" />
      <input type="hidden" id="w" name="w" />
      <input type="hidden" id="h" name="h" />
      <input type="hidden" id="src" name="src" value="<?php echo $src;?>" />
      <button name="submit" type="submit" class="submit" id="submit" >Create Thumbnail</button> 
    </form>
		</div>
		<a href="javascript:;" onClick="CloseCrop();">Close</a>
	</body>
