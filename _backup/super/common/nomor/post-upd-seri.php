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

<script type="text/javascript" >
$(document).ready(function() {
SubmittingForm=function() { 
	var nomorseri    	= $('#nomorseri').attr('value');
	var status 			= $("#status").attr('value');	
	var urut	 		= $("#urut").attr('value');	  // tambah Upload
	
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)		
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateSeri.php", // 3. Thapa 3
			data: "id="+encodeURIComponent(<?php echo $_GET['id']; ?>)+"&nomorseri="+ encodeURIComponent(nomorseri)+"&nomorseri="+ encodeURIComponent(nomorseri)+"& status="+encodeURIComponent(status), // Tahap 4
			success: function(r){
				jAlert('Data sudah berhasil disimpan'+r, 'Pesan');
				$(':text, :password, :file', '#simpan').val('');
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
            nomorseri: {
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
            nomorseri: {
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

<!-- 
1. Tambahkan script diatas
2. hapus Javascript Function untuk semua 
3. Hapus Upload File html
4. Upload script php di baris Upload file
-->
<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_module_kartu WHERE id='".$id."'";
$qry=mysql_query($sql);
$rownomorseri=mysql_fetch_array($qry);
?>

<script type="text/javascript" >
$(document).ready(function() {
$("#postcrop").hide();
$("#tutupcrop").hide();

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
		namafile: $('#image1').val(),
      }, function(response){
		$("#image1").val("");encodeURIComponent(nomorseri)
		$("#tombolhapus").hide();
		$("#hasil").hide();
		$("#fileToUpload").show();
        //setTimeout("finishAjax('result_1', '"+escape(response)+"')", 400);
      });
	  
	});	 // Tahap 2	


// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var nomorseri    	= $('#nomorseri').attr('value');
	var status 			= $("#status").attr('value');	
	var urut	 		= $("#urut").attr('value');	  // tambah Upload
	var id		 		= <?php echo $_GET['id']; ?>;	  // tambah Upload
	
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/updateSeri.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "nomorseri="+ encodeURIComponent(nomorseri)+"&id="+ encodeURIComponent(id)+"&nomorseri="+ encodeURIComponent(nomorseri)+"& status="+encodeURIComponent(status), // Tahap 4
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan'+r, 'Pesan');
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
            kartu: {
                required: true,
            },
            type: {
                required: true,
            },
			operator: {
                required: true,
            },
            status: {
                required: true,
            },
},
        messages: {
            kartu: {
               	required: "Perlu diisi",
            },
            type: {
               	required: "Perlu diisi",
            },
            operator: {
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
<h3>Update Nomor seri</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewseri'; return false;"></button>
</p>
</div>
<div class="clear"></div>
<fieldset class="formcss1">
        <p>
    	<label>
		Nomor seri
        </label>
        <input class="text" type="text" name="nomorseri" id="nomorseri" value="<?php echo substr($rownomorseri['ngmodule_name'],4,4); ?>" /> 
		</p>

        <p>
    	<label>
		Urut
        </label>
        <input class="text" type="text" name="urut" id="urut" value="<?php echo $rownomorseri['urut']; ?>" /> 
		</p>
	        
        <p>
    	<label>
       	Status
        </label><br />
		<select name="status" id="status" class="status">
    	  <option value="1" <?php if($rownomorseri['status']=='1') { ?> selected="selected" <?php } ?>>Yes</option>
    	  <option value="0" <?php if($rownomorseri['status']=='0') { ?> selected="selected" <?php } ?>>No</option>
  	    </select>    
		</p>
        
        
</fieldset>
</form>
</div>
<div class="clear"></div>

