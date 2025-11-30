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
window.onload = function()
{
	var oFCKeditor = new FCKeditor( 'description' ) ;
	oFCKeditor.Height = 300;
	oFCKeditor.BasePath	= "js/editor/" ;
	oFCKeditor.ReplaceTextarea() ;
	
	oFCKeditor1.Height = 300;
	oFCKeditor1.BasePath	= "js/editor/" ;
	oFCKeditor1.ReplaceTextarea() ;
}


</script>

<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_content WHERE id='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);
?>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.min.js"></script>

<script type="text/javascript" >
function ganti_gambar(){
var namaimage = $('#image1').attr("value");
$("#ori").val(namaimage);
$('#frame1').html('<img src ="'+namaimage+'" id="thumb" style="border:10px solid #ccc">');
alert($("#ori").attr('value'));	
}

$(document).ready(function() {
	var gambar = $("#ori").attr("value");
			alert(gambar);
	$(".iframe").fancybox({
			'title'			: this.title,
			'width'			: 520,
			'height'		: 480,
			'href'			: 'query/image.php?gambar='+gambar,
			'type'			: 'iframe',
			'modal'			: true,
	});
	

$("#inputDate").mask("99-99-9999");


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

// Jika berhasil divalidasi, Eksekusi


SubmittingForm=function() { // 1. Buat Validasi 

	var id		    	= <?php echo $_GET['id']; ?>;
	var judul	    	= $('#judul').attr('value');
	var oFCKeditor 		= FCKeditorAPI.GetInstance('description');
	var description		= oFCKeditor.GetData();
	var simple			= $('#simple').val();
	var namafile     	= $('#image1').val();
	var inputDate     	= $('#inputDate').val();
	var status	     	= $('#status').attr('value');
	var path	     	=  $('#path').attr('value');
	var ori		     	=  $('#ori').attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateContent.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			dataType: "html", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "id="+id+"& inputDate="+inputDate+"& path="+path+"& judul="+ encodeURIComponent(judul)+"& namafile="+encodeURIComponent(namafile)+"& description="+encodeURIComponent(description)+"& simple="+encodeURIComponent(simple)+"& status="+encodeURIComponent(status)+"& ori="+encodeURIComponent(ori),
			success: function(){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan',"Pesan");
				that.busy('hide');
			}
		});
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
            category: {
                required: true,
                rangelength: [2, 25]
            },
			keterangan: {
                required: true,
            },
			namafile: {
                required: true,
            },
			status: {
                required: true,
            },
},
        messages: {
            category: {
               	required: "Perlu diisi",
                rangelength: "Panjang Nama Menu harus diisi dari 2 - 120 huruf"
            },
            keterangan: {
                required: "Perlu diisi",
            },
            status: {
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


</script> 



<div class="dashboard">

<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Update Data Content</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" title="Save / Simpan" type="submit" name="submit" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewcatcontent&path=<?php echo $_GET['path']; ?>'; return false;"></button>

</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1" style="margin:0px; padding:0px;">
		<p>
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
          from tb_catcontent as node
        left outer 
          join tb_catcontent as up1 
            on up1.id = node.parent_id  
        left outer 
          join tb_catcontent as up2
            on up2.id = up1.parent_id  
        left outer 
          join tb_catcontent as up3
            on up3.id = up2.parent_id
        WHERE node.id='".$_GET['path']."'
        order
            by node_name";
           $qrybread=mysql_query($sqlbread);
           $row_bread=mysql_fetch_assoc($qrybread);
        ?>
        
              <?php echo "<a href='?mod=viewcatcontent&amp;path=0'>".Parent."</a>"; ?> 
              <?php if($_GET['path']<>$row_bread['up3_id']){ 
                        echo "&raquo;<a href='?mod=viewcatcontent&amp;path=".$row_bread['up3_id']."'>".$row_bread['up3_name']."</a>"; }else{ 
                        echo "&raquo;". $row_bread['up3_name']; } ?> 
        
              <?php if($row_bread['up3_name']!=""){ echo "&raquo;"; } ?>
        
          <?php if($_GET['path']<>$row_bread['up2_id']){ 
                        echo "<a href='?mod=viewcatcontent&amp;path=".$row_bread['up2_id']."'>".$row_bread['up2_name']."</a>"; }else{ 
                        echo $row_bread['up2_name']; } ?> 
        
              <?php if($row_bread['up2_name']!=""){ echo "&raquo;"; } ?>
        
          <?php if($_GET['path']<>$row_bread['up1_id']){ 
                        echo "<a href='?mod=viewcatcontent&amp;path=".$row_bread['up1_id']."'>".$row_bread['up1_name']."</a>"; }else{ 
                        echo $row_bread['up1_name']; } ?> 
        
              <?php if($row_bread['up1_name']!=""){ echo "&raquo;"; } ?>
        
          <?php if($_GET['path']<>$row_bread['node_id']){ 
                        echo "<a href='?mod=viewcatcontent&amp;path=".$row_bread['node_id']."'>".$row_bread['unode_name']."</a>"; }else{ 
                        echo "<a href='?mod=viewcatcontent&amp;path=".$row_bread['node_id']."'>".$row_bread['node_name']."</a>"; } ?> 
		</p>
        
        <div class="grid_8">
            <p>
            <label>
            Judul
            </label><br />
            <input name="judul" type="text" class="text" id="judul" value="<?php echo $row['name'];  ?>" size="70" maxlength="50" /> 
            <input name="path" type="hidden" class="text" id="path"value="<?php echo $_GET['path'];  ?>" />
            </p>

            <p>
            <label>
            Ringkasan Artikel
            </label>
            <textarea name="simple" style="width:98%" cols="50" rows="4" id="simple"><?php echo stripslashes($row['simple']);  ?></textarea>  
            </p>
        </div>
        
        <div class="grid_4">
            <p>
            <label>
            Tanggal
            </label><br />
            <input name="inputDate" type="text" class="inputDate" id="inputDate" value="<?php echo ddmmyyyy($row['tanggal']); ?>" />
            </p>
            
    
            <p>
            <label>
            Status 
            </label><br />
            <select name="status" id="status" class="status">
            <option value="Y" <?php if($row['status']=="Y"){ ?> selected="selected"<?php } ?>>Y</option>
            <option value="N" <?php if($row['status']=="N"){ ?> selected="selected"<?php } ?>>N</option>
            </select> 
            </p>
        
        </div>
        
   <div class="grid_4">
  <table width="55%">
    <tr>
      <td><label> Gambar <span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
        <input type="hidden" class="text" name="image1" id="image1" size="50" value="<?php echo $row['images'];?>" onchange="ganti_gambar();" />
        <input type="hidden" class="text" name="ori" id="ori" size="50" value="<?php echo $row['images_large'];?>" />
        <script type="text/javascript" src="common/mcimage/js/mcimagemanager.js"></script>
        <span name="iframe" class="iframe" id="iframe" style="cursor:pointer"><img src="images/but_crop.png" /></span>
     </label></td>
    </tr>
    <tr>
      <td><span id="frame1" > <img style="border:10px solid #ccc; margin:0px; padding:0px;" id="thumb" width="180" height="160" src="<?php echo $row['images'];?>" /> </span></td>
    </tr>
  </table>
</div>
        
		<div class="clear"></div>
                
</fieldset>
        
        <p>
		<textarea name="description" cols="50" rows="4" id="description"><?php echo stripslashes($row['description']);  ?></textarea>  
		</p>
</form>
</div>
<div class="clear"></div>
