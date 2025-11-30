<script type="text/javascript" src="js/editor/fckeditor.js"></script>
<script type="text/javascript">
window.onload = function()
{
	var oFCKeditor = new FCKeditor( 'news' ) ;
	oFCKeditor.Height = 300;
	oFCKeditor.BasePath	= "js/editor/" ;
	oFCKeditor.ReplaceTextarea() ;
}


function ClearContent()
{
    var oEditor = FCKeditorAPI.GetInstance('news');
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
	var oFCKeditor = FCKeditorAPI.GetInstance('news');
	var news = oFCKeditor.GetData();
	
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/sendNewsletter.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "news=" + news,
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				//alert(r);
				jAlert('Newsletter telah dikirim', 'Pesan');
				$(':text, :password, :file', '#simpan').val('');  
				ClearContent();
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
},
        messages: {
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
 
 function save_draft(){
	var oFCKeditor = FCKeditorAPI.GetInstance('news');
	var news = oFCKeditor.GetData();
	
	jConfirm("Anda yakin akan menyimpan draft", "Confirmation", function(r){
		if(r){
			$.ajax({
				type : "POST",
				url : "query/saveDraftNewsletter.php",
				data : "news=" + news,
				success : function(r){
					jAlert("Draft telah tersimpan", "Info");
				}
			});
		}
	});
}

function load_from_draft(id){
	$.ajax({
		type : "POST",
		url : "query/loadFromDraft.php",
		data : "id=" + id,
		success : function(r){
			//jAlert("Draft telah tersimpan", "Info");
			var oEditor = FCKeditorAPI.GetInstance('news');
		    oEditor.SetHTML(r);
		}
	});
}

</script>

<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_12 alpha m-left10">
<h3>Tulis Newsletter</h3>
</div>

<div class="grid_4" align="right">
<p>
<button class="izy_submit south" type="submit" name="submit" title="Kirim Newsletter" id="izy_submit"></button>
<button class="izy_save south" type="button" name="submit" title="Simpan Sebagai Draft" onclick="save_draft();"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewreceiver'; return false;"></button>
</p>
</div>
<div class="clear"></div>
<fieldset class="formcss1">
		<p>
        Load from draft : 
        <select name="draft_list" id="draft_list" onchange="load_from_draft(this.value);">
        	<option value="0">[.. Pilih Draft ..]</option>
        <?php
			$sql_draft = "SELECT * FROM tb_newsletter_draft";
			$res_draft = mysql_query($sql_draft);
			while($ds_draft = mysql_fetch_array($res_draft)){
				echo("<option value='" . $ds_draft["id"] . "'>" . substr($ds_draft["draft"], 0, 20) . " ...</option>");
			}
		?>
        </select>
       	<label>Newsletter</label>
    	<textarea name="news" id="news" cols="45" rows="5"></textarea>
        Mail Merge : {NAMA}, {EMAIL}, {ALAMAT}, {TELEPON}
		</p>
</fieldset>
</form>
</div>
<div class="clear"></div>
