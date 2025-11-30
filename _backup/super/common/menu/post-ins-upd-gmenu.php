<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_gmenu WHERE id='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);
?>

<script type="text/javascript" >
$(document).ready(function() {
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

?> // Tahap 1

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
	var groupmenu    	= $('#groupmenu').attr('value');
	var keterangan     	= $('#keterangan ').attr('value');
	var urut	     	= $('#urut ').attr('value');
	var url		     	= $('#url ').attr('value');
	var namafile     	= $('#namafile').attr('value'); // Tahap 3
	var status	     	= $('#status ').attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateGmenu.php",   // Tahap 4
			data: "id="+ id +"& groupmenu="+encodeURIComponent(groupmenu)+"& url="+encodeURIComponent(url)+"& keterangan="+encodeURIComponent(keterangan)+"&status="+encodeURIComponent(status)+"&namafile="+encodeURIComponent(namafile)+"&urut="+encodeURIComponent(urut),
			success: function(){
				jAlert('Data sudah berhasil disimpan', 'Pesan');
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
            groupmenu: {
                required: true,
                rangelength: [2, 25]
            },
			keterangan: {
                required: true,
            },
},
        messages: {
            groupmenu: {
               	required: "Perlu diisi",
                rangelength: "Panjang Group Menu harus diisi dari 2 - 120 huruf"
            },
            keterangan: {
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
<h3>Entry Group menu</h3>
</div>

<div class="grid_2">
<p>
<input type="submit" class="tombol" name="submit" value="submit" id="izy_submit"/>
<button onclick="window.location='?mod=viewgmenu'; return false;">View</button>
</p>
</div>
<div class="clear"></div>

<fieldset class="formcss1">
		<p>
    	<label>
       	Group menu
        </label>
        <input name="groupmenu" type="text" class="text" id="groupmenu" value="<?php echo $row['groupmenu']; ?>">
		</p>
        
        <p>
    	<label>
       	Keterangan
        </label>
        <textarea style="width:98%" name="keterangan" cols="50" rows="3" class="text" id="keterangan"><?php echo $row['keterangan']; ?></textarea> 
		</p>
        
        <p>
    	<label>
       	<span class="label-lapis1">Urutan</span>
    	<span class="label-lapis2"></span>        </label>
        <input name="urut" type="text" class="text" id="urut" value="<?php echo $row['urut']; ?>" size="2">
		</p>
        
        <p>
    	<label>
       	<span class="label-lapis1">Url Link</span>
    	<span class="label-lapis2"></span>        </label>
        <input name="url" type="text" class="text" id="url" value="<?php echo $row['url']; ?>" size="2">
		</p>
        
        <p>
    	<label>
       	<span class="label-lapis1">Status</span>
    	<span class="label-lapis2"></span>        </label>
        <select name="status" id="status">
        <option value="Y" <?php if($row['status']=="Y"){ ?>selected="selected" <?php } ?>>Y</option>
        <option value="N" <?php if($row['status']=="N" or $row['status']=="" ){ ?>selected="selected"<?php } ?>>N</option>
        </select> 
		</p>
        
		<p>
    	<label>
       	Upload File 
        </label>
        
        <input type="hidden" name="namafile" id="namafile" value="<?php echo $row['namafile']; ?>"/>
        <?php
		if($row['namafile']==""){
        echo '<span id="hasil" style="vertical-align:text-top"> </span>';
		}else{
		echo "<span id='hasil'>".$row['namafile']."</span>";
		}
		?>	
		<input type="file" name="fileToUpload" id="fileToUpload" size="50" onChange="return ajaxFileUpload();" />
        <img style="cursor:pointer" src="images/but_del.gif" id="tombolhapus" name="tombolhapus" />
        </p>
        

</fieldset>
</form>

</div>
<div class="clear"></div>

