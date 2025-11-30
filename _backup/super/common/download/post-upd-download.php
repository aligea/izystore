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
	
	
}


function ClearContent()
{
    var oEditor = FCKeditorAPI.GetInstance('description');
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

	if(arrayDate[1]>12){

		return false

	}



	if(arrayDate[0]>32){

		return false

	}

	return true;

  }  

  return false; //any other values, bad date

});    


// Jika berhasil divalidasi, Eksekusi
// Validate signup form
// 4. Sesuaikan Form input dengan Nama ID dan Name yang dibawah 
// 5. Form yang dibawah sudah disesuaikan input nya
// 6. Script untuk Insert, Update dan delete sudah diganti (*.php)


});


function finishAjax(id, response) {
  $('#wait_1').hide();
  $('#'+id).html(unescape(response));
  $('#'+id).fadeIn();
}
  $(function() {
    $('.coba').tipsy({gravity: 'n'});
  });

$(document).ready(function(){
	$("#jenis_download").change(function(){
		if($(this).val() == "1"){
			$("#panel_url").show();
			$("#panel_browse").hide();
		}
		else if($(this).val() == "2"){
			$("#panel_browse").show();
			$("#panel_url").hide();
		}
		else{
			$("#panel_browse").hide();
			$("#panel_url").hide();
		}
	});
});

function showJA(pesan){
	$("#loadinfo").html(pesan);
}
function clearContent(){
	$("#panel_browse").hide();
	$("#panel_url").hide();
}

</script>
<?php
	$sql = "SELECT * FROM tb_download WHERE id = " . $_GET["id"];
	$res = mysql_query($sql);
	$row = mysql_fetch_array($res);
?>
<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="common/download/submitUpdDownload.php" enctype="multipart/form-data" target="iframesubmit" onsubmit='showJA("Please Wait...")'>
<div class="grid_14 alpha m-left10">
<h3>Update Download <span id="loadinfo"></span></h3>
</div>

<div class="grid_2" align="right">
<p>
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewdownload'; return false;"></button>

</p>
</div>
<div class="clear"></div>
	

<fieldset class="formcss1">
        <input name="id" type="text" class="inputDate" id="id" value="<?php echo $_GET["id"]; ?>" style="display:none;" />
    	<p>
        <label>
       	Tanggal<br />
        </label>
        <?php
			$tgl = explode("-", $row["tanggal"]);
			$tglBaru = $tgl[2] . "-" . $tgl[1] . "-" . $tgl[0];
		?>
        <input name="inputDate" type="text" class="inputDate" id="inputDate" value="<?php echo $tglBaru; ?>" />		
        </p>
               
        <p>
    	<label>
       	Judul
        </label><br />
        <input class="text" type="text" name="judul" id="judul" value="<?php echo($row["judul"]); ?>" /> 
		</p>
        
        <p>
    	<label>
       	Url Sekarang
        </label><br />
        <input class="text" type="text" name="urlnow" id="urlnow" value="<?php echo($row["namafile"]); ?>" disabled="disabled" /> 
		</p>
        
        <p>
    	<label>
       	Jenis
        </label><br />
        <select name="jenis_download" id="jenis_download">
        	<option selected="selected">[.. Pilih Jenis download ..]</option>
        	<option value="1">Url Link</option>
        	<option value="2">Upload file</option>
        </select>
		</p>
        
        <p id="panel_url" style="display:none;">
    	<label>
       	Url link
        </label><br />
        <input class="text" type="text" name="namafile" id="namafile" /> 
		</p>
        
        <p id="panel_browse" style="display:none;">
    	<label>
       	Browse file
        </label><br />
        <input class="browse fleft m-right10" type="file" name="namauploadfile" id="namauploadfile" style="width:93.5%" />
        <div class="clear"></div>
		</p>
        
        <p>
        <label> 
       	Kategori
        </label><br />
        <select name="kategori" id="kategori" class="kategori" style="">
        <option value="0">Pilih Kategori</option>
        <?php 
		$sqlkat="select * from tb_katdownload order by kategori ASC";
		$qrykat=mysql_query($sqlkat);
		
		while($rowkat=mysql_fetch_array($qrykat)){
			if($rowkat['id'] == $row["kategori"])
				echo("<option value='" . $rowkat["id"] . "' selected='selected'>" . $rowkat["kategori"] . "</option>");
			else
				echo("<option value='" . $rowkat["id"] . "'>" . $rowkat["kategori"] . "</option>");
		}
		?>
        </select>  
		</p>
        
</fieldset>
<textarea name="description" cols="50" rows="4" id="description"><?php echo($row["keterangan"]); ?></textarea>
</form>
<iframe name="iframesubmit" src="#" style="display:none;"></iframe>
</div>
<div class="clear"></div>
