<script type="text/javascript" src="jquery.js"></script>
<link href="ajaxfileupload.css" type="text/css" rel="stylesheet">
<script type="text/javascript" src="ajaxfileupload.js"></script>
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
				url:'doajaxfileupload.php',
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
							$("#formupload").hide();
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

<img id="loading" src="loading.gif" style="display:none;">
<form name="form" id="formupload" action="" method="POST" enctype="multipart/form-data">
<input id="fileToUpload" type="file" size="45" name="fileToUpload" class="input">
<button class="button" id="buttonUpload" onClick="return ajaxFileUpload();">Upload</button>
</form>    	

<div id="hasil"></div>
<input type="hidden" name="namafile" id="namafile" />
    
