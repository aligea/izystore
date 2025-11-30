<script type="text/javascript" >
$(document).ready(function() {
$("#tombolhapus").hide();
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
	  
	});	

	
	
// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var id				= $('#id').val()
	var keterangan     	= $('#keterangan ').attr('value');
	var namafile     	= $('#namafile').val();
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		$.ajax({
			type: "POST",
			url: "query/importCsv.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "keterangan="+ keterangan+"& namafile="+namafile+"&id="+id,
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil disimpan'+r, 'Pesan');
				$(':text, :password, :file', '#simpan').val('');  
				$("#keterangan").val("");
				$("#fileToUpload").show();
				$("#hasil").hide();
				$("#tombolhapus").hide();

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
            lokasi: {
                required: true,
            },
},
        messages: {
            lokasi: {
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
				url:'query/uploadCsv.php',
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
							if(data.msg=="application/vnd.ms-excel" || data.msg=="image/jpeg" || data.msg=="image/jpg" || data.msg=="image/gif" || data.msg=="image/png"){
							var hasil = document.getElementById("hasil").innerHTML = data.namafile;
							$("#fileToUpload").hide();	
							$("#hasil").show();	
							$("#tombolhapus").show();
							$("#namafile").val(hasil);
							}else{
							alert("Bukan File Nomor");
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
<h3>Upload Template CSV</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewuploadfile&gmenu=<?php echo $_GET['gmenu'];  ?>'; return false;"></button>

</p>
</div>
<div class="clear"></div>


<fieldset class="formcss1">
        <p>
    	<label>
       	Tanggal : 
        </label>
        <?php echo date("d-m-Y"); ?> 
		</p>
        
        
        <p>
    	<label>
       	<span class="label-lapis1">Upload File</span>
    	<span class="label-lapis2"></span>        </label><br />
        <input type="hidden" name="namafile" id="namafile" value=""/>
        <input type="hidden" name="id" id="id" value="<?php echo cegahInject($_GET['id']);?>" />
        <span id="hasil" style="vertical-align:text-top"> </span>
		<input type="file" name="fileToUpload" class="cssfile" id="fileToUpload" size="100" onChange="return ajaxFileUpload();" />	
        <img style="cursor:pointer; margin-right:20px; margin-bottom:-5px; margin-left:10px;" src="images/but_del.gif" id="tombolhapus" name="tombolhapus" />
        
    <div class="success" style="display: none;"></div>
		</p>
        
 
        <p>
    	<label>
       	Keterangan : 
        </label><br />
        <textarea id="keterangan" name="keterangan" style="width:700px;"></textarea>
		</p> 
 
      <fieldset style="background-color:#FBFBFB; border:1px solid #CCCCCC; width:680px;">
        <h4>Petunjuk Penggunaan</h4>
        <ol>
        	<li>Nama File sebaiknya dibedakan dengan tanggal misalnya : stok06042011.csv</li>
        	<li>Upload File dengan type file CSV</li>
            <li>Format File adalah sbb:<br />
              <strong>Nomor , harga, kartu, kota, keterangan</strong> </li>
            <li>Harga dan Pulsa diisi sebelum dikalikan Rp. 1000</li>
            <li>Format Tanggal adalah dd-mm-yyyy</li>
            <li>Kartu diisi dengan Operator yang sudah tersedia</li>
            <li>Lokasi diisi dengan S (u/ Sun plaza) dan J (u/ Jumhana)</li>
        </ol>
        </fieldset> 
        
        <div class="clear"></div>
                
</fieldset>	
</form>
</div>
<div class="clear"></div>
