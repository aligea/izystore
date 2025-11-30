<?php
$sql="SELECT * FROM tb_setting WHERE id='1'";
$qry=mysql_query($sql);
if(mysql_num_rows($qry)>0){$setting=mysql_fetch_array($qry);}
?>

<script type="text/javascript" >
function ganti_gambar(){
var namaimage = $('#image1').attr("value");
$('#frame1').html('<img src ="'+namaimage+'" id="thumb" style="border:10px solid #ccc" width="180" height="180">');	
}

function ganti_favicon(){
var namaimage = $('#image2').attr("value");
$('#frame2').html('<img src ="'+namaimage+'" id="thumb" style="border:5px solid #ccc" width="25" height="25">');	
}

$(document).ready(function() {
	$("#add").click(function(){
		if($("#add").attr('value')==0){
		$("#add").val('1');
		$("#add").attr('checked','checked');
		}else{
		$("#add").val('0');
		$("#add").removeAttr('checked','checked');
		}
	})
	
SubmittingForm=function() { 
	var email    		= $('#email').attr('value');
	var facebook		= $('#facebook').attr('value');
	var twitter			= $('#twitter').attr('value');
	var nama     		= $('#nama').attr('value');
  	var alamat			= $("#alamat").attr('value');
  	var kota			= $("#kota").attr('value');
  	var telpon			= $("#telpon").attr('value');
  	var format			= $("#formatform").attr('value');
  	var digit			= $("#digit").attr('value');
  	var pengumuman		= $("#pengumuman").attr('value');
  	var quotes			= $("#quotes").attr('value');
	var under			= $('input:radio[name=under]:checked').val();	
	var logo	     	= $('#image1').attr('value'); // Tahap 3 Sisipkan nama variabel
	var radioM			= $("input[name='radio_name']:checked").val();
	var favico	     	= $('#image2').attr('value'); // Tahap 3 Sisipkan nama variabel
	var metakey	     	= $('#metakey').attr('value'); // Tahap 3 Sisipkan nama variabel
	var metatitle     	= $('#metatitle').attr('value'); // Tahap 3 Sisipkan nama variabel
	var metadesc     	= $('#metadesc').attr('value'); // Tahap 3 Sisipkan nama variabel
	var add		     	= $('#add').attr('value'); // Tahap 3 Sisipkan nama variabel
	var path_user		= $('#path_user').attr('value');
	var fax		= $('#fax').attr('value');
	var google_analytics		= $('#google_analytics').attr('value');
	
	jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
			if(r)
			var that = $("#izy_submit").busy(); 
			$.ajax({
			type: "POST",
			url: "query/updateSetting.php", 
			data: "email="+encodeURIComponent(email) +"&offline="+encodeURIComponent(radioM)+"& under="+encodeURIComponent(under)+"& nama="+encodeURIComponent(nama) + "& alamat=" +encodeURIComponent(alamat) +"& kota=" +encodeURIComponent(kota) +"& telpon="+encodeURIComponent(telpon) +"& format="+encodeURIComponent(format)+"& digit="+encodeURIComponent(digit)+"& favico=" +encodeURIComponent(favico)+"& logo=" +encodeURIComponent(logo)+"& pengumuman=" +encodeURIComponent(pengumuman)+"& quotes=" +encodeURIComponent(quotes)+"& metakey=" +encodeURIComponent(metakey)+"& metatitle=" +encodeURIComponent(metatitle)+"& metadesc=" +encodeURIComponent(metadesc)+"& add=" +encodeURIComponent(add)+ "&facebook=" + encodeURIComponent(facebook)+"&twitter=" + encodeURIComponent(twitter) + "&path_user=" + path_user + "&fax=" + fax + "&google_analytics=" + google_analytics,  
			success: function(){
				jAlert('Data sudah berhasil diupdate', 'Pesan');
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
            nama: {
                required: true,
            },
            alamat: {
                required: true,
            },
            kota: {
                required: true,
            },
            email: {
                required: true,
                email: true,
            },
            telpon: {
                required: true,
            },
            format: {
                required: true,
            },
            digit: {
				number:true,
                required: true,
            },
            metakey: {
                required: true,
            },
            metadesc: {
                required: true,
            },
            metatitle: {
                required: true,
            },
},
        messages: {
            nama: {
                required: "Perlu diisi",
            },
            alamat: {
                required: "Perlu diisi",
            },
            kota: {
                required: "Perlu diisi",
            },
            email: {
                required: "Perlu diisi",
                email: "Masukkan alamat email yang benar.",
            },
            telpon: {
                required: "Perlu diisi",
            },
            format: {
                required: "Perlu diisi",
            },
            digit: {
                required: "Perlu diisi",
                number: "Hanya boleh diisi angka",
            },
            metakey: {
                required: "Perlu diisi",
            },
            metadesc: {
                required: "Perlu diisi",
            },
            metatitle: {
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

<script type="text/javascript">  // Tahap 5 Sisipkan seluruh javascript ini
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
				url:'query/uploadFile.php?mod=setting',  // Tahap 6, Ubah isi nilai mod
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

<script type="text/javascript">  // Tahap 5 Sisipkan seluruh javascript ini
	function ajaxFileUpload2() // --- Step A
	{
		$("#loading")
		.ajaxStart(function(){
			$(this).show();
		})
		.ajaxComplete(function(){
			$(this).hide();
		});

		$.ajaxFileUpload  // --- Step B
		(
			{
				url:'query/uploadFile2.php?mod=favico',  // Tahap 6, Ubah isi nilai mod   --- Step C
				secureuri:false,
				fileElementId:'fileToUpload2', // --- Step D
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
							var hasil = document.getElementById("hasil2").innerHTML = data.namafile; // --- Step E
							$("#fileToUpload2").hide();	// --- Step F
							$("#hasil2").show();	 // --- Step G
							$("#tombolhapus2").show(); // --- Step I
							$("#namafile2").val(hasil); // --- Step J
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
<div class="grid_14">
<h2 style="margin:0px 0px 0px 10px; padding:0px;">Company Setting</h2>
</div>
<div class="grid_2" align="right">
<button type="submit" class="izy_submit east" name="submit" title="Simpan / Save" id="izy_submit" ></button>
</div>

<div class="clear"></div>
	
							<fieldset class="formcss1">
                            <div class="grid_8">
								<p>
									<label>Nama : </label>
									<input name="nama" type="text" class="text" id="nama" value="<?php echo $setting['nama']; ?>" />
								</p>
								<p>
							    <label>Alamat : </label>
							    <input name="alamat"  type="text" class="text" id="alamat" value="<?php echo $setting['alamat']; ?>" />
								</p>
								<p>
							    <label>Email : </label>
							    <input name="email" type="text" class="text" id="email"  value="<?php echo $setting['email']; ?>"/>
								</p>
                                <p>
							    <label>Facebook : </label>
							    <input name="facebook" type="text" class="text" id="facebook"  value="<?php echo $setting['facebook']; ?>"/>
								</p>

								<p>
							    <label>twitter : </label>
							    <input name="twitter" type="text" class="text" id="twitter"  value="<?php echo $setting['twitter']; ?>"/>
								</p>
								<p>
							    <label>Kota : </label>
							    <input name="kota"  type="text" class="text" id="kota" value="<?php echo $setting['kota']; ?>" />
								</p>
								
							    <p>
								<label>Pengumuman : </label>
                                  <textarea name="pengumuman" cols="5" rows="3" class="text" id="pengumuman"><?php echo $setting['pengumuman']; ?></textarea>
								</p>
                                							    <p>
								<label>Quotes : </label>
                                  <textarea name="quotes" cols="5" rows="3" class="text" id="quotes"><?php echo $setting['quotes']; ?></textarea>
								</p>

                            </div>
                            <div class="grid_8">
                            <p>
                        <label> Fav Icon <span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image2','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
                                <input type="hidden" class="text" name="image2" id="image2" size="50" value="<?php echo $setting['favico'];?>" onchange="ganti_favicon();" />
                                <script type="text/javascript" src="common/mcimage/js/mcimagemanager.js"></script>
                              </label><span id="frame2" > <img style="border:5px solid #ccc; margin:0px; padding:0px;" id="thumb" width="25" height="25" src="<?php echo $setting['favico'];?>" /> </span>
                          </p>
                            
                            <p>
							<label>Status Website : 
								<input name="under" type="radio" id="under_0" style="width:0px;" value="offline" 
                                <?php if($setting['under']=="offline"){ ?>checked="checked" <?php } ?> />
							  Maintenance</label>
							<label>
								<input type="radio" name="under" value="online" id="under_1" style="width:0px;"
                                <?php if($setting['under']=="online"){ ?>checked="checked" <?php } ?> />
								 Website Online</label>
							</p>

                            <table width="60%" class="m-top10" cellpadding="0" cellspacing="0"><tr>
                               <td align="left"><input type="checkbox" id="add" name="add" value="0" <?php if($setting['setadd']==1){echo 'checked="checked"';}?>/></td>			
                               <td><label>View Additional Images</label></td>
                            </tr></table>   

								<p>
								<label>Invoice No. Start From : </label><br />
								<input name="digit"  type="text" class="text" id="digit" value="<?php echo $setting['digit']; ?>" size="5" />
								</p>
                            

								<p>
							    <label>Telpon : </label>
							    <span style="line-height:18px">
							    <input name="telpon"  type="text" class="text" id="telpon" value="<?php echo $setting['telpon']; ?>" />
							    </span></p>
                                
								<p>
							    <label>Fax : </label>
							    <span style="line-height:18px">
							    <input name="fax"  type="text" class="text" id="fax" value="<?php echo $setting['fax']; ?>" />
							    </span></p>
                                
							    <!--<p>
								<label>Gambar 1 : </label>
                                  <input name="gambar1"  id="gambar1" value="<?php echo $setting['image1']; ?>" style="width:93%"> <span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','gambar1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
								</p>
                                
							    <p>
								<label>Gambar 2 : </label>
                                  <input name="gambar2"  class="text" id="gambar2" value="<?php echo $setting['image1']; ?>" style="width:93%"><span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','gambar2','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
								</p>
                                
							    <p>
								<label>Gambar 3 : </label>
                                  <input name="gambar3"  class="text" id="gambar3" value="<?php echo $setting['image3']; ?>" style="width:93%"><span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','gambar3','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
								</p>
                                
							    <p>
								<label>Gambar 4 : </label>
                                  <input name="gambar4"  class="text" id="gambar4" value="<?php echo $setting['image4']; ?>" style="width:93%"><span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','gambar4','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
								</p>-->
							    <p>
								<label>Logo : </label>
                                  <input name="gambar4"  class="text" id="image1" value="<?php echo $setting['logo']; ?>" style="width:92%"><span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
								</p>
                                
							<!--<table width="55%">
                            <tr>
                              <td><label> Gambar <span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image1','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
                                <input type="hidden" class="text" name="image1" id="image1" size="50" value="<?php //echo $setting['logo'];?>" onchange="ganti_gambar();" />
                                <script type="text/javascript" src="common/mcimage/js/mcimagemanager.js"></script>
                              </label></td>
                            </tr>
                            <tr>
                              <td><span id="frame1" > <img style="border:10px solid #ccc; margin:0px; padding:0px;" id="thumb" width="180" height="180" src="<?php //echo $setting['logo'];?>" /> </span></td>
                            </tr>
                          </table>-->


								<p>
							    <label>Meta Keyword : </label>
							    <input name="metakey"  type="text" class="text" id="metakey" value="<?php echo $setting['metakey']; ?>" />
								</p>
								
								<p>
							    <label>Meta Title : </label>
							    <input name="metatitle"  type="text" class="text" id="metatitle" value="<?php echo $setting['metatitle']; ?>" />
								</p>
								
								<p>
							    <label>Meta Description : </label>
							    <input name="metadesc"  type="text" class="text" id="metadesc" value="<?php echo $setting['metadesc']; ?>" />
								</p>
                                
                                <p>
							    <label>Google Analytics : </label>
							    <textarea name="google_analytics" class="text" id="google_analytics"><?php echo stripcslashes($setting['google_analytics']);?></textarea>
								</p>
                                
                                <p>
							    <label>Template Description : </label>
                                <select name="path_user" id="path_user">
                                <?php
									$dir = "../template";
									$dirList = scandir($dir);
									foreach($dirList as $content){
										if($content != "." && $content != ".."){
											if($content == $setting['path_user'])
												echo("<option selected='selected'>" . $content . "</option>");
											else
												echo("<option>" . $content . "</option>");
										}
									}
								?>
                                </select>
								</p>
								
                                
                            </div>
                            

							
							</fieldset>
						</form >
 </div>