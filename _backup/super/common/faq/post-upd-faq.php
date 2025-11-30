<script type="text/javascript" src="js/editor/fckeditor.js"></script>
<script type="text/javascript">
	window.onload = function() {
		var oFCKeditor = new FCKeditor('tanya');
		var oFCKeditor1 = new FCKeditor('jawab');
		oFCKeditor.Height = 300;
		oFCKeditor.BasePath = "js/editor/";
		oFCKeditor.ReplaceTextarea();

		oFCKeditor1.Height = 300;
		oFCKeditor1.BasePath = "js/editor/";
		oFCKeditor1.ReplaceTextarea();
	}
	function ClearContent() {
		var oEditor = FCKeditorAPI.GetInstance('tanya');
		var oEditor1 = FCKeditorAPI.GetInstance('jawab');
		oEditor.SetHTML("");
		oEditor1.SetHTML("");
	}
</script>
<script type="text/javascript" >
	$(document).ready(function() {

		jQuery.validator.addMethod("validateDate", function(strValue, element) {

			var objRegExp = /^\d{1,2}(\-|\/|\.)\d{1,2}\1\d{4}$/

			//check to see if in correct format
			if (!objRegExp.test(strValue))
				return false;
			//doesn't match pattern, bad date
			else {
				var strSeparator = strValue.substring(2, 3)
				var arrayDate = strValue.split(strSeparator);
				//create a lookup for months not equal to Feb.
				var arrayLookup = {
					'01' : 31,
					'03' : 31,
					'04' : 30,
					'05' : 31,
					'06' : 30,
					'07' : 31,
					'08' : 31,
					'09' : 30,
					'10' : 31,
					'11' : 30,
					'12' : 31
				}
				var intDay = parseInt(arrayDate[1], 10);

				//check if month value and day value agree
				if (arrayLookup[arrayDate[0]] != null) {
					if (intDay <= arrayLookup[arrayDate[0]] && intDay != 0)
						return true;
					//found in lookup table, good date
				}

				//check for February (bugfix 20050322)
				//bugfix  for parseInt kevin
				//bugfix  biss year  O.Jp Voutat
				var intMonth = parseInt(arrayDate[0], 10);
				if (intMonth == 2) {
					var intYear = parseInt(arrayDate[2]);
					if (intDay > 0 && intDay < 29) {
						return true;
					} else if (intDay == 29) {
						if ((intYear % 4 == 0) && (intYear % 100 != 0) || (intYear % 400 == 0)) {
							// year div by 4 and ((not div by 100) or div by 400) ->ok
							return true;
						}
					}
				}
			}
			return false;
			//any other values, bad date
		});

		// Jika berhasil divalidasi, Eksekusi
		SubmittingForm = function() {// 1. Buat Validasi
			var id =  <?php echo $_GET['id'];?>;
			var oFCKeditor = FCKeditorAPI.GetInstance('tanya');
			var tanya = oFCKeditor.GetData();
			var oFCKeditor1 = FCKeditorAPI.GetInstance('jawab');
			var jawab = oFCKeditor1.GetData();
			jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
				if (r) {// 3. Ubah Variabel FORM sesuai dengan form input
					var that = $("#izy_submit").busy();
					$.ajax({
						type : "POST",
						url : "query/updateFaq.php", // 2. Ubah nama file script untuk tambah edit dan hapus
						data : "id=" + id + "& tanya=" + encodeURIComponent(tanya) + "& jawab=" + encodeURIComponent(jawab),
						success : function() {
							//$('form#simpan').hide(function(){$('div.success').fadeIn();});
							jAlert('Data sudah berhasil disimpan', 'Pesan');
							that.hide('hide');
							$("#izy_submit").busy('hide');
						}
					});
				}
			});
			return false;
		}

		$("#simpan").validate({
			submitHandler : function(form) {
				SubmittingForm();
			},
			rules : {
			},
			messages : {
			}
		});
	});

	function finishAjax(id, response) {
		$('#wait_1').hide();
		$('#' + id).html(unescape(response));
		$('#' + id).fadeIn();
	}

	$(function() {
		$('.coba').tipsy({
			gravity : 'n'
		});
	}); 
</script>

<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>FAQ ( Frequently Ask Questions ) </h3>
</div>

<div class="grid_2" align="right">
<p>
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewfaq'; return false;"></button>
</p>
</div>
<div class="clear"></div>

<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_faq WHERE id ='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);

?>

<fieldset class="formcss1">
		<p>
    	<label>
       	Tanya <b>/ ASK</b>
        </label>
        <textarea name="tanya" id="tanya" cols="45" rows="5"><?php echo stripslashes($row['tanya']); ?></textarea>    
        </p>

		<p>
    	<label>
        Jawab <b>/ ANSWER</b>
        </label>
        <textarea name="jawab" id="jawab" cols="45" rows="5"><?php echo stripslashes($row['jawab']); ?></textarea>    
        </p>
</fieldset>
</form>
</div>
<div class="clear"></div>
