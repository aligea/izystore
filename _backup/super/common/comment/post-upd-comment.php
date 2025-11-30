<?php 
$id=$_GET['id'];
$sql="SELECT * FROM tb_comment WHERE id='".$id."'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);
?>

<script type="text/javascript" src="js/editor/fckeditor.js"></script>
<link rel="stylesheet" href="js/datepicker/css/datepicker.css" type="text/css" />
<script type="text/javascript" src="js/datepicker/js/datepicker.js"></script>
 <script type="text/javascript" src="js/datepicker/js/eye.js"></script>
<script type="text/javascript" src="js/datepicker/js/utils.js"></script>

<script type="text/javascript">
window.onload = function()
{
	var oFCKeditor = new FCKeditor( 'comment' ) ;
	oFCKeditor.Height = 300;
	oFCKeditor.BasePath	= "js/editor/" ;
	oFCKeditor.ReplaceTextarea() ;
}


function ClearContent()
{
    var oEditor = FCKeditorAPI.GetInstance('comment');
    oEditor.SetHTML("");
}
</script>
<script type="text/javascript" >
$(document).ready(function() {
		$('.inputDate').DatePicker({
			format:'d-m-Y',
			date: $('#inputDate').val(),
			current: $('#inputDate').val(),
			starts: 1,
			position: 'right',
			onBeforeShow: function(){
				$('#inputDate').DatePickerSetDate($('#inputDate').val(), true);
			},
			onChange: function(formated, dates){
				$('#inputDate').val(formated);
				if ($('#closeOnSelect input').attr('checked')) {
					$('#inputDate').DatePickerHide();
				}
			}
		});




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
	var id		 			= <?php echo $_GET['id'];?>;
	var idnews	    		= <?php echo $row['id_news'];?>;
	var inputDate	    	= $('#inputDate').attr('value');
	var nama	    		= $('#nama').attr('value');
	var email	    		= $('#email').attr('value');
	var website	    		= $('#website').attr('value');
	var status	    		= $('#status').attr('value');
	var oFCKeditor 			= FCKeditorAPI.GetInstance('comment');
	var comment	 			= oFCKeditor.GetData();
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			// 3. Ubah Variabel FORM sesuai dengan form input
			var that = $("#izy_submit").busy(); 
			$.ajax({
				type: "POST",
				url: "query/updateComment.php", // 2. Ubah nama file script untuk tambah edit dan hapus
				data: "idnews="+ idnews+"& id="+id+"& inputDate="+inputDate+"& nama="+encodeURIComponent(nama)+"& email="+encodeURIComponent(email)+"& website="+encodeURIComponent(website)+"& status="+encodeURIComponent(status)+"& comment="+encodeURIComponent(comment),
				success: function(){
					//$('form#simpan').hide(function(){$('div.success').fadeIn();});
					jAlert('Data sudah berhasil disimpan', 'Pesan');
					that.busy("hide")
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
		   idnews: {
                required: true,
                rangelength: [1, 120]
            },
            nama: {
                required: true,
                rangelength: [2, 120]
            },
            email: {
                required: true,
				email: true,
                rangelength: [2, 120]
            },
            status: {
                required: true,
                rangelength: [1, 2]
            },
            comment: {
                required: true,
            },
},
        messages: {
            nama: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            email: {
                required: "Perlu diisi"
            }, 
            status: {
                required: "Perlu diisi",
                rangelength: "Perlu diisi",
			},
            comment: {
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
<h3>Update Data Comment</h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewcomment&idnews=<?php echo $row['id_news'];?>&path=<?php echo $_GET['path']; ?>'; return false;"></button>

</p>
</div>
<div class="clear"></div>
<fieldset class="formcss1">
 
        
        <p>
    	<label>
        Tanggal
        </label><br />
        <input class="inputDate" type="text" name="inputDate" id="inputDate" value="<?php echo ddmmyyyy($row['tanggal']);?>" /> 
		</p>
        
        <p>
    	<label>
        Nama
        </label>
        <input class="text" type="text" name="nama" id="nama" value="<?php echo $row['nama']?>" /> 
		</p>
        
        <p>
    	<label>
        Email
        </label>
        <input class="text" type="text" name="email" id="email" value="<?php echo $row['email']?>" /> 
		</p>
        
        <p>
    	<label>
        Website
        </label>
        <input class="text" type="text" name="website" id="website" value="<?php echo $row['website']?>" /> 
		</p>
        
        <p>
    	<label>
       	Status
        </label><br />
		<select name="status" id="status" class="status">
    	  <option value="aktif" <?php if($row['status']=='aktif') { ?> selected="selected" <?php } ?>>Aktif</option>
    	  <option value="tidak aktif" <?php if($row['status']=='tidak aktif') { ?> selected="selected" <?php } ?>>Tidak Aktif</option>
  	    </select>    
		</p>        
</fieldset>
        <p>
        <label></label>
        <textarea name="comment" id="comment"><?php echo stripslashes($row['comment']); ?></textarea>
        </p>
</form>
</div>
<div class="clear"></div>
