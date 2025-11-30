<script type="text/javascript" src="common/crop/plugin/script.js"></script>
<link href="common/crop/plugin/jquery-ui-1.css" rel="Stylesheet" type="text/css"> 
<link href="common/crop/plugin/jquery.css" rel="Stylesheet" type="text/css"> 
<!-- 
<script type="text/javascript" src="common/crop/plugin/jquery-1.js"></script> 
-->
<script type="text/javascript" src="js/editor/fckeditor.js"></script>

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


function ClearContent()
{
    var oEditor = FCKeditorAPI.GetInstance('description');
    oEditor.SetHTML("");
}
</script>

<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_kurir WHERE id='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);
?>

<script type="text/javascript" >
$(document).ready(function() {
$("#postcrop").hide();
$("#tutupcrop").hide();


$('#tombolhapus').click(function(){
      $.get("query/hapusfile.php", {
		func: "fileToUpload",
		namafile: $('#namafile').val(),
      }, function(response){
		$("#namafile").val("");
		$("#tombolhapus").hide();
		$("#hasil").hide();
		$("#fileToUpload").show();
        //setTimeout("finishAjax('result_1', '"+escape(response)+"')", 400);
      });
	  
	});	 // Tahap 2	

// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { 
	var id		 		= <?php echo $_GET['id'];?>;
	var nama    		= $('#nama').attr('value');
	var oFCKeditor 		= FCKeditorAPI.GetInstance('description');
	var description 	= oFCKeditor.GetData();
	var status 			= $('#status').val();	
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			
			var that = $("#izy_submit").busy(); 
			$.ajax({
				type: "POST",
				url: "query/updateKurir.php",   // Tahap 4
				data: "id="+id+"&nama="+encodeURIComponent(nama)+"& status="+encodeURIComponent(status)+"& description="+encodeURIComponent(description), // Tahap 4
				success: function(){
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
            nama: {
                required: true,
                rangelength: [2, 25]
            },
			namamodule: {
                required: true,
            },
},
        messages: {
			nama: {
                required: "Perlu diisi",
            },
            posisi: {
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
<h3>Update Kurir</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewkurir'; return false;"></button>
</p>
</div>
<div class="clear"></div>

<fieldset class="formcss1">
		<p>
    	<label>
       	Nama
        </label>
        <input name="nama" type="text" class="text" id="nama" value="<?php echo $row['nama']; ?>">
		</p>
        
        <p>
    	<label>
        Status
        </label>
        <select name="status" id="status">
        <option value="Y" <?php if($row['status']=="Y"){ ?>selected="selected" <?php } ?>>Yes</option>
        <option value="N" <?php if($row['status']=="N" or $row['status']=="" ){ ?>selected="selected"<?php } ?>>No</option>
        </select> 
		</p>
        
       	<p>
       	<label>Keterangan</label>
    	<textarea name="description" id="description" cols="45" rows="5"><?php echo stripslashes($row['keterangan']);?></textarea>
		</p>

</fieldset>
</form>

</div>
<div class="clear"></div>

