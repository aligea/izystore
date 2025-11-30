<!-- start tiny mce editor -->
<script type="text/javascript" src="js/tinymce/tinymce.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
	 tinymce.init({
		selector: "#content",
		plugins: [
			"advlist autolink lists link image charmap  preview anchor",
			"searchreplace visualblocks code fullscreen",
			"insertdatetime  table contextmenu paste"
		],
		toolbar: "undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image     | preview ",
		image_advtab: true ,
	   relative_urls: true,
	   external_filemanager_path:"../super/filemanager/",
	   filemanager_title:"Responsive Filemanager" ,
	   external_plugins: { "filemanager" : "../../filemanager/plugin.min.js"}
	 });
});
function ClearContent(){
	tinymce.get('content').setContent(''); 
}

</script>
<!-- end tiny mce editor -->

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
	var page    		= $('#page').attr('value');
	var title	 		= $('#title').attr('value')
	var content =  tinyMCE.get('content').getContent();
	
	
	var publikasi 		= $("input[name='publikasi']:checked").val();
	var keyword			= $("#keyword").attr('value');
	var description		= $("#description").attr('value');
	
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		var that = $("#izy_submit").busy(); 
		$.ajax({
			type: "POST",
			url: "query/insertPage.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "page="+ encodeURIComponent(page)+"& title="+ encodeURIComponent(title) +"& content="+encodeURIComponent(content)+"& publikasi="+encodeURIComponent(publikasi) + "&keyword=" + keyword + "&description=" + description, // 3. Ubah Variabel FORM sesuai dengan form input
			success: function(){
				jAlert('Data sudab berhasil disimpan', 'Pesan');
				$(':text, :password, :file', '#simpan').val(''); 
				ClearContent();
				that.busy('hide');
//				$('form#simpan').hide(function(){$('div.success').fadeIn();});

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
            page: {
                required: true,
            },
            title: {
                required: true,
            },
},
        messages: {
            page: {
                required: "Perlu diisi",
            },
            title: {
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

<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<div class="grid_14 alpha m-left10">
<h3>Entry Pages</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewpage'; return false;"></button>
</p>
</div>
<div class="clear"></div>

<fieldset class="formcss1">
	
    <p>
    <label>Module Page </label>
    <input name="page" type="text" class="text" id="page" size="40" /> 
    </p>
    
    <p>
    <label>Judul Halaman</label>
    <input name="title" type="text" class="text" id="title" size="40" /> 
	</p>
    
    <p>
    <label>SEO - Meta Keyword (Gunakan tanda koma (&quot;,&quot;) sebagai pemisah)</label>    
    <input name="description" type="text" class="text" id="description" size="40" /> 
	</p>
    
    <p>
    <label>SEO - Meta Description</label>    
    <input name="description" type="text" class="text" id="description" size="40" /> 
	</p>
    
    <p style="display:none;">
    <input name="publikasi" type="checkbox" checked="checked" value="1" id="publikasi" style="width:20px;" /> Publikasi
	</p>
</fieldset>
    <p>
    <textarea name="content" id="content" cols="45" rows="5"></textarea>	
    </p>
</form>
</div>
<div class="clear"></div>

